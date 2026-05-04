<?php
// Вкладка: Текст

// Поле для русского текста
function ccc_field_popup_text_ru() {
    $options = get_option('ccc_settings');
    $message = $options['message'] ?? '';

    wp_editor($message, 'message', [
        'textarea_name' => 'ccc_settings[message]',
        'textarea_rows' => 10,
        'media_buttons' => false,
        'tinymce'       => true,
        'quicktags'     => true,
    ]);
}

// Поле для английского текста
function ccc_field_popup_text_en() {
    $options = get_option('ccc_settings');
    $messageEN = $options['messageEN'] ?? '';

    wp_editor($messageEN, 'messageEN', [
        'textarea_name' => 'ccc_settings[messageEN]',
        'textarea_rows' => 10,
        'media_buttons' => false,
        'tinymce'       => true,
        'quicktags'     => true,
    ]);
}
