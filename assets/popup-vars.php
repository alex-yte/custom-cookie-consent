<?php

$horizontal_position = $options["position-horizontal"] ?? "center";

$classes = [
        $options["position"] ?? "bottom",
        "position-" . $horizontal_position,
];

if (($options["btn_position_desktop"] ?? "bottom") === "right") {
        $classes[] = "desktop-text-fluid";
}

$animation = "none";

if (($options["animation"] ?? "on") === "on") {
        switch ($options["position"] ?? "bottom") {
                case "center":
                        $animation = "moveUpToCenter 0.5s ease-in-out";
                        break;

                case "bottom":
                default:
                        $animation = "moveUp 0.5s ease-in-out";
                        break;
        }
}
?>

<style>

    #cookie-popup {

        --popup-width:
            <?php echo ($options["popup_width"] ?? "100vw") !== "custom"
                    ? esc_attr($options["popup_width"])
                    : esc_attr($options["custom_width"]); ?>;

        --popup-bg:
            <?php echo esc_attr($options["background_color"] ?? "#ffffff"); ?>;

        --popup-text:
            <?php echo esc_attr($options["text_color"] ?? "#000000"); ?>;

        --popup-padding:
            <?php echo esc_attr($options["popup_padding"] ?? "10px"); ?>;

        --popup-font-size:
            <?php echo esc_attr($options["font_size"] ?? "16px"); ?>;

        --popup-font-weight:
            <?php echo esc_attr($options["font_weight"] ?? "400"); ?>;

        --popup-border:
            <?php echo esc_attr($options["border_width"] ?? "1px"); ?>
            solid
            <?php echo esc_attr($options["border_color"] ?? "#cccccc"); ?>;

        --popup-letter-spacing:
            <?php echo esc_attr($options["letter_spacing"] ?? "normal"); ?>;

        --popup-line-height:
            <?php echo esc_attr($options["line_height"] ?? "1.5"); ?>;

        --popup-font-family:
            <?php echo esc_attr(
                    $options["font_family"] ?? "Arial, sans-serif",
            ); ?>;

        --popup-animation:
            <?php echo esc_attr($animation); ?>;

        --popup-button-padding:
            <?php echo esc_attr($options["button_padding"] ?? "10px 20px"); ?>;

        --popup-button-radius:
            <?php echo esc_attr($options["button_round"] ?? "4px"); ?>;

        --popup-button-border:
            <?php echo esc_attr($options["button_border_width"] ?? "0px"); ?>
            solid
            <?php echo esc_attr(
                    $options["button_border_color"] ?? "transparent",
            ); ?>;

        --popup-button-bg:
            <?php echo esc_attr($options["button_background"] ?? "#000000"); ?>;

        --popup-button-color:
            <?php echo esc_attr($options["button_text_color"] ?? "#ffffff"); ?>;

        --popup-button-font-size:
            <?php echo esc_attr($options["button_font_size"] ?? "16px"); ?>;

        --popup-button-font-weight:
            <?php echo esc_attr($options["button_font_weight"] ?? "400"); ?>;

        --mobile-flex-direction:
            <?php echo ($options["btn_position_mobile"] ?? "bottom") === "right"
                    ? "row"
                    : "column"; ?>;

        --mobile-justify-content:
            <?php echo ($options["btn_position_mobile"] ?? "bottom") === "right"
                    ? "center"
                    : "flex-start"; ?>;

        --mobile-align-items:
            <?php switch (
                    $options["btn_position_mobile_horizontal"] ?? "right"
            ) {
                    case "left":
                            echo "flex-start";
                            break;

                    case "center":
                            echo "center";
                            break;

                    case "right":
                    default:
                            echo "flex-end";
                            break;
            } ?>;

        --mobile-bottom-offset:
            <?php echo esc_attr($options["bottom_offset"] ?? "0px"); ?>;

        --tablet-flex-direction:
            <?php echo ($options["btn_position_tablet"] ?? "bottom") === "right"
                    ? "row"
                    : "column"; ?>;

        --tablet-justify-content:
            <?php echo ($options["btn_position_tablet"] ?? "bottom") === "right"
                    ? "center"
                    : "flex-start"; ?>;

        --tablet-align-items:
            <?php switch (
                    $options["btn_position_tablet_horizontal"] ?? "right"
            ) {
                    case "left":
                            echo "flex-start";
                            break;

                    case "center":
                            echo "center";
                            break;

                    case "right":
                    default:
                            echo "flex-end";
                            break;
            } ?>;

        --desktop-flex-direction:
            <?php echo ($options["btn_position_desktop"] ?? "bottom") ===
            "right"
                    ? "row"
                    : "column"; ?>;

        --desktop-justify-content:
            <?php echo ($options["btn_position_desktop"] ?? "bottom") ===
            "right"
                    ? "center"
                    : "flex-start"; ?>;

        --desktop-align-items:
            <?php switch (
                    $options["btn_position_desktop_horizontal"] ?? "right"
            ) {
                    case "left":
                            echo "flex-start";
                            break;

                    case "center":
                            echo "center";
                            break;

                    case "right":
                    default:
                            echo "flex-end";
                            break;
            } ?>;
    }

</style>
