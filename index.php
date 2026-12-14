<?php
/**
 * Main Template File - Home / Landing Page
 * أسماك أبو عمار - أفضل اختيار
 * Direct Ordering via Phone (01061777570) & WhatsApp
 */

get_header();
$theme_uri = get_template_directory_uri();

// Retrieve dynamic items and cooking services from Abu Ammar Menu Manager
$menu_items = function_exists('abu_ammar_get_menu_items') ? abu_ammar_get_menu_items() : array();
$cooking_services = function_exists('abu_ammar_get_cooking_services') ? abu_ammar_get_cooking_services() : array();
$available_items = array_filter($menu_items, function($it) { return !empty($it['available']); });
$total_available = count($available_items);

// Retrieve selected Hero deal from Abu Ammar Menu Manager
$hero_deal_id = get_option('abu_ammar_hero_deal_id', 'shrimp_super');
$hero_deal = null;

if (!empty($hero_deal_id)) {
    foreach ($menu_items as $item) {
        if ($item['id'] === $hero_deal_id && !empty($item['available'])) {
            $hero_deal = $item;
            break;
        }
    }
}

// Fallback: first available item with old_price, or first available item
if (!$hero_deal) {
    foreach ($menu_items as $item) {
        if (!empty($item['available']) && !empty($item['old_price'])) {
            $hero_deal = $item;
            break;
        }
    }
}
if (!$hero_deal && !empty($available_items)) {
    $hero_deal = reset($available_items);
}
?>

<main>
    <!-- 1. Hero Section -->
    <section id="hero" class="relative min-h-0 lg:min-h-[680px] flex items-center bg-slate-950 overflow-hidden">
        <!-- Background Image with Gradient Overlay (Responsive Modern WebP) -->
        <div class="absolute inset-0 z-0">
            <picture>
                <source media="(max-width: 768px)" srcset="<?php echo esc_url($theme_uri . '/images/hero-bg-mobile.webp'); ?>" type="image/webp" width="480" height="272">
                <source srcset="<?php echo esc_url($theme_uri . '/images/hero-bg.webp'); ?>" type="image/webp" width="1440" height="816">
                <img src="<?php echo esc_url($theme_uri . '/images/hero-bg.webp'); ?>" 
                     alt="أسماك أبو عمار - أفضل اختيار" 
                     width="1440" 
                     height="816" 
                     fetchpriority="high"
                     class="w-full h-full object-cover object-center opacity-40">
            </picture>
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/80 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-l from-slate-950/95 via-slate-950/85 to-slate-900/60"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-16 lg:py-24 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-12 items-center">
                
                <!-- Right Column: Hero Headline & CTAs (RTL) -->
                <div class="lg:col-span-7 space-y-4 sm:space-y-6">
                    
                    <!-- Bismillah Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-800/90 border border-amber-500/40 text-amber-300 text-xs sm:text-sm font-bold backdrop-blur-md shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 pulse-green"></span>
                        <span>بسم الله توكلت على الله · أسماك أبو عمار</span>
                    </div>

                    <!-- Main Headline -->
                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white leading-[1.25] tracking-tight">
                        أسماك أبو عمار..<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-l from-orange-400 via-amber-400 to-orange-500">
                            أفضل اختيار لعشاق السمك
                        </span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-slate-300 text-sm sm:text-base lg:text-lg leading-relaxed max-w-xl font-normal">
                        أسماك طازجة يومياً من مراكب الصيادين بأفضل الأسعار.. بنوفرلك كافة أنواع الأسماك والجمبري البلدي وخدمات التسوية الاحترافية (مشوي، مقلي، سنجاري، صواني) وتوصيل سريع لحد باب البيت.
                    </p>

                    <!-- Notice Pill -->
                    <div class="inline-flex items-center gap-2 text-xs text-slate-300 bg-slate-900/80 border border-slate-700/80 px-3.5 py-2 rounded-xl">
                        <i class="fa-solid fa-truck-fast text-orange-400"></i>
                        <span>الطلب عبر التليفون والواتساب فقط · يوجد توصيل (حسب المكان)</span>
                    </div>

                    <!-- Hero CTA Buttons -->
                    <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-4 pt-1">
                        <a href="https://wa.me/201061777570?text=<?php echo rawurlencode('مرحباً أسماك أبو عمار، أود الاستفسار والطلب الآن'); ?>" 
                           target="_blank" 
                           class="col-span-2 sm:col-span-1 bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-5 sm:px-7 py-3 sm:py-3.5 min-h-[48px] rounded-xl shadow-lg shadow-emerald-600/30 flex items-center justify-center gap-2.5 text-sm sm:text-base transition-all transform hover:-translate-y-0.5 active:scale-95">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                            <span>اطلب عبر واتساب</span>
                        </a>
                        <a href="tel:01061777570" class="bg-gradient-to-l from-orange-500 to-amber-600 hover:from-orange-600 hover:to-amber-700 text-white font-bold px-3.5 sm:px-6 py-3 sm:py-3.5 min-h-[46px] rounded-xl shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2 text-xs sm:text-base transition-all">
                            <i class="fa-solid fa-phone text-sm"></i>
                            <span class="sm:hidden">اتصل الآن</span>
                            <span class="hidden sm:inline">اتصل بنا: <bdi dir="ltr" class="font-mono phone-num">0106 177 7570</bdi></span>
                        </a>
                        <a href="#menu" class="bg-slate-800/80 hover:bg-slate-800 text-slate-200 hover:text-white border border-slate-700 font-bold px-3.5 sm:px-5 py-3 sm:py-3.5 min-h-[46px] rounded-xl backdrop-blur-md flex items-center justify-center gap-2 text-xs sm:text-base transition-all">
                            <i class="fa-solid fa-utensils text-sm text-orange-400"></i>
                            <span>قائمة الأسعار</span>
                        </a>
                    </div>

                    <!-- Social Proof / Stats Strip -->
                    <div class="pt-6 border-t border-slate-800/80 grid grid-cols-3 gap-2.5 sm:gap-6 max-w-lg">
                        <div>
                            <div class="text-xl sm:text-3xl font-black text-white"><?php echo $total_available; ?>+</div>
                            <div class="text-[11px] sm:text-sm font-medium text-slate-400">صنف طازج ومجمد</div>
                        </div>
                        <div>
                            <div class="text-xl sm:text-3xl font-black text-amber-400 flex items-center gap-1">
                                <span>100%</span>
                                <i class="fa-solid fa-certificate text-xs sm:text-base"></i>
                            </div>
                            <div class="text-[11px] sm:text-sm font-medium text-slate-400">ضمان البطارخ والجودة</div>
                        </div>
                        <div>
                            <div class="text-xl sm:text-3xl font-black text-white">متوفر</div>
                            <div class="text-[11px] sm:text-sm font-medium text-slate-400">توصيل حسب المكان</div>
                        </div>
                    </div>

                </div>

                <!-- Left Column: Special Deal of the Day Card -->
                <?php if ($hero_deal) : 
                    $deal_img = !empty($hero_deal['image']) ? $hero_deal['image'] : 'dish-shrimp-jumbo.webp';
                    $has_old = !empty($hero_deal['old_price']);
                ?>
                <div class="lg:col-span-5 flex justify-center lg:justify-start">
                    <div class="w-full max-w-md bg-slate-900/90 backdrop-blur-xl border border-amber-500/40 rounded-3xl p-4 sm:p-6 shadow-2xl relative overflow-hidden group hover:border-orange-500/60 transition-all">
                        <!-- Decorative glow -->
                        <div class="absolute -top-16 -right-16 w-36 h-36 bg-orange-500/20 rounded-full blur-2xl pointer-events-none"></div>

                        <!-- Card Header Badge & Discount -->
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/20 text-amber-400 border border-amber-500/30 text-xs font-bold">
                                <i class="fa-solid fa-fire-flame-curved"></i>
                                <span><?php echo esc_html(!empty($hero_deal['badge']) ? $hero_deal['badge'] : 'أقوى عروض المحل'); ?></span>
                            </span>
                            <?php if ($has_old && intval($hero_deal['old_price']) > intval($hero_deal['price'])) : ?>
                                <span class="text-[11px] font-bold text-emerald-400 bg-emerald-500/10 px-2.5 py-0.5 rounded-full border border-emerald-500/20">
                                    وفر <?php echo intval($hero_deal['old_price']) - intval($hero_deal['price']); ?> ج.م
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Deal Image Thumbnail (Reserved Dimensions; lazy-loaded so mobile does not fetch 180KB+ off-screen image before Hero LCP) -->
                        <div class="relative h-44 sm:h-48 rounded-2xl overflow-hidden mb-4 bg-slate-800">
                            <img src="<?php echo esc_url(function_exists('abu_ammar_get_image_url') ? abu_ammar_get_image_url($deal_img) : $theme_uri . '/images/' . $deal_img); ?>" 
                                 alt="<?php echo esc_attr($hero_deal['title']); ?>" 
                                 width="400" 
                                 height="192" 
                                 loading="lazy"
                                 decoding="async"
                                 onerror="this.onerror=null;this.src='<?php echo esc_url($theme_uri . '/images/shrimp.webp'); ?>';"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-2.5 right-2.5 bg-red-600 text-white text-xs font-bold px-2.5 py-1 rounded-lg shadow">
                                عرض اليوم
                            </div>
                        </div>

                        <!-- Deal Title & Description -->
                        <h3 class="text-xl font-bold text-white mb-1.5 group-hover:text-orange-400 transition-colors">
                            <?php echo esc_html($hero_deal['title']); ?>
                        </h3>
                        <p class="text-xs text-slate-400 leading-relaxed mb-4">
                            <?php echo esc_html($hero_deal['desc']); ?>
                        </p>

                        <!-- Deal Price & Order Action -->
                        <div class="flex items-center justify-between pt-3 border-t border-slate-800">
                            <div class="flex items-baseline gap-2">
                                <span class="text-2xl font-black text-orange-400"><?php echo esc_html($hero_deal['price']); ?> <span class="text-xs font-semibold">ج.م</span></span>
                                <?php if ($has_old) : ?>
                                    <span class="text-sm text-slate-500 line-through"><?php echo esc_html($hero_deal['old_price']); ?> ج.م</span>
                                <?php endif; ?>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="tel:01061777570" class="w-11 h-11 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center border border-slate-700 transition-colors" title="اتصل لطلب العرض">
                                    <i class="fa-solid fa-phone text-sm"></i>
                                </a>
                                <a href="https://wa.me/201061777570?text=<?php echo rawurlencode('مرحباً أسماك أبو عمار، أود طلب عرض ' . $hero_deal['title'] . ' بسعر ' . $hero_deal['price'] . ' ج.م'); ?>" 
                                   target="_blank" 
                                   class="px-4 py-2.5 min-h-[44px] rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center gap-1.5 shadow-lg shadow-emerald-600/30 transition-all">
                                    <i class="fa-brands fa-whatsapp text-sm"></i>
                                    <span>اطلب واتساب</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <!-- 2. Menu Section -->
    <section id="menu" class="py-12 sm:py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Admin Quick Link when logged in -->
            <?php if (current_user_can('manage_options')) : ?>
                <div class="mb-5 text-center">
                    <a href="<?php echo esc_url(admin_url('admin.php?page=abu-ammar-menu')); ?>" 
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs sm:text-sm shadow-md transition-all">
                        <i class="fa-solid fa-pen-to-square text-base"></i>
                        <span>لوحة إدارة الأصناف وتعديل الأسعار وطباعة المنيو (لوحة التحكم) ↗</span>
                    </a>
                </div>
            <?php endif; ?>

            <!-- Section Title & Subtitle -->
            <div class="text-center max-w-2xl mx-auto mb-6 sm:mb-10">
                <span class="text-orange-600 font-bold text-sm tracking-wider uppercase inline-block mb-1">قائمة أسعار المحل الرسمية</span>
                <h2 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight mb-2">منيو أسماك أبو عمار</h2>
                <p class="text-slate-600 text-sm sm:text-base">الطلب عبر التليفون أو الواتساب مباشرة · متوفر خدمة التوصيل حسب المكان</p>
                
                <!-- Notice Alert Box -->
                <div class="mt-3 sm:mt-4 inline-flex items-center gap-2 bg-amber-50 border border-amber-200 text-amber-800 px-3.5 sm:px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold shadow-sm">
                    <i class="fa-solid fa-circle-info text-amber-600 text-base"></i>
                    <span>ملاحظة: الأسعار غير شاملة التسوية أو السلطات · وعلى الله التساهيل</span>
                </div>
            </div>

            <!-- Sticky Mobile Search & Category Filter Bar -->
            <div class="sticky top-16 sm:top-[72px] z-30 -mx-4 px-4 sm:mx-0 sm:px-0 py-3 mb-6 sm:mb-8 bg-slate-50/95 backdrop-blur-md border-y border-slate-200/80 sm:border-none sm:bg-transparent sm:backdrop-blur-none sm:static">
                <!-- Quick Search Input -->
                <div class="relative max-w-md mx-auto">
                    <i class="fa-solid fa-magnifying-glass absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <input type="search" id="frontend-menu-search" placeholder="ابحث عن صنف (بلطي، جمبري، بوري...)" class="w-full bg-white border border-slate-200 focus:border-orange-500 rounded-xl pr-10 pl-10 py-2.5 text-base sm:text-sm font-semibold text-slate-800 placeholder:text-slate-400 shadow-sm focus:outline-none">
                    <button type="button" id="frontend-search-clear" class="hidden absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 items-center justify-center" aria-label="مسح البحث">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <!-- Category Tabs / Filter Pills -->
                <div class="flex items-center justify-start lg:justify-center gap-2 overflow-x-auto pb-1 pt-2.5 scrollbar-none snap-x">
                    <button type="button" class="filter-tab active min-h-[40px] px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-bold bg-white text-slate-700 border border-slate-200/80 shadow-sm whitespace-nowrap hover:bg-slate-100 snap-start" data-filter="all">
                        الكل (<?php echo $total_available; ?> صنف)
                    </button>
                    <button type="button" class="filter-tab min-h-[40px] px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-bold bg-white text-slate-700 border border-slate-200/80 shadow-sm whitespace-nowrap hover:bg-slate-100 snap-start" data-filter="fish">
                        أسماك طازجة
                    </button>
                    <button type="button" class="filter-tab min-h-[40px] px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-bold bg-white text-slate-700 border border-slate-200/80 shadow-sm whitespace-nowrap hover:bg-slate-100 snap-start" data-filter="shrimp">
                        جمبري وسيفود
                    </button>
                    <button type="button" class="filter-tab min-h-[40px] px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-bold bg-white text-slate-700 border border-slate-200/80 shadow-sm whitespace-nowrap hover:bg-slate-100 snap-start" data-filter="frozen">
                        مجمدات ورنجة
                    </button>
                    <button type="button" class="filter-tab min-h-[40px] px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-bold bg-white text-slate-700 border border-slate-200/80 shadow-sm whitespace-nowrap hover:bg-slate-100 snap-start" data-filter="offers">
                        عروض وتخفيضات
                    </button>
                    <button type="button" class="filter-tab min-h-[40px] px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-bold bg-white text-slate-700 border border-slate-200/80 shadow-sm whitespace-nowrap hover:bg-slate-100 snap-start" data-filter="sides">
                        أرز وسلطات
                    </button>
                </div>
            </div>

            <!-- Product Cards Grid (Compact Horizontal Cards on Mobile, Vertical Grid on sm+) -->
            <div id="menu-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                <?php 
                foreach ($menu_items as $item) : 
                    if (empty($item['available'])) continue;
                    $item_img = !empty($item['image']) ? $item['image'] : 'dish-bouri-singari.webp';
                    $item_unit = !empty($item['unit']) ? $item['unit'] : 'ج.م / كيلو';
                    $is_offer = !empty($item['old_price']);
                ?>
                    <div class="product-card bg-white rounded-2xl border <?php echo $is_offer ? 'border-2 border-amber-400/80 shadow-md' : 'border-slate-200/90 shadow-sm'; ?> hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col group" data-category="<?php echo esc_attr($item['category']); ?>">
                        <!-- Top Zone: Thumbnail + Text -->
                        <div class="flex flex-row sm:flex-col items-start sm:items-stretch gap-3 sm:gap-0 p-3 pb-2.5 sm:p-0 flex-1">
                            <div class="relative w-24 h-24 sm:w-full sm:h-48 rounded-xl sm:rounded-none shrink-0 overflow-hidden bg-slate-100">
                                <?php if (!empty($item['badge'])) : ?>
                                    <span class="hidden sm:inline-block absolute top-3 right-3 z-10 max-w-[calc(100%-24px)] truncate <?php echo $is_offer ? 'bg-red-600' : 'bg-emerald-600'; ?> text-white text-[11px] font-bold px-2.5 py-1 rounded-md shadow">
                                        <?php echo esc_html($item['badge']); ?>
                                    </span>
                                <?php endif; ?>
                                <img src="<?php echo esc_url(function_exists('abu_ammar_get_image_url') ? abu_ammar_get_image_url($item_img) : $theme_uri . '/images/' . $item_img); ?>" 
                                     alt="<?php echo esc_attr($item['title']); ?>" 
                                     loading="lazy"
                                     decoding="async"
                                     onerror="this.onerror=null;this.src='<?php echo esc_url($theme_uri . '/images/shrimp.webp'); ?>';"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="flex flex-col flex-1 min-w-0 sm:p-4 sm:pb-2">
                                <?php if (!empty($item['badge'])) : ?>
                                    <span class="sm:hidden self-start inline-block max-w-full truncate text-[11px] font-bold px-2 py-0.5 rounded-md mb-1 <?php echo $is_offer ? 'bg-red-50 text-red-700 border border-red-200/80' : 'bg-emerald-50 text-emerald-700 border border-emerald-200/80'; ?>">
                                        <?php echo esc_html($item['badge']); ?>
                                    </span>
                                <?php endif; ?>
                                <div class="sm:flex sm:items-baseline sm:justify-between sm:gap-2 mb-1">
                                    <h3 class="text-[15px] sm:text-base font-extrabold text-slate-900 product-title leading-snug"><?php echo esc_html($item['title']); ?></h3>
                                    <div class="hidden sm:block text-left shrink-0">
                                        <span class="text-base font-black text-orange-600">
                                            <?php echo esc_html($item['price']); ?> 
                                            <span class="text-[10px] text-slate-500 font-normal"><?php echo esc_html($item_unit); ?></span>
                                        </span>
                                        <?php if ($is_offer) : ?>
                                            <span class="text-xs text-slate-400 line-through block"><?php echo esc_html($item['old_price']); ?> ج.م</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <p class="text-xs text-slate-500 leading-relaxed line-clamp-2"><?php echo esc_html($item['desc']); ?></p>
                            </div>
                        </div>

                        <!-- Bottom Footer Bar: Mobile Price + Action Buttons -->
                        <div class="px-3 pb-3 pt-2.5 sm:px-4 sm:pb-4 sm:pt-3 border-t border-slate-100 flex items-center justify-between gap-2 mt-auto">
                            <div class="sm:hidden flex flex-col min-w-0">
                                <div class="flex items-baseline gap-1 whitespace-nowrap">
                                    <span class="text-lg font-black text-orange-600 leading-none"><?php echo esc_html($item['price']); ?></span>
                                    <span class="text-[11px] text-slate-500 font-semibold"><?php echo esc_html($item_unit); ?></span>
                                </div>
                                <?php if ($is_offer) : ?>
                                    <span class="text-[11px] text-slate-400 line-through leading-tight mt-0.5 whitespace-nowrap"><?php echo esc_html($item['old_price']); ?> ج.م</span>
                                <?php endif; ?>
                            </div>

                            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0 sm:w-full">
                                <button type="button" class="whatsapp-order-btn sm:flex-1 bg-emerald-600 hover:bg-emerald-500 text-white font-bold min-h-[40px] sm:min-h-[42px] px-3 py-2 rounded-xl text-xs flex items-center justify-center gap-1.5 whitespace-nowrap transition-colors shadow-sm" data-title="<?php echo esc_attr($item['title']); ?>" data-price="<?php echo esc_attr($item['price'] . ' ' . $item_unit); ?>">
                                    <i class="fa-brands fa-whatsapp text-sm"></i>
                                    <span class="sm:hidden">اطلب واتساب</span>
                                    <span class="hidden sm:inline">اطلب عبر واتساب</span>
                                </button>
                                <a href="tel:01061777570" class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center text-xs transition-colors shrink-0" title="اتصل للطلب: 0106 177 7570">
                                    <i class="fa-solid fa-phone"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Empty Search State -->
            <div id="menu-empty-state" class="hidden text-center py-10 px-4 bg-white rounded-2xl border border-slate-200 mt-4">
                <p class="text-slate-700 font-bold text-base mb-1">لا توجد أصناف مطابقة لبحثك</p>
                <p class="text-slate-500 text-xs mb-4">جرب البحث بكلمة أخرى أو اعرض كل الأصناف المتاحة.</p>
                <button type="button" id="menu-reset-filter-btn" class="px-5 py-2.5 min-h-[44px] rounded-xl bg-orange-600 hover:bg-orange-500 text-white font-bold text-xs transition-colors">
                    عرض كل الأصناف
                </button>
            </div>

            <!-- "خدمات التسوية والطهي" Banner Callout -->
            <div id="custom-cook" class="mt-10 sm:mt-12 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-2xl p-4 sm:p-7 text-white border border-slate-700/80 shadow-xl">
                <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 pb-4 border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-orange-500/20 border border-orange-500/30 flex items-center justify-center text-orange-400 text-xl shrink-0">
                            <i class="fa-solid fa-fire-burner"></i>
                        </div>
                        <div>
                            <span class="font-black text-lg text-white block">خدمات التسوية والطهي بالطلب</span>
                            <span class="text-xs text-slate-300">بنجهزلك طلبك بأي طريقة تسوية تحبها وبأعلى معايير النظافة والجودة:</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-xs font-bold">
                            <i class="fa-solid fa-motorcycle"></i>
                            <span>يوجد توصيل (حسب المكان)</span>
                        </span>
                    </div>
                </div>

                <!-- Cooking Prices Quick Grid (Dynamic from DB) -->
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 sm:gap-3 pt-4 text-xs">
                    <?php foreach ($cooking_services as $srv) : ?>
                        <div class="bg-slate-800/80 p-3 rounded-xl border border-slate-700/60 text-center">
                            <span class="text-slate-200 block mb-1"><?php echo esc_html($srv['title']); ?></span>
                            <span class="font-black text-orange-400 text-sm"><?php echo esc_html($srv['price']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Special Sauces Note -->
                <div class="mt-4 pt-3 border-t border-slate-800/80 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-300">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-pepper-hot text-amber-400"></i>
                        <span class="font-bold text-amber-300">صوصات وطواجن مخصوصة (من ربع كيلو لكيلو):</span>
                        <span>بترفلاي بالزبدة والليمون · وايت صوص بوش موتزاريلا سايحة · ريد صوص إسكندراني</span>
                    </div>
                    <a href="https://wa.me/201061777570?text=<?php echo rawurlencode('مرحباً أسماك أبو عمار، أود الاستفسار عن تفاصيل وخدمات التسوية'); ?>" 
                       target="_blank" 
                       class="text-emerald-400 hover:text-emerald-300 font-bold flex items-center gap-1 transition-colors">
                        <span>استفسر عبر واتساب</span>
                        <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Special Deals & Trays Section (#offers) -->
    <section id="offers" class="py-12 sm:py-16 bg-slate-900 text-white border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 sm:mb-10 gap-3 sm:gap-4">
                <div>
                    <span class="text-orange-400 font-bold text-xs tracking-wider uppercase block mb-1">عروض خاصة لفترة محدودة</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-white">أقوى عروض أسماك أبو عمار</h2>
                </div>
                <p class="text-slate-400 text-xs sm:text-sm max-w-md">
                    عروضنا متجددة حسب صيد اليوم.. اطلب الآن عبر الواتساب أو الاتصال قبل نفاذ الكمية!
                </p>
            </div>

            <p class="md:hidden text-xs text-amber-400/90 font-bold mb-3 flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>اسحب يمين وشمال لتصفح العروض</span>
            </p>

            <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pb-4 -mx-4 px-4 scrollbar-none md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-6 lg:gap-8 md:overflow-visible md:mx-0 md:px-0 md:pb-0">
                <?php 
                $offers_list = array_filter($menu_items, function($it) {
                    return strpos($it['category'], 'offers') !== false && !empty($it['available']);
                });
                $offers_to_show = array_slice($offers_list, 0, 6);
                foreach ($offers_to_show as $off) :
                    $has_old = !empty($off['old_price']);
                    $off_img = !empty($off['image']) ? $off['image'] : 'shrimp.webp';
                    $off_unit = !empty($off['unit']) ? $off['unit'] : 'ج.م / كيلو';
                    $savings = ($has_old && intval($off['old_price']) > intval($off['price'])) ? (intval($off['old_price']) - intval($off['price'])) : 0;
                ?>
                    <div class="w-[84vw] max-w-[330px] shrink-0 snap-center md:w-auto md:max-w-none md:shrink bg-slate-800/90 border border-amber-500/30 rounded-2xl overflow-hidden hover:border-amber-400 hover:shadow-2xl hover:shadow-amber-500/10 transition-all duration-300 group flex flex-col justify-between">
                        
                        <!-- Offer Image with Gradient Overlay & Badges -->
                        <div class="relative h-48 sm:h-52 overflow-hidden bg-slate-950">
                            <img src="<?php echo esc_url(function_exists('abu_ammar_get_image_url') ? abu_ammar_get_image_url($off_img) : $theme_uri . '/images/' . $off_img); ?>" 
                                 alt="<?php echo esc_attr($off['title']); ?>" 
                                 loading="lazy"
                                 decoding="async"
                                 onerror="this.onerror=null;this.src='<?php echo esc_url($theme_uri . '/images/shrimp.webp'); ?>';"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/20 to-black/30"></div>
                            
                            <!-- Badges -->
                            <div class="absolute top-3 right-3 z-10 max-w-[56%]">
                                <span class="inline-flex items-center gap-1.5 max-w-full bg-red-600/95 text-white text-[11px] font-black px-2.5 py-1 rounded-lg shadow-md backdrop-blur-sm">
                                    <i class="fa-solid fa-fire-flame-curved text-amber-300 shrink-0"></i>
                                    <span class="truncate"><?php echo esc_html(!empty($off['badge']) ? $off['badge'] : 'عرض خاص'); ?></span>
                                </span>
                            </div>

                            <div class="absolute top-3 left-3 z-10 max-w-[40%]">
                                <?php if ($savings > 0) : ?>
                                    <span class="inline-flex items-center gap-1 max-w-full bg-emerald-600/95 text-white text-[11px] font-black px-2.5 py-1 rounded-lg shadow-md backdrop-blur-sm">
                                        <i class="fa-solid fa-tag text-xs shrink-0"></i>
                                        <span class="truncate">وفر <?php echo $savings; ?> ج.م</span>
                                    </span>
                                <?php else : ?>
                                    <span class="inline-flex items-center gap-1 max-w-full bg-amber-500/95 text-slate-950 text-[11px] font-black px-2.5 py-1 rounded-lg shadow-md backdrop-blur-sm">
                                        <i class="fa-solid fa-clock text-xs shrink-0"></i>
                                        <span class="truncate">لفترة محدودة</span>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Offer Body Details -->
                        <div class="p-5 flex flex-col flex-1 justify-between">
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-white mb-2 group-hover:text-amber-400 transition-colors">
                                    <?php echo esc_html($off['title']); ?>
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-300/90 leading-relaxed mb-4">
                                    <?php echo esc_html($off['desc']); ?>
                                </p>
                            </div>

                            <div class="pt-4 border-t border-slate-700/80 flex items-center justify-between gap-2">
                                <div>
                                    <span class="text-2xl font-black text-orange-400">
                                        <?php echo esc_html($off['price']); ?> 
                                        <span class="text-xs font-normal text-slate-400"><?php echo esc_html($off_unit); ?></span>
                                    </span>
                                    <?php if ($has_old) : ?>
                                        <span class="text-xs text-slate-400 line-through mr-1 block"><?php echo esc_html($off['old_price']); ?> ج.م</span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="tel:01061777570" 
                                       class="w-11 h-11 rounded-xl bg-slate-700/80 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center text-xs transition-colors shrink-0" 
                                       title="اتصل بنا لطلب العرض">
                                        <i class="fa-solid fa-phone text-sm"></i>
                                    </a>
                                    <a href="https://wa.me/201061777570?text=<?php echo rawurlencode('مرحباً أسماك أبو عمار، أود طلب عرض: ' . $off['title'] . ' بسعر ' . $off['price'] . ' ج.م'); ?>" 
                                       target="_blank" 
                                       class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs px-3.5 py-2.5 min-h-[44px] rounded-xl flex items-center gap-1.5 whitespace-nowrap transition-colors shadow-lg shadow-emerald-600/25">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>اطلب العرض</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 4. Why Order From Us Section -->
    <section class="py-12 sm:py-20 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-xl mx-auto mb-8 sm:mb-14">
                <span class="text-orange-600 font-bold text-xs tracking-wider uppercase block mb-1">لماذا نحن أفضل اختيار؟</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900">ليه تطلب من أسماك أبو عمار؟</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                
                <!-- Feature 1: Fresh Daily -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col items-center text-center group hover:bg-slate-100/80 transition-colors">
                    <div class="w-14 h-14 rounded-2xl bg-sky-500/10 border border-sky-500/20 text-sky-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-fish"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">صيد طازج وأسماك بلدي</h3>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        بنوفر لك يومياً أحسن سمك بلدي (بلطي سمين، بوري بطارخ بالضمان، دنيس وقار وقاروص) صيد طازة أول بأول.
                    </p>
                </div>

                <!-- Feature 2: Charcoal Mastery -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col items-center text-center group hover:bg-slate-100/80 transition-colors">
                    <div class="w-14 h-14 rounded-2xl bg-orange-500/10 border border-orange-500/20 text-orange-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-fire-burner"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">تسوية متقنة وتتبيلة مميزة</h3>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        تسوية على الفحم، شوي بالردة والحشو، صواني وطواجن وصوصات بترفلاي ووايت صوص موتزاريلا بأعلى جودة.
                    </p>
                </div>

                <!-- Feature 3: Fast Delivery -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col items-center text-center group hover:bg-slate-100/80 transition-colors">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-motorcycle"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">توصيل سريع ودفع كاش</h3>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        الطلب عبر التليفون والواتساب، متوفر خدمة توصيل سريعة حسب المكان، وتسهيلات الدفع عبر فودافون كاش وأورانج كاش.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- 5. Shop Location & Google Maps Section -->
    <section id="location" class="py-12 sm:py-16 bg-slate-100 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-3xl p-4 sm:p-8 lg:p-10 border border-slate-200 shadow-xl overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
                    
                    <!-- Right Column: Location Details & Landmarks -->
                    <div class="lg:col-span-5 space-y-5">
                        
                        <!-- Badge -->
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-orange-50 border border-orange-200 text-orange-700 text-xs font-bold">
                            <i class="fa-solid fa-map-pin"></i>
                            <span>تشرفنا بزيارتكم في المحل</span>
                        </div>

                        <!-- Headline -->
                        <div>
                            <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                                موقع أسماك أبو عمار
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
                                الورديان — الإسكندرية
                            </p>
                        </div>

                        <!-- Address & Landmark Items -->
                        <div class="space-y-3.5 text-xs sm:text-sm text-slate-600">
                            
                            <div class="flex items-start gap-3 bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                                <div class="w-8 h-8 rounded-xl bg-orange-500/10 text-orange-600 flex items-center justify-center shrink-0 text-base mt-0.5">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div>
                                    <strong class="text-slate-900 block font-bold text-sm">العنوان بالتفصيل:</strong>
                                    <p class="leading-relaxed text-slate-600 mt-0.5">
                                        شارع عبد الكريم، متفرع من شارع القفال، بجوار فرن السعادة وخلف بيتزا مكاني.
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                                <div class="w-8 h-8 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center shrink-0 text-base mt-0.5">
                                    <i class="fa-solid fa-clock"></i>
                                </div>
                                <div>
                                    <strong class="text-slate-900 block font-bold text-sm">مواعيد العمل واستقبال الطلبات:</strong>
                                    <p class="leading-relaxed text-slate-600 mt-0.5">
                                        يومياً من الساعة <span class="font-bold text-emerald-600">10:00 صباحاً</span> إلى <span class="font-bold text-emerald-600">6:00 مساءً</span>.
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                                <div class="w-8 h-8 rounded-xl bg-sky-500/10 text-sky-600 flex items-center justify-center shrink-0 text-base mt-0.5">
                                    <i class="fa-solid fa-motorcycle"></i>
                                </div>
                                <div>
                                    <strong class="text-slate-900 block font-bold text-sm">خدمة الدليفري والتوصيل:</strong>
                                    <p class="leading-relaxed text-slate-600 mt-0.5">
                                        التوصيل متاح لجميع الأماكن (حساب التوصيل حسب المكان).
                                    </p>
                                </div>
                            </div>

                        </div>

                        <!-- Action Buttons -->
                        <div class="grid grid-cols-1 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3 pt-2">
                            <a href="https://maps.app.goo.gl/egyiJYxzKgPN2BZZ6" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="bg-orange-600 hover:bg-orange-500 text-white font-bold px-5 py-3 min-h-[46px] rounded-xl shadow-lg shadow-orange-600/25 flex items-center justify-center gap-2 text-xs sm:text-sm transition-all transform hover:-translate-y-0.5">
                                <i class="fa-solid fa-map-location-dot text-base"></i>
                                <span>فتح الموقع على خرائط Google</span>
                            </a>
                            <a href="tel:01061777570" 
                               class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-4 py-3 min-h-[46px] rounded-xl text-xs sm:text-sm flex items-center justify-center gap-2 transition-colors">
                                <i class="fa-solid fa-phone text-orange-400"></i>
                                <span>اتصل: <bdi dir="ltr" class="font-mono phone-num">0106 177 7570</bdi></span>
                            </a>
                        </div>

                    </div>

                    <!-- Left Column: Google Map Interactive Embed -->
                    <div class="lg:col-span-7">
                        <div class="relative w-full h-[300px] min-h-[300px] sm:h-[380px] lg:h-full lg:min-h-[440px] rounded-2xl overflow-hidden border border-slate-200 shadow-md group bg-slate-200">
                            <iframe 
                                src="https://maps.google.com/maps?q=31.1647759,29.8717646&hl=ar&z=17&output=embed" 
                                class="absolute inset-0 w-full h-full border-0 block" 
                                style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;display:block;"
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade"
                                title="موقع أسماك أبو عمار على خرائط جوجل">
                            </iframe>
                            
                            <!-- Overlay Pill Button to Open in App -->
                            <div class="absolute bottom-4 right-4 z-10">
                                <a href="https://maps.app.goo.gl/egyiJYxzKgPN2BZZ6" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="bg-white/95 hover:bg-white text-slate-900 text-xs font-bold px-3.5 py-2 rounded-xl shadow-lg border border-slate-200 flex items-center gap-2 backdrop-blur-sm transition-all hover:scale-105">
                                    <i class="fa-brands fa-google text-blue-600"></i>
                                    <span>الاتجاهات على خرائط Google</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-slate-400"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- 6. FAQ Section (الأسئلة الشائعة - SEO Optimized) -->
    <section id="faq" class="py-12 sm:py-20 bg-slate-900 text-white border-t border-slate-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-500/10 border border-orange-500/20 text-orange-400 text-xs font-bold mb-3">
                    <i class="fa-solid fa-circle-question text-sm"></i>
                    <span>إجابات سريعة · دليل الاستفسارات</span>
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight mb-3">
                    الأسئلة الأكثر شيوعاً عن أسماك أبو عمار
                </h2>
                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                    كل ما تريد معرفته عن المنيو، مواعيد العمل، خدمات الطهي والتسوية، وطرق التوصيل والدفع بالورديان والإسكندرية.
                </p>
            </div>

            <!-- FAQ Accordion List -->
            <div class="space-y-4">
                
                <!-- FAQ 1: Location -->
                <details class="group bg-slate-800/80 rounded-2xl border border-slate-700/80 overflow-hidden transition-all duration-300 open:bg-slate-800 open:border-orange-500/40 open:shadow-lg">
                    <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none text-right font-bold text-sm sm:text-base text-white group-hover:text-orange-400 transition-colors">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-location-dot text-orange-400 text-base shrink-0"></i>
                            <span>أين يقع محل أسماك أبو عمار في الإسكندرية؟</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-300 group-open:rotate-180 group-open:text-orange-400 shrink-0 mr-2"></i>
                    </summary>
                    <div class="px-5 pb-5 pt-1 text-xs sm:text-sm text-slate-300 leading-relaxed border-t border-slate-700/40">
                        <p class="mb-2">
                            يقع محل أسماك أبو عمار في <strong>الورديان، الإسكندرية</strong>: شارع عبد الكريم، متفرع من شارع القفال، بجوار فرن السعادة وخلف بيتزا مكاني.
                        </p>
                        <p>
                            يمكنكم الوصول إلينا مباشرة بالسيارة أو سيراً على الأقدام عبر 
                            <a href="https://maps.app.goo.gl/egyiJYxzKgPN2BZZ6" target="_blank" rel="noopener noreferrer" class="text-orange-400 hover:underline font-bold inline-flex items-center gap-1">
                                خرائط Google ↗
                            </a>
                        </p>
                    </div>
                </details>

                <!-- FAQ 2: Delivery & Orders -->
                <details class="group bg-slate-800/80 rounded-2xl border border-slate-700/80 overflow-hidden transition-all duration-300 open:bg-slate-800 open:border-orange-500/40 open:shadow-lg">
                    <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none text-right font-bold text-sm sm:text-base text-white group-hover:text-orange-400 transition-colors">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-phone text-orange-400 text-base shrink-0"></i>
                            <span>ما هي أرقام طلب الدليفري والتوصيل لأسماك أبو عمار؟</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-300 group-open:rotate-180 group-open:text-orange-400 shrink-0 mr-2"></i>
                    </summary>
                    <div class="px-5 pb-5 pt-1 text-xs sm:text-sm text-slate-300 leading-relaxed border-t border-slate-700/40 space-y-2">
                        <p>
                            يمكنكم التواصل والطلب مباشرة عبر الهاتف أو الواتساب على الأرقام الرسمية:
                        </p>
                        <ul class="space-y-1 mr-4 list-disc text-slate-300 font-medium">
                            <li>فودافون كاش / اتصال: <a href="tel:01061777570" class="text-orange-400 font-bold font-mono"><bdi dir="ltr">0106 177 7570</bdi></a></li>
                            <li>أورانج كاش / اتصال: <a href="tel:01277600045" class="text-orange-400 font-bold font-mono"><bdi dir="ltr">0127 760 0045</bdi></a></li>
                        </ul>
                        <p class="text-xs text-amber-300/90 pt-1">
                            • التوصيل متاح لمختلف مناطق الإسكندرية (حساب خدمة التوصيل حسب المكان).
                        </p>
                    </div>
                </details>

                <!-- FAQ 3: Working Hours -->
                <details class="group bg-slate-800/80 rounded-2xl border border-slate-700/80 overflow-hidden transition-all duration-300 open:bg-slate-800 open:border-orange-500/40 open:shadow-lg">
                    <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none text-right font-bold text-sm sm:text-base text-white group-hover:text-orange-400 transition-colors">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-clock text-orange-400 text-base shrink-0"></i>
                            <span>ما هي مواعيد العمل واستقبال طلبات الأسماك؟</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-300 group-open:rotate-180 group-open:text-orange-400 shrink-0 mr-2"></i>
                    </summary>
                    <div class="px-5 pb-5 pt-1 text-xs sm:text-sm text-slate-300 leading-relaxed border-t border-slate-700/40">
                        <p>
                            المحل يستقبل طلباتكم <strong>يومياً طوال أيام الأسبوع</strong> من الساعة <strong class="text-white">10:00 صباحاً</strong> وحتى <strong class="text-white">6:00 مساءً</strong> لشراء الأسماك الطازجة، تجهيز خدمات التسوية والطهي، واستلام طلبات الدليفري.
                        </p>
                    </div>
                </details>

                <!-- FAQ 4: Cooking Methods -->
                <details class="group bg-slate-800/80 rounded-2xl border border-slate-700/80 overflow-hidden transition-all duration-300 open:bg-slate-800 open:border-orange-500/40 open:shadow-lg">
                    <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none text-right font-bold text-sm sm:text-base text-white group-hover:text-orange-400 transition-colors">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-fire-burner text-orange-400 text-base shrink-0"></i>
                            <span>ما هي خدمات وطرق تسوية وطهي الأسماك المتاحة؟</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-300 group-open:rotate-180 group-open:text-orange-400 shrink-0 mr-2"></i>
                    </summary>
                    <div class="px-5 pb-5 pt-1 text-xs sm:text-sm text-slate-300 leading-relaxed border-t border-slate-700/40">
                        <p class="mb-2">
                            نوفر خدمات تسوية وطهي كاملة حسب رغبة العميل:
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-300 pt-1">
                            <div class="bg-slate-900/60 p-2.5 rounded-xl border border-slate-700/50">
                                <strong class="text-orange-400 block mb-0.5">مشويات ومقليات:</strong>
                                <span>قلي، سنجاري إسكندراني، شوي فحم، شوي بالردة وحشو بالخلطة.</span>
                            </div>
                            <div class="bg-slate-900/60 p-2.5 rounded-xl border border-slate-700/50">
                                <strong class="text-orange-400 block mb-0.5">صواني وطواجن:</strong>
                                <span>صواني صلصة مسبكة، صواني بطاطس بالسمك، طواجن سبيط وكاليماري.</span>
                            </div>
                            <div class="bg-slate-900/60 p-2.5 rounded-xl border border-slate-700/50 sm:col-span-2">
                                <strong class="text-orange-400 block mb-0.5">تسوية الجمبري والكابوريا:</strong>
                                <span>تسوية جمبري بجميع أنواعه وكابوريا بخلطات مميزة (بترفلاي، وايت صوص موتزاريلا، ريد صوص).</span>
                            </div>
                        </div>
                    </div>
                </details>

                <!-- FAQ 5: Payment Methods -->
                <details class="group bg-slate-800/80 rounded-2xl border border-slate-700/80 overflow-hidden transition-all duration-300 open:bg-slate-800 open:border-orange-500/40 open:shadow-lg">
                    <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none text-right font-bold text-sm sm:text-base text-white group-hover:text-orange-400 transition-colors">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-wallet text-orange-400 text-base shrink-0"></i>
                            <span>ما هي طرق الدفع المتاحة لدى أسماك أبو عمار؟</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-300 group-open:rotate-180 group-open:text-orange-400 shrink-0 mr-2"></i>
                    </summary>
                    <div class="px-5 pb-5 pt-1 text-xs sm:text-sm text-slate-300 leading-relaxed border-t border-slate-700/40">
                        <p class="mb-2">
                            لتسهيل المعاملات على عملائنا الكرام نوفر خيارات دفع متعددة:
                        </p>
                        <div class="flex flex-wrap gap-2 pt-1">
                            <span class="px-3 py-1.5 rounded-xl bg-slate-900/80 border border-slate-700 text-slate-200 text-xs font-semibold">
                                💵 دفع نقدي (كاش) عند الاستلام
                            </span>
                            <span class="px-3 py-1.5 rounded-xl bg-red-950/60 border border-red-800/60 text-red-300 text-xs font-semibold">
                                📱 فودافون كاش: <bdi dir="ltr">01061777570</bdi>
                            </span>
                            <span class="px-3 py-1.5 rounded-xl bg-amber-950/60 border border-amber-800/60 text-amber-300 text-xs font-semibold">
                                📱 أورانج كاش: <bdi dir="ltr">01277600045</bdi>
                            </span>
                        </div>
                    </div>
                </details>

            </div>

            <!-- Quick WhatsApp Inquiry Callout -->
            <div class="mt-10 p-6 rounded-2xl bg-gradient-to-r from-slate-800 via-slate-850 to-slate-800 border border-slate-700 text-center sm:flex sm:items-center sm:justify-between gap-4">
                <div class="text-right mb-4 sm:mb-0">
                    <h3 class="text-base font-bold text-white mb-1">عندك سؤال تاني أو استفسار عن صنف معين؟</h3>
                    <p class="text-xs text-slate-400">فريق أسماك أبو عمار جاهز للرد على كل استفساراتك وطلباتك فوراً.</p>
                </div>
                <a href="https://wa.me/201061777570?text=<?php echo rawurlencode('مرحباً أسماك أبو عمار، عندي استفسار بخصوص الأسماك المتاحة اليوم'); ?>" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs sm:text-sm shadow-lg shadow-emerald-600/30 transition-all shrink-0">
                    <i class="fa-brands fa-whatsapp text-base"></i>
                    <span>تواصل معنا عبر واتساب</span>
                </a>
            </div>

        </div>
    </section>

<?php
get_footer();
