<?php
/**
 * Asmak Abu Ammar - Menu Data, Defaults, Sorting & Image Catalog
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. Default Menu Items Seed Data
 */
function abu_ammar_get_default_menu_items()
{
    return array(
        array(
            'id'        => 'bolti',
            'title'     => 'بلطي كبير وسمين',
            'price'     => '90',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'بلطي بلدي طازج · حجم كبير وسمين',
            'badge'     => 'الأكثر طلباً',
            'category'  => 'fish',
            'image'     => 'dish-bolti-combo.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'bouri',
            'title'     => 'بوري كفر الشيخ',
            'price'     => '170',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'الـ 5 سمكات 2 كيلو · كله بطارخ بالضمان فقط',
            'badge'     => 'كله بطارخ بالضمان',
            'category'  => 'fish offers',
            'image'     => 'dish-bouri-singari.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'denis',
            'title'     => 'دنيس بلدي كبير',
            'price'     => '190 - 400',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'دنيس بلدي طازج · أحجام وسط وكبير ممتاز',
            'badge'     => 'بلدي فاخر',
            'category'  => 'fish',
            'image'     => 'dish-denis-grilled.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'morjan',
            'title'     => 'مرجان بتاع الصياد',
            'price'     => '140',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'صيد طازج يومياً · سعر خاص 140ج فقط واللي يلحق',
            'badge'     => 'واللي يلحق!',
            'category'  => 'fish offers',
            'image'     => 'dish-morjan-red.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'waqar',
            'title'     => 'وقار جرادي',
            'price'     => '480',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'وقار بحر فاخر · لحم أبيض ممتاز للصواني والشوي',
            'badge'     => 'سمك فاخر',
            'category'  => 'fish',
            'image'     => 'dish-qarous-loot.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'loot',
            'title'     => 'لوت فاخر',
            'price'     => '280',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'لوت بلدي طازج صيد اليوم · لحم دسم وطري ممتاز',
            'badge'     => 'لوت بحر',
            'category'  => 'fish',
            'image'     => 'dish-qarous-loot.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'qarous',
            'title'     => 'قاروص بلدي ممتاز',
            'price'     => '350',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'قاروص بلدي صيد اليوم · جودة وطعم ممتاز للشوي والزيت وليمون',
            'badge'     => 'بلدي ممتاز',
            'category'  => 'fish',
            'image'     => 'dish-qarous-loot.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'shakhoura_big',
            'title'     => 'شاخورة كبيرة',
            'price'     => '150',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'شاخورة بحر طازجة · حجم كبير ممتاز للشوي والسنجاري',
            'badge'     => 'حجم كبير',
            'category'  => 'fish',
            'image'     => 'dish-morjan-red.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'shakhoura_mid',
            'title'     => 'شاخورة وسط',
            'price'     => '140',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'شاخورة بحر طازجة · حجم وسط ممتاز للشوي بالردة',
            'badge'     => 'حجم وسط',
            'category'  => 'fish',
            'image'     => 'dish-bolti-combo.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'balamita',
            'title'     => 'بلاميطة كبيرة',
            'price'     => '120',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'عرض خاص لفترة محدودة أو لنفاذ الكمية · 120ج فقط',
            'badge'     => 'عرض خاص لنفاذ الكمية',
            'category'  => 'fish offers',
            'image'     => 'dish-denis-grilled.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'shrimp_super',
            'title'     => 'جمبري بحر سوبر جامبو',
            'price'     => '900',
            'old_price' => '1200',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'من 10 لـ 12 حبة في الكيلو · طازج بلدي سوبر فاخر',
            'badge'     => 'وفر 300 ج.م',
            'category'  => 'shrimp offers',
            'image'     => 'dish-shrimp-jumbo.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'shrimp_jumbo',
            'title'     => 'جمبري جامبو بحر',
            'price'     => '700',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'جمبري بحر طازج جامبو · 700ج فقط',
            'badge'     => 'جامبو بحر',
            'category'  => 'shrimp',
            'image'     => 'dish-shrimp-jumbo.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'shrimp_imported',
            'title'     => 'جمبري جامبو مستورد',
            'price'     => '600',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'جمبري جامبو حجم كبير لحم مسكر · 600ج فقط',
            'badge'     => 'جامبو مستورد',
            'category'  => 'shrimp',
            'image'     => 'dish-shrimp-jumbo.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'shrimp_ghalyoun',
            'title'     => 'جمبري مزارع غليون',
            'price'     => '480',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'جمبري مصري ممتاز طازة ومقرمش · 480ج فقط',
            'badge'     => 'مزارع غليون',
            'category'  => 'shrimp offers',
            'image'     => 'dish-shrimp-jumbo.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'calamari',
            'title'     => 'سبيط أبيض',
            'price'     => '550',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'سبيط أبيض طازج · طري ونظيف وممتاز للقلي والطواجن',
            'badge'     => 'سبيط بلدي',
            'category'  => 'shrimp',
            'image'     => 'dish-calamari-tagine.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'crab',
            'title'     => 'كابوريا بلدي',
            'price'     => '40 - 45',
            'unit'      => 'ج.م',
            'desc'      => 'كابوريا نتي مبتركة ولحم مسكر للشوي والشوربة',
            'badge'     => 'كابوريا طازة',
            'category'  => 'shrimp',
            'image'     => 'dish-crab-steamed.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'fillet',
            'title'     => 'فيليه أبيض مجمد',
            'price'     => '180',
            'unit'      => 'ج.م / كيس',
            'desc'      => 'المجمدات: وصل سمك فيليه أبيض مجمد عالي الجودة خالي من الشوك',
            'badge'     => 'الكيس المجمد',
            'category'  => 'frozen',
            'image'     => 'fillet.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'renga',
            'title'     => 'رنجة هولندي بطارخ',
            'price'     => '190',
            'unit'      => 'ج.م / كيلو',
            'desc'      => 'رنجة هولندي فاخرة ملح خفيف · بطارخ ممتلئة خرز مضمونة',
            'badge'     => 'بطارخ خرز',
            'category'  => 'frozen offers',
            'image'     => 'dish-herring-roe.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'rice',
            'title'     => 'أرز صيادية إسكندراني',
            'price'     => '5 / 20 / 25',
            'unit'      => 'ج.م',
            'desc'      => 'أرز مفلفل بالبصل المكرمل وتوابل الصيادية · أحجام 5ج، 20ج، 25ج',
            'badge'     => 'أرز صيادية',
            'category'  => 'sides',
            'image'     => 'dish-rice-sayadiya.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'mosaqaa',
            'title'     => 'مسقعة باذنجان بلدي',
            'price'     => '15',
            'unit'      => 'ج.م / علبة',
            'desc'      => 'مسقعة باذنجان بالصلصة المسبكة والفلفل والتوابل الإسكندرانية الشهية',
            'badge'     => 'مقبلات بلدي',
            'category'  => 'sides',
            'image'     => 'dish-mosaqaa-salads.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'tahina',
            'title'     => 'طحينة سمسم بيضاء',
            'price'     => '10',
            'unit'      => 'ج.م / علبة',
            'desc'      => 'طحينة سمسم صافي فاخرة بالليمون وزيت الزيتون والكمون',
            'badge'     => 'طازجة يومياً',
            'category'  => 'sides',
            'image'     => 'dish-mosaqaa-salads.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'salata',
            'title'     => 'سلطة خضراء بلدي',
            'price'     => '10',
            'unit'      => 'ج.م / علبة',
            'desc'      => 'سلطة خضار بلدي طازجة بالدقة والليمون والكمون الإسكندراني',
            'badge'     => 'طازجة يومياً',
            'category'  => 'sides',
            'image'     => 'dish-mosaqaa-salads.webp',
            'available' => 1,
        ),
        array(
            'id'        => 'baba_ghanoush',
            'title'     => 'بابا غنوج مشوي على الفحم',
            'price'     => '10',
            'unit'      => 'ج.م / علبة',
            'desc'      => 'باذنجان مشوي على الفحم متبل بالطحينة والتوابل وزيت الزيتون',
            'badge'     => 'مشوي فحم',
            'category'  => 'sides',
            'image'     => 'dish-mosaqaa-salads.webp',
            'available' => 1,
        ),
    );
}

/**
 * 2. Default Cooking Services Data
 */
function abu_ammar_get_default_cooking_services()
{
    return array(
        array('title' => 'قلي / سنجاري / شوي فحم', 'price' => '45 ج.م'),
        array('title' => 'شوي حشو بالردة والخلطة', 'price' => '30 ج.م'),
        array('title' => 'صواني صلصة مسبكة', 'price' => '50 ج.م'),
        array('title' => 'صينية بطاطس بالسمك', 'price' => '60 ج.م'),
        array('title' => 'تسوية جمبري بجميع أنواعه', 'price' => '50 ج.م'),
        array('title' => 'تسوية كابوريا', 'price' => '40 / 45 ج.م'),
    );
}

/**
 * 2.1 Default Poster Contact & Footer Settings
 */
function abu_ammar_get_default_poster_settings()
{
    return array(
        'order_banner' => 'الطلب عبر التليفون أو الواتساب فقط • يوجد خدمة توصيل (حسب المكان)',
        'phone1_label' => 'فودافون كاش / اتصال:',
        'phone1'       => '0106 177 7570',
        'phone2_label' => 'أورانج كاش / اتصال:',
        'phone2'       => '0127 760 0045',
        'address'      => '📍 الورديان، الإسكندرية — شارع عبد الكريم، متفرع من شارع القفال، بجوار فرن السعادة وخلف بيتزا مكاني.',
        'footer_note'  => 'ملاحظة: الأسعار غير شاملة التسوية أو السلطات • وعلى الله التساهيل',
        'cooking_note' => '✨ بترفلاي · وايت صوص بموتزاريلا · ريد صوص (من ربع كيلو لكيلو)',
    );
}

/**
 * 2.2 Retrieve Poster Settings from DB merged with defaults
 */
function abu_ammar_get_poster_settings()
{
    $saved    = get_option('abu_ammar_poster_settings', array());
    $defaults = abu_ammar_get_default_poster_settings();
    if (!is_array($saved)) {
        return $defaults;
    }
    return array_merge($defaults, $saved);
}

/**
 * 2.3 Allowed Menu Categories
 */
function abu_ammar_get_allowed_categories()
{
    return array('fish', 'fish offers', 'shrimp', 'shrimp offers', 'frozen', 'frozen offers', 'sides');
}

/**
 * 2.4 Resolve Gemini API Key (wp-config.php constant takes precedence over DB option)
 */
function abu_ammar_get_gemini_api_key()
{
    if (defined('ABU_AMMAR_GEMINI_API_KEY') && ABU_AMMAR_GEMINI_API_KEY !== '') {
        return (string) ABU_AMMAR_GEMINI_API_KEY;
    }
    return (string) get_option('abu_ammar_gemini_api_key', '');
}

/**
 * 2.5 Sort Menu Items Automatically (Category order: fish -> shrimp -> frozen -> sides, offers first)
 */
function abu_ammar_sort_menu_items($items)
{
    if (!is_array($items) || count($items) < 2) {
        return is_array($items) ? array_values($items) : array();
    }

    $category_order = array(
        'fish'   => 1,
        'shrimp' => 2,
        'frozen' => 3,
        'sides'  => 4,
    );

    $indexed = array();
    foreach (array_values($items) as $idx => $item) {
        $cat      = isset($item['category']) ? (string) $item['category'] : '';
        $cat_rank = 5;

        foreach ($category_order as $key => $rank) {
            if (strpos($cat, $key) !== false) {
                $cat_rank = $rank;
                break;
            }
        }

        $is_offer = (strpos($cat, 'offers') !== false || !empty($item['old_price'])) ? 0 : 1;

        $indexed[] = array(
            'cat_rank' => $cat_rank,
            'is_offer' => $is_offer,
            'idx'      => $idx,
            'item'     => $item,
        );
    }

    usort($indexed, function ($a, $b) {
        if ($a['cat_rank'] !== $b['cat_rank']) {
            return $a['cat_rank'] - $b['cat_rank'];
        }
        if ($a['is_offer'] !== $b['is_offer']) {
            return $a['is_offer'] - $b['is_offer'];
        }
        return $a['idx'] - $b['idx'];
    });

    return array_map(function ($entry) {
        return $entry['item'];
    }, $indexed);
}

/**
 * 3. Retrieve Live Menu Items from DB (or defaults), automatically sorted
 */
function abu_ammar_get_menu_items()
{
    $items = get_option('abu_ammar_menu_items');
    if (!is_array($items) || empty($items)) {
        $items = abu_ammar_get_default_menu_items();
    }
    return abu_ammar_sort_menu_items($items);
}

/**
 * 4. Retrieve Live Cooking Services from DB (or defaults)
 */
function abu_ammar_get_cooking_services()
{
    $services = get_option('abu_ammar_cooking_services');
    if (!is_array($services) || empty($services)) {
        $services = abu_ammar_get_default_cooking_services();
    }
    return $services;
}

/**
 * 4.5 Helper function to get image URL (supports both WP Media Library full URLs and theme relative image names with fallback)
 */
function abu_ammar_get_image_url($image)
{
    if (empty($image)) {
        return get_template_directory_uri() . '/images/shrimp.webp';
    }
    if (strpos($image, 'http://') === 0 || strpos($image, 'https://') === 0 || strpos($image, '//') === 0) {
        return $image;
    }
    $clean     = ltrim($image, '/');
    $file_path = get_template_directory() . '/images/' . $clean;
    if (!file_exists($file_path)) {
        return get_template_directory_uri() . '/images/shrimp.webp';
    }
    return get_template_directory_uri() . '/images/' . $clean;
}

/**
 * 4.6 Smart Seafood Image Catalog with Categorization & Arabic Keywords
 */
function abu_ammar_get_smart_image_catalog()
{
    return array(
        // 0. صور تم توليدها بالذكاء الاصطناعي بجودة فائقة (AI Ultra HD)
        array('file' => 'dish-bolti-combo.webp', 'title' => 'بلطي مقلي ومشوي بالردة إسكندراني (AI فاخر)', 'cat' => 'fish', 'cat_label' => 'أسماك ومأكولات', 'keywords' => array('بلطي', 'بلطى', 'مقلي', 'مشوي', 'ردة', 'طحينة')),
        array('file' => 'dish-bouri-singari.webp', 'title' => 'بوري سنجاري بالفرن والبطارخ (AI فاخر)', 'cat' => 'fish', 'cat_label' => 'أسماك ومأكولات', 'keywords' => array('بوري', 'بورى', 'سنجاري', 'بطارخ', 'فرن')),
        array('file' => 'dish-denis-grilled.webp', 'title' => 'دنيس بلدي مشوي زيت وليمون على الفحم (AI فاخر)', 'cat' => 'fish', 'cat_label' => 'أسماك ومأكولات', 'keywords' => array('دنيس', 'دنيز', 'مشوي', 'فحم', 'زيت وليمون')),
        array('file' => 'dish-morjan-red.webp', 'title' => 'مرجان بلدي أحمر مقلي ومشوي (AI فاخر)', 'cat' => 'fish', 'cat_label' => 'أسماك ومأكولات', 'keywords' => array('مرجان', 'مرجانه', 'احمر', 'أحمر', 'صياد')),
        array('file' => 'dish-qarous-loot.webp', 'title' => 'قاروص ولوت بلدي مشوي بالأعشاب (AI فاخر)', 'cat' => 'fish', 'cat_label' => 'أسماك ومأكولات', 'keywords' => array('قاروص', 'قاروس', 'لوت', 'وقار', 'هامور')),
        array('file' => 'dish-shrimp-jumbo.webp', 'title' => 'جمبري بحر سوبر جامبو (AI فاخر)', 'cat' => 'shrimp', 'cat_label' => 'جمبري وسيفود', 'keywords' => array('جمبري', 'جامبو', 'سوبر', 'بحر', 'شرمب')),
        array('file' => 'dish-calamari-tagine.webp', 'title' => 'سبيط مقلي وطاجن سبيط أحمر (AI فاخر)', 'cat' => 'shrimp', 'cat_label' => 'جمبري وسيفود', 'keywords' => array('سبيط', 'كاليماري', 'كالماري', 'طاجن سبيط', 'مقلي')),
        array('file' => 'dish-crab-steamed.webp', 'title' => 'كابوريا بلدي إسكندراني بالشوربة (AI فاخر)', 'cat' => 'shrimp', 'cat_label' => 'جمبري وسيفود', 'keywords' => array('كابوريا', 'قبقب', 'سرطان', 'شوربة')),
        array('file' => 'dish-herring-roe.webp', 'title' => 'رنجة هولندي سوبر بطارخ (AI فاخر)', 'cat' => 'frozen', 'cat_label' => 'مجمدات ورنجة', 'keywords' => array('رنجة', 'رنجه', 'بطارخ', 'هولندي', 'مدخن')),
        array('file' => 'dish-rice-sayadiya.webp', 'title' => 'أرز صيادية إسكندراني بالجمبري (AI فاخر)', 'cat' => 'sides', 'cat_label' => 'أرز ومقبلات', 'keywords' => array('أرز', 'رز', 'صيادية', 'صياديه', 'جمبري')),
        array('file' => 'dish-mosaqaa-salads.webp', 'title' => 'مسقعة باذنجان بلدي وسلطات وطحينة (AI فاخر)', 'cat' => 'sides', 'cat_label' => 'أرز ومقبلات', 'keywords' => array('مسقعة', 'مسقعه', 'باذنجان', 'سلطة', 'طحينة', 'بابا غنوج')),

        // 1. أسماك طازجة (Fresh Fish)
        array('file' => 'tilapia.webp', 'title' => 'بلطي أسواني', 'cat' => 'fish', 'cat_label' => 'أسماك طازجة', 'keywords' => array('بلطي', 'بلطى', 'مشط', 'اسواني', 'شبار')),
        array('file' => 'mullet.webp', 'title' => 'بوري ممتاز', 'cat' => 'fish', 'cat_label' => 'أسماك طازجة', 'keywords' => array('بوري', 'بورى', 'طوبار', 'سنجاري')),
        array('file' => 'seabream.webp', 'title' => 'دنيس قنال فاخر', 'cat' => 'fish', 'cat_label' => 'أسماك طازجة', 'keywords' => array('دنيس', 'دنيز', 'قنال')),
        array('file' => 'red-mullet.webp', 'title' => 'مرجان بلدي أحمر', 'cat' => 'fish', 'cat_label' => 'أسماك طازجة', 'keywords' => array('مرجان', 'مرجانه', 'مرجانة', 'احمر')),
        array('file' => 'seabass.webp', 'title' => 'قاروص بحر', 'cat' => 'fish', 'cat_label' => 'أسماك طازجة', 'keywords' => array('قاروص', 'قاروس', 'لوت')),
        array('file' => 'grouper.webp', 'title' => 'وقار بلدي', 'cat' => 'fish', 'cat_label' => 'أسماك طازجة', 'keywords' => array('وقار', 'هامور')),
        array('file' => 'sole.webp', 'title' => 'سمك موسى بلدي', 'cat' => 'fish', 'cat_label' => 'أسماك طازجة', 'keywords' => array('موسى', 'موسي')),
        array('file' => 'salmon.webp', 'title' => 'سلمون نرويجي', 'cat' => 'fish', 'cat_label' => 'أسماك طازجة', 'keywords' => array('سلمون', 'سالمون')),
        array('file' => 'fillet.webp', 'title' => 'فيليه قشر بياض', 'cat' => 'fish', 'cat_label' => 'أسماك طازجة', 'keywords' => array('فيليه', 'فيلية', 'فليه', 'بياض')),
        array('file' => 'sardine.webp', 'title' => 'سردين / بلاميطة بلدي', 'cat' => 'fish', 'cat_label' => 'أسماك طازجة', 'keywords' => array('سردين', 'بلاميطة', 'بلاميطه')),
        array('file' => 'gallery-grilled.webp', 'title' => 'سمك مشوي بالردة / سنجاري', 'cat' => 'fish', 'cat_label' => 'أسماك طازجة', 'keywords' => array('مشوي', 'سنجاري', 'ردة', 'رده', 'فحم')),
        array('file' => 'gallery-fried.webp', 'title' => 'تشكيلة أسماك مقلية كرسبي', 'cat' => 'fish', 'cat_label' => 'أسماك طازجة', 'keywords' => array('مقلي', 'كرسبي', 'تحمير')),

        // 2. جمبري وسيفود (Shrimp & Seafood)
        array('file' => 'shrimp.webp', 'title' => 'جمبري بلدي طازج', 'cat' => 'shrimp', 'cat_label' => 'جمبري وسيفود', 'keywords' => array('جمبري', 'جمبرى', 'شرمب', 'روبيان', 'بلدي')),
        array('file' => 'shrimp-jumbo.webp', 'title' => 'جمبري جامبو فاخر', 'cat' => 'shrimp', 'cat_label' => 'جمبري وسيفود', 'keywords' => array('جامبو', 'جمبري كبير', 'سوبر')),
        array('file' => 'gallery-shrimp.webp', 'title' => 'جمبري بحر سويسي', 'cat' => 'shrimp', 'cat_label' => 'جمبري وسيفود', 'keywords' => array('جمبري بحر', 'سويسي', 'قزاز')),
        array('file' => 'gallery-butterfly.webp', 'title' => 'جمبري بترفلاي مشوي', 'cat' => 'shrimp', 'cat_label' => 'جمبري وسيفود', 'keywords' => array('بترفلاي', 'باترفلاي', 'butterfly')),
        array('file' => 'crab.webp', 'title' => 'كابوريا بلدي نتي', 'cat' => 'shrimp', 'cat_label' => 'جمبري وسيفود', 'keywords' => array('كابوريا', 'قبقب', 'سرطان', 'نتي')),
        array('file' => 'cuttlefish.webp', 'title' => 'سبيط بلدي طازج', 'cat' => 'shrimp', 'cat_label' => 'جمبري وسيفود', 'keywords' => array('سبيط', 'حبار')),
        array('file' => 'calamari.webp', 'title' => 'حلقات كاليماري مقلي', 'cat' => 'shrimp', 'cat_label' => 'جمبري وسيفود', 'keywords' => array('كاليماري', 'كالماري', 'حلقات')),
        array('file' => 'gallery-mussels.webp', 'title' => 'بلح بحر وجندوفلي', 'cat' => 'shrimp', 'cat_label' => 'جمبري وسيفود', 'keywords' => array('بلح بحر', 'جندوفلي', 'محار', 'بكلويز')),

        // 3. طواجن وشوربة ومكرونات (Tagines & Soups)
        array('file' => 'gallery-soup.webp', 'title' => 'شوربة سيفود بالكريمة', 'cat' => 'sides', 'cat_label' => 'طواجن وشوربة', 'keywords' => array('شوربة', 'شوربه', 'سيفود', 'سي فود', 'كريمة')),
        array('file' => 'soup-seafood.webp', 'title' => 'شوربة سيفود مخلية', 'cat' => 'sides', 'cat_label' => 'طواجن وشوربة', 'keywords' => array('مخلية', 'مخليه', 'شوربة مخلية')),
        array('file' => 'gallery-tagine.webp', 'title' => 'طاجن ومسقعة باذنجان', 'cat' => 'sides', 'cat_label' => 'طواجن وشوربة', 'keywords' => array('طاجن', 'طواجن', 'مسقعة', 'مسقعه', 'باذنجان')),
        array('file' => 'tajin-shrimp.webp', 'title' => 'طاجن جمبري إسكندراني', 'cat' => 'sides', 'cat_label' => 'طواجن وشوربة', 'keywords' => array('طاجن جمبري', 'صلصة')),
        array('file' => 'gallery-pasta.webp', 'title' => 'مكرونة وايت صوص سيفود', 'cat' => 'sides', 'cat_label' => 'طواجن وشوربة', 'keywords' => array('مكرونة', 'مكرونه', 'باستا', 'وايت صوص')),
        array('file' => 'gallery-skewers.webp', 'title' => 'شيش جمبري مشوي', 'cat' => 'sides', 'cat_label' => 'طواجن وشوربة', 'keywords' => array('شيش', 'أسياخ', 'اسياخ')),

        // 4. أرز وسلطات ومقبلات (Sides)
        array('file' => 'gallery-rice.webp', 'title' => 'أرز صيادية بالبصل', 'cat' => 'sides', 'cat_label' => 'أرز ومقبلات', 'keywords' => array('أرز', 'رز', 'صيادية', 'صياديه', 'بصل')),
        array('file' => 'gallery-salad.webp', 'title' => 'سلطات وطحينة وبابا غنوج', 'cat' => 'sides', 'cat_label' => 'أرز ومقبلات', 'keywords' => array('سلطة', 'سلطه', 'طحينة', 'طحينه', 'بابا غنوج', 'مقبلات')),

        // 5. صواني وعروض (Trays & Offers)
        array('file' => 'gallery-feast.webp', 'title' => 'صينية عروض ملوكية', 'cat' => 'fish offers', 'cat_label' => 'صواني وعروض', 'keywords' => array('صينية', 'صينيه', 'وليمة', 'وليمه', 'عرض', 'عروض', 'ملوكية')),
        array('file' => 'gallery-family.webp', 'title' => 'صينية عائلية مشكلة', 'cat' => 'fish offers', 'cat_label' => 'صواني وعروض', 'keywords' => array('عائلي', 'عائلية', 'مشكل', 'مشكلة', 'كومبو')),

        // 6. مجمدات ومدخنات (Frozen)
        array('file' => 'mackerel.webp', 'title' => 'ماكريل / شاخورة', 'cat' => 'frozen', 'cat_label' => 'مجمدات ورنجة', 'keywords' => array('ماكريل', 'شاخورة', 'شاخوره', 'رنجة', 'رنجه', 'مدخن')),
    );
}

/**
 * Normalize Arabic-Indic & Persian digits to Western ASCII digits
 */
function abu_ammar_normalize_digits($str)
{
    $arabic_digits = array('٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩', '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
    $latin_digits  = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
    return str_replace($arabic_digits, $latin_digits, (string) $str);
}

/**
 * Purge popular WordPress page/object caches after menu updates
 */
function abu_ammar_purge_all_caches()
{
    if (function_exists('wp_cache_clear_cache')) {
        wp_cache_clear_cache();
    }
    if (has_action('litespeed_purge_all')) {
        do_action('litespeed_purge_all');
    }
    if (function_exists('w3tc_flush_all')) {
        w3tc_flush_all();
    }
    if (function_exists('rocket_clean_domain')) {
        rocket_clean_domain();
    }
    if (function_exists('wp_cache_flush')) {
        wp_cache_flush();
    }
}
