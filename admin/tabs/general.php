<?php
// Вкладка: Общие

function ccc_field_general_settings() {
        $options = get_option('ccc_settings');?>

        <label>Позиция окна (вертикальное расположение):
                <?php $position = $options['position'] ?? 'bottom';?>
                <select name="ccc_settings[position]">
                        <option value="bottom" <?= selected($position, 'bottom'); ?> >Внизу</option>
                        <option value="center" <?= selected($position, 'center'); ?> >В центре</option>
                </select>
        </label><br><br>

        <label>Позиция окна (горизонтальное расположение):
                <?php $position = $options['position-horizontal'] ?? 'center';?>
                <select name="ccc_settings[position-horizontal]">
                        <option value="left" <?= selected($position, 'left'); ?> >Слева</option>
                        <option value="center" <?= selected($position, 'center'); ?> >В центре</option>
                        <option value="right" <?= selected($position, 'right'); ?> >Справа</option>
                </select>
        </label><br><br>

        <label>Ширина попапа:
                <?php
                $width = $options['popup_width'] ?? '100vw';
                ?>
                <select name="ccc_settings[popup_width]">
                        <option value="auto" <?= selected($width, 'auto'); ?>>Авто</option>
                        <option value="100vw" <?= selected($width, '100vw'); ?>>Полная ширина</option>
                        <option value="custom" <?= selected($width, 'custom'); ?>>Свое значение</option>
                </select>
        </label><br><br>

        <label>Кастомная ширина (работает при выборе "Свое значение" в предыдущем пункте):
                <input type="text" name="ccc_settings[custom_width]" value="<?= esc_attr($options['custom_width'] ?? ''); ?>" placeholder="Например: 400px" />
        </label><br><br>


        <label>Внутренние отступы:
        <input type="text" name="ccc_settings[popup_padding]" value="<?= esc_attr($options['popup_padding'] ?? '20px'); ?>" placeholder="Например: 20px" />
        </label><br><br>

        <label>Фон попапа:
        <input type="text" name="ccc_settings[background_color]" value="<?= esc_attr($options['background_color'] ?? ''); ?>" />
        </label><br><br>

        <label>Цвет рамки:
        <input type="text" name="ccc_settings[border_color]" value="<?= esc_attr($options['border_color'] ?? '#000000'); ?>" />
        </label><br><br>

        <label>Анимация:
                <?php
                $animation = $options['animation'] ?? 'on';
                ?>
                <select name="ccc_settings[animation]">
                        <option value="on" <?= selected($animation, 'on'); ?>>Вкл</option>
                        <option value="off" <?= selected($animation, 'off'); ?>>Выкл</option>
                </select>
        </label><br><br>

        <label>
                Дополнительный отступ от нижнего края на мобильных устройствах (работает при положении окна "Внизу"):
                <input type="text" name="ccc_settings[bottom_offset]" value="<?= esc_attr($options['bottom_offset'] ?? '0px'); ?>" placeholder="Например: 20px" />
        </label>

<?php
}
