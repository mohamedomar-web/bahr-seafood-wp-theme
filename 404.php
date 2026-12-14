<?php
/**
 * The template for displaying 404 pages (Not Found)
 * Package: BahrTheme - Asmak Abu Ammar
 */

get_header();
$theme_uri = get_template_directory_uri();
?>

<main class="min-h-[75vh] flex items-center justify-center bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950 text-white py-16 px-4 relative overflow-hidden">
    
    <!-- Decorative Ambient Glows -->
    <div class="absolute top-1/4 right-1/4 w-96 h-96 bg-orange-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-2xl mx-auto text-center relative z-10 space-y-8">
        
        <!-- Animated / Creative 404 Icon & Fish Illustration -->
        <div class="relative inline-flex items-center justify-center">
            <!-- Large Watermark 404 -->
            <span class="text-8xl sm:text-9xl lg:text-[170px] font-black text-slate-800/80 tracking-tighter select-none font-mono">
                404
            </span>
            
            <!-- Floating Seafood Mascot Logo in Center -->
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-3xl bg-slate-900/90 border-2 border-orange-500/50 shadow-2xl shadow-orange-500/20 p-4 flex items-center justify-center backdrop-blur-md transform hover:rotate-6 transition-transform duration-300">
                    <picture>
                        <source srcset="<?php echo esc_url($theme_uri . '/images/abu-ammar-logo.webp'); ?>" type="image/webp">
                        <img src="<?php echo esc_url($theme_uri . '/images/abu-ammar-logo.webp'); ?>" 
                             alt="أسماك أبو عمار" 
                             width="128"
                             height="128"
                             class="w-full h-full object-contain filter drop-shadow">
                    </picture>
                </div>
            </div>
        </div>

        <!-- Badges & Headings -->
        <div class="space-y-3">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-orange-500/15 border border-orange-500/30 text-orange-400 text-xs sm:text-sm font-bold">
                <i class="fa-solid fa-compass text-amber-400 animate-spin" style="animation-duration: 8s;"></i>
                <span>عفواً.. هذه الصفحة تائهة في أعماق البحر!</span>
            </div>

            <h1 class="text-2xl sm:text-4xl font-black text-white tracking-tight">
                الصفحة التي تبحث عنها غير موجودة
            </h1>
            
            <p class="text-xs sm:text-base text-slate-300 max-w-lg mx-auto leading-relaxed">
                يبدو أن الرابط الذي اتبعته غير صحيح أو تم نقل الصفحة.. لكن لا تقلق، ألذ وأطزج صيد سمك ومأكولات بحرية في الإسكندرية بانتظارك في المنيو!
            </p>
        </div>

        <!-- Primary Action CTA Buttons -->
        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            
            <!-- Home & Menu Button -->
            <a href="<?php echo esc_url(home_url('/')); ?>" 
               class="px-6 py-3.5 rounded-xl bg-orange-600 hover:bg-orange-500 text-white font-bold text-sm sm:text-base shadow-lg shadow-orange-600/30 flex items-center gap-2 transition-all transform hover:-translate-y-0.5 active:scale-95">
                <i class="fa-solid fa-house"></i>
                <span>العودة للرئيسية والمنيو</span>
            </a>

            <!-- WhatsApp Order -->
            <a href="https://wa.me/201061777570?text=<?php echo rawurlencode('مرحباً أسماك أبو عمار، أود الاستفسار والطلب'); ?>" 
               target="_blank" 
               rel="noopener noreferrer"
               class="px-5 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm sm:text-base shadow-lg shadow-emerald-600/20 flex items-center gap-2 transition-all transform hover:-translate-y-0.5 active:scale-95">
                <i class="fa-brands fa-whatsapp text-lg"></i>
                <span>طلب واتساب مباشر</span>
            </a>

            <!-- Direct Call -->
            <a href="tel:01061777570" 
               class="px-5 py-3.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white font-bold text-sm sm:text-base border border-slate-700 flex items-center gap-2 transition-colors">
                <i class="fa-solid fa-phone text-orange-400"></i>
                <bdi dir="ltr" class="font-mono phone-num">0106 177 7570</bdi>
            </a>
        </div>

        <!-- Helpful Quick Links Box -->
        <div class="pt-6 border-t border-slate-800/80 max-w-lg mx-auto">
            <span class="text-xs font-semibold text-slate-400 block mb-3">أو تصفح أقسام الموقع السريعة:</span>
            <div class="flex flex-wrap items-center justify-center gap-2 text-xs font-bold text-slate-300">
                <a href="<?php echo esc_url(home_url('/#menu')); ?>" class="px-3 py-1.5 rounded-lg bg-slate-800/80 hover:bg-slate-700 hover:text-orange-400 transition-colors border border-slate-700/60">
                    🐟 قائمة الأسعار والمنيو
                </a>
                <a href="<?php echo esc_url(home_url('/#custom-cook')); ?>" class="px-3 py-1.5 rounded-lg bg-slate-800/80 hover:bg-slate-700 hover:text-orange-400 transition-colors border border-slate-700/60">
                    🔥 خدمات التسوية والطهي
                </a>
                <a href="<?php echo esc_url(home_url('/#offers')); ?>" class="px-3 py-1.5 rounded-lg bg-slate-800/80 hover:bg-slate-700 hover:text-orange-400 transition-colors border border-slate-700/60">
                    ⭐ عروض اليوم والصواني
                </a>
                <a href="<?php echo esc_url(home_url('/#location')); ?>" class="px-3 py-1.5 rounded-lg bg-slate-800/80 hover:bg-slate-700 hover:text-orange-400 transition-colors border border-slate-700/60">
                    📍 عنوان المحل بالورديان
                </a>
            </div>
        </div>

    </div>
</main>

<?php
get_footer();
