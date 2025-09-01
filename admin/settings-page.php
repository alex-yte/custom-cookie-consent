<?php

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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabs = document.querySelectorAll('.js-tab-nav a');
            const contents = document.querySelectorAll('.js-tab-content');

            // Восстановление активной вкладки из localStorage или установка по умолчанию
            const activeTab = localStorage.getItem('ccc_active_tab') || 'general';

            function activateTab(tabName) {
                tabs.forEach(t => {
                    const isActive = t.getAttribute('data-tab') === tabName;
                    t.classList.toggle('nav-tab-active', isActive);
                });

                contents.forEach(c => {
                    c.style.display = c.getAttribute('data-tab') === tabName ? 'block' : 'none';
                });
            }

            activateTab(activeTab); // Показ нужной вкладки

            tabs.forEach(tab => {
                tab.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = this.getAttribute('data-tab');
                    localStorage.setItem('ccc_active_tab', target);
                    activateTab(target);
                });
            });
        });
    </script>

    <?php
}

function ccc_register_settings() {
    register_setting('ccc_settings_group', 'ccc_settings');

    // Вкладка: Общие
    add_settings_section('ccc_general_section', '', null, 'ccc_settings_general');
    add_settings_field('position', 'Положение', 'ccc_field_position', 'ccc_settings_general', 'ccc_general_section');
    add_settings_field('btn_position', 'Положение кнопки', 'ccc_button_position', 'ccc_settings_general', 'ccc_general_section');
    add_settings_field('popup_width', 'Ширина попапа', 'ccc_field_width', 'ccc_settings_general', 'ccc_general_section');
    add_settings_field('popup_padding', 'Внутренние отступы', 'ccc_field_padding', 'ccc_settings_general', 'ccc_general_section');
    add_settings_field('background_color', 'Фон попапа', 'ccc_field_bg', 'ccc_settings_general', 'ccc_general_section');
    add_settings_field('border_width', 'Толщина рамки', 'ccc_border_width', 'ccc_settings_general', 'ccc_general_section');
    add_settings_field('border_color', 'Цвет рамки', 'ccc_border_color', 'ccc_settings_general', 'ccc_general_section');
    add_settings_field('animation', 'Анимация', 'ccc_field_animation', 'ccc_settings_general', 'ccc_general_section');

    // Вкладка: Текст
    add_settings_section('ccc_text_section', '', null, 'ccc_settings_text');
    add_settings_field('message', 'Текст попапа', 'ccc_field_popup_text', 'ccc_settings_text', 'ccc_text_section');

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

function ccc_field_position() {
    $options = get_option('ccc_settings');
    $position = $options['position'] ?? 'bottom';
    ?>
    <select name="ccc_settings[position]">
        <option value="bottom" <?= selected($position, 'bottom'); ?>>Внизу</option>
        <option value="center" <?= selected($position, 'center'); ?>>В центре</option>
    </select>
    <?php
}
function ccc_button_position() {
    $options = get_option('ccc_settings');
    $btn_position = $options['btn_position'] ?? 'right';
    ?>
    <select name="ccc_settings[btn_position]">
        <option value="bottom" <?= selected($btn_position, 'bottom'); ?>>Под текстом</option>
        <option value="right" <?= selected($btn_position, 'right'); ?>>Справа от текста</option>
    </select>
    <?php
}

function ccc_field_width() {
    $options = get_option('ccc_settings');
    $width = $options['popup_width'] ?? '100vw';
    ?>
    <select name="ccc_settings[popup_width]">
        <option value="auto" <?= selected($width, 'auto'); ?>>Авто</option>
        <option value="100vw" <?= selected($width, '100vw'); ?>>Полная ширина</option>
    </select>
    <?php
}

function ccc_field_padding() {
    $options = get_option('ccc_settings');
    $padding = $options['popup_padding'] ?? '20px';
    ?>
    <input type="text" name="ccc_settings[popup_padding]" value="<?= esc_attr($padding); ?>" placeholder="Например: 20px" />
    <?php
}

function ccc_field_bg() {
    $options = get_option('ccc_settings');
    ?>
    <input type="text" name="ccc_settings[background_color]" value="<?= esc_attr($options['background_color'] ?? ''); ?>" />
    <?php
}

function ccc_border_width() {
    $options = get_option('ccc_settings');
    ?>
    <input type="text" name="ccc_settings[border_width]" value="<?= esc_attr($options['border_width'] ?? '0px'); ?>" placeholder="Например: 0px" />
    <?php
}

function ccc_border_color() {
    $options = get_option('ccc_settings');
    ?>
    <input type="text" name="ccc_settings[border_color]" value="<?= esc_attr($options['border_color'] ?? '#000000'); ?>" />
    <?php
}

function ccc_field_animation() {
    $options = get_option('ccc_settings');
    $animation = $options['animation'] ?? 'on';
    ?>
    <select name="ccc_settings[animation]">
        <option value="on" <?= selected($animation, 'on'); ?>>Вкл</option>
        <option value="off" <?= selected($animation, 'off'); ?>>Выкл</option>
    </select>
    <?php
}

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

function ccc_field_buttons_settings() {
    $options = get_option('ccc_settings');
    ?>
    <label>Скругление кнопок:
        <input type="text" name="ccc_settings[button_round]" value="<?= esc_attr($options['button_round'] ?? '0px'); ?>" placeholder="0px" />
    </label><br><br>
    <label>Цвет бордера:
        <input type="text" name="ccc_settings[button_border_color]" value="<?= esc_attr($options['button_border_color'] ?? '#000000'); ?>" />
    </label><br><br>
    <label>Толщина бордера:
        <input type="text" name="ccc_settings[button_border_width]" value="<?= esc_attr($options['button_border_width'] ?? '0px'); ?>" />
    </label><br><br>
    <label>Цвет фона:
        <input type="text" name="ccc_settings[button_background]" value="<?= esc_attr($options['button_background'] ?? '#000000'); ?>" />
    </label><br><br>
    <label>Цвет текста:
        <input type="text" name="ccc_settings[button_text_color]" value="<?= esc_attr($options['button_text_color'] ?? '#ffffff'); ?>" />
    </label><br><br>
    <label>Размер шрифта:
        <input type="text" name="ccc_settings[button_font_size]" value="<?= esc_attr($options['button_font_size'] ?? '16px'); ?>" />
    </label><br><br>
    <label>Жирность шрифта:
        <input type="number" name="ccc_settings[button_font_weight]" value="<?= esc_attr($options['button_font_weight'] ?? '100'); ?>" />
    </label><br><br>
    <label>Отступы кнопки:
        <input type="text" name="ccc_settings[button_padding]" value="<?= esc_attr($options['button_padding'] ?? '.5rem 1rem'); ?>" placeholder="Например: .5rem 1rem" />

    </label>
    <?php
}

function ccc_field_popup_text() {
    $options = get_option('ccc_settings');
    $message = $options['message'] ?? '';

    wp_editor($message, 'message', [
        'textarea_name' => 'ccc_settings[message]',
        'textarea_rows' => 10,
        'media_buttons' => false,
        'tinymce' => true,
        'quicktags' => true,
    ]);
}

add_filter('pre_update_option_ccc_settings', 'ccc_merge_settings_before_save', 10, 2);
function ccc_merge_settings_before_save($new_value, $old_value) {
    return array_merge((array) $old_value, (array) $new_value);
}
