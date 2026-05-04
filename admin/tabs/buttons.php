<?php
// Вкладка: Настройки кнопок

function ccc_field_buttons_settings()
{
        $options = get_option('ccc_settings');
?>
        <h3>Позиция кнопки по устройствам</h3>

        <!-- ДЕСКТОП -->
        <fieldset style="border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 4px;">
                <legend style="padding: 0 10px;"><strong>🖥️ Десктоп</strong></legend>

                <label style="display: block; margin: 10px 0;">
                        <strong>Вертикальное положение:</strong><br>
                        <select name="ccc_settings[btn_position_desktop]" style="margin-top: 5px;">
                                <option value="bottom" <?= selected($options['btn_position_desktop'] ?? 'bottom', 'bottom'); ?>>Под текстом</option>
                                <option value="right" <?= selected($options['btn_position_desktop'] ?? 'bottom', 'right'); ?>>Справа от текста</option>
                        </select>
                </label>

                <label style="display: block; margin: 10px 0;">
                        <strong>Горизонтальное положение:</strong><br>
                        <select name="ccc_settings[btn_position_desktop_horizontal]" style="margin-top: 5px;">
                                <option value="left" <?= selected($options['btn_position_desktop_horizontal'] ?? 'right', 'left'); ?>>Слева</option>
                                <option value="center" <?= selected($options['btn_position_desktop_horizontal'] ?? 'right', 'center'); ?>>В центре</option>
                                <option value="right" <?= selected($options['btn_position_desktop_horizontal'] ?? 'right', 'right'); ?>>Справа</option>
                        </select>
                </label>
        </fieldset>

        <!-- ПЛАНШЕТЫ -->
        <fieldset style="border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 4px;">
                <legend style="padding: 0 10px;"><strong>📱 Планшеты</strong></legend>

                <label style="display: block; margin: 10px 0;">
                        <strong>Вертикальное положение:</strong><br>
                        <select name="ccc_settings[btn_position_tablet]" style="margin-top: 5px;">
                                <option value="bottom" <?= selected($options['btn_position_tablet'] ?? 'bottom', 'bottom'); ?>>Под текстом</option>
                                <option value="right" <?= selected($options['btn_position_tablet'] ?? 'bottom', 'right'); ?>>Справа от текста</option>
                        </select>
                </label>

                <label style="display: block; margin: 10px 0;">
                        <strong>Горизонтальное положение:</strong><br>
                        <select name="ccc_settings[btn_position_tablet_horizontal]" style="margin-top: 5px;">
                                <option value="left" <?= selected($options['btn_position_tablet_horizontal'] ?? 'right', 'left'); ?>>Слева</option>
                                <option value="center" <?= selected($options['btn_position_tablet_horizontal'] ?? 'right', 'center'); ?>>В центре</option>
                                <option value="right" <?= selected($options['btn_position_tablet_horizontal'] ?? 'right', 'right'); ?>>Справа</option>
                        </select>
                </label>
        </fieldset>

        <!-- МОБИЛЬНЫЕ УСТРОЙСТВА -->
        <fieldset style="border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 4px;">
                <legend style="padding: 0 10px;"><strong>📱 Мобильные устройства</strong></legend>

                <label style="display: block; margin: 10px 0;">
                        <strong>Вертикальное положение:</strong><br>
                        <select name="ccc_settings[btn_position_mobile]" style="margin-top: 5px;">
                                <option value="bottom" <?= selected($options['btn_position_mobile'] ?? 'bottom', 'bottom'); ?>>Под текстом</option>
                                <option value="right" <?= selected($options['btn_position_mobile'] ?? 'bottom', 'right'); ?>>Справа от текста</option>
                        </select>
                </label>

                <label style="display: block; margin: 10px 0;">
                        <strong>Горизонтальное положение:</strong><br>
                        <select name="ccc_settings[btn_position_mobile_horizontal]" style="margin-top: 5px;">
                                <option value="left" <?= selected($options['btn_position_mobile_horizontal'] ?? 'right', 'left'); ?>>Слева</option>
                                <option value="center" <?= selected($options['btn_position_mobile_horizontal'] ?? 'right', 'center'); ?>>В центре</option>
                                <option value="right" <?= selected($options['btn_position_mobile_horizontal'] ?? 'right', 'right'); ?>>Справа</option>
                        </select>
                </label>
        </fieldset>





        <h3 style="margin-top: 20px;">Стиль кнопок</h3>

        <label style="display: block; margin: 10px 0;">
                <strong>Скругление кнопок:</strong><br>
                <input type="text" name="ccc_settings[button_round]" value="<?= esc_attr($options['button_round'] ?? '0px'); ?>" placeholder="0px" style="width: 100%; max-width: 300px; margin-top: 5px;" />
        </label>

        <label style="display: block; margin: 10px 0;">
                <strong>Цвет бордера:</strong><br>
                <input type="text" name="ccc_settings[button_border_color]" value="<?= esc_attr($options['button_border_color'] ?? '#000000'); ?>" style="width: 100%; max-width: 300px; margin-top: 5px;" />
        </label>

        <label style="display: block; margin: 10px 0;">
                <strong>Толщина бордера:</strong><br>
                <input type="text" name="ccc_settings[button_border_width]" value="<?= esc_attr($options['button_border_width'] ?? '0px'); ?>" style="width: 100%; max-width: 300px; margin-top: 5px;" />
        </label>

        <label style="display: block; margin: 10px 0;">
                <strong>Цвет фона:</strong><br>
                <input type="text" name="ccc_settings[button_background]" value="<?= esc_attr($options['button_background'] ?? '#000000'); ?>" style="width: 100%; max-width: 300px; margin-top: 5px;" />
        </label>

        <label style="display: block; margin: 10px 0;">
                <strong>Цвет текста:</strong><br>
                <input type="text" name="ccc_settings[button_text_color]" value="<?= esc_attr($options['button_text_color'] ?? '#ffffff'); ?>" style="width: 100%; max-width: 300px; margin-top: 5px;" />
        </label>

        <label style="display: block; margin: 10px 0;">
                <strong>Размер шрифта:</strong><br>
                <input type="text" name="ccc_settings[button_font_size]" value="<?= esc_attr($options['button_font_size'] ?? '16px'); ?>" style="width: 100%; max-width: 300px; margin-top: 5px;" />
        </label>

        <label style="display: block; margin: 10px 0;">
                <strong>Жирность шрифта:</strong><br>
                <input type="number" name="ccc_settings[button_font_weight]" value="<?= esc_attr($options['button_font_weight'] ?? '100'); ?>" style="width: 100%; max-width: 300px; margin-top: 5px;" />
        </label>

        <label style="display: block; margin: 10px 0;">
                <strong>Отступы кнопки:</strong><br>
                <input type="text" name="ccc_settings[button_padding]" value="<?= esc_attr($options['button_padding'] ?? '.5rem 1rem'); ?>" placeholder="Например: .5rem 1rem" style="width: 100%; max-width: 300px; margin-top: 5px;" />
        </label>
<?php
}
