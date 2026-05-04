<?php
// Вкладка: Настройки текста

function ccc_field_text_color() {
    $options = get_option('ccc_settings');
    ?>
    <input type="text" name="ccc_settings[text_color]" value="<?= esc_attr($options['text_color'] ?? ''); ?>" />
    <?php
}

function ccc_field_font_family() {
    $options = get_option('ccc_settings');
    ?>
    <input type="text" name="ccc_settings[font_family]" value="<?= esc_attr($options['font_family'] ?? ''); ?>" placeholder="Например: Arial, sans-serif" />
    <?php
}

function ccc_field_font_size() {
    $options = get_option('ccc_settings');
    ?>
    <input type="text" name="ccc_settings[font_size]" value="<?= esc_attr($options['font_size'] ?? ''); ?>" placeholder="Например: 16px" />
    <?php
}

function ccc_field_font_weight() {
    $options = get_option('ccc_settings');
    ?>
    <input type="number" name="ccc_settings[font_weight]" value="<?= esc_attr($options['font_weight'] ?? ''); ?>" placeholder="Например: 100" />
    <?php
}

function ccc_field_letter_spacing() {
    $options = get_option('ccc_settings');
    ?>
    <input type="text" name="ccc_settings[letter_spacing]" value="<?= esc_attr($options['letter_spacing'] ?? ''); ?>" placeholder="Например: 1.2px" />
    <?php
}

function ccc_field_line_height() {
    $options = get_option('ccc_settings');
    ?>
    <input type="text" name="ccc_settings[line_height]" value="<?= esc_attr($options['line_height'] ?? ''); ?>" placeholder="Например: 1.5" />
    <?php
}
