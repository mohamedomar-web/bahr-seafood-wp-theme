# 🐟 أسماك أبو عمار — BahrTheme WordPress Theme

[![Live Site](https://img.shields.io/badge/Live%20Site-aboammar.site.je-ea580c?style=for-the-badge&logo=google-chrome&logoColor=white)](https://aboammar.site.je/)
[![WordPress](https://img.shields.io/badge/WordPress-Theme-21759B?style=for-the-badge&logo=wordpress&logoColor=white)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![Gemini AI](https://img.shields.io/badge/Gemini%202.5%20Flash-Vision%20AI-4285F4?style=for-the-badge&logo=google&logoColor=white)](https://ai.google.dev/)

🌐 **الموقع المباشر (Live Website):** [https://aboammar.site.je/](https://aboammar.site.je/)

![Asmak Abu Ammar Preview](./screenshot.png)

---

## 📖 نظرة عامة (Overview)

**BahrTheme** هو قالب ووردبريس مخصص بالكامل (Custom Mobile-First & RTL Arabic WordPress Theme) تم بناؤه خصيصاً لمحل ومطعم **أسماك أبو عمار — أفضل اختيار** (الورديان، الإسكندرية).

يجمع القالب بين:
1. **واجهة عملاء سريعة وموجهة للموبايل (Thumbs-First Storefront):** تصفح الأسعار اليومية، البحث الفوري، والطلب المباشر عبر **واتساب** أو **الهاتف** بضغطة واحدة.
2. **لوحة إدارة منيو ذكية (`منيو أبو عمار`):** لإدارة الأصناف والأسعار اليومية من الموبايل، استيراد الأسعار من **الصور بالذكاء الاصطناعي (Gemini Vision AI)** أو من **رسائل الواتساب**، وتصدير **صورة منيو رسمية (PNG)** أو **منيو نصي جاهز للواتساب**.

---

## ✨ المميزات الرئيسية (Key Features)

### 1. واجهة الموقع للزوار (Mobile-First Customer Storefront)
- **شريط إجراءات سفلي ثابت للموبايل:** أزرار سريعة في متناول الإبهام (`الأسعار`، `اتصال`، `اطلب واتساب`) مع دعم `env(safe-area-inset-bottom)`.
- **بحث وفلاتر مثبتة أثناء التمرير:** بحث فوري مع تطبيع الحروف العربية (`أ/إ/آ`، `ى/ي`، `ة/ه`) + فلاتر تصنيف أفقية (`أسماك طازجة`، `جمبري وسيفود`، `مجمدات ورنجة`، `عروض وتخفيضات`، `أرز وسلطات`).
- **كروت منتجات مصممة للموبايل:** عرض أفقي مضغوط على الموبايل وشبكة متجاوبة (2–4 أعمدة) على الشاشات الأكبر، مع زر طلب واتساب يملأ تفاصيل الصنف والسعر تلقائياً.
- **سلايدر عروض يومية (`snap-x`)**، قسم **خدمات التسوية والطهي بالطلب**، **خرائط جوجل التفاعلية**، وقسم **الأسئلة الشائعة (FAQ)**.
- **أداء عالٍ (Performance):** خط `Cairo` مستضاف محلياً (`woff2`)، مجموعة أيقونات Font Awesome مضغوطة، تحميل مسبق لصور الهيرو (`WebP`)، وتأجيل تحميل السكربتات (`defer`).

### 2. لوحة إدارة المنيو والذكاء الاصطناعي (`inc/menu-manager.php`)
- **واجهة موبايل سريعة (Operate Mode):** كروت تعديل سريع للأسعار مع `inputmode="decimal"` للوحة الأرقام، إخفاء الحقول الثانوية تحت زر "تفاصيل إضافية"، وشريط حفظ سفلي بـ 3 أزرار (`استيراد AI`، `+ صنف`، `حفظ التعديلات`).
- **استيراد الأسعار من الصور بالذكاء الاصطناعي (Gemini 2.5 Flash Vision API):**
  - ارفع صورة قائمة أسعار (مكتوبة بخط اليد، مصممة، أو لقطة شاشة) لاستخراج الأصناف والأسعار والأسعار القديمة تلقائياً بصيغة JSON منظمة.
  - مطابقة ذكية مع الأصناف الموجودة، منع تكرار المطابقة، وخيار إخفاء الأصناف غير الموجودة في القائمة الجديدة تلقائياً.
- **استيراد سريع بالنص / واتساب (بدون API):** لصق قائمة أسعار نصية مع تحويل الأرقام العربية (`٠١٢٣`) تلقائياً واكتشاف الفئة والصورة المناسبة.
- **معرض الصور الذكي:** كتالوج صور مأكولات بحرية مع بحث واقتراح تلقائي حسب اسم الصنف + دعم مكتبة وسائط ووردبريس.
- **تصدير بوستر المنيو الرسمي (PNG) ونسخ واتساب:**
  - معاينة متجاوبة تلقائياً لمقاس شاشة الموبايل مع إمكانية التكبير 100%.
  - تصدير صورة PNG عالية الدقة عبر `html2canvas` بعد اكتمال تحميل الخطوط.
  - تعديل أرقام الهواتف والعنوان والملاحظات مباشرة من لوحة التحكم، وزر نسخ المنيو كرسالة واتساب منسقة.
- **تفريغ الكاش تلقائياً:** يدعم WP Super Cache وLiteSpeed Cache وW3 Total Cache وWP Rocket وWordPress Object Cache عند الحفظ.

### 3. تحسين محركات البحث المحلي (`inc/seo.php`)
- عناوين صفحات مخصصة، وسوم Open Graph وTwitter Cards، ووسوم الموقع الجغرافي (الورديان، الإسكندرية).
- بيانات مهيكلة **Schema.org JSON-LD** لـ `SeafoodRestaurant` و`FAQPage`.

---

## 🛠️ التقنيات المستخدمة (Tech Stack)

- **Core:** WordPress, PHP 8.0+
- **Styling:** Tailwind CSS v4 (`@tailwindcss/cli`), Custom Admin CSS
- **Frontend JS:** Vanilla JavaScript (ES6+)
- **AI Integration:** Google Gemini 2.5 Flash API (`generateContent` + Structured JSON Schema)
- **Export:** `html2canvas` v1.4.1

---

## 📁 هيكل المشروع (Project Structure)

```text
bahrtheme/
├── functions.php                 # تسجيل القالب، الخطوط، الأيقونات، وتحميل الوحدات
├── header.php                    # الهيدر وقائمة الموبايل المتجاوبة
├── index.php                     # الصفحة الرئيسية (الهيرو، المنيو، العروض، التسوية، الخريطة، الأسئلة)
├── footer.php                    # الفوتر وشريط الإجراءات السفلي للموبايل
├── 404.php                       # صفحة الخطأ 404
├── style.css                     # بيانات تعريف قالب ووردبريس
├── package.json                  # إعدادات وسكربتات Tailwind CSS v4
├── inc/
│   ├── seo.php                   # وسوم SEO و Schema.org JSON-LD
│   ├── menu-manager.php          # نقطة الدخول للوحة إدارة المنيو
│   └── menu-manager/
│       ├── data.php              # البيانات الافتراضية، الترتيب، الكتالوج، وإعدادات البوستر
│       ├── ajax.php              # معالج Gemini Vision API وحذف المفتاح
│       └── admin-page.php        # واجهة لوحة التحكم ومعالجة الحفظ والبوستر
├── css/
│   ├── input.css                 # ملف مصدر Tailwind CSS v4
│   ├── main.css                  # ملف CSS النهائي المضغوط للواجهة
│   ├── menu-manager.css          # تنسيقات لوحة إدارة المنيو (ديسكتوب + موبايل)
│   └── all.min.css               # Font Awesome 6.5.1 المحلي
├── js/
│   ├── main.js                   # تفاعلات الواجهة (البحث، الفلاتر، القائمة، واتساب)
│   └── menu-manager.js           # منطق لوحة الإدارة، الاستيراد الذكي، وتصدير PNG
├── fonts/                        # خطوط Cairo المحلية (woff2)
├── webfonts/                     # خطوط Font Awesome المحلية
└── images/                       # صور الأصناف والشعار والخلفيات (WebP/PNG)
```

---

## 🚀 التثبيت والإعداد (Installation & Setup)

1. انسخ مجلد القالب إلى مسار القوالب في ووردبريس:
   ```text
   wp-content/themes/bahrtheme
   ```
2. فعّل القالب من لوحة تحكم ووردبريس: **المظهر ← قوالب ← أسماك أبو عمار**.
3. **(اختياري) إعداد مفتاح Gemini API للاستيراد من الصور:**
   - يمكنك إدخاله مباشرة من نافذة **استيراد من صورة / نص** داخل لوحة إدارة المنيو.
   - أو تعريفه بشكل آمن داخل ملف `wp-config.php`:
     ```php
     define('ABU_AMMAR_GEMINI_API_KEY', 'your-gemini-api-key-here');
     ```
4. **تطوير ملفات الـ CSS محلياً:**
   ```bash
   npm install
   npm run dev     # للمراقبة والتطوير
   npm run build   # لبناء نسخة الإنتاج المضغوطة
   ```

---

## 🌐 الموقع المباشر (Live Website)

🔗 **[https://aboammar.site.je/](https://aboammar.site.je/)**

## 👨‍💻 المطور (Author)

- **[Mohamed Omar](https://github.com/mohamedomar-web)**
