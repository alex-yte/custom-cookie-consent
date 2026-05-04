<?php

// Подключение файлов вкладок
require_once plugin_dir_path(__FILE__) . 'tabs/general.php';
require_once plugin_dir_path(__FILE__) . 'tabs/design.php';
require_once plugin_dir_path(__FILE__) . 'tabs/buttons.php';
require_once plugin_dir_path(__FILE__) . 'tabs/text.php';

// Регистрация страницы настроек в админке
add_action('admin_menu', function () {
    add_options_page(
        'Cookie Popup',
        'Cookie Popup',
        'manage_options',
        'ccc_settings',
        'ccc_settings_page'
    );
});

// Подключение скриптов и стилей для страницы настроек
add_action('admin_enqueue_scripts', function ($hook_suffix) {
    if ($hook_suffix === 'settings_page_ccc_settings') {
        wp_enqueue_script('ccc-tabs', plugin_dir_url(__FILE__) . 'script/tabs.js', ['jquery'], null, true);
    }
});

add_action('admin_init', 'ccc_register_settings');

function ccc_settings_page() {
    ?>
    <div class="wrap">
        <h1>Настройки Cookie Popup</h1>

        <!-- Навигация по вкладкам -->
        <h2 class="nav-tab-wrapper js-tab-nav">
            <a href="#" data-tab="general" class="nav-tab nav-tab-active">Общие</a>
            <a href="#" data-tab="design" class="nav-tab">Настройки текста</a>
            <a href="#" data-tab="buttons" class="nav-tab">Настройки кнопок</a>
            <a href="#" data-tab="text" class="nav-tab">Текст</a>
        </h2>

        <form method="post" action="options.php">
            <?php settings_fields('ccc_settings_group'); ?>

            <div class="js-tab-content" data-tab="general">
                <?php do_settings_sections('ccc_settings_general'); ?>
            </div>
            <div class="js-tab-content" data-tab="design" style="display: none;">
                <?php do_settings_sections('ccc_settings_design'); ?>
            </div>
            <div class="js-tab-content" data-tab="buttons" style="display: none;">
                <?php do_settings_sections('ccc_settings_buttons'); ?>
            </div>
            <div class="js-tab-content" data-tab="text" style="display: none;">
                <?php do_settings_sections('ccc_settings_text'); ?>
            </div>

            <?php submit_button(); ?>
        </form>
    </div>

    <style>
        .js-tab-content {
            margin-top: 20px;
        }
    </style>
    <?php
}

function ccc_register_settings() {
    register_setting('ccc_settings_group', 'ccc_settings');

    // Вкладка: Общие
    add_settings_section('ccc_general_section', '', null, 'ccc_settings_general');
    // add_settings_field('position', 'Положение окна', 'ccc_field_position', 'ccc_settings_general', 'ccc_general_section');
    // add_settings_field('btn_position', 'Положение кнопки', 'ccc_button_position', 'ccc_settings_general', 'ccc_general_section');
    // add_settings_field('popup_width', 'Ширина попапа', 'ccc_field_width', 'ccc_settings_general', 'ccc_general_section');
    // add_settings_field('popup_padding', 'Внутренние отступы', 'ccc_field_padding', 'ccc_settings_general', 'ccc_general_section');
    // add_settings_field('background_color', 'Фон попапа', 'ccc_field_bg', 'ccc_settings_general', 'ccc_general_section');
    // add_settings_field('border_width', 'Толщина рамки', 'ccc_border_width', 'ccc_settings_general', 'ccc_general_section');
    // add_settings_field('border_color', 'Цвет рамки', 'ccc_border_color', 'ccc_settings_general', 'ccc_general_section');
    // add_settings_field('animation', 'Анимация', 'ccc_field_animation', 'ccc_settings_general', 'ccc_general_section');
    add_settings_field('general_settings', 'Общие настройки', 'ccc_field_general_settings', 'ccc_settings_general', 'ccc_general_section');

    // Вкладка: Текст
    add_settings_section('ccc_text_section', '', null, 'ccc_settings_text');
    add_settings_field('message', 'Текст попапа (RU)', 'ccc_field_popup_text_ru', 'ccc_settings_text', 'ccc_text_section');
    add_settings_field('messageEN', 'Текст попапа (EN)', 'ccc_field_popup_text_en', 'ccc_settings_text', 'ccc_text_section');


    // Вкладка: Настройки текста
    add_settings_section('ccc_design_section', '', null, 'ccc_settings_design');
    add_settings_field('font_family', 'Шрифт текста', 'ccc_field_font_family', 'ccc_settings_design', 'ccc_design_section');
    add_settings_field('font_size', 'Размер шрифта', 'ccc_field_font_size', 'ccc_settings_design', 'ccc_design_section');
    add_settings_field('text_color', 'Цвет текста', 'ccc_field_text_color', 'ccc_settings_design', 'ccc_design_section');
    add_settings_field('font_weight', 'Жирность текста', 'ccc_field_font_weight', 'ccc_settings_design', 'ccc_design_section');
    add_settings_field('letter_spacing', 'Межбуквенный интервал', 'ccc_field_letter_spacing', 'ccc_settings_design', 'ccc_design_section');
    add_settings_field('line_height', 'Высота строки', 'ccc_field_line_height', 'ccc_settings_design', 'ccc_design_section');

    // Вкладка: Настройки кнопок
    add_settings_section('ccc_buttons_section', '', null, 'ccc_settings_buttons');
    add_settings_field('buttons_settings', 'Настройки кнопок', 'ccc_field_buttons_settings', 'ccc_settings_buttons', 'ccc_buttons_section');
}



add_filter('pre_update_option_ccc_settings', 'ccc_merge_settings_before_save', 10, 2);
function ccc_merge_settings_before_save($new_value, $old_value) {
    return array_merge((array) $old_value, (array) $new_value);
}
