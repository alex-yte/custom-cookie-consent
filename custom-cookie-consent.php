<?php
/*
Plugin Name: Custom Cookie Consent
Description: Показывает настраиваемый попап с согласием на использование куки.
Version: 2.2.6.5
Author: Denis
*/

defined("ABSPATH") or die("No script kiddies please!");

function ccc_enqueue_assets()
{
        wp_enqueue_script(
                "ccc-script",
                plugin_dir_url(__FILE__) . "assets/js/popup.js",
                [],
                false,
                true,
        );
        wp_enqueue_style(
                "ccc-style",
                plugin_dir_url(__FILE__) . "assets/css/style.css",
                false,
                "1.0",
                "all",
        );

        $options = get_option("ccc_settings");
        wp_localize_script("ccc-script", "ccc_settings", $options);
}
add_action("wp_enqueue_scripts", "ccc_enqueue_assets");

function ccc_add_popup_html()
{
        if (isset($_COOKIE["cookie_consent"])) {
                return; // Не показываем попап
        }

        $options = get_option("ccc_settings");
        $page_url = $_SERVER["REQUEST_URI"] ?? "";

        if (strpos($page_url, "/en/") !== false) {
                $popup_text =
                        $options["messageEN"] ??
                        '<p>For the proper functioning of the site, it uses metric systems such as Yandex.Metrica, as well as cookies. By continuing to use the site, you give your consent to this. More details in the <a href="/en/privacy-policy" target="_blank">Privacy Policy</a>.</p>';
        } else {
                $popup_text =
                        $options["message"] ??
                        '<p>Для корректной работы сайт использует метрические системы, такие как Яндекс.Метрика, а также cookie-файлы. Продолжая использование сайта, Вы даете свое согласие на это. Подробнее в <a href="/privacy-policy" target="_blank">Политике Конфиденциальности</a>.</p>';
        }
        ?>

        <?php require_once plugin_dir_path(__FILE__) .
                "assets/popup-vars.php"; ?>
    <div
            id="cookie-popup"

            class="<?php echo esc_attr(implode(" ", $classes)); ?>"
    >

        <?php echo wp_kses_post(wpautop($popup_text)); ?>

        <button id="accept-cookie">
            <?php if (strpos($page_url, "/en/") !== false) {
                    echo "Accept";
            } else {
                    echo "Принять";
            } ?>
        </button>
    </div>
<?php
}

add_action("wp_footer", "ccc_add_popup_html");

require_once plugin_dir_path(__FILE__) . "admin/settings-page.php";

register_activation_hook(__FILE__, "ccc_initialize_settings");

function ccc_initialize_settings()
{
        $defaults = [
                "position" => "bottom",
                "position-horizontal" => "center",

                // Позиции кнопок для мобильных устройств
                "btn_position_mobile" => "bottom",
                "btn_position_mobile_horizontal" => "right",

                // Позиции кнопок для планшетов
                "btn_position_tablet" => "bottom",
                "btn_position_tablet_horizontal" => "right",

                // Позиции кнопок для десктопа
                "btn_position_desktop" => "bottom",
                "btn_position_desktop_horizontal" => "right",

                "btn_position" => "right", // Положение кнопки (для обратной совместимости)
                "animation" => "on", // Анимация появления попапа
                "popup_width" => "auto",
                "popup_padding" => "20px",
                "background_color" => "#ffffff",
                "border_width" => "1px",
                "border_color" => "#cccccc",

                "font_family" => "Arial, monospace",
                "font_size" => "16px",
                "text_color" => "#000000",
                "font_weight" => "400",
                "letter_spacing" => "inherit", // Межбуквенный интервал
                "line_height" => "1", // Высота строки

                "button_round" => "4px",
                "button_border_color" => "#cccccc",
                "button_background" => "#0073aa",
                "button_text_color" => "#ffffff",
                "button_font_size" => "14px",
                "button_font_weight" => "600",
                "button_padding" => ".5rem 1rem",

                "message" =>
                        'Для корректной работы сайт использует метрические системы, такие как Яндекс.Метрика, а также cookie-файлы. Продолжая использование сайта, Вы даете свое согласие на это. Подробнее в <a href="/privacy-policy" target="_blank" rel="noopener">Политике Конфиденциальности</a>.',
        ];

        $current = get_option("ccc_settings");

        // Если настроек нет совсем — это первая активация
        if (!is_array($current)) {
                update_option("ccc_settings", $defaults);
        } else {
                // Обновление (например, после новой версии плагина) — подставить недостающие ключи
                $merged = array_merge($defaults, $current);
                update_option("ccc_settings", $merged);
        }
}

function ccc_style_vars($options)
{
        $popup_width =
                ($options["popup_width"] ?? "100vw") !== "custom"
                        ? esc_attr($options["popup_width"])
                        : esc_attr($options["custom_width"]);

        $animation = "";

        if (($options["animation"] ?? "on") === "on") {
                switch ($options["position"] ?? "bottom") {
                        case "bottom":
                                $animation = "moveUp 0.5s ease-in-out";
                                break;

                        case "center":
                                $animation = "moveUpToCenter 0.5s ease-in-out";
                                break;
                }
        }

        $styles = [
                "--popup-width: " . $popup_width,
                "--animation: " . $animation,
        ];

        return implode("; ", $styles);
}
