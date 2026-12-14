<?php
/**
 * Asmak Abu Ammar - Admin Dashboard Page & POST Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handle Menu Save / Reset Defaults POST submissions
 *
 * @return array{message: string, type: string}
 */
function abu_ammar_handle_admin_post()
{
    $message      = '';
    $message_type = 'success';

    if (!(isset($_POST['abu_ammar_save_menu']) || isset($_POST['reset_defaults']))) {
        return array('message' => $message, 'type' => $message_type);
    }

    if (!check_admin_referer('abu_ammar_menu_action', 'abu_ammar_menu_nonce')) {
        return array('message' => $message, 'type' => $message_type);
    }

    if (!current_user_can('manage_options')) {
        wp_die('صلاحيات غير كافية لتنفيذ هذا الإجراء.');
    }

    if (isset($_POST['reset_defaults'])) {
        update_option('abu_ammar_menu_items', abu_ammar_sort_menu_items(abu_ammar_get_default_menu_items()));
        update_option('abu_ammar_cooking_services', abu_ammar_get_default_cooking_services());
        update_option('abu_ammar_hero_deal_id', 'shrimp_super');
        update_option('abu_ammar_poster_settings', abu_ammar_get_default_poster_settings());
        abu_ammar_purge_all_caches();

        return array(
            'message' => 'تمت استعادة القائمة والأسعار وبيانات البوستر الافتراضية بنجاح!',
            'type'    => 'success',
        );
    }

    // Process Items
    $submitted_items = isset($_POST['items']) && is_array($_POST['items']) ? wp_unslash($_POST['items']) : array();
    $allowed_cats    = abu_ammar_get_allowed_categories();
    $clean_items     = array();

    foreach ($submitted_items as $index => $item_data) {
        if (!is_array($item_data)) {
            continue;
        }
        $title = isset($item_data['title']) ? sanitize_text_field($item_data['title']) : '';
        if ($title === '') {
            continue;
        }

        $price     = isset($item_data['price']) ? sanitize_text_field(abu_ammar_normalize_digits($item_data['price'])) : '';
        $old_price = isset($item_data['old_price']) ? sanitize_text_field(abu_ammar_normalize_digits($item_data['old_price'])) : '';
        if ($old_price === $price) {
            $old_price = '';
        }

        $category = isset($item_data['category']) ? sanitize_text_field($item_data['category']) : 'fish';
        if (!in_array($category, $allowed_cats, true)) {
            $category = 'fish';
        }

        $clean_items[] = array(
            'id'        => !empty($item_data['id']) ? sanitize_title($item_data['id']) : 'item_' . $index,
            'title'     => $title,
            'price'     => $price,
            'old_price' => $old_price,
            'unit'      => isset($item_data['unit']) ? sanitize_text_field($item_data['unit']) : 'ج.م / كيلو',
            'desc'      => isset($item_data['desc']) ? sanitize_text_field($item_data['desc']) : '',
            'badge'     => isset($item_data['badge']) ? sanitize_text_field($item_data['badge']) : '',
            'category'  => $category,
            'image'     => isset($item_data['image']) ? sanitize_text_field($item_data['image']) : 'shrimp.webp',
            'available' => isset($item_data['available']) ? 1 : 0,
        );
    }

    // Validate Hero Deal Selection (ensure it exists and is available)
    $hero_deal_id     = isset($_POST['hero_deal_id']) ? sanitize_text_field(wp_unslash($_POST['hero_deal_id'])) : '';
    $hero_fallback    = '';
    $hero_is_valid    = false;
    $first_available  = '';
    $first_any        = !empty($clean_items) ? $clean_items[0]['id'] : 'shrimp_super';

    foreach ($clean_items as $ci) {
        if (!empty($ci['available']) && $first_available === '') {
            $first_available = $ci['id'];
        }
        if ($ci['id'] === $hero_deal_id && !empty($ci['available'])) {
            $hero_is_valid = true;
            break;
        }
    }

    if (!$hero_is_valid && !empty($clean_items)) {
        $hero_deal_id  = $first_available !== '' ? $first_available : $first_any;
        $hero_fallback = ' (تم تحديث عرض الهيرو تلقائياً لأن الصنف المختار سابقاً محذوف أو مخفي)';
    }

    if ($hero_deal_id !== '') {
        update_option('abu_ammar_hero_deal_id', $hero_deal_id);
    }

    // Process Cooking Services
    $submitted_services = isset($_POST['services']) && is_array($_POST['services']) ? wp_unslash($_POST['services']) : array();
    $clean_services     = array();

    foreach ($submitted_services as $service_data) {
        if (!is_array($service_data)) {
            continue;
        }
        $s_title = isset($service_data['title']) ? sanitize_text_field($service_data['title']) : '';
        if ($s_title === '') {
            continue;
        }
        $clean_services[] = array(
            'title' => $s_title,
            'price' => isset($service_data['price']) ? sanitize_text_field($service_data['price']) : '',
        );
    }

    // Process Poster Contact & Footer Settings
    $submitted_poster = isset($_POST['poster']) && is_array($_POST['poster']) ? wp_unslash($_POST['poster']) : array();
    $default_poster   = abu_ammar_get_default_poster_settings();
    $clean_poster     = array();
    foreach ($default_poster as $p_key => $p_default) {
        $clean_poster[$p_key] = isset($submitted_poster[$p_key])
            ? sanitize_text_field($submitted_poster[$p_key])
            : $p_default;
    }

    $clean_items = abu_ammar_sort_menu_items($clean_items);
    update_option('abu_ammar_menu_items', $clean_items);
    update_option('abu_ammar_cooking_services', $clean_services);
    update_option('abu_ammar_poster_settings', $clean_poster);

    abu_ammar_purge_all_caches();

    return array(
        'message' => 'تم حفظ جميع الأسعار وتحديث المنيو بنجاح! تم تحديث الموقع مباشرة للزوار.' . $hero_fallback,
        'type'    => 'success',
    );
}

/**
 * Render a single item row inside the Printable Luxury Poster
 */
function abu_ammar_render_poster_item_row($item, $title_size = '14px')
{
    $badge     = isset($item['badge']) ? (string) $item['badge'] : '';
    $old_price = isset($item['old_price']) ? (string) $item['old_price'] : '';
    $price     = isset($item['price']) ? (string) $item['price'] : '';
    $title     = isset($item['title']) ? (string) $item['title'] : '';
    ?>
    <div style="display: flex; align-items: center; justify-content: space-between; gap: 6px; padding: 2px 0;">
        <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0;">
            <span style="font-weight: 800; color: #ffffff; font-size: <?php echo esc_attr($title_size); ?>;"><?php echo esc_html($title); ?></span>
            <?php if ($badge !== '') : ?>
                <span style="font-size: 10px; font-weight: 800; background: #ea580c; color: #ffffff; padding: 1.5px 6px; border-radius: 4px; white-space: nowrap;"><?php echo esc_html($badge); ?></span>
            <?php endif; ?>
        </div>

        <div style="flex: 1; border-bottom: 1.5px dotted rgba(255,255,255,0.22); margin: 0 6px; min-width: 12px;"></div>

        <div style="display: flex; align-items: center; gap: 5px; flex-shrink: 0;">
            <?php if ($old_price !== '') : ?>
                <span style="font-size: 12px; color: #f87171; text-decoration: line-through; font-weight: 800;"><?php echo esc_html($old_price); ?></span>
            <?php endif; ?>
            <div style="background: rgba(254, 240, 138, 0.12); border: 1.5px solid rgba(250, 204, 21, 0.55); padding: 2px 10px; border-radius: 8px; text-align: center; min-width: 60px; box-shadow: 0 2px 6px rgba(0,0,0,0.3);">
                <span style="color: #fde047; font-weight: 900; font-size: 15.5px; font-family: 'Cairo', monospace, sans-serif;"><?php echo esc_html($price); ?></span>
                <span style="color: #fef08a; font-size: 11px; font-weight: 800; margin-right: 2px;">ج</span>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render Admin Management Dashboard Page
 */
function abu_ammar_render_admin_page()
{
    $post_result     = abu_ammar_handle_admin_post();
    $message         = $post_result['message'];
    $items           = abu_ammar_get_menu_items();
    $services        = abu_ammar_get_cooking_services();
    $poster_settings = abu_ammar_get_poster_settings();
    $hero_deal_id    = get_option('abu_ammar_hero_deal_id', 'shrimp_super');
    $smart_images    = abu_ammar_get_smart_image_catalog();
    $has_const_key   = defined('ABU_AMMAR_GEMINI_API_KEY') && ABU_AMMAR_GEMINI_API_KEY !== '';
    $has_db_key      = !$has_const_key && !empty(get_option('abu_ammar_gemini_api_key', ''));
    $has_gemini_key  = $has_const_key || $has_db_key;
    ?>

    <div class="wrap abu-ammar-admin-wrap">

        <!-- Header Banner -->
        <div class="abu-ammar-header">
            <div>
                <span class="abu-ammar-header-badge">
                    <i class="fa-solid fa-fish"></i> أسماك أبو عمار — أفضل اختيار
                </span>
                <h1>لوحة إدارة الأصناف وتوليد صورة المنيو 📋</h1>
                <p>حدّث أسعار الأسماك والوجبات اليومية بضغطة زر واحدة، واطبع صورة منيو راقية جاهزة فوراً للنشر على الواتساب والفيسبوك.</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener noreferrer" class="button abu-ammar-preview-btn">
                    <i class="fa-solid fa-globe"></i> معاينة الموقع المباشر ↗
                </a>
            </div>
        </div>

        <?php if (!empty($message)) : ?>
            <div class="abu-ammar-notice-success">
                <i class="fa-solid fa-circle-check"></i>
                <span><?php echo esc_html($message); ?></span>
            </div>
        <?php endif; ?>

        <!-- Unsaved Changes Banner -->
        <div id="abu-ammar-unsaved-banner" class="abu-ammar-unsaved-banner" style="display: none;">
            <span><i class="fa-solid fa-triangle-exclamation"></i> يوجد تعديلات غير محفوظة في الجدول — اضغط "حفظ كافة الأسعار والتعديلات" لتحديث الموقع والبوستر.</span>
        </div>

        <!-- Tabs Navigation -->
        <div class="abu-ammar-tabs">
            <button type="button" onclick="abuAmmarSwitchTab('editor')" id="tab-btn-editor" class="abu-ammar-tab-btn is-active">
                <i class="fa-solid fa-pen-to-square"></i> تعديل الأصناف والأسعار (<span id="total-items-count"><?php echo count($items); ?></span> صنف)
            </button>
            <button type="button" onclick="abuAmmarSwitchTab('printable')" id="tab-btn-printable" class="abu-ammar-tab-btn">
                <i class="fa-solid fa-image" style="color: #ea580c;"></i> تنزيل صورة المنيو الرسمية 📸
            </button>
        </div>

        <!-- TAB 1: MENU ITEMS & SERVICES EDITOR -->
        <div id="section-editor">
            <form method="post" action="" id="abu-ammar-menu-form">
                <?php wp_nonce_field('abu_ammar_menu_action', 'abu_ammar_menu_nonce'); ?>

                <!-- Hero Deal Selector Card -->
                <div class="abu-ammar-hero-card">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div class="abu-ammar-hero-icon">
                            <i class="fa-solid fa-fire-flame-curved"></i>
                        </div>
                        <div>
                            <strong>تحديد عرض الهيرو الرئيسي (أول الصفحة) ⭐</strong>
                            <span>اختر الصنف الذي تريده أن يظهر كعرض اليوم الحصري في واجهة الموقع بالأعلى:</span>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                        <label for="hero-deal-select" style="font-weight: bold; font-size: 13px; color: #fcd34d;">الصنف المعروض حالياً:</label>
                        <select id="hero-deal-select" name="hero_deal_id">
                            <?php foreach ($items as $it) : ?>
                                <option value="<?php echo esc_attr($it['id']); ?>" <?php selected($hero_deal_id, $it['id']); ?>>
                                    <?php echo esc_html($it['title']); ?> — (<?php echo esc_html($it['price']); ?> ج.م)<?php echo empty($it['available']) ? ' [مخفي]' : ''; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Sticky Action Bar -->
                <div class="abu-ammar-actions-bar">
                    <div style="font-size: 13px; color: #64748b; font-weight: bold;">
                        <i class="fa-solid fa-circle-info" style="color: #f97316;"></i> يمكنك تعديل أي سعر أو اسم صنف مباشرة ثم الضغط على "حفظ التعديلات".
                    </div>
                    <div class="button-group" style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button type="button" onclick="abuAmmarOpenSmartImportModal()" class="button abu-ammar-btn-import">
                            <i class="fa-solid fa-camera"></i> استيراد من صورة / نص ✨
                        </button>
                        <button type="button" onclick="abuAmmarAddNewRow()" class="button abu-ammar-btn-add">
                            <i class="fa-solid fa-plus" style="color: #059669;"></i> إضافة صنف جديد
                        </button>
                        <button type="submit" name="reset_defaults" value="1" onclick="return confirm('هل أنت متأكد من رغبتك في استعادة الأسعار الافتراضية الأصلية؟');" class="button abu-ammar-btn-reset">
                            <i class="fa-solid fa-rotate-left"></i> استعادة الافتراضي
                        </button>
                        <button type="submit" name="abu_ammar_save_menu" value="1" class="button button-primary abu-ammar-btn-save">
                            <i class="fa-solid fa-floppy-disk"></i> حفظ كافة الأسعار والتعديلات
                        </button>
                    </div>
                </div>

                <!-- Products Table Card -->
                <div class="abu-ammar-card">
                    <div class="abu-ammar-card-header">
                        <span>🐟 قائمة أصناف الأسماك والمأكولات البحرية</span>
                        <span class="abu-ammar-card-count">المعروض: <strong id="visible-items-count"><?php echo count($items); ?></strong> من <strong id="header-total-count"><?php echo count($items); ?></strong> صنف</span>
                    </div>

                    <!-- Quick Search & Category Filter Bar -->
                    <div class="abu-ammar-table-filter-bar">
                        <div class="abu-ammar-search-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="table-search-input" oninput="abuAmmarFilterTable()" placeholder="ابحث باسم الصنف أو الوصف أو السعر...">
                        </div>
                        <div class="abu-ammar-filter-pills" id="table-filter-pills">
                            <button type="button" class="table-filter-pill is-active" data-filter="all" onclick="abuAmmarSetTableFilter('all', this)">الكل</button>
                            <button type="button" class="table-filter-pill" data-filter="fish" onclick="abuAmmarSetTableFilter('fish', this)">🐟 أسماك</button>
                            <button type="button" class="table-filter-pill" data-filter="shrimp" onclick="abuAmmarSetTableFilter('shrimp', this)">🦐 جمبري</button>
                            <button type="button" class="table-filter-pill" data-filter="frozen" onclick="abuAmmarSetTableFilter('frozen', this)">❄️ مجمدات</button>
                            <button type="button" class="table-filter-pill" data-filter="sides" onclick="abuAmmarSetTableFilter('sides', this)">🥗 أرز وسلطات</button>
                            <button type="button" class="table-filter-pill" data-filter="available" onclick="abuAmmarSetTableFilter('available', this)">👁️ المتاح فقط</button>
                            <button type="button" class="table-filter-pill" data-filter="hidden" onclick="abuAmmarSetTableFilter('hidden', this)">🚫 المخفي فقط</button>
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table id="items-table" class="abu-ammar-items-table">
                            <thead>
                                <tr>
                                    <th class="col-th-num">#</th>
                                    <th class="col-th-image">الصورة 🖼️</th>
                                    <th class="col-th-title">اسم الصنف 🐟</th>
                                    <th class="col-th-price">السعر الحالي</th>
                                    <th class="col-th-unit">الوحدة</th>
                                    <th class="col-th-old-price">السعر القديم</th>
                                    <th class="col-th-category">الفئة</th>
                                    <th class="col-th-badge">الشارة (Badge)</th>
                                    <th class="col-th-desc">الوصف المختصر</th>
                                    <th class="col-th-available">متوفر</th>
                                    <th class="col-th-delete">حذف</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $index => $item) :
                                    $curr_img    = !empty($item['image']) ? $item['image'] : 'shrimp.webp';
                                    $is_uploaded = (strpos($curr_img, 'http://') === 0 || strpos($curr_img, 'https://') === 0 || strpos($curr_img, '//') === 0);
                                    $is_avail    = !empty($item['available']) ? 1 : 0;
                                ?>
                                    <tr class="<?php echo $is_avail ? '' : 'row-is-hidden'; ?>" data-category="<?php echo esc_attr($item['category']); ?>" data-available="<?php echo $is_avail; ?>">
                                        <td class="col-num">
                                            <span class="row-num-badge">#<?php echo $index + 1; ?></span>
                                            <input type="hidden" name="items[<?php echo $index; ?>][id]" value="<?php echo esc_attr($item['id']); ?>">
                                        </td>

                                        <!-- Smart Image Selection & Thumbnail -->
                                        <td class="col-image">
                                            <span class="mobile-field-label"><i class="fa-solid fa-image"></i> صورة الصنف:</span>
                                            <div class="image-control-box">
                                                <div class="img-preview-card" onclick="abuAmmarOpenImageModal(<?php echo $index; ?>)" title="انقر لفتح المعرض البصري واختيار صورة">
                                                    <img id="img-preview-<?php echo $index; ?>" src="<?php echo esc_url(abu_ammar_get_image_url($curr_img)); ?>" alt="">
                                                    <div class="img-hover-overlay">
                                                        <i class="fa-solid fa-wand-magic-sparkles" style="font-size: 14px;"></i>
                                                        <span style="font-size: 9px; font-weight: bold; margin-top: 2px;">تغيير</span>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="items[<?php echo $index; ?>][image]" id="img-input-<?php echo $index; ?>" value="<?php echo esc_attr($curr_img); ?>" data-manual="<?php echo $is_uploaded ? 'true' : 'false'; ?>">

                                                <div id="img-badge-<?php echo $index; ?>" class="img-source-badge">
                                                    <?php if ($is_uploaded) : ?>
                                                        <span style="color: #0284c7;"><i class="fa-solid fa-cloud"></i> مرفوعة</span>
                                                    <?php else : ?>
                                                        <span style="color: #64748b;"><i class="fa-solid fa-palette"></i> مخصصة</span>
                                                    <?php endif; ?>
                                                </div>

                                                <div class="image-btn-row">
                                                    <button type="button" onclick="abuAmmarOpenImageModal(<?php echo $index; ?>)" class="button btn-img-gallery" title="المعرض البصري لصور الأصناف">
                                                        <i class="fa-solid fa-palette"></i> المعرض
                                                    </button>
                                                    <button type="button" onclick="abuAmmarUploadImage(<?php echo $index; ?>)" class="button btn-img-upload" title="رفع صورة جديدة من جهازك أو مكتبة ووردبريس">
                                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Title with Smart Real-Time Auto Suggest -->
                                        <td class="col-title">
                                            <span class="mobile-field-label"><i class="fa-solid fa-fish"></i> اسم الصنف:</span>
                                            <div class="title-input-wrap">
                                                <input type="text" name="items[<?php echo $index; ?>][title]" value="<?php echo esc_attr($item['title']); ?>" oninput="abuAmmarSmartDetectImage(this, <?php echo $index; ?>)" placeholder="اسم الصنف" required>
                                                <button type="button" onclick="abuAmmarTriggerAutoSuggestRow(<?php echo $index; ?>)" class="btn-auto-suggest" title="اقتراح ذكي تلقائي للصورة والتصنيف 🪄">
                                                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                                                </button>
                                            </div>
                                        </td>

                                        <!-- Price -->
                                        <td class="col-price">
                                            <span class="mobile-field-label"><i class="fa-solid fa-money-bill-wave"></i> السعر الحالي (ج.م):</span>
                                            <input type="text" inputmode="decimal" name="items[<?php echo $index; ?>][price]" value="<?php echo esc_attr($item['price']); ?>" required>
                                        </td>

                                        <!-- Unit -->
                                        <td class="col-unit mobile-secondary-field">
                                            <span class="mobile-field-label"><i class="fa-solid fa-scale-balanced"></i> الوحدة:</span>
                                            <input type="text" name="items[<?php echo $index; ?>][unit]" value="<?php echo esc_attr($item['unit']); ?>">
                                        </td>

                                        <!-- Old Price -->
                                        <td class="col-old-price">
                                            <span class="mobile-field-label"><i class="fa-solid fa-tag"></i> السعر القديم:</span>
                                            <input type="text" inputmode="decimal" name="items[<?php echo $index; ?>][old_price]" value="<?php echo esc_attr(!empty($item['old_price']) ? $item['old_price'] : ''); ?>" placeholder="مثلاً: 1200">
                                        </td>

                                        <!-- Category -->
                                        <td class="col-category mobile-secondary-field">
                                            <span class="mobile-field-label"><i class="fa-solid fa-layer-group"></i> تصنيف الصنف:</span>
                                            <select name="items[<?php echo $index; ?>][category]" onchange="this.closest('tr').dataset.category = this.value; abuAmmarFilterTable();">
                                                <option value="fish" <?php selected($item['category'], 'fish'); ?>>أسماك طازجة</option>
                                                <option value="fish offers" <?php selected($item['category'], 'fish offers'); ?>>أسماك وعروض</option>
                                                <option value="shrimp" <?php selected($item['category'], 'shrimp'); ?>>جمبري وسيفود</option>
                                                <option value="shrimp offers" <?php selected($item['category'], 'shrimp offers'); ?>>جمبري وعروض</option>
                                                <option value="frozen" <?php selected($item['category'], 'frozen'); ?>>مجمدات ورنجة</option>
                                                <option value="frozen offers" <?php selected($item['category'], 'frozen offers'); ?>>مجمدات وعروض</option>
                                                <option value="sides" <?php selected($item['category'], 'sides'); ?>>أرز وسلطات</option>
                                            </select>
                                        </td>

                                        <!-- Badge -->
                                        <td class="col-badge mobile-secondary-field">
                                            <span class="mobile-field-label"><i class="fa-solid fa-certificate"></i> شارة العرض (Badge):</span>
                                            <input type="text" name="items[<?php echo $index; ?>][badge]" value="<?php echo esc_attr($item['badge']); ?>" placeholder="مثلاً: الأكثر طلباً">
                                        </td>

                                        <!-- Description -->
                                        <td class="col-desc mobile-secondary-field">
                                            <span class="mobile-field-label"><i class="fa-solid fa-pen-clip"></i> الوصف المختصر:</span>
                                            <input type="text" name="items[<?php echo $index; ?>][desc]" value="<?php echo esc_attr($item['desc']); ?>">
                                        </td>

                                        <!-- Available Checkbox -->
                                        <td class="col-available">
                                            <span class="mobile-field-label"><i class="fa-solid fa-eye"></i> الحالة:</span>
                                            <label class="avail-label">
                                                <input type="checkbox" name="items[<?php echo $index; ?>][available]" value="1" <?php checked($is_avail, 1); ?> onchange="var r=this.closest('tr'); r.dataset.available=this.checked?'1':'0'; r.classList.toggle('row-is-hidden', !this.checked);">
                                                <span class="mobile-avail-text">متاح</span>
                                            </label>
                                        </td>

                                        <!-- Mobile Expand Secondary Fields Toggle -->
                                        <td class="col-mobile-more">
                                            <button type="button" class="btn-mobile-more-fields" onclick="abuAmmarToggleCardDetails(this)" aria-expanded="false">
                                                <i class="fa-solid fa-sliders"></i>
                                                <span>تفاصيل إضافية (صورة، فئة، وصف)</span>
                                                <i class="fa-solid fa-chevron-down chevron-icon"></i>
                                            </button>
                                        </td>

                                        <!-- Delete Row -->
                                        <td class="col-delete">
                                            <button type="button" onclick="abuAmmarDeleteItemRow(this)" class="btn-delete-row" title="حذف الصنف">
                                                <i class="fa-solid fa-trash-can"></i> <span class="mobile-delete-text">حذف الصنف</span>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Cooking Services Editor -->
                <div class="abu-ammar-card">
                    <div class="abu-ammar-card-header" style="flex-wrap: wrap; gap: 10px;">
                        <div>
                            <span>🔥 إدارة أسعار وطرق التسوية والطهي بالطلب</span>
                            <span style="font-size: 12px; color: #64748b; font-weight: normal; margin-right: 8px;">(تظهر مباشرة في واجهة الموقع ولوحة المنيو المطبوعة)</span>
                        </div>
                        <button type="button" onclick="abuAmmarAddCookingService()" class="button abu-ammar-btn-add-service">
                            <i class="fa-solid fa-plus"></i> إضافة طريقة تسوية جديدة
                        </button>
                    </div>

                    <!-- Quick Preset Badges -->
                    <div class="cooking-presets-bar">
                        <span style="font-size: 12px; font-weight: bold; color: #ea580c;">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> اقتراحات شائعة للإضافة بنقرة واحدة:
                        </span>
                        <button type="button" onclick="abuAmmarAddCookingPreset('طاجن وايت صوص بالموتزاريلا', '55 ج.م')" class="button cooking-preset-btn">+ وايت صوص بموتزاريلا (55 ج)</button>
                        <button type="button" onclick="abuAmmarAddCookingPreset('بترفلاي بالزبدة والليمون', '50 ج.م')" class="button cooking-preset-btn">+ بترفلاي زبدة وليمون (50 ج)</button>
                        <button type="button" onclick="abuAmmarAddCookingPreset('شوي زيت وليمون عالفحم', '40 ج.م')" class="button cooking-preset-btn">+ زيت وليمون عالفحم (40 ج)</button>
                        <button type="button" onclick="abuAmmarAddCookingPreset('تسوية سبيط طاجن / مقلي', '45 ج.م')" class="button cooking-preset-btn">+ تسوية سبيط (45 ج)</button>
                    </div>

                    <div style="padding: 20px;">
                        <div id="cooking-services-container" class="cooking-services-grid">
                            <?php foreach ($services as $s_idx => $service) : ?>
                                <div class="cooking-service-item">
                                    <div style="display: flex; align-items: center; gap: 8px; flex: 1;">
                                        <span style="color: #ea580c; font-size: 14px;"><i class="fa-solid fa-fire-burner"></i></span>
                                        <input type="text" name="services[<?php echo $s_idx; ?>][title]" value="<?php echo esc_attr($service['title']); ?>" placeholder="طريقة التسوية (مثلاً: قلي / شوي فحم)" class="cooking-title-input" required>
                                    </div>
                                    <div style="width: 105px; flex-shrink: 0;">
                                        <input type="text" name="services[<?php echo $s_idx; ?>][price]" value="<?php echo esc_attr($service['price']); ?>" placeholder="السعر" class="cooking-price-input" required>
                                    </div>
                                    <button type="button" onclick="this.closest('.cooking-service-item').remove(); abuAmmarMarkDirty();" class="cooking-delete-btn" title="حذف طريقة التسوية">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Collapsible Poster Contact & Footer Settings -->
                <details class="abu-ammar-card abu-ammar-poster-settings">
                    <summary class="abu-ammar-card-header" style="cursor: pointer; list-style: none;">
                        <span>⚙️ إعدادات بيانات المحل في البوستر (أرقام التليفون والعنوان والملاحظات)</span>
                        <span style="font-size: 12px; color: #64748b; font-weight: 700;">انقر للفتح / الإغلاق ▾</span>
                    </summary>
                    <div class="poster-settings-grid">
                        <div class="poster-setting-field poster-setting-full">
                            <label>ملاحظة أسفل خدمات التسوية:</label>
                            <input type="text" name="poster[cooking_note]" value="<?php echo esc_attr($poster_settings['cooking_note']); ?>">
                        </div>
                        <div class="poster-setting-field poster-setting-full">
                            <label>عنوان شريط الطلب والتوصيل:</label>
                            <input type="text" name="poster[order_banner]" value="<?php echo esc_attr($poster_settings['order_banner']); ?>">
                        </div>
                        <div class="poster-setting-field">
                            <label>تسمية الرقم الأول:</label>
                            <input type="text" name="poster[phone1_label]" value="<?php echo esc_attr($poster_settings['phone1_label']); ?>">
                        </div>
                        <div class="poster-setting-field">
                            <label>الرقم الأول:</label>
                            <input type="text" name="poster[phone1]" value="<?php echo esc_attr($poster_settings['phone1']); ?>" dir="ltr">
                        </div>
                        <div class="poster-setting-field">
                            <label>تسمية الرقم الثاني:</label>
                            <input type="text" name="poster[phone2_label]" value="<?php echo esc_attr($poster_settings['phone2_label']); ?>">
                        </div>
                        <div class="poster-setting-field">
                            <label>الرقم الثاني:</label>
                            <input type="text" name="poster[phone2]" value="<?php echo esc_attr($poster_settings['phone2']); ?>" dir="ltr">
                        </div>
                        <div class="poster-setting-field poster-setting-full">
                            <label>العنوان:</label>
                            <input type="text" name="poster[address]" value="<?php echo esc_attr($poster_settings['address']); ?>">
                        </div>
                        <div class="poster-setting-field poster-setting-full">
                            <label>ملاحظة الفوتر:</label>
                            <input type="text" name="poster[footer_note]" value="<?php echo esc_attr($poster_settings['footer_note']); ?>">
                        </div>
                    </div>
                </details>

                <!-- Bottom Save Button Bar -->
                <div style="text-align: left; margin-bottom: 40px;">
                    <button type="submit" name="abu_ammar_save_menu" value="1" class="button button-primary abu-ammar-btn-save-lg">
                        <i class="fa-solid fa-floppy-disk"></i> حفظ كافة التعديلات وتحديث الموقع فوراً
                    </button>
                </div>

                <!-- Mobile Floating Sticky Save & Quick Actions Bar -->
                <div class="mobile-sticky-save-bar">
                    <button type="button" onclick="abuAmmarOpenSmartImportModal()" class="button mobile-bar-import-btn">
                        <i class="fa-solid fa-camera"></i>
                        <span>استيراد AI</span>
                    </button>
                    <button type="button" onclick="abuAmmarAddNewRow()" class="button mobile-bar-add-btn">
                        <i class="fa-solid fa-plus" style="color: #34d399;"></i>
                        <span>+ صنف</span>
                    </button>
                    <button type="submit" name="abu_ammar_save_menu" value="1" class="button button-primary mobile-bar-save-btn">
                        <span id="mobile-save-dot" class="mobile-save-dot" style="display: none;"></span>
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>حفظ التعديلات</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- TAB 2: PRINTABLE LUXURY MENU BOARD (IMAGE EXPORT) -->
        <div id="section-printable" style="display: none;">

            <!-- Unsaved Warning in Printable Tab -->
            <div id="printable-unsaved-notice" class="abu-ammar-unsaved-banner" style="display: none;">
                <span><i class="fa-solid fa-circle-exclamation"></i> تنبيه: لديك تعديلات غير محفوظة في الجدول. البوستر يعرض الأسعار المحفوظة فقط.</span>
                <button type="button" onclick="abuAmmarSwitchTab('editor')" class="button" style="background: #fff; border-color: #f59e0b; color: #92400e; font-weight: 800;">العودة للحفظ</button>
            </div>

            <!-- Actions Toolbar -->
            <div class="abu-ammar-printable-toolbar">
                <div>
                    <h3 style="margin: 0; font-size: 18px; font-weight: 900; color: #0f172a;">لوحة المنيو وتصدير الصورة الرسمية 📸</h3>
                    <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">تتحدث اللوحة تلقائياً بأحدث الأسعار المحفوظة. اضغط على الزر لتنزيل صورة عالية الجودة أو نسخها كرسالة واتساب.</p>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <button type="button" onclick="abuAmmarCopyWhatsAppMenu()" id="whatsapp-copy-btn" class="button abu-ammar-btn-whatsapp">
                        <i class="fa-brands fa-whatsapp"></i>
                        <span id="whatsapp-copy-text">نسخ المنيو كنص للواتساب 💬</span>
                    </button>
                    <button type="button" onclick="abuAmmarDownloadMenuImage()" id="download-btn" class="abu-ammar-btn-download">
                        <i class="fa-solid fa-cloud-arrow-down"></i>
                        <span id="download-btn-text">تنزيل صورة المنيو (PNG بجودة فائقة)</span>
                    </button>
                </div>
            </div>

            <!-- Mobile Poster Zoom Toggle -->
            <div class="mobile-poster-notice">
                <span><i class="fa-solid fa-mobile-screen"></i> البوستر مصغر تلقائياً ليناسب شاشة موبايلك.</span>
                <button type="button" id="poster-zoom-toggle" onclick="abuAmmarTogglePosterZoom()" class="button" style="margin-top: 6px; font-weight: 800; border-radius: 8px;">تكبير بالحجم الكامل (100%)</button>
            </div>

            <!-- THE ROYAL MENU BOARD CONTAINER -->
            <div class="printable-wrapper" id="printable-wrapper" style="display: flex; justify-content: center; overflow-x: auto; padding-bottom: 30px;">
                <div id="poster-scale-stage" class="poster-scale-stage">
                <div id="abu-ammar-menu-poster" style="width: 880px; min-height: auto; height: auto; background: radial-gradient(circle at 50% 18%, #0d3866 0%, #071f3a 50%, #020b17 100%); color: #fff; padding: 34px 36px 30px 36px; border-radius: 22px; border: 8px double #d4af37; box-shadow: 0 20px 50px rgba(0,0,0,0.65), inset 0 0 40px rgba(0,0,0,0.6); position: relative; font-family: 'Cairo', 'Segoe UI', Tahoma, sans-serif; box-sizing: border-box;">

                    <!-- Decorative Golden Ornate Corners -->
                    <div style="position: absolute; top: 10px; right: 10px; width: 38px; height: 38px; border-top: 3.5px solid #d4af37; border-right: 3.5px solid #d4af37;"></div>
                    <div style="position: absolute; top: 10px; left: 10px; width: 38px; height: 38px; border-top: 3.5px solid #d4af37; border-left: 3.5px solid #d4af37;"></div>
                    <div style="position: absolute; bottom: 10px; right: 10px; width: 38px; height: 38px; border-bottom: 3.5px solid #d4af37; border-right: 3.5px solid #d4af37;"></div>
                    <div style="position: absolute; bottom: 10px; left: 10px; width: 38px; height: 38px; border-bottom: 3.5px solid #d4af37; border-left: 3.5px solid #d4af37;"></div>

                    <!-- 1. Header -->
                    <div style="text-align: center; margin-bottom: 22px; position: relative;">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/abu-ammar-logo.png'); ?>" alt="أسماك أبو عمار" style="height: 56px; width: auto; object-fit: contain; margin: 0 auto 8px auto; display: block; filter: drop-shadow(0 4px 12px rgba(0,0,0,0.7));">
                        <div style="font-size: 27px; font-weight: 900; margin: 0 0 4px 0; color: #ffd700; text-shadow: 0 2px 12px rgba(255, 215, 0, 0.5); direction: rtl; letter-spacing: normal; font-family: 'Cairo', 'Segoe UI', Tahoma, sans-serif;">
                            بِسْمِ اللَّهِ تَوَكَّلْتُ عَلَى اللَّهِ
                        </div>
                        <h1 style="font-size: 33px; font-weight: 900; margin: 0; color: #ffffff; text-shadow: 0 2px 10px rgba(0,0,0,0.9); letter-spacing: normal;">
                            أسماك أبو عمار <span style="color: #fb923c;">— أفضل اختيار</span>
                        </h1>
                        <div style="width: 200px; height: 3.5px; background: linear-gradient(90deg, transparent, #ffd700, #fb923c, transparent); margin: 8px auto 0; border-radius: 2px;"></div>
                    </div>

                    <!-- 2. Main Two-Columns Menu Grid -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; align-items: stretch;">

                        <!-- RIGHT COLUMN: FRESH FISH -->
                        <div style="background: rgba(10, 30, 56, 0.75); border: 1.5px solid rgba(212, 175, 55, 0.45); border-radius: 16px; padding: 18px 18px; box-shadow: 0 6px 20px rgba(0,0,0,0.35); display: flex; flex-direction: column;">
                            <div style="text-align: center; border-bottom: 2px solid rgba(212, 175, 55, 0.5); padding-bottom: 8px; margin-bottom: 12px;">
                                <span style="color: #ffd700; font-size: 16.5px; font-weight: 900;">🐟 الأسماك الطازجة (صيد اليوم)</span>
                            </div>
                            <div style="display: flex; flex-direction: column; justify-content: space-between; flex: 1; gap: 8px;">
                                <?php
                                $fresh_fish = array_filter($items, function ($it) {
                                    return strpos($it['category'], 'fish') !== false && !empty($it['available']);
                                });
                                foreach ($fresh_fish as $f_item) {
                                    abu_ammar_render_poster_item_row($f_item, '14.5px');
                                }
                                ?>
                            </div>
                        </div>

                        <!-- LEFT COLUMN: SHRIMP, FROZEN & COOKING SERVICES -->
                        <div style="display: flex; flex-direction: column; justify-content: space-between; gap: 14px;">

                            <!-- 1. Shrimp & Seafood Box -->
                            <div style="background: rgba(10, 30, 56, 0.75); border: 1.5px solid rgba(212, 175, 55, 0.45); border-radius: 16px; padding: 14px 18px; box-shadow: 0 6px 20px rgba(0,0,0,0.35);">
                                <div style="text-align: center; border-bottom: 2px solid rgba(212, 175, 55, 0.5); padding-bottom: 6px; margin-bottom: 10px;">
                                    <span style="color: #ffd700; font-size: 16px; font-weight: 900;">🦐 الجمبري والمأكولات البحرية</span>
                                </div>
                                <div style="display: flex; flex-direction: column; gap: 7px;">
                                    <?php
                                    $shrimp_items = array_filter($items, function ($it) {
                                        return strpos($it['category'], 'shrimp') !== false && !empty($it['available']);
                                    });
                                    foreach ($shrimp_items as $s_item) {
                                        abu_ammar_render_poster_item_row($s_item, '14px');
                                    }
                                    ?>
                                </div>
                            </div>

                            <!-- 2. Frozen & Smoked Box -->
                            <div style="background: rgba(10, 30, 56, 0.75); border: 1.5px solid rgba(212, 175, 55, 0.45); border-radius: 16px; padding: 12px 18px; box-shadow: 0 6px 20px rgba(0,0,0,0.35);">
                                <div style="text-align: center; border-bottom: 2px solid rgba(212, 175, 55, 0.5); padding-bottom: 5px; margin-bottom: 8px;">
                                    <span style="color: #ffd700; font-size: 15px; font-weight: 900;">❄️ المجمدات والأسماك المدخنة</span>
                                </div>
                                <div style="display: flex; flex-direction: column; gap: 6px;">
                                    <?php
                                    $frozen_items = array_filter($items, function ($it) {
                                        return strpos($it['category'], 'frozen') !== false && !empty($it['available']);
                                    });
                                    foreach ($frozen_items as $fr_item) {
                                        abu_ammar_render_poster_item_row($fr_item, '14px');
                                    }
                                    ?>
                                </div>
                            </div>

                            <!-- 3. Cooking Services Box -->
                            <div style="background: rgba(10, 30, 56, 0.75); border: 1.5px solid rgba(212, 175, 55, 0.45); border-radius: 16px; padding: 12px 18px; box-shadow: 0 6px 20px rgba(0,0,0,0.35);">
                                <div style="text-align: center; border-bottom: 2px solid rgba(212, 175, 55, 0.5); padding-bottom: 5px; margin-bottom: 8px;">
                                    <span style="color: #fb923c; font-size: 15px; font-weight: 900;">🔥 خدمات التسوية والطهي بالطلب</span>
                                </div>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                                    <?php foreach ($services as $srv) : ?>
                                        <div style="background: rgba(15, 23, 42, 0.7); border: 1px solid rgba(251, 146, 60, 0.4); border-radius: 8px; padding: 6px 10px; min-height: 42px; display: flex; justify-content: space-between; align-items: center; box-sizing: border-box;">
                                            <span style="color: #ffffff; font-size: 12px; font-weight: 800; line-height: 1.3;"><?php echo esc_html($srv['title']); ?></span>
                                            <span style="color: #fde047; font-size: 13px; font-weight: 900; background: rgba(254, 240, 138, 0.12); padding: 2px 7px; border-radius: 6px; border: 1px solid rgba(250, 204, 21, 0.4); font-family: 'Cairo', monospace; white-space: nowrap; margin-right: 4px;"><?php echo esc_html($srv['price']); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php if (!empty($poster_settings['cooking_note'])) : ?>
                                    <div style="font-size: 11px; color: #cbd5e1; text-align: center; margin-top: 6px; font-weight: 700;">
                                        <?php echo esc_html($poster_settings['cooking_note']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                        </div>

                    </div>

                    <!-- 2.5 Full Width Sides & Salads Bar (Dynamic from $items) -->
                    <?php
                    $sides_items = array_values(array_filter($items, function ($it) {
                        return strpos($it['category'], 'sides') !== false && !empty($it['available']);
                    }));
                    if (!empty($sides_items)) :
                        $sides_cols = min(max(count($sides_items), 1), 5);
                    ?>
                        <div style="background: rgba(10, 30, 56, 0.82); border: 1.5px solid rgba(212, 175, 55, 0.5); border-radius: 16px; padding: 14px 18px; margin-bottom: 20px; box-shadow: 0 6px 20px rgba(0,0,0,0.4);">
                            <div style="text-align: center; border-bottom: 1.5px solid rgba(212, 175, 55, 0.35); padding-bottom: 6px; margin-bottom: 10px;">
                                <span style="color: #ffd700; font-size: 16px; font-weight: 900;">🥗 الأرز والمقبلات والسلطات الطازجة بالعلبة</span>
                            </div>
                            <div style="display: grid; grid-template-columns: repeat(<?php echo (int) $sides_cols; ?>, 1fr); gap: 10px; text-align: center;">
                                <?php foreach ($sides_items as $side) : ?>
                                    <div style="background: rgba(15, 23, 42, 0.7); border: 1px solid rgba(250, 204, 21, 0.35); border-radius: 10px; padding: 8px 6px;">
                                        <div style="color: #ffffff; font-weight: 800; font-size: 13.5px; margin-bottom: 4px;"><?php echo esc_html($side['title']); ?></div>
                                        <div style="color: #fde047; font-weight: 900; font-size: 14.5px; background: rgba(254, 240, 138, 0.12); padding: 2px 6px; border-radius: 6px; display: inline-block;"><?php echo esc_html($side['price']); ?> ج</div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- 3. Bottom Royal Gold Highlight Footer -->
                    <div style="background: linear-gradient(135deg, rgba(212, 175, 55, 0.22) 0%, rgba(234, 88, 12, 0.25) 100%); border: 2px solid #ffd700; border-radius: 16px; padding: 14px 20px; text-align: center; box-shadow: 0 6px 25px rgba(0,0,0,0.5);">
                        <div style="font-size: 16px; font-weight: 900; color: #ffd700; margin-bottom: 10px;">
                            <?php echo esc_html($poster_settings['order_banner']); ?>
                        </div>

                        <!-- Phone Numbers -->
                        <div style="display: flex; justify-content: center; align-items: center; gap: 24px; font-size: 18px; font-weight: 900; margin-bottom: 10px; flex-wrap: wrap;">
                            <div style="color: #ffffff; background: #dc2626; padding: 7px 20px; border-radius: 12px; border: 1.5px solid rgba(255,255,255,0.4); display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(220,38,38,0.4);">
                                <span style="font-size: 15px;"><?php echo esc_html($poster_settings['phone1_label']); ?></span>
                                <bdi dir="ltr" style="font-family: 'Cairo', monospace; letter-spacing: 1px; color: #fde047; font-size: 19px; font-weight: 900;"><?php echo esc_html($poster_settings['phone1']); ?></bdi>
                            </div>
                            <div style="color: #ffffff; background: #ea580c; padding: 7px 20px; border-radius: 12px; border: 1.5px solid rgba(255,255,255,0.4); display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(234,88,12,0.4);">
                                <span style="font-size: 15px;"><?php echo esc_html($poster_settings['phone2_label']); ?></span>
                                <bdi dir="ltr" style="font-family: 'Cairo', monospace; letter-spacing: 1px; color: #fde047; font-size: 19px; font-weight: 900;"><?php echo esc_html($poster_settings['phone2']); ?></bdi>
                            </div>
                        </div>

                        <!-- Location & Notes -->
                        <div style="font-size: 13px; color: #f1f5f9; font-weight: 700; line-height: 1.6;">
                            <?php echo esc_html($poster_settings['address']); ?><br>
                            <span style="color: #fde047; font-weight: 800;"><?php echo esc_html($poster_settings['footer_note']); ?></span>
                        </div>
                    </div>

                </div>
                </div>
            </div>

        </div>

    </div>

    <!-- ========================================================
         Smart Image Selector Modal
         ======================================================== -->
    <div id="abu-ammar-image-modal" class="abu-ammar-modal-backdrop" onclick="if(event.target===this) abuAmmarCloseImageModal();">
        <div class="abu-ammar-modal-box">

            <div class="abu-ammar-modal-header">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div class="abu-ammar-modal-icon">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                    <div>
                        <h3>المعرض الذكي لصور الأصناف والمأكولات البحرية 🐟</h3>
                        <p id="modal-target-item-title">اختر صورة مناسبة للصنف بنقرة واحدة</p>
                    </div>
                </div>
                <button type="button" onclick="abuAmmarCloseImageModal()" class="abu-ammar-modal-close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div style="padding: 14px 24px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; flex-direction: column; gap: 10px;">
                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <div style="position: relative; flex: 1; min-width: 250px;">
                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px;"></i>
                        <input type="text" id="modal-search-input" oninput="abuAmmarFilterModalImages()" placeholder="ابحث باسم السمك أو الصنف (مثلاً: جمبري، بوري، دنيس، طاجن، شوربة)..." style="width: 100%; padding: 9px 38px 9px 12px; border: 1.5px solid #cbd5e1; border-radius: 12px; font-size: 13.5px; font-family: 'Cairo', sans-serif; box-sizing: border-box; outline: none;">
                    </div>
                    <button type="button" onclick="abuAmmarTriggerAutoSuggestForModal()" class="button" style="background: linear-gradient(135deg, #ea580c, #f97316); color: #fff; border: none; font-weight: bold; border-radius: 12px; padding: 9px 16px; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(234, 88, 12, 0.25);">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        <span>اقتراح ذكي حسب الاسم</span>
                    </button>
                    <button type="button" onclick="abuAmmarTriggerUploadFromModal()" class="button" style="background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd; font-weight: bold; border-radius: 12px; padding: 9px 16px; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <span>رفع صورة مخصصة</span>
                    </button>
                </div>

                <div style="display: flex; gap: 6px; flex-wrap: wrap;" id="modal-category-pills">
                    <button type="button" onclick="abuAmmarFilterCategory('all', this)" class="modal-cat-pill active-pill" data-cat="all">الكل (جميع الصور)</button>
                    <button type="button" onclick="abuAmmarFilterCategory('fish', this)" class="modal-cat-pill" data-cat="fish">🐟 أسماك طازجة</button>
                    <button type="button" onclick="abuAmmarFilterCategory('shrimp', this)" class="modal-cat-pill" data-cat="shrimp">🦐 جمبري وسيفود</button>
                    <button type="button" onclick="abuAmmarFilterCategory('sides', this)" class="modal-cat-pill" data-cat="sides">🍲 طواجن وشوربة وسلطات</button>
                    <button type="button" onclick="abuAmmarFilterCategory('offers', this)" class="modal-cat-pill" data-cat="offers">✨ صواني وعروض</button>
                    <button type="button" onclick="abuAmmarFilterCategory('frozen', this)" class="modal-cat-pill" data-cat="frozen">❄️ مجمدات ومدخنات</button>
                </div>
            </div>

            <div style="padding: 18px 24px; overflow-y: auto; flex: 1; max-height: calc(90vh - 220px); display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 12px;" id="modal-images-grid">
                <?php foreach ($smart_images as $s_img) : ?>
                    <div class="gallery-modal-card"
                         data-file="<?php echo esc_attr($s_img['file']); ?>"
                         data-cat="<?php echo esc_attr($s_img['cat']); ?>"
                         data-title="<?php echo esc_attr($s_img['title']); ?>"
                         data-keywords="<?php echo esc_attr(implode(' ', $s_img['keywords'])); ?>"
                         onclick="abuAmmarSelectImageFromModal('<?php echo esc_attr($s_img['file']); ?>', '<?php echo esc_attr($s_img['title']); ?>', '<?php echo esc_attr($s_img['cat']); ?>')">
                        <div style="width: 100%; height: 90px; border-radius: 10px; overflow: hidden; background: #f1f5f9; display: flex; align-items: center; justify-content: center;">
                            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/' . $s_img['file']); ?>"
                                 alt="<?php echo esc_attr($s_img['title']); ?>"
                                 loading="lazy"
                                 style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;">
                        </div>
                        <div style="font-weight: 800; font-size: 13px; color: #0f172a; line-height: 1.3; margin-top: 4px;">
                            <?php echo esc_html($s_img['title']); ?>
                        </div>
                        <span style="font-size: 10.5px; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 10px; border: 1px solid #e2e8f0;">
                            <?php echo esc_html($s_img['cat_label']); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="padding: 12px 24px; background: #f1f5f9; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: #64748b;">
                <span>💡 انقر على أي صورة لاختيارها فوراً للصنف. يتم حفظ الاختيار وتحديث المعاينة تلقائياً.</span>
                <button type="button" onclick="abuAmmarCloseImageModal()" class="button" style="border-radius: 8px; padding: 6px 16px; font-weight: bold; cursor: pointer;">إغلاق</button>
            </div>

        </div>
    </div>

    <!-- ========================================================
         Smart Import Modal (AI Image Vision + Quick Text Paste)
         ======================================================== -->
    <div id="abu-ammar-import-modal" class="abu-ammar-modal-backdrop" onclick="if(event.target===this) abuAmmarCloseSmartImportModal();">
        <div class="abu-ammar-modal-box" style="max-width: 880px; max-height: 92vh;">

            <div style="padding: 16px 24px; background: linear-gradient(135deg, #064e3b 0%, #0f766e 100%); color: #fff; display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 42px; height: 42px; border-radius: 12px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 19px; color: #6ee7b7;">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                    <div>
                        <h3 style="margin: 0; font-size: 17px; font-weight: 900; color: #fff;">استيراد وتحديث الأسعار بسرعة (من صورة أو نص) ⚡</h3>
                        <p style="margin: 2px 0 0; font-size: 12px; color: #d1fae5;">ارفع صورة قائمة الأسعار أو الصق نصاً من واتساب، وسيتم مطابقة الأصناف الموجودة أو إضافة الجديدة تلقائياً.</p>
                    </div>
                </div>
                <button type="button" onclick="abuAmmarCloseSmartImportModal()" class="abu-ammar-modal-close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div style="padding: 18px 24px; overflow-y: auto; flex: 1;">

                <!-- Mode Switcher -->
                <div style="display: flex; gap: 8px; margin-bottom: 16px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px; flex-wrap: wrap;">
                    <button type="button" id="import-mode-btn-image" onclick="abuAmmarSwitchImportMode('image')" style="background: #059669; color: #fff; border: none; padding: 8px 16px; border-radius: 10px; font-weight: 800; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-camera"></i> من صورة بالذكاء الاصطناعي (Gemini AI)
                    </button>
                    <button type="button" id="import-mode-btn-text" onclick="abuAmmarSwitchImportMode('text')" style="background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; padding: 8px 16px; border-radius: 10px; font-weight: 800; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-pen-clip"></i> لصق نص سريع / واتساب (بدون API)
                    </button>
                </div>

                <!-- MODE 1: IMAGE AI -->
                <div id="import-panel-image">
                    <div class="import-image-grid">
                        <div>
                            <label style="display: block; font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 6px;">1. اختر أو التقط صورة قائمة الأسعار:</label>
                            <label for="abu-ammar-import-file" style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; padding: 20px; border: 2px dashed #10b981; border-radius: 14px; background: #ecfdf5; cursor: pointer; text-align: center;">
                                <i class="fa-solid fa-cloud-arrow-up" style="font-size: 28px; color: #059669;"></i>
                                <span style="font-weight: 800; font-size: 13px; color: #065f46;">اضغط هنا لاختيار الصورة أو التصوير بالكاميرا</span>
                                <span style="font-size: 11px; color: #047857;">JPG / PNG / WebP — يتم تصغيرها تلقائياً قبل الإرسال</span>
                            </label>
                            <input type="file" id="abu-ammar-import-file" accept="image/*" style="display: none;" onchange="abuAmmarHandleImportImageSelect(this)">
                            <div id="import-image-preview-wrap" style="display: none; margin-top: 10px; text-align: center;">
                                <img id="import-image-preview" src="" alt="" style="max-height: 150px; border-radius: 10px; border: 1px solid #cbd5e1; object-fit: contain;">
                            </div>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; gap: 8px;">
                                <label style="font-weight: 800; font-size: 13px; color: #0f172a;">
                                    2. مفتاح Gemini API (مجاني):
                                    <?php if ($has_const_key) : ?>
                                        <span style="color: #059669; font-size: 11px; font-weight: bold;">(مُعرّف في wp-config ✓)</span>
                                    <?php elseif ($has_db_key) : ?>
                                        <span id="gemini-key-saved-badge" style="color: #059669; font-size: 11px; font-weight: bold;">(محفوظ وجاهز ✓)</span>
                                    <?php endif; ?>
                                </label>
                                <?php if ($has_db_key) : ?>
                                    <button type="button" id="btn-delete-gemini-key" onclick="abuAmmarDeleteGeminiKey()" style="background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; border-radius: 6px; padding: 2px 8px; font-size: 11px; font-weight: bold; cursor: pointer;">حذف المفتاح</button>
                                <?php endif; ?>
                            </div>
                            <?php if (!$has_const_key) : ?>
                                <input type="password" id="abu-ammar-gemini-key" placeholder="<?php echo $has_gemini_key ? '•••••••• (محفوظ — اتركه فارغاً أو اكتب مفتاح جديد)' : 'الصق مفتاح Gemini API هنا (AIza...)'; ?>" style="width: 100%; padding: 8px 10px; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 13px; direction: ltr; text-align: left; box-sizing: border-box;">
                                <p style="font-size: 11px; color: #64748b; margin: 6px 0 12px; line-height: 1.5;">
                                    تحصل على مفتاح مجاني من <a href="https://aistudio.google.com/apikey" target="_blank" rel="noopener noreferrer" style="color: #0284c7; font-weight: bold;">Google AI Studio ↗</a> ويُحفظ بأمان في قاعدة البيانات.
                                </p>
                            <?php else : ?>
                                <p style="font-size: 12px; color: #065f46; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 8px 10px; border-radius: 8px; margin: 6px 0 12px;">
                                    المفتاح محمي ومُعرّف في ملف <code>wp-config.php</code> وجاهز للاستخدام مباشرة.
                                </p>
                            <?php endif; ?>
                            <button type="button" id="btn-parse-image-ai" onclick="abuAmmarParseImageWithAI()" style="width: 100%; background: linear-gradient(135deg, #059669, #10b981); color: #fff; border: none; padding: 10px 14px; border-radius: 10px; font-weight: 900; font-size: 13.5px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                                <i class="fa-solid fa-wand-magic-sparkles"></i>
                                <span id="btn-parse-image-ai-text">قراءة الأسعار من الصورة بالـ AI</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- MODE 2: QUICK TEXT / WHATSAPP -->
                <div id="import-panel-text" style="display: none;">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 8px;">
                        <label style="font-weight: 800; font-size: 13px; color: #0f172a;">اكتب أو الصق قائمة الأسعار (كل صنف في سطر):</label>
                        <button type="button" onclick="abuAmmarCopyAiPrompt()" class="button" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; border-radius: 8px; font-size: 12px; font-weight: bold; cursor: pointer;">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> نسخ أمر جاهز لـ ChatGPT / Gemini
                        </button>
                    </div>
                    <textarea id="abu-ammar-import-textarea" rows="6" placeholder="مثال:&#10;بلطي 95&#10;بوري كفر الشيخ: 180&#10;دنيس 200 - 400&#10;جمبري جامبو 850 بدل 1000&#10;سلطة خضراء | 10 | ج.م / علبة" style="width: 100%; padding: 10px 12px; border: 1.5px solid #cbd5e1; border-radius: 12px; font-size: 13.5px; font-family: 'Cairo', sans-serif; box-sizing: border-box;"></textarea>
                    <div style="margin-top: 10px; display: flex; justify-content: flex-end;">
                        <button type="button" onclick="abuAmmarParseTextInput()" style="background: #0284c7; color: #fff; border: none; padding: 9px 20px; border-radius: 10px; font-weight: 900; font-size: 13px; cursor: pointer;">
                            ⚡ تحليل النص ومطابقة الأصناف
                        </button>
                    </div>
                </div>

                <!-- Status Banner -->
                <div id="import-status-msg" style="display: none; margin-top: 14px; padding: 10px 14px; border-radius: 10px; font-size: 13px; font-weight: bold;"></div>

                <!-- Preview & Match Results Table -->
                <div id="import-preview-section" style="display: none; margin-top: 18px; border-top: 2px solid #e2e8f0; padding-top: 14px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 10px;">
                        <strong style="font-size: 14.5px; color: #0f172a;">📋 معاينة ومطابقة الأصناف قبل التعديل (<span id="import-preview-count">0</span> صنف):</strong>
                        <span style="font-size: 12px; color: #64748b;">راجع الأسعار أو عدّلها قبل التطبيق</span>
                    </div>
                    <div id="import-duplicate-warning" style="display: none; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 8px 12px; border-radius: 8px; margin-bottom: 10px; font-size: 12.5px; font-weight: 800;">
                        ⚠️ تنبيه: يوجد أكثر من سطر موجه لتحديث نفس الصنف الموجود (مظلل بالأحمر). راجع الاختيارات لتجنب الكتابة فوق السعر.
                    </div>
                    <label style="display: flex; align-items: center; gap: 8px; background: #fff7ed; border: 1px solid #fed7aa; padding: 9px 12px; border-radius: 10px; margin-bottom: 12px; cursor: pointer; font-size: 12.5px; font-weight: 800; color: #9a3412;">
                        <input type="checkbox" id="import-hide-missing" checked onchange="abuAmmarUpdateHideMissingCount()" style="transform: scale(1.2); cursor: pointer;">
                        <span>إخفاء الأصناف غير الموجودة في الصورة/القائمة الجديدة تلقائياً (<span id="import-hide-missing-count">0</span> صنف سيتم إخفاؤه)</span>
                    </label>
                    <div style="overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 12px;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 12.5px; text-align: right;">
                            <thead>
                                <tr style="background: #f1f5f9; color: #1e293b;">
                                    <th style="padding: 8px; text-align: center; width: 35px;">تطبيق</th>
                                    <th style="padding: 8px;">اسم الصنف المستخرج</th>
                                    <th style="padding: 8px; width: 100px; text-align: center;">السعر الجديد</th>
                                    <th style="padding: 8px; width: 90px; text-align: center;">السعر القديم</th>
                                    <th style="padding: 8px; width: 220px;">الإجراء (تحديث موجود / إضافة جديد)</th>
                                </tr>
                            </thead>
                            <tbody id="import-preview-tbody"></tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- Modal Footer -->
            <div style="padding: 12px 24px; background: #f1f5f9; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <button type="button" onclick="abuAmmarCloseSmartImportModal()" class="button" style="border-radius: 8px; padding: 6px 16px; font-weight: bold; cursor: pointer;">إغلاق</button>
                <div id="import-apply-actions" style="display: none; gap: 8px; flex-wrap: wrap;">
                    <button type="button" onclick="abuAmmarApplyImportedItems(false)" class="button" style="background: #fff; border: 1.5px solid #059669; color: #059669; border-radius: 10px; padding: 6px 16px; font-weight: 800; cursor: pointer;">
                        ✅ تطبيق على الجدول للمراجعة
                    </button>
                    <button type="button" onclick="abuAmmarApplyImportedItems(true)" class="button button-primary" style="background: #ea580c; border-color: #ea580c; color: #fff; border-radius: 10px; padding: 6px 18px; font-weight: 800; cursor: pointer;">
                        💾 تطبيق وحفظ في الموقع فوراً
                    </button>
                </div>
            </div>

        </div>
    </div>

    <?php
}
