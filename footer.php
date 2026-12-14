<?php
/**
 * Theme Footer
 */
?>

<!-- Footer -->
<footer id="footer" class="bg-slate-950 text-slate-300 border-t border-slate-900 pt-14 sm:pt-16 pb-28 md:pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Main Footer 4 Columns Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-slate-800/80">
            
            <!-- Col 1: Brand & About (RTL Right, 4 cols) -->
            <div class="lg:col-span-4 space-y-4">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-3 group">
                    <?php 
                    if (has_custom_logo()) : 
                        $custom_logo_id = get_theme_mod('custom_logo');
                        $footer_logo_img = wp_get_attachment_image_src($custom_logo_id, 'full');
                    ?>
                        <div class="w-11 h-11 rounded-2xl overflow-hidden flex items-center justify-center shrink-0 shadow">
                            <img src="<?php echo esc_url($footer_logo_img[0]); ?>" alt="<?php bloginfo('name'); ?>" class="w-full h-full object-contain">
                        </div>
                    <?php else : ?>
                        <div class="w-14 h-10 rounded-2xl overflow-hidden flex items-center justify-center shrink-0 shadow bg-slate-800/80 p-1 border border-slate-700/60">
                            <picture>
                                <source srcset="<?php echo esc_url(get_template_directory_uri() . '/images/abu-ammar-logo.webp'); ?>" type="image/webp" width="67" height="30">
                                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/abu-ammar-logo.webp'); ?>" alt="<?php bloginfo('name'); ?>" width="67" height="30" loading="lazy" class="w-full h-full object-contain">
                            </picture>
                        </div>
                    <?php endif; ?>
                    <div>
                        <span class="text-xl font-black text-white block group-hover:text-orange-400 transition-colors">أسماك أبو عمار</span>
                        <span class="text-[11px] text-amber-400/90 font-medium">أفضل اختيار · أسماك طازجة</span>
                    </div>
                </a>
                
                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed max-w-sm">
                    بسم الله توكلت على الله.. أسماك طازجة ومأكولات بحرية متسوية على مزاجك بأعلى جودة وأفضل سعر.
                </p>

                <!-- Social Icons (Facebook & WhatsApp) -->
                <div class="flex items-center gap-3 pt-2">
                    <a href="https://www.facebook.com/profile.php?id=100063910899006" target="_blank" rel="noopener noreferrer" class="h-9 px-3.5 rounded-full bg-blue-600/20 border border-blue-500/40 text-blue-400 hover:text-white hover:bg-blue-600 hover:border-blue-600 flex items-center justify-center gap-2 transition-all text-xs font-bold" aria-label="صفحتنا على فيسبوك">
                        <i class="fa-brands fa-facebook-f text-sm"></i>
                        <span>صفحتنا على فيسبوك</span>
                    </a>
                    <a href="https://wa.me/201061777570" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-emerald-600/20 border border-emerald-500/40 text-emerald-400 hover:text-white hover:bg-emerald-600 hover:border-emerald-600 flex items-center justify-center transition-all" aria-label="واتساب">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Col 2: عنوان المحل (Our Address, 3 cols) -->
            <div class="lg:col-span-3 space-y-3">
                <h4 class="text-white font-bold text-sm tracking-wide">عنوان المحل</h4>
                <div class="space-y-2 text-xs text-slate-400">
                    <div class="flex items-start gap-2.5">
                        <i class="fa-solid fa-location-dot text-orange-500 mt-1 text-sm shrink-0"></i>
                        <div>
                            <strong class="text-white text-sm block mb-1">الورديان — الإسكندرية</strong>
                            <p class="leading-relaxed text-slate-300">
                                شارع عبد الكريم، متفرع من شارع القفال، بجوار فرن السعادة وخلف بيتزا مكاني.
                            </p>
                        </div>
                    </div>
                    <div class="pt-1 flex flex-col gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-800 text-slate-300 text-[11px]">
                            <i class="fa-solid fa-motorcycle text-orange-400"></i>
                            <span>توصيل لجميع الأماكن (حسب المكان)</span>
                        </span>
                        <a href="https://maps.app.goo.gl/egyiJYxzKgPN2BZZ6" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 text-xs text-orange-400 hover:text-orange-300 font-bold transition-colors">
                            <i class="fa-solid fa-map-location-dot"></i>
                            <span>عرض الموقع على خرائط Google ↗</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Col 3: مواعيد العمل (Working Hours, 2 cols) -->
            <div class="lg:col-span-2 space-y-3">
                <h4 class="text-white font-bold text-sm tracking-wide">مواعيد العمل</h4>
                <div class="space-y-2 text-xs text-slate-400">
                    <div>
                        <span class="block text-slate-300 font-medium mb-0.5">يومياً:</span>
                        <span class="text-white font-bold text-sm block">10:00 ص — 6:00 م</span>
                    </div>
                    <div class="pt-1">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[11px] font-bold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 pulse-green"></span>
                            <span>استقبال الطلبات يومياً</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Col 4: للطلب والتوصيل (Phone & Contacts, 3 cols) -->
            <div class="lg:col-span-3 space-y-3">
                <h4 class="text-white font-bold text-sm tracking-wide">الطلب والتوصيل والدفع</h4>
                
                <!-- Phone Orders Orange Highlight Box (Vodafone Cash) -->
                <div class="bg-gradient-to-l from-red-600 to-orange-600 rounded-2xl p-3.5 text-white shadow-lg shadow-red-600/20">
                    <div class="flex items-center justify-between mb-0.5">
                        <span class="text-[11px] font-semibold text-red-100">فودافون كاش / اتصال</span>
                        <span class="text-[10px] bg-white/20 px-1.5 py-0.5 rounded font-bold">الرئيسي</span>
                    </div>
                    <a href="tel:01061777570" class="text-xl sm:text-2xl font-black tracking-wider block hover:opacity-90 transition-opacity font-mono">
                        <bdi dir="ltr" class="phone-num">0106 177 7570</bdi>
                    </a>
                </div>

                <!-- Orange Cash Box -->
                <div class="bg-gradient-to-l from-amber-600 to-orange-600 rounded-2xl p-3 text-white shadow-md shadow-orange-600/10">
                    <span class="text-[10px] font-semibold text-amber-100 block mb-0.5">أورانج كاش / اتصال إضافي</span>
                    <a href="tel:01277600045" class="text-lg sm:text-xl font-bold tracking-wider block hover:opacity-90 transition-opacity font-mono">
                        <bdi dir="ltr" class="phone-num">0127 760 0045</bdi>
                    </a>
                </div>

                <!-- Direct WhatsApp Order Button in Footer -->
                <a href="https://wa.me/201061777570?text=<?php echo rawurlencode('مرحباً أسماك أبو عمار، أود الاستفسار والطلب'); ?>" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="flex items-center justify-center gap-2 bg-gradient-to-l from-emerald-600 to-green-600 hover:from-emerald-500 hover:to-green-500 text-white font-bold py-2.5 px-3.5 rounded-xl text-xs shadow-md shadow-emerald-600/20 transition-all hover:scale-[1.02] active:scale-95 group">
                    <i class="fa-brands fa-whatsapp text-lg text-emerald-100 group-hover:scale-110 transition-transform"></i>
                    <span>طلب سريع واتساب: <bdi dir="ltr" class="font-mono phone-num">0106 177 7570</bdi></span>
                </a>

                <p class="text-[11px] text-amber-400/90 font-medium pt-1">
                    • الطلب عبر التليفون والواتساب فقط - يوجد توصيل (حساب التوصيل حسب المكان)
                </p>
            </div>

        </div>

        <!-- Copyright Bottom Bar -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
            <p>© <?php echo date('Y'); ?> أسماك أبو عمار - أفضل اختيار. جميع الحقوق محفوظة.</p>
            <p class="flex items-center gap-1">
                <span>على الله التساهيل • صنع بكل حب</span>
                <i class="fa-solid fa-heart text-red-500 text-[10px]"></i>
            </p>
        </div>

    </div>
</footer>

<!-- Floating Circular WhatsApp Button (Desktop & Tablet Only) -->
<div class="hidden md:block fixed bottom-6 left-6 z-50">
    <a href="https://wa.me/201061777570?text=<?php echo rawurlencode('مرحباً مطعم أسماك أبو عمار، أود الاستفسار والطلب'); ?>" 
       target="_blank" 
       rel="noopener noreferrer"
       class="floating-whatsapp relative w-12 h-12 sm:w-16 sm:h-16 rounded-full bg-gradient-to-tr from-emerald-600 to-green-500 hover:from-emerald-500 hover:to-green-400 text-white flex items-center justify-center shadow-2xl shadow-emerald-600/50 transition-all active:scale-90 group"
       title="تواصل معنا عبر واتساب - أسماك أبو عمار"
       aria-label="WhatsApp">
        
        <!-- Ripple Pulse Effect Ring -->
        <span class="whatsapp-ripple-ring absolute inset-0 rounded-full bg-emerald-500 pointer-events-none"></span>

        <!-- WhatsApp Icon Only (No Text) -->
        <i class="fa-brands fa-whatsapp text-xl sm:text-3xl text-white relative z-10 drop-shadow"></i>
    </a>
</div>

<!-- Fixed Mobile Bottom Action Bar (Thumbs-First Ordering) -->
<nav class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-slate-950/95 backdrop-blur-lg border-t border-slate-800/90 px-3 pt-2.5 mobile-safe-bottom shadow-[0_-6px_24px_rgba(0,0,0,0.35)]" aria-label="إجراءات سريعة">
    <div class="flex items-center gap-2 max-w-lg mx-auto">
        <a href="#menu" class="flex-1 min-h-[46px] rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-100 font-bold text-xs flex items-center justify-center gap-1.5 border border-slate-700/80 active:scale-95 transition-transform">
            <i class="fa-solid fa-utensils text-orange-400"></i>
            <span>الأسعار</span>
        </a>
        <a href="tel:01061777570" class="flex-1 min-h-[46px] rounded-xl bg-orange-600/15 hover:bg-orange-600/25 text-orange-300 font-bold text-xs flex items-center justify-center gap-1.5 border border-orange-500/40 active:scale-95 transition-transform">
            <i class="fa-solid fa-phone"></i>
            <span>اتصال</span>
        </a>
        <a href="https://wa.me/201061777570?text=<?php echo rawurlencode('مرحباً أسماك أبو عمار، أود الاستفسار والطلب الآن'); ?>"
           target="_blank"
           rel="noopener noreferrer"
           class="flex-[1.5] min-h-[46px] rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs flex items-center justify-center gap-1.5 shadow-lg shadow-emerald-600/30 active:scale-95 transition-transform">
            <i class="fa-brands fa-whatsapp text-base"></i>
            <span>اطلب واتساب</span>
        </a>
    </div>
</nav>

<?php wp_footer(); ?>
</body>
</html>
