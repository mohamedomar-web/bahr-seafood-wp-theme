<?php
/**
 * SEO, Meta Tags & Local Business Schema for Asmak Abu Ammar
 * Package: BahrTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Optimized Document Title Tag for SEO
 */
function abu_ammar_seo_title($title)
{
    if (is_front_page() || is_home()) {
        return 'أسماك أبو عمار | أفضل اختيار — أسماك طازجة ومأكولات بحرية بالورديان الإسكندرية';
    }
    if (is_404()) {
        return 'الصفحة غير موجودة (404) | أسماك أبو عمار';
    }
    return $title;
}
add_filter('pre_get_document_title', 'abu_ammar_seo_title', 20);

/**
 * Primary Meta Tags, Geo Tags, Open Graph & Twitter Cards
 */
function abu_ammar_seo_meta_tags()
{
    if (!is_front_page() && !is_home()) {
        return;
    }

    $site_url = esc_url(home_url('/'));
    $theme_uri = esc_url(get_template_directory_uri());
    $meta_title = 'أسماك أبو عمار | أفضل اختيار — أسماك طازجة ومأكولات بحرية بالورديان الإسكندرية';
    $meta_desc = 'مطعم ومحل أسماك أبو عمار بالورديان الإسكندرية — أسماك طازجة يومياً من مراكب الصيد، تسوية على الفحم، قلي، سنجاري، صواني وطواجن، وخدمة توصيل فورية. اطلب عبر الواتساب أو الهاتف.';
    $meta_keywords = 'أسماك أبو عمار, سمك الورديان, مأكولات بحرية الإسكندرية, مطعم سمك بالورديان, دليفري سمك اسكندرية, سمك بلطي, بوري مشوي, جمبري اسكندراني, تسوية سمك, صواني سمك, سمك طازة اليوم';
    $og_image = $theme_uri . '/images/dish-shrimp-jumbo.webp';
    $logo_image = $theme_uri . '/images/abu-ammar-logo.png';
    ?>

    <!-- Primary SEO Meta Tags -->
    <meta name="description" content="<?php echo esc_attr($meta_desc); ?>">
    <meta name="keywords" content="<?php echo esc_attr($meta_keywords); ?>">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="<?php echo $site_url; ?>">

    <!-- Local SEO & Geo Positioning (Wardian, Alexandria) -->
    <meta name="geo.region" content="EG-ALX">
    <meta name="geo.placename" content="الورديان، الإسكندرية">
    <meta name="geo.position" content="31.1647759;29.8717646">
    <meta name="ICBM" content="31.1647759, 29.8717646">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="restaurant.restaurant">
    <meta property="og:locale" content="ar_EG">
    <meta property="og:site_name" content="أسماك أبو عمار">
    <meta property="og:title" content="<?php echo esc_attr($meta_title); ?>">
    <meta property="og:description" content="<?php echo esc_attr($meta_desc); ?>">
    <meta property="og:url" content="<?php echo $site_url; ?>">
    <meta property="og:image" content="<?php echo esc_url($og_image); ?>">
    <meta property="og:image:secure_url" content="<?php echo esc_url($og_image); ?>">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="896">
    <meta property="og:image:alt" content="أسماك أبو عمار - أفضل اختيار للمأكولات البحرية والأسماك الطازجة">
    <meta property="restaurant:contact_info:street_address" content="شارع عبد الكريم، متفرع من شارع القفال">
    <meta property="restaurant:contact_info:locality" content="الورديان">
    <meta property="restaurant:contact_info:region" content="الإسكندرية">
    <meta property="restaurant:contact_info:country_name" content="مصر">
    <meta property="restaurant:contact_info:phone_number" content="+201061777570">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc_attr($meta_title); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr($meta_desc); ?>">
    <meta name="twitter:image" content="<?php echo esc_url($og_image); ?>">
    <?php
}
add_action('wp_head', 'abu_ammar_seo_meta_tags', 1);

/**
 * Structured Data (Schema.org JSON-LD): SeafoodRestaurant & FAQPage
 */
function abu_ammar_seo_schema()
{
    if (!is_front_page() && !is_home()) {
        return;
    }

    $site_url = esc_url(home_url('/'));
    $theme_uri = esc_url(get_template_directory_uri());

    $schema = array(
        '@context' => 'https://schema.org',
        '@graph' => array(
            // 1. Seafood Restaurant Schema
            array(
                '@type' => array('Restaurant', 'SeafoodRestaurant'),
                '@id' => $site_url . '#restaurant',
                'name' => 'أسماك أبو عمار',
                'alternateName' => array(
                    'Abu Ammar Seafood',
                    'اسماك ابو عمار',
                    'أسماك أبو عمار الورديان',
                    'محل أسماك أبو عمار'
                ),
                'description' => 'أسماك طازجة يومياً صيد اليوم من مراكب الإسكندرية، وخدمات تسوية متقنة (مشوي على الفحم، مقلي، سنجاري، صواني وطواجن)، وتوصيل لجميع مناطق الإسكندرية.',
                'url' => $site_url,
                'logo' => $theme_uri . '/images/abu-ammar-logo.png',
                'image' => array(
                    $theme_uri . '/images/dish-shrimp-jumbo.webp',
                    $theme_uri . '/images/dish-bouri-singari.webp',
                    $theme_uri . '/images/dish-denis-grilled.webp',
                    $theme_uri . '/images/dish-bolti-combo.webp',
                    $theme_uri . '/images/dish-calamari-tagine.webp',
                    $theme_uri . '/images/abu-ammar-logo.png'
                ),
                'telephone' => array(
                    '+201061777570',
                    '+201277600045'
                ),
                'priceRange' => '$$',
                'servesCuisine' => array(
                    'Seafood',
                    'Egyptian',
                    'مأكولات بحرية',
                    'أسماك طازجة',
                    'مشويات سي فود'
                ),
                'menu' => $site_url . '#menu',
                'sameAs' => array(
                    'https://www.facebook.com/profile.php?id=100063910899006'
                ),
                'address' => array(
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'شارع عبد الكريم، متفرع من شارع القفال، بجوار فرن السعادة وخلف بيتزا مكاني',
                    'addressLocality' => 'الورديان',
                    'addressRegion' => 'الإسكندرية',
                    'postalCode' => '21553',
                    'addressCountry' => 'EG'
                ),
                'geo' => array(
                    '@type' => 'GeoCoordinates',
                    'latitude' => 31.1647759,
                    'longitude' => 29.8717646
                ),
                'hasMap' => 'https://maps.app.goo.gl/egyiJYxzKgPN2BZZ6',
                'openingHoursSpecification' => array(
                    array(
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
                        'opens' => '10:00',
                        'closes' => '18:00'
                    )
                ),
                'paymentAccepted' => 'Cash, Vodafone Cash, Orange Cash',
                'currenciesAccepted' => 'EGP',
                'potentialAction' => array(
                    '@type' => 'OrderAction',
                    'target' => array(
                        '@type' => 'EntryPoint',
                        'urlTemplate' => 'https://wa.me/201061777570?text=' . rawurlencode('مرحباً أسماك أبو عمار، أود الاستفسار والطلب الآن'),
                        'actionPlatform' => array(
                            'http://schema.org/DesktopWebPlatform',
                            'http://schema.org/MobileWebPlatform'
                        )
                    ),
                    'deliveryMethod' => 'http://purl.org/goodrelations/v1#DeliveryModeOwnFleet'
                )
            ),

            // 2. FAQ Schema for Rich Results
            array(
                '@type' => 'FAQPage',
                '@id' => $site_url . '#faq',
                'mainEntity' => array(
                    array(
                        '@type' => 'Question',
                        'name' => 'أين يقع محل أسماك أبو عمار في الإسكندرية؟',
                        'acceptedAnswer' => array(
                            '@type' => 'Answer',
                            'text' => 'يقع محل أسماك أبو عمار في الورديان، الإسكندرية: شارع عبد الكريم، متفرع من شارع القفال، بجوار فرن السعادة وخلف بيتزا مكاني. كما يمكنكم فتح الموقع المباشر عبر خرائط جوجل بكل سهولة.'
                        )
                    ),
                    array(
                        '@type' => 'Question',
                        'name' => 'ما هي أرقام طلب الدليفري والتوصيل لأسماك أبو عمار؟',
                        'acceptedAnswer' => array(
                            '@type' => 'Answer',
                            'text' => 'يمكنكم التواصل والطلب مباشرة عبر الهاتف أو الواتساب على الأرقام: فودافون كاش / اتصال 01061777570، وأورانج كاش / اتصال 01277600045. التوصيل متوفر لجميع المناطق (حساب التوصيل حسب المكان).'
                        )
                    ),
                    array(
                        '@type' => 'Question',
                        'name' => 'ما هي مواعيد العمل واستقبال طلبات الأسماك؟',
                        'acceptedAnswer' => array(
                            '@type' => 'Answer',
                            'text' => 'نستقبل طلباتكم يومياً طوال أيام الأسبوع من الساعة 10:00 صباحاً وحتى 6:00 مساءً للأسماك الطازجة، وتجهيز التسوية، وخدمات الدليفري.'
                        )
                    ),
                    array(
                        '@type' => 'Question',
                        'name' => 'ما هي خدمات وطرق تسوية وطهي الأسماك المتوفرة؟',
                        'acceptedAnswer' => array(
                            '@type' => 'Answer',
                            'text' => 'نوفر جميع طرق الطهي والتسوية الاحترافية: قلي، سنجاري إسكندراني، شوي على الفحم، شوي بالردة والحشو بالخلطة، صواني صلصة مسبكة، صينية بطاطس بالسمك، وتسوية الجمبري والكابوريا بجميع صوصاتها (بترفلاي، وايت صوص بالموتزاريلا، ريد صوص).'
                        )
                    ),
                    array(
                        '@type' => 'Question',
                        'name' => 'ما هي طرق الدفع المتاحة لدى أسماك أبو عمار؟',
                        'acceptedAnswer' => array(
                            '@type' => 'Answer',
                            'text' => 'نوفر الدفع النقدي (كاش) عند الاستلام أو في المحل، وكذلك التحويل الإلكتروني الفوري عبر فودافون كاش على رقم 01061777570، وأورانج كاش على رقم 01277600045.'
                        )
                    )
                )
            )
        )
    );

    echo "\n<!-- Asmak Abu Ammar Local Business & FAQ Schema (JSON-LD) -->\n";
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "</script>\n";
}
add_action('wp_head', 'abu_ammar_seo_schema', 2);
