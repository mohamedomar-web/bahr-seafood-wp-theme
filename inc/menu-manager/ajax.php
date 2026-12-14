<?php
/**
 * Asmak Abu Ammar - AJAX Handlers (Gemini Vision AI Menu Parser & Key Management)
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Extract Menu Items & Prices from an Uploaded Image via Gemini Vision API
 */
function abu_ammar_ajax_parse_image_menu()
{
    check_ajax_referer('abu_ammar_smart_import', 'nonce');

    if (!current_user_can('manage_options')) {
        wp_send_json_error(array('message' => 'صلاحيات غير كافية لتنفيذ هذا الإجراء.'));
    }

    if (defined('ABU_AMMAR_GEMINI_API_KEY') && ABU_AMMAR_GEMINI_API_KEY !== '') {
        $api_key = (string) ABU_AMMAR_GEMINI_API_KEY;
    } else {
        $submitted_key = isset($_POST['api_key']) ? sanitize_text_field(wp_unslash($_POST['api_key'])) : '';
        if (!empty($submitted_key)) {
            update_option('abu_ammar_gemini_api_key', $submitted_key, false);
            $api_key = $submitted_key;
        } else {
            $api_key = (string) get_option('abu_ammar_gemini_api_key', '');
        }
    }

    if (empty($api_key)) {
        wp_send_json_error(array('message' => 'من فضلك أدخل مفتاح Gemini API المجاني أولاً (أو استخدم تبويب الاستيراد بالنص بدون مفتاح).'));
    }

    $raw_image = isset($_POST['image_base64']) ? wp_unslash($_POST['image_base64']) : '';
    $mime_type = isset($_POST['mime_type']) ? sanitize_text_field(wp_unslash($_POST['mime_type'])) : 'image/jpeg';

    if (strpos($raw_image, 'base64,') !== false) {
        $raw_image = substr($raw_image, strpos($raw_image, 'base64,') + 7);
    }
    $raw_image = preg_replace('/\s+/', '', (string) $raw_image);

    $allowed_mimes = array('image/jpeg', 'image/png', 'image/webp');
    if (!in_array($mime_type, $allowed_mimes, true)) {
        $mime_type = 'image/jpeg';
    }

    if (empty($raw_image)) {
        wp_send_json_error(array('message' => 'لم يتم استلام بيانات الصورة.'));
    }

    $max_base64_bytes = 8 * 1024 * 1024;
    if (strlen($raw_image) > $max_base64_bytes) {
        wp_send_json_error(array('message' => 'حجم الصورة كبير جداً. من فضلك اختر صورة أصغر من 6 ميجابايت.'));
    }

    if (base64_decode($raw_image, true) === false) {
        wp_send_json_error(array('message' => 'بيانات الصورة غير صالحة. جرب اختيار الصورة مرة أخرى.'));
    }

    $existing_items = function_exists('abu_ammar_get_menu_items') ? abu_ammar_get_menu_items() : array();
    $known_titles   = array();
    foreach ($existing_items as $ex) {
        if (!empty($ex['title'])) {
            $known_titles[] = $ex['title'];
        }
    }
    $known_hint = !empty($known_titles) ? ("\nأسماء الأصناف الموجودة حالياً في المنيو للمساعدة في التطابق: " . implode('، ', $known_titles) . ".\n") : '';

    $prompt = "أنت خبير في قراءة قوائم أسعار محلات الأسماك المصرية (سواء مكتوبة بخط اليد، أو صورة مصممة، أو لقطة شاشة من واتساب/فيسبوك).\n"
        . "اقرأ الصورة بدقة واستخرج كل أصناف الأسماك والمأكولات البحرية والأطباق الجانبية وأسعارها.\n"
        . "قواعد مهمة جداً:\n"
        . "1. اقرأ الأرقام بدقة وحوّل الأرقام العربية (٠١٢٣٤٥٦٧٨٩) إلى إنجليزية (0123456789).\n"
        . "2. لو الصنف له نطاق سعرين مثل 190-400 أو 200 / 250 اكتبه كما هو في price (مثلاً \"190 - 400\").\n"
        . "3. لو يوجد سعر قديم مشطوب عليه أو مكتوب (بدل X) ضعه في old_price والسعر الجديد في price؛ وإذا لم يوجد سعر قديم اجعل old_price نصاً فارغاً \"\" (ولا تكتب null أو لا يوجد).\n"
        . "4. تجاهل أرقام التليفونات (مثل 010... أو 012...) وتجاهل عناوين المحل وأسعار التسوية العامة (مثل قلي/شوي/سنجاري) ولا تضفها كأصناف سمك.\n"
        . "5. إذا طابق الصنف في الصورة أحد الأسماء الموجودة في القائمة التالية، استخدم اسمه المطابق قدر الإمكان؛ وإذا كان صنفاً جديداً اكتب اسمه الواضح كما في الصورة."
        . $known_hint;

    $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';

    $response = wp_remote_post($endpoint, array(
        'timeout' => 55,
        'headers' => array(
            'Content-Type'   => 'application/json',
            'x-goog-api-key' => $api_key,
        ),
        'body'    => wp_json_encode(array(
            'contents' => array(
                array(
                    'parts' => array(
                        array('text' => $prompt),
                        array(
                            'inline_data' => array(
                                'mime_type' => $mime_type,
                                'data'      => $raw_image,
                            ),
                        ),
                    ),
                ),
            ),
            'generationConfig' => array(
                'temperature'      => 0.0,
                'thinkingConfig'   => array('thinkingBudget' => 0),
                'responseMimeType' => 'application/json',
                'responseSchema'   => array(
                    'type'  => 'ARRAY',
                    'items' => array(
                        'type'       => 'OBJECT',
                        'properties' => array(
                            'title'     => array(
                                'type'        => 'STRING',
                                'description' => 'اسم الصنف بالعربية كما في الصورة أو مطابقاً للقائمة',
                            ),
                            'price'     => array(
                                'type'        => 'STRING',
                                'description' => 'السعر الحالي بالأرقام الإنجليزية فقط أو نطاق مثل 190 - 400',
                            ),
                            'old_price' => array(
                                'type'        => 'STRING',
                                'description' => 'السعر القديم المشطوب عليه إن وجد، أو نص فارغ "" إذا لم يوجد',
                            ),
                            'unit'      => array(
                                'type'        => 'STRING',
                                'description' => 'وحدة البيع مثل ج.م / كيلو أو ج.م / علبة',
                            ),
                            'category'  => array(
                                'type' => 'STRING',
                                'enum' => abu_ammar_get_allowed_categories(),
                            ),
                            'desc'      => array(
                                'type'        => 'STRING',
                                'description' => 'وصف مختصر للصنف إن وجد، أو نص فارغ ""',
                            ),
                        ),
                        'required' => array('title', 'price', 'category'),
                    ),
                ),
            ),
        )),
    ));

    if (is_wp_error($response)) {
        wp_send_json_error(array('message' => 'تعذر الاتصال بخدمة Gemini: ' . $response->get_error_message()));
    }

    $code = wp_remote_retrieve_response_code($response);
    $body = json_decode(wp_remote_retrieve_body($response), true);

    if ($code < 200 || $code >= 300) {
        $err_msg = !empty($body['error']['message']) ? $body['error']['message'] : ('HTTP ' . $code);
        wp_send_json_error(array('message' => 'خطأ من Gemini API: ' . $err_msg));
    }

    $candidate     = isset($body['candidates'][0]) && is_array($body['candidates'][0]) ? $body['candidates'][0] : array();
    $finish_reason = isset($candidate['finishReason']) ? $candidate['finishReason'] : '';

    if ($finish_reason === 'SAFETY' || $finish_reason === 'RECITATION') {
        wp_send_json_error(array('message' => 'تم رفض تحليل الصورة بواسطة سياسات الأمان في Gemini. جرب صورة أخرى أو استخدم الاستيراد بالنص.'));
    }

    $text_out = '';
    if (!empty($candidate['content']['parts']) && is_array($candidate['content']['parts'])) {
        foreach ($candidate['content']['parts'] as $part) {
            if (!empty($part['thought'])) {
                continue;
            }
            if (isset($part['text']) && is_string($part['text'])) {
                $text_out .= $part['text'];
            }
        }
    }

    $text_out = trim($text_out);
    $text_out = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', $text_out);
    $decoded  = json_decode($text_out, true);

    if (is_array($decoded) && isset($decoded['items']) && is_array($decoded['items'])) {
        $decoded = $decoded['items'];
    }

    if (!is_array($decoded)) {
        if ($finish_reason === 'MAX_TOKENS') {
            wp_send_json_error(array('message' => 'القائمة في الصورة طويلة جداً وانقطع الرد. جرب تقسيمها على صورتين أو استخدم الاستيراد بالنص.'));
        }
        wp_send_json_error(array('message' => 'لم نتمكن من قراءة القائمة من الصورة بشكل صحيح. جرب صورة أوضح أو استخدم الاستيراد بالنص.'));
    }

    $allowed_cats = abu_ammar_get_allowed_categories();
    $clean        = array();

    foreach ($decoded as $row) {
        if (!is_array($row) || empty($row['title'])) {
            continue;
        }
        $cat = isset($row['category']) ? sanitize_text_field($row['category']) : 'fish';
        if (!in_array($cat, $allowed_cats, true)) {
            $cat = 'fish';
        }

        $price     = sanitize_text_field(abu_ammar_normalize_digits(isset($row['price']) ? $row['price'] : ''));
        $old_price = sanitize_text_field(abu_ammar_normalize_digits(isset($row['old_price']) ? $row['old_price'] : ''));

        if ($old_price === '' || !preg_match('/\d/', $old_price) || $old_price === '0' || $old_price === $price) {
            $old_price = '';
        }

        $clean[] = array(
            'title'     => sanitize_text_field($row['title']),
            'price'     => $price,
            'old_price' => $old_price,
            'unit'      => !empty($row['unit']) ? sanitize_text_field($row['unit']) : 'ج.م / كيلو',
            'category'  => $cat,
            'desc'      => isset($row['desc']) ? sanitize_text_field($row['desc']) : '',
        );
    }

    if (empty($clean)) {
        wp_send_json_error(array('message' => 'لم يتم العثور على أصناف وأسعار واضحة داخل الصورة.'));
    }

    wp_send_json_success(array(
        'items'     => $clean,
        'key_saved' => true,
    ));
}

/**
 * Delete Saved Gemini API Key from Database
 */
function abu_ammar_ajax_delete_gemini_key()
{
    check_ajax_referer('abu_ammar_smart_import', 'nonce');

    if (!current_user_can('manage_options')) {
        wp_send_json_error(array('message' => 'صلاحيات غير كافية لتنفيذ هذا الإجراء.'));
    }

    if (defined('ABU_AMMAR_GEMINI_API_KEY') && ABU_AMMAR_GEMINI_API_KEY !== '') {
        wp_send_json_error(array('message' => 'المفتاح مُعرّف داخل ملف wp-config.php ولا يمكن حذفه من لوحة التحكم.'));
    }

    delete_option('abu_ammar_gemini_api_key');

    wp_send_json_success(array('message' => 'تم حذف مفتاح Gemini المحفوظ بنجاح.'));
}
