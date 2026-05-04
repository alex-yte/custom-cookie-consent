<?php
/*
Plugin Name: Custom Cookie Consent
Description: Показывает настраиваемый попап с согласием на использование куки.
Version: 2.2.6.2
Author: Denis
*/

defined('ABSPATH') or die('No script kiddies please!');

function ccc_enqueue_assets()
{
    wp_enqueue_script('ccc-script', plugin_dir_url(__FILE__) . 'assets/js/popup.js', array(), false, true);

    $options = get_option('ccc_settings');
    wp_localize_script('ccc-script', 'ccc_settings', $options);
}
add_action('wp_enqueue_scripts', 'ccc_enqueue_assets');


function ccc_add_popup_html()
{

    if (isset($_COOKIE['cookie_consent'])) {
        return; // Не показываем попап
    }


    $options = get_option('ccc_settings');
    $page_url = $_SERVER['REQUEST_URI'] ?? '';
    //if /en/ in url show english message
    if (strpos($page_url, '/en/') !== false) {
        $popup_text = $options['messageEN'] ?? '<p>For the proper functioning of the site, it uses metric systems such as Yandex.Metrica, as well as cookies. By continuing to use the site, you give your consent to this. More details in the <a href="/en/privacy-policy" target="_blank">Privacy Policy</a>.</p>';
    } else {
        $popup_text = $options['message'] ?? '<p>Для корректной работы сайт использует метрические системы, такие как Яндекс.Метрика, а также cookie-файлы. Продолжая использование сайта, Вы даете свое согласие на это. Подробнее в <a href="/privacy-policy" target="_blank">Политике Конфиденциальности</a>.</p>';
    }
?>

    <style>
        #cookie-popup {
            width:
                <?php
                echo esc_attr($options['popup_width'] ?? '100vw') != 'custom' ?
                    esc_attr($options['popup_width']) :
                    esc_attr($options['custom_width']);
                ?>;
            background-color: <?php echo esc_attr($options['background_color']); ?>;
            padding: <?php echo esc_attr($options['popup_padding'] ?? '10px'); ?>;
            font-size: <?php echo esc_attr($options['font_size'] ?? '16px'); ?>;
            font-weight: <?php echo esc_attr($options['font_weight'] ?? '100'); ?>;
            border:
                <?php
                    echo esc_attr($options['border_width'] ?? '1px'); ?>
                    solid
                    <?php echo esc_attr($options['border_color'] ?? '#cccccc');
                ?>;
            position: fixed;
            left: 50%;
            transform: translateX(-50%);
            color:
                <?php
                    echo esc_attr($options['text_color'] ?? '#000000');
                ?>;
            border-radius: 10px;
            z-index: 999999999;
            letter-spacing: <?php echo esc_attr($options['letter_spacing'] ?? 'inherit'); ?>;
            line-height: <?php echo esc_attr($options['line_height'] ?? '1.5'); ?>;
            font-family: <?php echo esc_attr($options['font_family'] ?? 'Arial, monospace'); ?>;
            <?php
                echo esc_attr($options['animation'] ?? 'on') == 'on' ? 'animation: moveUp 0.5s ease-in-out;' : '';
            ?>
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 10px;
            max-width: 90vw;
            box-sizing: border-box;
            <?php
                // Горизонтальное расположение
                $position_horizontal = $options['position-horizontal'] ?? 'center';
                if ($position_horizontal === 'left') {
                    echo 'left: 20px; transform: translateX(0) !important;';
                } elseif ($position_horizontal === 'right') {
                    echo 'left: auto; right: 20px; transform: translateX(0) !important;';
                }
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
            margin-bottom: 0;
        }

        #cookie-popup {
            flex-wrap: wrap;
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

        #cookie-popup a {
            color: inherit;
            font-size: inherit;
            font-weight: inherit;
            text-decoration: underline !important;
            word-break: break-word;
        }

        #cookie-popup button {
            font-family: inherit;
            height: fit-content;
            width: fit-content;
            padding: <?php echo esc_attr($options['button_padding'] ?? '10px 20px'); ?>;
            flex-shrink: 0;
            white-space: nowrap;
            cursor: pointer;
            border: none;
            transition: opacity 0.3s ease;
        }

        #cookie-popup button:hover {
            opacity: 0.9;
        }

        @media screen and (max-width: 768px) {
            #cookie-popup {
                width: 100%;
                padding: 10px;
                flex-wrap: wrap;
            }

            #cookie-popup.bottom {
                bottom: <?php echo esc_attr($options['bottom_offset'] ?? '0px'); ?>;
            }

            #cookie-popup p {
                flex-basis: 100%;
                word-break: break-word;
            }

            /* Применяем стили для мобильных устройств */
            #cookie-popup {
                flex-direction: <?php echo esc_attr($options['btn_position_mobile'] ?? 'bottom') == 'right' ? 'row' : 'column'; ?>;
                gap: 10px;
                <?php echo esc_attr($options['btn_position_mobile'] ?? 'bottom') == 'right' ? 'justify-content: center;' : 'justify-content: flex-start;'; ?>

                <?php
                    $mobile_h_align = $options['btn_position_mobile_horizontal'] ?? 'right';
                    if ($mobile_h_align === 'center') {
                        echo 'align-items: center;';
                    } elseif ($mobile_h_align === 'left') {
                        echo 'align-items: flex-start;';
                    } elseif ($mobile_h_align === 'right') {
                        echo 'align-items: flex-end;';
                    }
                ?>
            }
        }

        @media screen and (min-width: 769px) and (max-width: 1024px) {
            #cookie-popup {
                width: 100%;
                padding: 10px;
                flex-wrap: wrap;
            }

            #cookie-popup p {
                flex-basis: 100%;
            }

            /* Применяем стили для планшетов */
            #cookie-popup {
                flex-direction: <?php echo esc_attr($options['btn_position_tablet'] ?? 'bottom') == 'right' ? 'row' : 'column'; ?>;
                gap: 10px;
                <?php echo esc_attr($options['btn_position_tablet'] ?? 'bottom') == 'right' ? 'justify-content: center;' : 'justify-content: flex-start;'; ?>

                <?php
                    $tablet_h_align = $options['btn_position_tablet_horizontal'] ?? 'right';
                    if ($tablet_h_align === 'center') {
                        echo 'align-items: center;';
                    } elseif ($tablet_h_align === 'left') {
                        echo 'align-items: flex-start;';
                    } elseif ($tablet_h_align === 'right') {
                        echo 'align-items: flex-end;';
                    }
                ?>
            }
        }

        @media screen and (min-width: 1025px) {
            /* Применяем стили для десктопа */
            #cookie-popup {
                flex-direction: <?php echo esc_attr($options['btn_position_desktop'] ?? 'bottom') == 'right' ? 'row' : 'column'; ?>;
                gap: 10px;
                flex-wrap: nowrap;
                <?php echo esc_attr($options['btn_position_desktop'] ?? 'bottom') == 'right' ? 'justify-content: center;' : 'justify-content: flex-start;'; ?>

                <?php
                    $desktop_h_align = $options['btn_position_desktop_horizontal'] ?? 'right';
                    if ($desktop_h_align === 'center') {
                        echo 'align-items: center;';
                    } elseif ($desktop_h_align === 'left') {
                        echo 'align-items: flex-start;';
                    } elseif ($desktop_h_align === 'right') {
                        echo 'align-items: flex-end;';
                    }
                ?>
            }

            <?php if (esc_attr($options['btn_position_desktop'] ?? 'bottom') == 'right'): ?>
            #cookie-popup p {
                flex: 1;
                min-width: 0;
            }
            <?php endif; ?>
        }

        #accept-cookie {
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
            <?php
            if (strpos($page_url, '/en/') !== false) {
                echo 'Accept';
            } else {
                echo 'Принять';
            }
            ?>
        </button>
    </div>
<?php
}


add_action('wp_footer', 'ccc_add_popup_html');

require_once plugin_dir_path(__FILE__) . 'admin/settings-page.php';

register_activation_hook(__FILE__, 'ccc_initialize_settings');

function ccc_initialize_settings()
{
    $defaults = [
        'position' => 'bottom',
        'position-horizontal' => 'center',

        // Позиции кнопок для мобильных устройств
        'btn_position_mobile' => 'bottom',
        'btn_position_mobile_horizontal' => 'right',

        // Позиции кнопок для планшетов
        'btn_position_tablet' => 'bottom',
        'btn_position_tablet_horizontal' => 'right',

        // Позиции кнопок для десктопа
        'btn_position_desktop' => 'bottom',
        'btn_position_desktop_horizontal' => 'right',

        'btn_position' => 'right', // Положение кнопки (для обратной совместимости)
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
