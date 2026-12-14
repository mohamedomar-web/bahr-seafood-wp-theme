<!DOCTYPE html>
<html dir="rtl" <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <link rel="icon" href="<?php echo esc_url(get_template_directory_uri() . '/images/favicon.ico'); ?>" sizes="16x16 32x32 48x48">
    <link rel="icon" type="image/svg+xml" href="<?php echo esc_url(get_template_directory_uri() . '/images/favicon.svg'); ?>">

    <!-- Preload Critical LCP Hero Image First with fetchpriority="high" -->
    <link rel="preload" as="image" href="<?php echo esc_url(get_template_directory_uri() . '/images/hero-bg-mobile.webp'); ?>" type="image/webp" media="(max-width: 768px)" fetchpriority="high">
    <link rel="preload" as="image" href="<?php echo esc_url(get_template_directory_uri() . '/images/hero-bg.webp'); ?>" type="image/webp" media="(min-width: 769px)" fetchpriority="high">

    <!-- Preload Primary Arabic Variable Font before wp_head() to prevent font-swap CLS -->
    <link rel="preload" href="<?php echo esc_url(get_template_directory_uri() . '/fonts/cairo-arabic.woff2'); ?>" as="font" type="font/woff2" crossorigin>

    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-slate-50 font-cairo text-slate-800 antialiased selection:bg-orange-500 selection:text-white'); ?>>
<?php wp_body_open(); ?>

<!-- Main Header / Navbar -->
<header class="sticky top-0 z-50 bg-slate-900/95 backdrop-blur-md border-b border-slate-800 text-white transition-all">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-[72px]">

            <!-- Logo Section (Right in RTL) -->
            <div class="flex items-center gap-3">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2.5 sm:gap-3 group">
                    <?php 
                    if (has_custom_logo()) : 
                        $custom_logo_id = get_theme_mod('custom_logo');
                        $logo_img = wp_get_attachment_image_src($custom_logo_id, 'full');
                    ?>
                        <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl overflow-hidden flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform shadow-md">
                            <img src="<?php echo esc_url($logo_img[0]); ?>" alt="<?php bloginfo('name'); ?>" class="w-full h-full object-contain">
                        </div>
                    <?php else : ?>
                        <!-- Official Abu Ammar Logo Fallback -->
                        <div class="w-10 sm:w-14 h-8 sm:h-11 rounded-xl overflow-hidden flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform shadow-md bg-slate-800/80 p-1 border border-slate-700/60">
                            <picture>
                                <source srcset="<?php echo esc_url(get_template_directory_uri() . '/images/abu-ammar-logo.webp'); ?>" type="image/webp" width="67" height="30">
                                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/abu-ammar-logo.webp'); ?>" alt="أسماك أبو عمار" width="67" height="30" class="w-full h-full object-contain">
                            </picture>
                        </div>
                    <?php endif; ?>
                    <div class="flex flex-col">
                        <span class="text-sm sm:text-xl font-black tracking-tight text-white group-hover:text-orange-400 transition-colors leading-none whitespace-nowrap">أسماك أبو عمار</span>
                        <span class="text-[10px] text-amber-400/90 font-medium mt-0.5 hidden sm:block">أفضل اختيار · أسماك طازجة</span>
                    </div>
                </a>
            </div>

            <!-- Navigation Links (Center - Clean Essential Links) -->
            <nav class="hidden md:flex items-center gap-5 lg:gap-7 text-sm font-semibold text-slate-300">
                <a href="#hero" class="text-white font-bold hover:text-orange-400 transition-colors py-1">الرئيسية</a>
                <a href="#menu" class="hover:text-orange-400 transition-colors py-1">المنيو والأسعار</a>
                <a href="#offers" class="hover:text-orange-400 transition-colors py-1">العروض</a>
                <a href="#location" class="hover:text-orange-400 transition-colors py-1">موقعنا</a>
                <a href="#faq" class="hover:text-orange-400 transition-colors py-1">الأسئلة الشائعة</a>
            </nav>

            <!-- Actions (Left in RTL): Clean Contact & Order -->
            <div class="flex items-center gap-2 sm:gap-3">
                
                <!-- Desktop Direct Phone Call -->
                <a href="tel:01061777570" class="hidden lg:flex items-center gap-1.5 text-xs text-slate-300 hover:text-white transition-colors py-1.5 px-3 rounded-lg hover:bg-slate-800">
                    <i class="fa-solid fa-phone text-orange-400 text-xs"></i>
                    <bdi dir="ltr" class="font-mono text-orange-400 font-bold phone-num">0106 177 7570</bdi>
                </a>

                <!-- Order via WhatsApp CTA Button -->
                <a href="https://wa.me/201061777570?text=<?php echo rawurlencode('مرحباً أسماك أبو عمار، أود الاستفسار والطلب الآن'); ?>" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs px-3 py-2 sm:px-4 sm:py-2 rounded-xl shadow-md transition-all active:scale-95 group whitespace-nowrap shrink-0">
                    <i class="fa-brands fa-whatsapp text-sm group-hover:scale-110 transition-transform"></i>
                    <span class="sm:hidden">واتساب</span>
                    <span class="hidden sm:inline">طلب واتساب</span>
                </a>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-toggle" type="button" class="md:hidden w-11 h-11 flex items-center justify-center rounded-xl text-slate-300 hover:text-white hover:bg-slate-800 focus:outline-none transition-colors" aria-label="القائمة" aria-expanded="false" aria-controls="mobile-menu">
                    <i id="mobile-menu-icon" class="fa-solid fa-bars text-lg"></i>
                </button>
            </div>

        </div>

        <!-- Mobile Navigation Menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-4 pt-2 border-t border-slate-800 text-sm font-semibold space-y-1">
            <a href="#hero" class="flex items-center py-3 px-3.5 min-h-[44px] rounded-xl bg-slate-800 text-white">الرئيسية</a>
            <a href="#menu" class="flex items-center py-3 px-3.5 min-h-[44px] rounded-xl text-slate-200 hover:bg-slate-800 hover:text-white">المنيو والأسعار</a>
            <a href="#custom-cook" class="flex items-center py-3 px-3.5 min-h-[44px] rounded-xl text-slate-200 hover:bg-slate-800 hover:text-white">خدمات التسوية والطهي</a>
            <a href="#offers" class="flex items-center py-3 px-3.5 min-h-[44px] rounded-xl text-slate-200 hover:bg-slate-800 hover:text-white">العروض والصواني</a>
            <a href="#location" class="flex items-center py-3 px-3.5 min-h-[44px] rounded-xl text-slate-200 hover:bg-slate-800 hover:text-white">موقعنا على الخريطة</a>
            <a href="#faq" class="flex items-center py-3 px-3.5 min-h-[44px] rounded-xl text-slate-200 hover:bg-slate-800 hover:text-white">الأسئلة الشائعة</a>
            <a href="#footer" class="flex items-center py-3 px-3.5 min-h-[44px] rounded-xl text-slate-200 hover:bg-slate-800 hover:text-white">تواصل معنا</a>

            <?php if (current_user_can('manage_options')) : ?>
                <a href="<?php echo esc_url(admin_url('admin.php?page=abu-ammar-menu')); ?>" 
                   class="flex items-center gap-2 py-3 px-3.5 min-h-[44px] rounded-xl bg-amber-500/20 text-amber-300 font-bold border border-amber-500/30">
                    <i class="fa-solid fa-gear"></i>
                    <span>لوحة إدارة المنيو والأسعار</span>
                </a>
            <?php endif; ?>

            <!-- Mobile Dual CTA Row (Direct Call + WhatsApp) -->
            <div class="pt-2.5 mt-1 border-t border-slate-800 grid grid-cols-2 gap-2">
                <a href="tel:01061777570" 
                   class="flex items-center justify-center gap-1.5 bg-slate-800 hover:bg-slate-700 text-orange-400 font-bold min-h-[44px] px-3 rounded-xl text-xs border border-slate-700 transition-colors">
                    <i class="fa-solid fa-phone"></i>
                    <span>اتصال مباشر</span>
                </a>
                <a href="https://wa.me/201061777570?text=<?php echo rawurlencode('مرحباً أسماك أبو عمار، أود الاستفسار والطلب الآن'); ?>" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold min-h-[44px] px-3 rounded-xl text-xs transition-colors">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>طلب واتساب</span>
                </a>
            </div>
        </div>
    </div>
</header>
