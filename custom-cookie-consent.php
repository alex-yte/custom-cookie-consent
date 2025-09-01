<?php
/*
Plugin Name: Custom Cookie Consent
Description: Показывает настраиваемый попап с согласием на использование куки.
Version: 2.2.4
Author: Denis
*/

defined('ABSPATH') or die('No script kiddies please!');

function ccc_enqueue_assets() {
    wp_enqueue_script('ccc-script', plugin_dir_url(__FILE__) . 'assets/js/popup.js', array(), false, true);

    $options = get_option('ccc_settings');
    wp_localize_script('ccc-script', 'ccc_settings', $options);
}
add_action('wp_enqueue_scripts', 'ccc_enqueue_assets');


function ccc_add_popup_html() {

    if (isset($_COOKIE['cookie_consent'])) {
        return; // Не показываем попап
    }


    $options = get_option('ccc_settings');
    $popup_text = $options['message'] ?? '<p>Для корректной работы сайт использует метрические системы, такие как Яндекс.Метрика, а также cookie-файлы. Продолжая использование сайта, Вы даете свое согласие на это. Подробнее в <a href="/privacy-policy" target="_blank">Политике Конфиденциальности</a>.</p>';
    ?>

    <style>

        #cookie-popup {
            width: <?php echo esc_attr($options['popup_width']); ?>;
            background-color: <?php echo esc_attr($options['background_color']); ?>;
            padding: <?php echo esc_attr($options['popup_padding'] ?? '10px'); ?>;
            font-size: <?php echo esc_attr($options['font_size'] ?? '16px'); ?>;
            font-weight: <?php echo esc_attr($options['font_weight'] ?? '100'); ?>;
            border: <?php echo esc_attr($options['border_width'] ?? '1px'); ?> solid <?php echo esc_attr($options['border_color'] ?? '#cccccc'); ?>;
			position: fixed;
			left: 50%;
			transform: translateX(-50%);
			color: <?php echo esc_attr($options['text_color'] ?? '#000000'); ?>;
			border-radius: 10px;
			z-index: 9999;
            letter-spacing: <?php echo esc_attr($options['letter_spacing'] ?? 'inherit'); ?>;
            line-height: <?php echo esc_attr($options['line_height'] ?? '1.5'); ?>;
            font-family: <?php echo esc_attr($options['font_family'] ?? 'Arial, monospace'); ?>;
            <?php echo esc_attr($options['animation'] ?? 'on') == 'on' ? 'animation: moveUp 0.5s ease-in-out;' : '' ?>
            <?php echo esc_attr($options['btn_position'] ?? 'bottom') == 'right' ?
                'display: flex;
                justify-content: center;
                align-items: center;
                gap: 10px;' :
                ''
            ?>
        }
        @keyframes moveUp {
            from {
                transform: translate(-50%, 100%);
            }
            to {
                transform: translate(-50%, 0);
            }
        }
        #cookie-popup p {
            margin: 0;
            padding: 0;
            margin-bottom: <?php
                echo esc_attr(($options['btn_position'] ?? 'bottom') === 'right'
                    ? '0'
                    : ($options['popup_padding'] ?? '10px'));
            ?>;
        }

		#cookie-popup.bottom {
			bottom: 0px;
		}
		#cookie-popup.center {
			top: 50%;
			transform: translate(-50%, -50%);
            <?php echo esc_attr($options['animation'] ?? 'on') == 'on' ? 'animation: moveUpToCenter 0.5s ease-in-out;' : '' ?>;
		}
        @keyframes moveUpToCenter {
            from {
                transform: translate(-50%, 150%);
            }
            to {
                transform: translate(-50%, -50%);
            }
        }
        #cookie-popup a{
			color: inherit;
			font-size: inherit;
			font-weight: inherit;
            text-decoration: underline !important;
        }
		#cookie-popup button {
			font-family: inherit;
            padding: <?php echo esc_attr($options['button_padding'] ?? '10px 20px'); ?>;
		}
        @media screen and (max-width: 768px) {
            #cookie-popup {
                width: 100%;
                padding: 10px;
                gap: 5px;
            }
        }
        #accept-cookie{
            border-radius: <?php echo esc_attr($options['button_round']); ?>;
            border: <?php echo esc_attr($options['button_border_width'] ?? '0px'); ?> solid <?php echo esc_attr($options['button_border_color']); ?>;
            background-color: <?php echo esc_attr($options['button_background']); ?>;
            color: <?php echo esc_attr($options['button_text_color']); ?>;
            font-size: <?php echo esc_attr($options['button_font_size']); ?>;
            font-weight: <?php echo esc_attr($options['button_font_weight']); ?>;
        }
    </style>
    <div id="cookie-popup" class="cookie-popup <?php echo esc_attr($options['position'] ?? 'bottom'); ?>">

        <?php echo wp_kses_post(wpautop($popup_text)); ?>

        <button id="accept-cookie">
            Принять
        </button>
    </div>
    <?php
}


add_action('wp_footer', 'ccc_add_popup_html');

require_once plugin_dir_path(__FILE__) . 'admin/settings-page.php';

register_activation_hook(__FILE__, 'ccc_initialize_settings');

function ccc_initialize_settings() {
    $defaults = [
        'position' => 'bottom',
        'btn_position' => 'right', // Положение кнопки
        'animation' => 'on', // Анимация появления попапа
        'popup_width' => 'auto',
        'popup_padding' => '20px',
        'background_color' => '#ffffff',
        'border_width' => '1px',
        'border_color' => '#cccccc',

        'font_family' => 'Arial, monospace',
        'font_size' => '16px',
        'text_color' => '#000000',
        'font_weight' => '400',
        'letter_spacing' => 'inherit', // Межбуквенный интервал
        'line_height' => '1', // Высота строки

        'button_round' => '4px',
        'button_border_color' => '#cccccc',
        'button_background' => '#0073aa',
        'button_text_color' => '#ffffff',
        'button_font_size' => '14px',
        'button_font_weight' => '600',
        'button_padding' => '.5rem 1rem',

        'message' => 'Для корректной работы сайт использует метрические системы, такие как Яндекс.Метрика, а также cookie-файлы. Продолжая использование сайта, Вы даете свое согласие на это. Подробнее в <a href="/privacy-policy" target="_blank" rel="noopener">Политике Конфиденциальности</a>.',
    ];

    $current = get_option('ccc_settings');

    // Если настроек нет совсем — это первая активация
    if (!is_array($current)) {
        update_option('ccc_settings', $defaults);
    } else {
        // Обновление (например, после новой версии плагина) — подставить недостающие ключи
        $merged = array_merge($defaults, $current);
        update_option('ccc_settings', $merged);
    }
}
