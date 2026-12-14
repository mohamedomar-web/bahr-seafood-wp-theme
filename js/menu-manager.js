/* ========================================================
   Asmak Abu Ammar - Menu Manager Admin JavaScript
   ======================================================== */

(function () {
    'use strict';

    var cfg = window.abuAmmarConfig || {};
    var abuAmmarSmartCatalog = Array.isArray(cfg.smartCatalog) ? cfg.smartCatalog : [];
    var abuAmmarThemeImagesUri = cfg.themeImagesUri || '';
    var abuAmmarImportNonce = cfg.importNonce || '';
    var abuAmmarAjaxUrl = cfg.ajaxUrl || (typeof ajaxurl !== 'undefined' ? ajaxurl : '');
    var abuAmmarPosterSettings = cfg.posterSettings || {};

    var abuAmmarActiveRowIndex = null;
    var abuAmmarImportImageBase64 = '';
    var abuAmmarImportImageMime = 'image/jpeg';
    var abuAmmarParsedPreviewItems = [];
    var abuAmmarActiveTableFilter = 'all';
    var abuAmmarIsDirty = false;
    var abuAmmarIsSubmitting = false;
    var abuAmmarPosterFullZoom = false;

    function abuAmmarEscapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, function (ch) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
        });
    }

    function abuAmmarNormalizeArabic(str) {
        if (!str) return '';
        return String(str).toLowerCase()
            .replace(/[إأآا]/g, 'ا')
            .replace(/[ىي]/g, 'ي')
            .replace(/[ةه]/g, 'ه')
            .replace(/[\u064B-\u065F]/g, '')
            .trim();
    }

    function abuAmmarNormalizeDigitsJS(str) {
        if (!str) return '';
        return String(str).replace(/[٠-٩۰-۹]/g, function (d) {
            var idx = '٠١٢٣٤٥٦٧٨٩'.indexOf(d);
            if (idx === -1) idx = '۰۱۲۳۴۵۶۷۸۹'.indexOf(d);
            return idx === -1 ? d : String(idx);
        });
    }

    /* ========================================================
       Unsaved Changes Tracking
       ======================================================== */
    function abuAmmarMarkDirty() {
        if (abuAmmarIsDirty) return;
        abuAmmarIsDirty = true;
        var banner = document.getElementById('abu-ammar-unsaved-banner');
        var printNotice = document.getElementById('printable-unsaved-notice');
        var mobileDot = document.getElementById('mobile-save-dot');
        if (banner) banner.style.display = 'flex';
        if (printNotice) printNotice.style.display = 'flex';
        if (mobileDot) mobileDot.style.display = 'inline-block';
    }

    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('abu-ammar-menu-form');
        if (form) {
            form.addEventListener('input', abuAmmarMarkDirty);
            form.addEventListener('change', abuAmmarMarkDirty);
            form.addEventListener('submit', function () {
                abuAmmarIsSubmitting = true;
                abuAmmarIsDirty = false;
            });
        }

        window.addEventListener('beforeunload', function (e) {
            if (abuAmmarIsDirty && !abuAmmarIsSubmitting) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                abuAmmarCloseImageModal();
                abuAmmarCloseSmartImportModal();
            }
        });

        window.addEventListener('resize', abuAmmarFitPosterToViewport);
    });

    function abuAmmarToggleCardDetails(btn) {
        var tr = btn.closest('tr');
        if (!tr) return;
        var expanded = tr.classList.toggle('is-expanded');
        btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    }

    /* ========================================================
       Table Search, Filter, Delete & Renumber
       ======================================================== */
    function abuAmmarRenumberRows() {
        var rows = document.querySelectorAll('#items-table tbody tr');
        rows.forEach(function (tr, i) {
            var badge = tr.querySelector('.row-num-badge');
            if (badge) badge.textContent = '#' + (i + 1);
        });
        var total = rows.length;
        var t1 = document.getElementById('total-items-count');
        var t2 = document.getElementById('header-total-count');
        if (t1) t1.textContent = total;
        if (t2) t2.textContent = total;
        abuAmmarFilterTable();
    }

    function abuAmmarDeleteItemRow(btn) {
        var tr = btn.closest('tr');
        if (!tr) return;
        var titleInp = tr.querySelector('input[name$="[title]"]');
        var title = titleInp && titleInp.value.trim() ? titleInp.value.trim() : 'هذا الصنف';
        if (!confirm('هل تريد حذف "' + title + '" من المنيو؟')) {
            return;
        }
        tr.remove();
        abuAmmarRenumberRows();
        abuAmmarMarkDirty();
    }

    function abuAmmarSetTableFilter(filter, pillBtn) {
        abuAmmarActiveTableFilter = filter || 'all';
        document.querySelectorAll('.table-filter-pill').forEach(function (p) {
            p.classList.remove('is-active');
        });
        if (pillBtn) pillBtn.classList.add('is-active');
        abuAmmarFilterTable();
    }

    function abuAmmarFilterTable() {
        var searchInp = document.getElementById('table-search-input');
        var query = searchInp ? abuAmmarNormalizeArabic(searchInp.value) : '';
        var visibleCount = 0;

        document.querySelectorAll('#items-table tbody tr').forEach(function (tr) {
            var catSel = tr.querySelector('select[name$="[category]"]');
            var availChk = tr.querySelector('input[name$="[available]"]');
            var cat = catSel ? catSel.value : (tr.dataset.category || '');
            var isAvail = availChk ? availChk.checked : (tr.dataset.available === '1');

            var matchesFilter = true;
            if (abuAmmarActiveTableFilter === 'available') {
                matchesFilter = isAvail;
            } else if (abuAmmarActiveTableFilter === 'hidden') {
                matchesFilter = !isAvail;
            } else if (abuAmmarActiveTableFilter !== 'all') {
                matchesFilter = cat.indexOf(abuAmmarActiveTableFilter) !== -1;
            }

            var matchesQuery = true;
            if (query) {
                var titleVal = (tr.querySelector('input[name$="[title]"]') || {}).value || '';
                var descVal = (tr.querySelector('input[name$="[desc]"]') || {}).value || '';
                var priceVal = (tr.querySelector('input[name$="[price]"]') || {}).value || '';
                var combined = abuAmmarNormalizeArabic(titleVal + ' ' + descVal + ' ' + priceVal);
                matchesQuery = combined.indexOf(query) !== -1;
            }

            if (matchesFilter && matchesQuery) {
                tr.style.display = '';
                visibleCount++;
            } else {
                tr.style.display = 'none';
            }
        });

        var visEl = document.getElementById('visible-items-count');
        if (visEl) visEl.textContent = visibleCount;
    }

    /* ========================================================
       Smart Image Modal & Auto-Detection
       ======================================================== */
    function abuAmmarOpenImageModal(index) {
        abuAmmarActiveRowIndex = index;
        var modal = document.getElementById('abu-ammar-image-modal');
        var currentImgInput = document.getElementById('img-input-' + index);
        var currentImg = currentImgInput ? currentImgInput.value : '';

        var titleInput = document.querySelector('input[name="items[' + index + '][title]"]');
        var dishTitle = titleInput && titleInput.value ? titleInput.value : 'صنف جديد';

        var modalTitle = document.getElementById('modal-target-item-title');
        if (modalTitle) {
            modalTitle.textContent = 'تحديد صورة لصنف: "' + dishTitle + '"';
        }

        var searchInput = document.getElementById('modal-search-input');
        if (searchInput) searchInput.value = '';
        abuAmmarFilterCategory('all', document.querySelector('.modal-cat-pill[data-cat="all"]'));

        var cards = document.querySelectorAll('.gallery-modal-card');
        cards.forEach(function (card) {
            if (card.dataset.file === currentImg) {
                card.classList.add('is-selected');
                setTimeout(function () {
                    card.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 100);
            } else {
                card.classList.remove('is-selected');
            }
        });

        if (modal) modal.style.display = 'flex';
    }

    function abuAmmarCloseImageModal() {
        var modal = document.getElementById('abu-ammar-image-modal');
        if (modal) modal.style.display = 'none';
    }

    function abuAmmarSelectImageFromModal(filename, title, cat) {
        if (abuAmmarActiveRowIndex === null) return;
        var idx = abuAmmarActiveRowIndex;

        var imgInput = document.getElementById('img-input-' + idx);
        var imgPreview = document.getElementById('img-preview-' + idx);
        var imgBadge = document.getElementById('img-badge-' + idx);

        if (imgInput) {
            imgInput.value = filename;
            imgInput.dataset.manual = 'true';
        }
        if (imgPreview) {
            imgPreview.src = abuAmmarThemeImagesUri + filename;
            imgPreview.style.transform = 'scale(1.15)';
            setTimeout(function () { imgPreview.style.transform = 'scale(1)'; }, 300);
        }
        if (imgBadge) {
            imgBadge.innerHTML = '<span style="color: #ea580c;"><i class="fa-solid fa-palette"></i> مخصصة</span>';
        }

        var catSelect = document.querySelector('select[name="items[' + idx + '][category]"]');
        if (catSelect && cat && catSelect.value === 'fish' && cat !== 'fish') {
            catSelect.value = cat;
        }

        abuAmmarMarkDirty();
        abuAmmarCloseImageModal();
    }

    function abuAmmarFindCatalogMatch(title) {
        var normTitle = abuAmmarNormalizeArabic(title);
        if (!normTitle) return null;
        for (var i = 0; i < abuAmmarSmartCatalog.length; i++) {
            var item = abuAmmarSmartCatalog[i];
            for (var k = 0; k < item.keywords.length; k++) {
                var normKw = abuAmmarNormalizeArabic(item.keywords[k]);
                if (normTitle.indexOf(normKw) !== -1) {
                    return item;
                }
            }
        }
        return null;
    }

    function abuAmmarDetectCategoryFromTitle(title) {
        var norm = abuAmmarNormalizeArabic(title);
        if (/عرض|خصم|وفر|باكدج|صينيه/.test(norm)) {
            if (/جمبري|سبيط|كابوريا|كاليماري|شرمب/.test(norm)) return 'shrimp offers';
            if (/رنجه|ماكريل|مجمد|فيليه/.test(norm)) return 'frozen offers';
            return 'fish offers';
        }
        var match = abuAmmarFindCatalogMatch(title);
        return (match && match.cat) ? match.cat : 'fish';
    }

    function abuAmmarSmartDetectImage(titleInput, index, options) {
        var title = titleInput ? titleInput.value : '';
        if (!title || title.trim().length < 2) return;

        var imgInput = document.getElementById('img-input-' + index);
        if (!imgInput || imgInput.dataset.manual === 'true') return;

        var matchedItem = abuAmmarFindCatalogMatch(title);
        if (matchedItem) {
            imgInput.value = matchedItem.file;
            var imgPreview = document.getElementById('img-preview-' + index);
            if (imgPreview) {
                imgPreview.src = abuAmmarThemeImagesUri + matchedItem.file;
                imgPreview.style.transform = 'scale(1.1)';
                setTimeout(function () { imgPreview.style.transform = 'scale(1)'; }, 250);
            }
            var imgBadge = document.getElementById('img-badge-' + index);
            if (imgBadge) {
                var firstWord = abuAmmarEscapeHtml(matchedItem.title.split(' ')[0]);
                imgBadge.innerHTML = '<span style="color: #059669; font-weight: bold;"><i class="fa-solid fa-wand-magic-sparkles"></i> ذكي: ' + firstWord + '</span>';
            }

            if (!(options && options.keepCategory)) {
                var catSelect = document.querySelector('select[name="items[' + index + '][category]"]');
                if (catSelect && matchedItem.cat) {
                    catSelect.value = matchedItem.cat;
                }
            }
        }
    }

    function abuAmmarTriggerAutoSuggestRow(index) {
        var titleInput = document.querySelector('input[name="items[' + index + '][title]"]');
        var imgInput = document.getElementById('img-input-' + index);
        if (imgInput) imgInput.dataset.manual = 'false';
        if (titleInput) abuAmmarSmartDetectImage(titleInput, index);
        abuAmmarMarkDirty();
    }

    function abuAmmarTriggerAutoSuggestForModal() {
        if (abuAmmarActiveRowIndex === null) return;
        var idx = abuAmmarActiveRowIndex;
        var titleInput = document.querySelector('input[name="items[' + idx + '][title]"]');
        if (!titleInput || !titleInput.value) {
            alert('يرجى كتابة اسم الصنف أولاً ليتمكن النظام من اقتراح الصورة المناسبة.');
            return;
        }

        var matchedItem = abuAmmarFindCatalogMatch(titleInput.value);
        if (matchedItem) {
            abuAmmarFilterCategory('all', document.querySelector('.modal-cat-pill[data-cat="all"]'));
            var searchInput = document.getElementById('modal-search-input');
            if (searchInput) searchInput.value = '';
            abuAmmarFilterModalImages();

            var targetCard = document.querySelector('.gallery-modal-card[data-file="' + matchedItem.file + '"]');
            if (targetCard) {
                targetCard.classList.add('is-selected');
                targetCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            abuAmmarSelectImageFromModal(matchedItem.file, matchedItem.title, matchedItem.cat);
        } else {
            alert('لم يتم العثور على اقتراح تلقائي لاسم "' + titleInput.value + '". يمكنك اختيار صورة يدوياً من المعرض أدناه.');
        }
    }

    function abuAmmarTriggerUploadFromModal() {
        if (abuAmmarActiveRowIndex !== null) {
            abuAmmarUploadImage(abuAmmarActiveRowIndex);
            abuAmmarCloseImageModal();
        }
    }

    function abuAmmarFilterModalImages() {
        var searchInput = document.getElementById('modal-search-input');
        var query = searchInput ? abuAmmarNormalizeArabic(searchInput.value) : '';
        var activeCatBtn = document.querySelector('.modal-cat-pill.active-pill');
        var activeCat = activeCatBtn ? activeCatBtn.dataset.cat : 'all';

        document.querySelectorAll('.gallery-modal-card').forEach(function (card) {
            var cardCat = card.dataset.cat || '';
            var cardTitle = abuAmmarNormalizeArabic(card.dataset.title || '');
            var cardKw = abuAmmarNormalizeArabic(card.dataset.keywords || '');
            var cardFile = (card.dataset.file || '').toLowerCase();

            var matchesCat = (activeCat === 'all' || cardCat.indexOf(activeCat) !== -1);
            var matchesQuery = (!query || cardTitle.indexOf(query) !== -1 || cardKw.indexOf(query) !== -1 || cardFile.indexOf(query) !== -1);

            card.style.display = (matchesCat && matchesQuery) ? 'flex' : 'none';
        });
    }

    function abuAmmarFilterCategory(cat, pillElem) {
        document.querySelectorAll('.modal-cat-pill').forEach(function (p) {
            p.classList.remove('active-pill');
        });
        if (pillElem) pillElem.classList.add('active-pill');
        abuAmmarFilterModalImages();
    }

    /* ========================================================
       Tabs, Poster Export & WhatsApp Text Copy
       ======================================================== */
    function abuAmmarSwitchTab(tabId) {
        var editorSec = document.getElementById('section-editor');
        var printableSec = document.getElementById('section-printable');
        var tabBtnEditor = document.getElementById('tab-btn-editor');
        var tabBtnPrintable = document.getElementById('tab-btn-printable');

        if (tabId === 'editor') {
            if (editorSec) editorSec.style.display = 'block';
            if (printableSec) printableSec.style.display = 'none';
            if (tabBtnEditor) tabBtnEditor.classList.add('is-active');
            if (tabBtnPrintable) tabBtnPrintable.classList.remove('is-active');
        } else {
            if (editorSec) editorSec.style.display = 'none';
            if (printableSec) printableSec.style.display = 'block';
            if (tabBtnPrintable) tabBtnPrintable.classList.add('is-active');
            if (tabBtnEditor) tabBtnEditor.classList.remove('is-active');
            setTimeout(abuAmmarFitPosterToViewport, 30);
        }
    }

    function abuAmmarFitPosterToViewport() {
        var wrapper = document.getElementById('printable-wrapper');
        var stage = document.getElementById('poster-scale-stage');
        var poster = document.getElementById('abu-ammar-menu-poster');
        if (!wrapper || !stage || !poster) return;

        if (abuAmmarPosterFullZoom || window.innerWidth > 920) {
            stage.style.transform = '';
            stage.style.height = '';
            stage.style.width = '';
            return;
        }

        var availWidth = wrapper.clientWidth - 16;
        var scale = Math.min(1, availWidth / 880);
        stage.style.transform = 'scale(' + scale + ')';
        stage.style.width = '880px';
        var posterHeight = poster.offsetHeight || 1100;
        stage.style.height = Math.round(posterHeight * scale) + 'px';
    }

    function abuAmmarTogglePosterZoom() {
        abuAmmarPosterFullZoom = !abuAmmarPosterFullZoom;
        var btn = document.getElementById('poster-zoom-toggle');
        if (btn) {
            btn.textContent = abuAmmarPosterFullZoom ? 'ملائمة شاشة الموبايل' : 'تكبير بالحجم الكامل (100%)';
        }
        abuAmmarFitPosterToViewport();
    }

    function abuAmmarDownloadMenuImage() {
        var poster = document.getElementById('abu-ammar-menu-poster');
        var btn = document.getElementById('download-btn');
        var btnText = document.getElementById('download-btn-text');
        var defaultLabel = 'تنزيل صورة المنيو (PNG بجودة فائقة)';

        if (!poster || typeof html2canvas === 'undefined') {
            alert('جاري تحميل مكتبة معالجة الصور، يرجى المحاولة بعد ثوانٍ...');
            return;
        }

        btn.disabled = true;
        btnText.textContent = 'جاري توليد صورة المنيو... برجاء الانتظار ⏳';

        var stage = document.getElementById('poster-scale-stage');
        var prevTransform = stage ? stage.style.transform : '';
        var prevHeight = stage ? stage.style.height : '';
        if (stage) {
            stage.style.transform = '';
            stage.style.height = '';
        }

        var fontsReady = (document.fonts && document.fonts.ready) ? document.fonts.ready : Promise.resolve();

        fontsReady.then(function () {
            return html2canvas(poster, {
                scale: 2.5,
                useCORS: true,
                allowTaint: false,
                backgroundColor: '#020b17',
                scrollX: 0,
                scrollY: 0,
                windowWidth: 1200,
                logging: false
            });
        }).then(function (canvas) {
            var dateStr = new Date().toISOString().slice(0, 10);
            var link = document.createElement('a');
            link.download = 'menu-asmak-abu-ammar-' + dateStr + '.png';
            link.href = canvas.toDataURL('image/png');
            link.click();

            btn.disabled = false;
            btnText.textContent = 'تم تنزيل صورة المنيو بنجاح! 🎉';
            setTimeout(function () {
                btnText.textContent = defaultLabel;
            }, 3000);
        }).catch(function (err) {
            console.error('html2canvas error:', err);
            btn.disabled = false;
            btnText.textContent = defaultLabel;
            alert('حدث خطأ أثناء تصدير الصورة، يرجى المحاولة مرة أخرى.');
        }).finally(function () {
            if (stage) {
                stage.style.transform = prevTransform;
                stage.style.height = prevHeight;
            }
            abuAmmarFitPosterToViewport();
        });
    }

    function abuAmmarCopyWhatsAppMenu() {
        var groups = {
            fish: { title: '🐟 *الأسماك الطازجة (صيد اليوم):*', lines: [] },
            shrimp: { title: '🦐 *الجمبري والمأكولات البحرية:*', lines: [] },
            frozen: { title: '❄️ *المجمدات والأسماك المدخنة:*', lines: [] },
            sides: { title: '🥗 *الأرز والمقبلات والسلطات:*', lines: [] }
        };

        document.querySelectorAll('#items-table tbody tr').forEach(function (tr) {
            var avail = tr.querySelector('input[name$="[available]"]');
            if (avail && !avail.checked) return;
            var title = ((tr.querySelector('input[name$="[title]"]') || {}).value || '').trim();
            var price = ((tr.querySelector('input[name$="[price]"]') || {}).value || '').trim();
            var oldPrice = ((tr.querySelector('input[name$="[old_price]"]') || {}).value || '').trim();
            var cat = ((tr.querySelector('select[name$="[category]"]') || {}).value || 'fish');
            if (!title || !price) return;

            var line = '• ' + title + ': *' + price + ' ج.م*';
            if (oldPrice) line += ' ~(بدل ' + oldPrice + ')~';

            if (cat.indexOf('shrimp') !== -1) groups.shrimp.lines.push(line);
            else if (cat.indexOf('frozen') !== -1) groups.frozen.lines.push(line);
            else if (cat.indexOf('sides') !== -1) groups.sides.lines.push(line);
            else groups.fish.lines.push(line);
        });

        var parts = ['🐟 *منيو أسماك أبو عمار — أفضل اختيار* 🌊', ''];
        ['fish', 'shrimp', 'frozen', 'sides'].forEach(function (key) {
            if (groups[key].lines.length) {
                parts.push(groups[key].title);
                parts.push(groups[key].lines.join('\n'));
                parts.push('');
            }
        });

        var srvLines = [];
        document.querySelectorAll('#cooking-services-container .cooking-service-item').forEach(function (el) {
            var t = ((el.querySelector('input[name$="[title]"]') || {}).value || '').trim();
            var p = ((el.querySelector('input[name$="[price]"]') || {}).value || '').trim();
            if (t && p) srvLines.push('• ' + t + ': ' + p);
        });
        if (srvLines.length) {
            parts.push('🔥 *خدمات التسوية والطهي بالطلب:*');
            parts.push(srvLines.join('\n'));
            parts.push('');
        }

        if (abuAmmarPosterSettings.phone1) {
            parts.push('📞 للطلب: ' + abuAmmarPosterSettings.phone1 + (abuAmmarPosterSettings.phone2 ? ' / ' + abuAmmarPosterSettings.phone2 : ''));
        }
        if (abuAmmarPosterSettings.address) {
            parts.push(abuAmmarPosterSettings.address);
        }

        var text = parts.join('\n');
        var btnText = document.getElementById('whatsapp-copy-text');
        var origLabel = 'نسخ المنيو كنص للواتساب 💬';

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(function () {
                if (btnText) {
                    btnText.textContent = 'تم نسخ المنيو للواتساب ✓';
                    setTimeout(function () { btnText.textContent = origLabel; }, 2500);
                }
            });
        } else {
            prompt('انسخ نص المنيو التالي:', text);
        }
    }

    /* ========================================================
       Cooking Services & Table Row Creation
       ======================================================== */
    function abuAmmarAddCookingService(titleVal, priceVal) {
        var container = document.getElementById('cooking-services-container');
        if (!container) return;
        var nextIndex = Date.now();

        var title = abuAmmarEscapeHtml(titleVal || '');
        var price = abuAmmarEscapeHtml(priceVal || '45 ج.م');

        var newItem = document.createElement('div');
        newItem.className = 'cooking-service-item';
        newItem.style.background = '#fefce8';
        newItem.style.borderColor = '#fef08a';

        newItem.innerHTML =
            '<div style="display: flex; align-items: center; gap: 8px; flex: 1;">' +
                '<span style="color: #ea580c; font-size: 14px;"><i class="fa-solid fa-fire-burner"></i></span>' +
                '<input type="text" name="services[' + nextIndex + '][title]" value="' + title + '" placeholder="اسم طريقة التسوية الجديدة" class="cooking-title-input" required>' +
            '</div>' +
            '<div style="width: 105px; flex-shrink: 0;">' +
                '<input type="text" name="services[' + nextIndex + '][price]" value="' + price + '" placeholder="السعر" class="cooking-price-input" required>' +
            '</div>' +
            '<button type="button" onclick="this.closest(\'.cooking-service-item\').remove(); abuAmmarMarkDirty();" class="cooking-delete-btn" title="حذف طريقة التسوية">' +
                '<i class="fa-solid fa-trash-can"></i>' +
            '</button>';

        container.appendChild(newItem);
        abuAmmarMarkDirty();

        var inp = newItem.querySelector('input[type="text"]');
        if (inp) inp.focus();
    }

    function abuAmmarAddCookingPreset(title, price) {
        abuAmmarAddCookingService(title, price);
    }

    function abuAmmarUploadImage(index) {
        if (typeof wp === 'undefined' || !wp.media) {
            alert('مكتبة الوسائط غير متاحة حالياً.');
            return;
        }
        var frame = wp.media({
            title: 'اختر أو ارفع صورة للصنف',
            button: { text: 'استخدام هذه الصورة للصنف' },
            multiple: false
        });
        frame.on('select', function () {
            var attachment = frame.state().get('selection').first().toJSON();
            var imgUrl = attachment.url;
            var imgInput = document.getElementById('img-input-' + index);
            var imgPreview = document.getElementById('img-preview-' + index);
            var imgBadge = document.getElementById('img-badge-' + index);

            if (imgInput) {
                imgInput.value = imgUrl;
                imgInput.dataset.manual = 'true';
            }
            if (imgPreview) imgPreview.src = imgUrl;
            if (imgBadge) {
                imgBadge.innerHTML = '<span style="color: #0284c7;"><i class="fa-solid fa-cloud"></i> مرفوعة</span>';
            }
            abuAmmarMarkDirty();
        });
        frame.open();
    }

    function abuAmmarGetNextRowIndex() {
        var maxIdx = -1;
        document.querySelectorAll('#items-table tbody input[name^="items["]').forEach(function (inp) {
            var m = inp.name.match(/^items\[(\d+)\]/);
            if (m) {
                var n = parseInt(m[1], 10);
                if (n > maxIdx) maxIdx = n;
            }
        });
        return maxIdx + 1;
    }

    function abuAmmarAddNewRow(skipScroll) {
        var table = document.getElementById('items-table').getElementsByTagName('tbody')[0];
        var visualNum = table.rows.length + 1;
        var rowCount = abuAmmarGetNextRowIndex();
        var newRow = table.insertRow(table.rows.length);
        newRow.className = 'row-is-new' + (window.innerWidth <= 782 ? ' is-expanded' : '');
        newRow.dataset.category = 'fish';
        newRow.dataset.available = '1';

        var idVal = 'item_new_' + Date.now() + '_' + rowCount;

        newRow.innerHTML =
            '<td class="col-num">' +
                '<span class="row-num-badge">#' + visualNum + '</span>' +
                '<input type="hidden" name="items[' + rowCount + '][id]" value="' + idVal + '">' +
            '</td>' +
            '<td class="col-image">' +
                '<span class="mobile-field-label"><i class="fa-solid fa-image"></i> صورة الصنف:</span>' +
                '<div class="image-control-box">' +
                    '<div class="img-preview-card" onclick="abuAmmarOpenImageModal(' + rowCount + ')" title="انقر لفتح المعرض البصري واختيار صورة">' +
                        '<img id="img-preview-' + rowCount + '" src="' + abuAmmarThemeImagesUri + 'shrimp.webp" alt="">' +
                        '<div class="img-hover-overlay">' +
                            '<i class="fa-solid fa-wand-magic-sparkles" style="font-size: 14px;"></i>' +
                            '<span style="font-size: 9px; font-weight: bold; margin-top: 2px;">تغيير</span>' +
                        '</div>' +
                    '</div>' +
                    '<input type="hidden" name="items[' + rowCount + '][image]" id="img-input-' + rowCount + '" value="shrimp.webp" data-manual="false">' +
                    '<div id="img-badge-' + rowCount + '" class="img-source-badge">' +
                        '<span style="color: #64748b;"><i class="fa-solid fa-palette"></i> مخصصة</span>' +
                    '</div>' +
                    '<div class="image-btn-row">' +
                        '<button type="button" onclick="abuAmmarOpenImageModal(' + rowCount + ')" class="button btn-img-gallery" title="المعرض البصري لصور الأصناف"><i class="fa-solid fa-palette"></i> المعرض</button>' +
                        '<button type="button" onclick="abuAmmarUploadImage(' + rowCount + ')" class="button btn-img-upload" title="رفع صورة جديدة من جهازك أو مكتبة ووردبريس"><i class="fa-solid fa-cloud-arrow-up"></i></button>' +
                    '</div>' +
                '</div>' +
            '</td>' +
            '<td class="col-title">' +
                '<span class="mobile-field-label"><i class="fa-solid fa-fish"></i> اسم الصنف:</span>' +
                '<div class="title-input-wrap">' +
                    '<input type="text" name="items[' + rowCount + '][title]" placeholder="اسم الصنف الجديد (مثلاً: جمبري جامبو، بلطي مقلي...)" oninput="abuAmmarSmartDetectImage(this, ' + rowCount + ')" required>' +
                    '<button type="button" onclick="abuAmmarTriggerAutoSuggestRow(' + rowCount + ')" class="btn-auto-suggest" title="اقتراح ذكي تلقائي للصورة والتصنيف 🪄"><i class="fa-solid fa-wand-magic-sparkles"></i></button>' +
                '</div>' +
            '</td>' +
            '<td class="col-price">' +
                '<span class="mobile-field-label"><i class="fa-solid fa-money-bill-wave"></i> السعر الحالي (ج.م):</span>' +
                '<input type="text" inputmode="decimal" name="items[' + rowCount + '][price]" placeholder="السعر" required>' +
            '</td>' +
            '<td class="col-unit mobile-secondary-field">' +
                '<span class="mobile-field-label"><i class="fa-solid fa-scale-balanced"></i> الوحدة:</span>' +
                '<input type="text" name="items[' + rowCount + '][unit]" value="ج.م / كيلو">' +
            '</td>' +
            '<td class="col-old-price">' +
                '<span class="mobile-field-label"><i class="fa-solid fa-tag"></i> السعر القديم:</span>' +
                '<input type="text" inputmode="decimal" name="items[' + rowCount + '][old_price]" placeholder="مثلاً: 1200">' +
            '</td>' +
            '<td class="col-category mobile-secondary-field">' +
                '<span class="mobile-field-label"><i class="fa-solid fa-layer-group"></i> تصنيف الصنف:</span>' +
                '<select name="items[' + rowCount + '][category]" onchange="this.closest(\'tr\').dataset.category=this.value; abuAmmarFilterTable();">' +
                    '<option value="fish">أسماك طازجة</option>' +
                    '<option value="fish offers">أسماك وعروض</option>' +
                    '<option value="shrimp">جمبري وسيفود</option>' +
                    '<option value="shrimp offers">جمبري وعروض</option>' +
                    '<option value="frozen">مجمدات ورنجة</option>' +
                    '<option value="frozen offers">مجمدات وعروض</option>' +
                    '<option value="sides">أرز وسلطات</option>' +
                '</select>' +
            '</td>' +
            '<td class="col-badge mobile-secondary-field">' +
                '<span class="mobile-field-label"><i class="fa-solid fa-certificate"></i> شارة العرض (Badge):</span>' +
                '<input type="text" name="items[' + rowCount + '][badge]" placeholder="مثلاً: الأكثر طلباً">' +
            '</td>' +
            '<td class="col-desc mobile-secondary-field">' +
                '<span class="mobile-field-label"><i class="fa-solid fa-pen-clip"></i> الوصف المختصر:</span>' +
                '<input type="text" name="items[' + rowCount + '][desc]" placeholder="وصف الصنف">' +
            '</td>' +
            '<td class="col-available">' +
                '<span class="mobile-field-label"><i class="fa-solid fa-eye"></i> الحالة:</span>' +
                '<label class="avail-label">' +
                    '<input type="checkbox" name="items[' + rowCount + '][available]" value="1" checked onchange="var r=this.closest(\'tr\'); r.dataset.available=this.checked?\'1\':\'0\'; r.classList.toggle(\'row-is-hidden\', !this.checked);">' +
                    '<span class="mobile-avail-text">متاح</span>' +
                '</label>' +
            '</td>' +
            '<td class="col-mobile-more">' +
                '<button type="button" class="btn-mobile-more-fields" onclick="abuAmmarToggleCardDetails(this)" aria-expanded="true">' +
                    '<i class="fa-solid fa-sliders"></i> <span>تفاصيل إضافية (صورة، فئة، وصف)</span> <i class="fa-solid fa-chevron-down chevron-icon"></i>' +
                '</button>' +
            '</td>' +
            '<td class="col-delete">' +
                '<button type="button" onclick="abuAmmarDeleteItemRow(this)" class="btn-delete-row" title="حذف الصنف">' +
                    '<i class="fa-solid fa-trash-can"></i> <span class="mobile-delete-text">حذف الصنف</span>' +
                '</button>' +
            '</td>';

        abuAmmarRenumberRows();
        abuAmmarMarkDirty();

        if (!skipScroll) {
            newRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
            var newTitleInp = newRow.querySelector('input[name="items[' + rowCount + '][title]"]');
            if (newTitleInp) newTitleInp.focus({ preventScroll: true });
        }
        return rowCount;
    }

    /* ========================================================
       Smart Import (AI Image + Quick Text)
       ======================================================== */
    function abuAmmarOpenSmartImportModal() {
        var modal = document.getElementById('abu-ammar-import-modal');
        if (modal) modal.style.display = 'flex';
    }

    function abuAmmarCloseSmartImportModal() {
        var modal = document.getElementById('abu-ammar-import-modal');
        if (modal) modal.style.display = 'none';
    }

    function abuAmmarSwitchImportMode(mode) {
        var isImg = (mode === 'image');
        document.getElementById('import-panel-image').style.display = isImg ? 'block' : 'none';
        document.getElementById('import-panel-text').style.display = isImg ? 'none' : 'block';

        var btnImg = document.getElementById('import-mode-btn-image');
        var btnTxt = document.getElementById('import-mode-btn-text');
        btnImg.style.background = isImg ? '#059669' : '#f1f5f9';
        btnImg.style.color = isImg ? '#fff' : '#334155';
        btnImg.style.border = isImg ? 'none' : '1px solid #cbd5e1';

        btnTxt.style.background = !isImg ? '#0284c7' : '#f1f5f9';
        btnTxt.style.color = !isImg ? '#fff' : '#334155';
        btnTxt.style.border = !isImg ? 'none' : '1px solid #cbd5e1';
    }

    function abuAmmarSetImportStatus(msg, type) {
        var box = document.getElementById('import-status-msg');
        if (!box) return;
        if (!msg) {
            box.style.display = 'none';
            return;
        }
        box.style.display = 'block';
        box.textContent = msg;
        if (type === 'error') {
            box.style.background = '#fef2f2';
            box.style.color = '#991b1b';
            box.style.border = '1px solid #fecaca';
        } else if (type === 'loading') {
            box.style.background = '#eff6ff';
            box.style.color = '#1e40af';
            box.style.border = '1px solid #bfdbfe';
        } else {
            box.style.background = '#ecfdf5';
            box.style.color = '#065f46';
            box.style.border = '1px solid #a7f3d0';
        }
    }

    function abuAmmarHandleImportImageSelect(input) {
        if (!input.files || !input.files[0]) return;
        var file = input.files[0];
        var reader = new FileReader();
        reader.onload = function (e) {
            var img = new Image();
            img.onload = function () {
                var maxDim = 1600;
                var w = img.width;
                var h = img.height;
                if (w > maxDim || h > maxDim) {
                    if (w > h) { h = Math.round(h * maxDim / w); w = maxDim; }
                    else { w = Math.round(w * maxDim / h); h = maxDim; }
                }
                var canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                var ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, w, h);
                ctx.drawImage(img, 0, 0, w, h);
                var dataUrl = canvas.toDataURL('image/jpeg', 0.85);
                abuAmmarImportImageBase64 = dataUrl;
                abuAmmarImportImageMime = 'image/jpeg';

                var prev = document.getElementById('import-image-preview');
                var wrap = document.getElementById('import-image-preview-wrap');
                if (prev && wrap) {
                    prev.src = dataUrl;
                    wrap.style.display = 'block';
                }
                abuAmmarSetImportStatus('تم تجهيز الصورة بنجاح. اضغط "قراءة الأسعار من الصورة بالـ AI".', 'success');
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function abuAmmarParseImageWithAI() {
        if (!abuAmmarImportImageBase64) {
            abuAmmarSetImportStatus('من فضلك اختر صورة قائمة الأسعار أولاً.', 'error');
            return;
        }
        var btn = document.getElementById('btn-parse-image-ai');
        var btnText = document.getElementById('btn-parse-image-ai-text');
        var apiKeyInput = document.getElementById('abu-ammar-gemini-key');
        var apiKey = apiKeyInput ? apiKeyInput.value.trim() : '';

        btn.disabled = true;
        btnText.textContent = 'جاري تحليل الصورة بالذكاء الاصطناعي... ⏳';
        abuAmmarSetImportStatus('جاري قراءة الأصناف والأسعار من الصورة...', 'loading');

        var formData = new FormData();
        formData.append('action', 'abu_ammar_parse_image_menu');
        formData.append('nonce', abuAmmarImportNonce);
        formData.append('image_base64', abuAmmarImportImageBase64);
        formData.append('mime_type', abuAmmarImportImageMime);
        if (apiKey) {
            formData.append('api_key', apiKey);
        }

        fetch(abuAmmarAjaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: formData
        }).then(function (res) {
            return res.text().then(function (txt) {
                var json = null;
                try {
                    json = JSON.parse(txt);
                } catch (e) {
                    throw new Error('استجابة غير متوقعة من السيرفر (HTTP ' + res.status + ').');
                }
                if (!res.ok && (!json || json.success !== false)) {
                    throw new Error('خطأ من السيرفر (HTTP ' + res.status + ').');
                }
                return json;
            });
        }).then(function (json) {
            btn.disabled = false;
            btnText.textContent = 'قراءة الأسعار من الصورة بالـ AI';
            if (!json || !json.success) {
                var msg = (json && json.data && json.data.message) ? json.data.message : 'حدث خطأ أثناء قراءة الصورة.';
                abuAmmarSetImportStatus(msg, 'error');
                return;
            }
            if (apiKeyInput && apiKey) {
                apiKeyInput.value = '';
                apiKeyInput.placeholder = '•••••••• (محفوظ — اتركه فارغاً أو اكتب مفتاح جديد)';
            }
            abuAmmarRenderImportPreview(json.data.items || []);
            abuAmmarSetImportStatus('تم استخراج ' + (json.data.items || []).length + ' صنف من الصورة بنجاح! راجعهم بالأسفل ثم اضغط تطبيق.', 'success');
        }).catch(function (err) {
            btn.disabled = false;
            btnText.textContent = 'قراءة الأسعار من الصورة بالـ AI';
            abuAmmarSetImportStatus('تعذر الاتصال بالسيرفر: ' + err.message, 'error');
        });
    }

    function abuAmmarDeleteGeminiKey() {
        if (!confirm('هل تريد حذف مفتاح Gemini API المحفوظ؟')) return;
        var formData = new FormData();
        formData.append('action', 'abu_ammar_delete_gemini_key');
        formData.append('nonce', abuAmmarImportNonce);

        fetch(abuAmmarAjaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: formData
        }).then(function (res) {
            return res.json();
        }).then(function (json) {
            if (json && json.success) {
                var keyInp = document.getElementById('abu-ammar-gemini-key');
                var delBtn = document.getElementById('btn-delete-gemini-key');
                var badge = document.getElementById('gemini-key-saved-badge');
                if (keyInp) {
                    keyInp.value = '';
                    keyInp.placeholder = 'الصق مفتاح Gemini API هنا (AIza...)';
                }
                if (delBtn) delBtn.style.display = 'none';
                if (badge) badge.style.display = 'none';
                abuAmmarSetImportStatus(json.data.message || 'تم حذف المفتاح.', 'success');
            } else {
                var msg = (json && json.data && json.data.message) ? json.data.message : 'تعذر حذف المفتاح.';
                abuAmmarSetImportStatus(msg, 'error');
            }
        }).catch(function (err) {
            abuAmmarSetImportStatus('تعذر الاتصال بالسيرفر: ' + err.message, 'error');
        });
    }

    function abuAmmarCopyAiPrompt() {
        var promptText = 'اقرأ قائمة أسعار الأسماك من هذه الصورة واكتب كل صنف في سطر منفصل بهذا الشكل فقط بدون مقدمات:\nاسم الصنف | السعر الحالي | السعر القديم إن وجد\nمثال:\nبلطي كبير وسمين | 95 | \nجمبري جامبو | 850 | 1000';
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(promptText).then(function () {
                abuAmmarSetImportStatus('تم نسخ الأمر! ابعت الصورة + الأمر لـ ChatGPT أو Gemini والصق النتيجة هنا.', 'success');
            });
        } else {
            prompt('انسخ النص التالي:', promptText);
        }
    }

    function abuAmmarParseTextInput() {
        var ta = document.getElementById('abu-ammar-import-textarea');
        var raw = ta ? ta.value.trim() : '';
        if (!raw) {
            abuAmmarSetImportStatus('من فضلك اكتب أو الصق قائمة الأسعار أولاً.', 'error');
            return;
        }
        raw = abuAmmarNormalizeDigitsJS(raw);

        if (raw.charAt(0) === '[') {
            try {
                var arr = JSON.parse(raw);
                if (Array.isArray(arr) && arr.length) {
                    abuAmmarRenderImportPreview(arr);
                    abuAmmarSetImportStatus('تم استخراج ' + arr.length + ' صنف من JSON بنجاح!', 'success');
                    return;
                }
            } catch (e) {}
        }

        var lines = raw.split(/\r?\n/);
        var parsed = [];
        lines.forEach(function (line) {
            line = line.trim();
            if (!line) return;

            if (line.indexOf('|') !== -1) {
                var parts = line.split('|').map(function (s) { return s.trim(); });
                if (parts[0] && parts[1]) {
                    parsed.push({
                        title: parts[0],
                        price: parts[1].replace(/[^\d\s\-\/]/g, '').trim() || parts[1],
                        old_price: parts[2] ? parts[2].replace(/[^\d]/g, '') : '',
                        unit: parts[3] || 'ج.م / كيلو',
                        category: abuAmmarDetectCategoryFromTitle(parts[0]),
                        desc: parts[4] || ''
                    });
                    return;
                }
            }

            var oldPrice = '';
            var oldMatch = line.match(/(?:بدل|قبل|كان)\s*(\d+)/);
            if (oldMatch) {
                oldPrice = oldMatch[1];
                line = line.replace(oldMatch[0], '').trim();
            }

            var m = line.match(/^(.+?)[\s:\-–—]+(\d+(?:\s*[\-\/]\s*\d+)*)\s*(?:ج\.?م\.?|جنيه|ج)?\s*$/);
            if (m) {
                var cleanTitle = m[1].replace(/[\(\)\[\]\:\-–—]+$/g, '').trim();
                parsed.push({
                    title: cleanTitle,
                    price: m[2].replace(/\s+/g, ' ').trim(),
                    old_price: oldPrice,
                    unit: 'ج.م / كيلو',
                    category: abuAmmarDetectCategoryFromTitle(cleanTitle),
                    desc: ''
                });
            }
        });

        if (!parsed.length) {
            abuAmmarSetImportStatus('لم نتمكن من استخراج أصناف. اكتب كل صنف وسعره في سطر مثل: بلطي 95', 'error');
            return;
        }
        abuAmmarRenderImportPreview(parsed);
        abuAmmarSetImportStatus('تم استخراج ' + parsed.length + ' صنف. راجع المطابقة بالأسفل ثم اضغط تطبيق.', 'success');
    }

    function abuAmmarGetExistingTableItems() {
        var existing = [];
        document.querySelectorAll('#items-table tbody tr').forEach(function (tr) {
            var titleInp = tr.querySelector('input[name^="items["][name$="[title]"]');
            var priceInp = tr.querySelector('input[name^="items["][name$="[price]"]');
            if (!titleInp) return;
            var m = titleInp.name.match(/^items\[(\d+)\]/);
            if (!m) return;
            existing.push({
                index: m[1],
                title: titleInp.value.trim(),
                normTitle: abuAmmarNormalizeArabic(titleInp.value),
                price: priceInp ? priceInp.value.trim() : ''
            });
        });
        return existing;
    }

    function abuAmmarFindBestMatch(title, existingList, usedTargets) {
        var norm = abuAmmarNormalizeArabic(title);
        if (!norm) return null;

        for (var i = 0; i < existingList.length; i++) {
            if (usedTargets[existingList[i].index]) continue;
            if (existingList[i].normTitle === norm) return existingList[i];
        }
        for (var j = 0; j < existingList.length; j++) {
            if (usedTargets[existingList[j].index]) continue;
            var ex = existingList[j].normTitle;
            if (ex && (ex.indexOf(norm) !== -1 || norm.indexOf(ex) !== -1)) {
                return existingList[j];
            }
        }
        var genericWords = ['سمك', 'اسماك', 'بلدي', 'طازج', 'طازجه', 'كبير', 'وسط', 'صغير', 'ممتاز', 'فاخر', 'سوبر', 'مشوي', 'مقلي', 'بحر', 'كيلو', 'عرض', 'صينيه'];
        var words = norm.split(/\s+/).filter(function (w) { return w.length >= 3; });
        var best = null;
        var bestScore = 0;
        for (var k = 0; k < existingList.length; k++) {
            if (usedTargets[existingList[k].index]) continue;
            var score = 0;
            for (var wi = 0; wi < words.length; wi++) {
                if (existingList[k].normTitle.indexOf(words[wi]) !== -1) {
                    score += (genericWords.indexOf(words[wi]) !== -1) ? 0.2 : 2;
                }
            }
            if (score >= 2 && score > bestScore) {
                bestScore = score;
                best = existingList[k];
            }
        }
        return best;
    }

    function abuAmmarHighlightDuplicateTargets() {
        var counts = {};
        document.querySelectorAll('.import-row-check').forEach(function (chk) {
            if (!chk.checked) return;
            var idx = chk.getAttribute('data-idx');
            var sel = document.querySelector('.import-row-target[data-idx="' + idx + '"]');
            if (sel && sel.value !== '__new__') {
                counts[sel.value] = (counts[sel.value] || 0) + 1;
            }
        });

        var hasDup = false;
        document.querySelectorAll('#import-preview-tbody tr').forEach(function (tr) {
            var chk = tr.querySelector('.import-row-check');
            var sel = tr.querySelector('.import-row-target');
            if (chk && chk.checked && sel && sel.value !== '__new__' && counts[sel.value] > 1) {
                tr.classList.add('import-duplicate-row');
                hasDup = true;
            } else {
                tr.classList.remove('import-duplicate-row');
            }
        });

        var warn = document.getElementById('import-duplicate-warning');
        if (warn) warn.style.display = hasDup ? 'block' : 'none';
    }

    function abuAmmarRenderImportPreview(items) {
        abuAmmarParsedPreviewItems = items;
        var existing = abuAmmarGetExistingTableItems();
        var tbody = document.getElementById('import-preview-tbody');
        var section = document.getElementById('import-preview-section');
        var actions = document.getElementById('import-apply-actions');
        var countEl = document.getElementById('import-preview-count');

        if (!tbody || !section) return;
        tbody.innerHTML = '';
        countEl.textContent = items.length;

        var usedTargets = {};

        items.forEach(function (item, idx) {
            var match = abuAmmarFindBestMatch(item.title, existing, usedTargets);
            if (match) usedTargets[match.index] = true;

            var optionsHtml = '<option value="__new__">➕ إضافة كصنف جديد</option>';
            existing.forEach(function (ex) {
                var sel = (match && match.index === ex.index) ? ' selected' : '';
                optionsHtml += '<option value="' + ex.index + '"' + sel + '>🔄 تحديث: ' + abuAmmarEscapeHtml(ex.title) + ' (' + abuAmmarEscapeHtml(ex.price) + ' ج)</option>';
            });

            var tr = document.createElement('tr');
            tr.style.borderBottom = '1px solid #f1f5f9';
            tr.innerHTML =
                '<td style="padding: 8px; text-align: center;"><input type="checkbox" class="import-row-check" data-idx="' + idx + '" checked onchange="abuAmmarUpdateHideMissingCount()"></td>' +
                '<td style="padding: 8px;"><input type="text" class="import-row-title" data-idx="' + idx + '" value="' + abuAmmarEscapeHtml(item.title) + '" style="width: 100%; padding: 5px 8px; border: 1px solid #cbd5e1; border-radius: 6px; font-weight: bold;"></td>' +
                '<td style="padding: 8px;"><input type="text" class="import-row-price" data-idx="' + idx + '" value="' + abuAmmarEscapeHtml(item.price) + '" style="width: 100%; padding: 5px 8px; border: 1px solid #ea580c; border-radius: 6px; text-align: center; font-weight: 900; color: #ea580c;"></td>' +
                '<td style="padding: 8px;"><input type="text" class="import-row-old" data-idx="' + idx + '" value="' + abuAmmarEscapeHtml(item.old_price || '') + '" style="width: 100%; padding: 5px 8px; border: 1px solid #cbd5e1; border-radius: 6px; text-align: center;"></td>' +
                '<td style="padding: 8px;"><select class="import-row-target" data-idx="' + idx + '" onchange="abuAmmarUpdateHideMissingCount()" style="width: 100%; padding: 5px 8px; border: 1px solid #cbd5e1; border-radius: 6px; font-weight: bold;">' + optionsHtml + '</select></td>';
            tbody.appendChild(tr);
        });

        section.style.display = 'block';
        if (actions) actions.style.display = 'flex';
        abuAmmarUpdateHideMissingCount();
    }

    function abuAmmarUpdateHideMissingCount() {
        abuAmmarHighlightDuplicateTargets();
        var countEl = document.getElementById('import-hide-missing-count');
        if (!countEl) return;
        var existing = abuAmmarGetExistingTableItems();
        var matched = {};
        document.querySelectorAll('.import-row-check').forEach(function (chk) {
            if (!chk.checked) return;
            var idx = chk.getAttribute('data-idx');
            var sel = document.querySelector('.import-row-target[data-idx="' + idx + '"]');
            if (sel && sel.value !== '__new__') {
                matched[sel.value] = true;
            }
        });
        var missing = 0;
        existing.forEach(function (ex) {
            if (!matched[ex.index]) {
                var availInp = document.querySelector('input[name="items[' + ex.index + '][available]"]');
                if (!availInp || availInp.checked) missing++;
            }
        });
        countEl.textContent = missing;
    }

    function abuAmmarApplyImportedItems(saveImmediately) {
        var existingBefore = abuAmmarGetExistingTableItems();
        var checks = document.querySelectorAll('.import-row-check');
        var hideMissing = document.getElementById('import-hide-missing') && document.getElementById('import-hide-missing').checked;
        var matchedTargets = {};
        var updatedCount = 0;
        var addedCount = 0;
        var hiddenCount = 0;

        checks.forEach(function (chk) {
            if (!chk.checked) return;
            var idx = chk.getAttribute('data-idx');
            var orig = abuAmmarParsedPreviewItems[idx] || {};
            var title = document.querySelector('.import-row-title[data-idx="' + idx + '"]').value.trim();
            var price = document.querySelector('.import-row-price[data-idx="' + idx + '"]').value.trim();
            var oldPrice = document.querySelector('.import-row-old[data-idx="' + idx + '"]').value.trim();
            var target = document.querySelector('.import-row-target[data-idx="' + idx + '"]').value;

            if (!title) return;

            if (target !== '__new__') {
                matchedTargets[target] = true;
                var pInp = document.querySelector('input[name="items[' + target + '][price]"]');
                var oInp = document.querySelector('input[name="items[' + target + '][old_price]"]');
                var aInp = document.querySelector('input[name="items[' + target + '][available]"]');
                if (pInp) {
                    pInp.value = price;
                    var pRow = pInp.closest('tr');
                    if (pRow) pRow.classList.add('row-is-updated');
                }
                if (oInp) {
                    oInp.value = oldPrice;
                }
                if (aInp) {
                    aInp.checked = true;
                    var rowEl = aInp.closest('tr');
                    if (rowEl) {
                        rowEl.dataset.available = '1';
                        rowEl.classList.remove('row-is-hidden');
                    }
                }
                updatedCount++;
            } else {
                var newIdx = abuAmmarAddNewRow(true);
                var tInp = document.querySelector('input[name="items[' + newIdx + '][title]"]');
                var npInp = document.querySelector('input[name="items[' + newIdx + '][price]"]');
                var noInp = document.querySelector('input[name="items[' + newIdx + '][old_price]"]');
                var uInp = document.querySelector('input[name="items[' + newIdx + '][unit]"]');
                var dInp = document.querySelector('input[name="items[' + newIdx + '][desc]"]');
                var cSel = document.querySelector('select[name="items[' + newIdx + '][category]"]');

                if (tInp) tInp.value = title;
                if (npInp) npInp.value = price;
                if (noInp) noInp.value = oldPrice;
                if (uInp && orig.unit) uInp.value = orig.unit;
                if (dInp && orig.desc) dInp.value = orig.desc;
                if (cSel && orig.category) {
                    cSel.value = orig.category;
                    var newTr = cSel.closest('tr');
                    if (newTr) newTr.dataset.category = orig.category;
                }
                if (tInp) {
                    abuAmmarSmartDetectImage(tInp, newIdx, { keepCategory: Boolean(orig.category) });
                }
                addedCount++;
            }
        });

        if (hideMissing) {
            existingBefore.forEach(function (ex) {
                if (!matchedTargets[ex.index]) {
                    var availInp = document.querySelector('input[name="items[' + ex.index + '][available]"]');
                    if (availInp && availInp.checked) {
                        availInp.checked = false;
                        var tr = availInp.closest('tr');
                        if (tr) {
                            tr.dataset.available = '0';
                            tr.classList.add('row-is-hidden');
                            tr.classList.remove('row-is-updated');
                        }
                        hiddenCount++;
                    }
                }
            });
        }

        abuAmmarRenumberRows();
        abuAmmarMarkDirty();
        abuAmmarCloseSmartImportModal();

        if (saveImmediately) {
            var form = document.getElementById('abu-ammar-menu-form');
            var saveBtn = document.querySelector('button[name="abu_ammar_save_menu"]');
            if (form && !form.reportValidity()) {
                return;
            }
            if (saveBtn) {
                abuAmmarIsSubmitting = true;
                abuAmmarIsDirty = false;
                saveBtn.click();
                return;
            }
        }

        alert('تم تطبيق التعديلات في الجدول:\n• تحديث: ' + updatedCount + ' صنف\n• إضافة: ' + addedCount + ' صنف جديد\n• إخفاء غير الموجود: ' + hiddenCount + ' صنف\n\nلا تنسَ الضغط على "حفظ كافة الأسعار والتعديلات" لحفظها على الموقع.');
    }

    // Expose functions globally for inline HTML handlers
    window.abuAmmarOpenImageModal = abuAmmarOpenImageModal;
    window.abuAmmarCloseImageModal = abuAmmarCloseImageModal;
    window.abuAmmarSelectImageFromModal = abuAmmarSelectImageFromModal;
    window.abuAmmarSmartDetectImage = abuAmmarSmartDetectImage;
    window.abuAmmarTriggerAutoSuggestRow = abuAmmarTriggerAutoSuggestRow;
    window.abuAmmarTriggerAutoSuggestForModal = abuAmmarTriggerAutoSuggestForModal;
    window.abuAmmarTriggerUploadFromModal = abuAmmarTriggerUploadFromModal;
    window.abuAmmarFilterModalImages = abuAmmarFilterModalImages;
    window.abuAmmarFilterCategory = abuAmmarFilterCategory;
    window.abuAmmarSwitchTab = abuAmmarSwitchTab;
    window.abuAmmarToggleCardDetails = abuAmmarToggleCardDetails;
    window.abuAmmarFitPosterToViewport = abuAmmarFitPosterToViewport;
    window.abuAmmarTogglePosterZoom = abuAmmarTogglePosterZoom;
    window.abuAmmarDownloadMenuImage = abuAmmarDownloadMenuImage;
    window.abuAmmarCopyWhatsAppMenu = abuAmmarCopyWhatsAppMenu;
    window.abuAmmarAddCookingService = abuAmmarAddCookingService;
    window.abuAmmarAddCookingPreset = abuAmmarAddCookingPreset;
    window.abuAmmarUploadImage = abuAmmarUploadImage;
    window.abuAmmarAddNewRow = abuAmmarAddNewRow;
    window.abuAmmarDeleteItemRow = abuAmmarDeleteItemRow;
    window.abuAmmarSetTableFilter = abuAmmarSetTableFilter;
    window.abuAmmarFilterTable = abuAmmarFilterTable;
    window.abuAmmarMarkDirty = abuAmmarMarkDirty;
    window.abuAmmarOpenSmartImportModal = abuAmmarOpenSmartImportModal;
    window.abuAmmarCloseSmartImportModal = abuAmmarCloseSmartImportModal;
    window.abuAmmarSwitchImportMode = abuAmmarSwitchImportMode;
    window.abuAmmarHandleImportImageSelect = abuAmmarHandleImportImageSelect;
    window.abuAmmarParseImageWithAI = abuAmmarParseImageWithAI;
    window.abuAmmarDeleteGeminiKey = abuAmmarDeleteGeminiKey;
    window.abuAmmarCopyAiPrompt = abuAmmarCopyAiPrompt;
    window.abuAmmarParseTextInput = abuAmmarParseTextInput;
    window.abuAmmarUpdateHideMissingCount = abuAmmarUpdateHideMissingCount;
    window.abuAmmarApplyImportedItems = abuAmmarApplyImportedItems;
})();
