<?php
// Bloquear acceso directo
if (!defined('ABSPATH')) exit;

// Añadir página de configuración al menú admin
function cmm_add_admin_menu()
{
    add_menu_page(
        __('Configuración de Mantenimiento', 'custom-maintenance-mode'),
        __('Mantenimiento', 'custom-maintenance-mode'),
        'manage_options',
        'cmm-maintenance-settings',
        'cmm_render_admin_settings',
        'dashicons-hammer',
        80
    );
}

// Renderizar la página de configuración
function cmm_render_admin_settings()
{
    if (!current_user_can('manage_options')) return;
    $options = cmm_get_options();
?>
<div class="wrap cmm-admin-wrap">
    <h1><span class="dashicons dashicons-hammer"></span>
        <?php esc_html_e('Configuración de Mantenimiento', 'custom-maintenance-mode'); ?></h1>
    <form method="post" action="options.php" enctype="multipart/form-data" id="cmm-settings-form">
        <?php
            settings_fields('cmm_maintenance_options_group');
            do_settings_sections('cmm-maintenance-settings');
            submit_button(__('Guardar Cambios', 'custom-maintenance-mode'), 'primary', 'submit', true, array('style' => 'background:#0F52BA;color:#fff;font-size:18px;padding:12px 32px;border-radius:8px;box-shadow:0 2px 8px #0F52BA33;'));
            ?>
    </form>
</div>
<?php
}

// Registrar ajustes y secciones

add_action('admin_init', 'cmm_register_settings');
function cmm_register_settings()
{
    register_setting('cmm_maintenance_options_group', 'cmm_maintenance_options', 'cmm_sanitize_options');

    // 1. Activación
    add_settings_section('cmm_section_activation', __('Control de Activación', 'custom-maintenance-mode'), 'cmm_section_activation_cb', 'cmm-maintenance-settings');
    add_settings_field('cmm_enabled', __('Activar modo mantenimiento', 'custom-maintenance-mode'), 'cmm_enabled_field_cb', 'cmm-maintenance-settings', 'cmm_section_activation');

    // 2. Personalización Visual
    add_settings_section('cmm_section_visual', __('Personalización Visual', 'custom-maintenance-mode'), 'cmm_section_visual_cb', 'cmm-maintenance-settings');
    add_settings_field('cmm_logo', __('Logo de la Empresa', 'custom-maintenance-mode'), 'cmm_logo_field_cb', 'cmm-maintenance-settings', 'cmm_section_visual');
    add_settings_field('cmm_gif', __('GIF de Constructores', 'custom-maintenance-mode'), 'cmm_gif_field_cb', 'cmm-maintenance-settings', 'cmm_section_visual');

    // 3. Contenido de Texto
    add_settings_section('cmm_section_text', __('Contenido de Texto', 'custom-maintenance-mode'), 'cmm_section_text_cb', 'cmm-maintenance-settings');
    add_settings_field('cmm_custom_message', __('Frase Personalizada', 'custom-maintenance-mode'), 'cmm_custom_message_field_cb', 'cmm-maintenance-settings', 'cmm_section_text');
    add_settings_field('cmm_show_typewriter', __('Efecto de Escritura', 'custom-maintenance-mode'), 'cmm_show_typewriter_field_cb', 'cmm-maintenance-settings', 'cmm_section_text');

    // 4. Countdown Timer
    add_settings_section('cmm_section_countdown', __('Countdown Timer', 'custom-maintenance-mode'), 'cmm_section_countdown_cb', 'cmm-maintenance-settings');
    add_settings_field('cmm_countdown_enabled', __('Activar countdown timer', 'custom-maintenance-mode'), 'cmm_countdown_enabled_field_cb', 'cmm-maintenance-settings', 'cmm_section_countdown');
    add_settings_field('cmm_countdown_date', __('Fecha de finalización', 'custom-maintenance-mode'), 'cmm_countdown_date_field_cb', 'cmm-maintenance-settings', 'cmm_section_countdown');
    add_settings_field('cmm_countdown_time', __('Hora de finalización', 'custom-maintenance-mode'), 'cmm_countdown_time_field_cb', 'cmm-maintenance-settings', 'cmm_section_countdown');
    add_settings_field('cmm_countdown_end_message', __('Mensaje al finalizar', 'custom-maintenance-mode'), 'cmm_countdown_end_message_field_cb', 'cmm-maintenance-settings', 'cmm_section_countdown');

    // 5. Colores
    add_settings_section('cmm_section_colors', __('Configuración de Colores', 'custom-maintenance-mode'), 'cmm_section_colors_cb', 'cmm-maintenance-settings');
    add_settings_field('cmm_primary_color', __('Color principal', 'custom-maintenance-mode'), 'cmm_primary_color_field_cb', 'cmm-maintenance-settings', 'cmm_section_colors');
    add_settings_field('cmm_secondary_color', __('Color secundario', 'custom-maintenance-mode'), 'cmm_secondary_color_field_cb', 'cmm-maintenance-settings', 'cmm_section_colors');
}


function cmm_section_activation_cb()
{
    echo '<p>' . esc_html__('Activa el modo de mantenimiento para mostrar la página personalizada a los visitantes', 'custom-maintenance-mode') . '</p>';
}

function cmm_section_visual_cb()
{
    echo '<p>' . esc_html__('Personaliza el logo y el gif de la página de mantenimiento.', 'custom-maintenance-mode') . '</p>';
}

function cmm_section_text_cb()
{
    echo '<p>' . esc_html__('Configura la frase personalizada y el efecto de escritura.', 'custom-maintenance-mode') . '</p>';
}

function cmm_section_countdown_cb()
{
    echo '<p>' . esc_html__('Configura el countdown timer y su mensaje final.', 'custom-maintenance-mode') . '</p>';
}

function cmm_section_colors_cb()
{
    echo '<p>' . esc_html__('Personaliza los colores principales del modo mantenimiento.', 'custom-maintenance-mode') . '</p>';
}


function cmm_enabled_field_cb()
{
    $options = cmm_get_options();
?>
<label class="cmm-switch">
    <input type="checkbox" name="cmm_maintenance_options[enabled]" value="1"
        <?php checked(!empty($options['enabled'])); ?> />
    <span class="cmm-slider"></span>
</label>
<span class="cmm-switch-label" style="margin-left:12px;vertical-align:middle;">
    <?php echo !empty($options['enabled']) ? esc_html__('Activo', 'custom-maintenance-mode') : esc_html__('Inactivo', 'custom-maintenance-mode'); ?>
</span>
<?php
}

// Logo
function cmm_logo_field_cb()
{
    $options = cmm_get_options();
    $logo_id = !empty($options['logo_url']) ? intval($options['logo_url']) : 0;
    $logo_url = $logo_id ? esc_url(wp_get_attachment_url($logo_id)) : '';
    $default_logo = CMM_PLUGIN_URL . 'assets/default-logo.png';
?>
<div class="cmm-media-upload" role="group" aria-labelledby="cmm-logo-label">
    <label id="cmm-logo-label" for="cmm-logo-url"
        class="screen-reader-text"><?php esc_html_e('Logo de la empresa', 'custom-maintenance-mode'); ?></label>
    <img id="cmm-logo-preview" src="<?php echo $logo_url ? $logo_url : esc_url($default_logo); ?>"
        style="max-width:150px;max-height:150px;display:block;margin-bottom:10px;"
        alt="<?php esc_attr_e('Vista previa del logo', 'custom-maintenance-mode'); ?>" />
    <input type="hidden" id="cmm-logo-url" name="cmm_maintenance_options[logo_url]" value="<?php echo $logo_id; ?>"
        aria-describedby="cmm-logo-label" />
    <button type="button" class="button cmm-upload-logo" data-target="cmm-logo-url" data-preview="cmm-logo-preview"
        aria-label="<?php esc_attr_e('Subir logo de la empresa', 'custom-maintenance-mode'); ?>"><?php esc_html_e('Subir Logo', 'custom-maintenance-mode'); ?></button>
    <button type="button" class="button cmm-remove-logo" style="color:#fff;background:#e74c3c;margin-left:8px;"
        data-target="cmm-logo-url" data-preview="cmm-logo-preview"
        aria-label="<?php esc_attr_e('Eliminar logo de la empresa', 'custom-maintenance-mode'); ?>"><?php esc_html_e('Eliminar Logo', 'custom-maintenance-mode'); ?></button>
    <p class="description">
        <?php esc_html_e('Tamaño recomendado: 200x200px o superior. Formatos permitidos: PNG, JPG, SVG.', 'custom-maintenance-mode'); ?>
    </p>
</div>
<?php
}

// GIF
function cmm_gif_field_cb()
{
    $options = cmm_get_options();
    $gif_id = !empty($options['gif_url']) ? intval($options['gif_url']) : 0;
    $gif_url = $gif_id ? esc_url(wp_get_attachment_url($gif_id)) : '';
    $default_gif = CMM_PLUGIN_URL . 'assets/construction-workers.gif';
?>
<div class="cmm-media-upload" role="group" aria-labelledby="cmm-gif-label">
    <label id="cmm-gif-label" for="cmm-gif-url"
        class="screen-reader-text"><?php esc_html_e('GIF de constructores', 'custom-maintenance-mode'); ?></label>
    <img id="cmm-gif-preview" src="<?php echo $gif_url ? $gif_url : esc_url($default_gif); ?>"
        style="max-width:200px;max-height:200px;display:block;margin-bottom:10px;"
        alt="<?php esc_attr_e('Vista previa del GIF de constructores', 'custom-maintenance-mode'); ?>" />
    <input type="hidden" id="cmm-gif-url" name="cmm_maintenance_options[gif_url]" value="<?php echo $gif_id; ?>"
        aria-describedby="cmm-gif-label" />
    <button type="button" class="button cmm-upload-gif" data-target="cmm-gif-url" data-preview="cmm-gif-preview"
        aria-label="<?php esc_attr_e('Subir GIF de constructores', 'custom-maintenance-mode'); ?>"><?php esc_html_e('Subir GIF', 'custom-maintenance-mode'); ?></button>
    <button type="button" class="button cmm-remove-gif" style="color:#fff;background:#e74c3c;margin-left:8px;"
        data-target="cmm-gif-url" data-preview="cmm-gif-preview"
        aria-label="<?php esc_attr_e('Eliminar GIF de constructores', 'custom-maintenance-mode'); ?>"><?php esc_html_e('Eliminar GIF', 'custom-maintenance-mode'); ?></button>
    <p class="description">
        <?php esc_html_e('Formato: GIF animado. Tamaño recomendado: 300x300px.', 'custom-maintenance-mode'); ?></p>
</div>
<?php
}

// Frase personalizada
function cmm_custom_message_field_cb()
{
    $options = cmm_get_options();
    $msg = isset($options['custom_message']) ? esc_textarea($options['custom_message']) : '';
?>
<label for="cmm_custom_message"
    class="screen-reader-text"><?php esc_html_e('Frase personalizada', 'custom-maintenance-mode'); ?></label>
<textarea name="cmm_maintenance_options[custom_message]" id="cmm_custom_message" rows="3"
    style="width:100%;max-width:600px;" maxlength="150"
    placeholder="Ejemplo: Estamos trabajando para ofrecerte una mejor experiencia..."
    oninput="jQuery('#cmm-char-count').text(this.value.length);"
    aria-describedby="cmm_custom_message_desc"><?php echo $msg; ?></textarea>
<div style="margin-top:4px;font-size:12px;color:#888;">
    <span id="cmm-char-count"><?php echo strlen($msg); ?></span>/150
    <?php esc_html_e('caracteres', 'custom-maintenance-mode'); ?>
</div>
<span id="cmm_custom_message_desc"
    class="screen-reader-text"><?php esc_html_e('Máximo 150 caracteres. Si no hay frase, no se mostrará nada.', 'custom-maintenance-mode'); ?></span>
<?php
}

function cmm_show_typewriter_field_cb()
{
    $options = cmm_get_options();
?>
<label for="cmm_show_typewriter">
    <input type="checkbox" id="cmm_show_typewriter" name="cmm_maintenance_options[show_typewriter]" value="1"
        <?php checked(!empty($options['show_typewriter'])); ?>
        aria-checked="<?php echo !empty($options['show_typewriter']) ? 'true' : 'false'; ?>" />
    <?php esc_html_e('Mostrar frase con efecto de escritura', 'custom-maintenance-mode'); ?>
</label>
<?php
}

// Countdown
function cmm_countdown_enabled_field_cb()
{
    $options = cmm_get_options();
?>
<label class="cmm-switch" for="cmm_countdown_enabled">
    <input type="checkbox" id="cmm_countdown_enabled" name="cmm_maintenance_options[countdown_enabled]" value="1"
        <?php checked(!empty($options['countdown_enabled'])); ?>
        aria-checked="<?php echo !empty($options['countdown_enabled']) ? 'true' : 'false'; ?>" />
    <span class="cmm-slider"></span>
</label>
<?php
}

function cmm_countdown_date_field_cb()
{
    $options = cmm_get_options();
?>
<label for="cmm_countdown_date"
    class="screen-reader-text"><?php esc_html_e('Fecha de finalización', 'custom-maintenance-mode'); ?></label>
<input type="date" id="cmm_countdown_date" name="cmm_maintenance_options[countdown_date]"
    value="<?php echo esc_attr($options['countdown_date']); ?>" aria-describedby="cmm_countdown_date_desc" />
<span id="cmm_countdown_date_desc"
    class="screen-reader-text"><?php esc_html_e('Selecciona la fecha de finalización del modo mantenimiento.', 'custom-maintenance-mode'); ?></span>
<?php
}

function cmm_countdown_time_field_cb()
{
    $options = cmm_get_options();
?>
<label for="cmm_countdown_time"
    class="screen-reader-text"><?php esc_html_e('Hora de finalización', 'custom-maintenance-mode'); ?></label>
<input type="time" id="cmm_countdown_time" name="cmm_maintenance_options[countdown_time]"
    value="<?php echo esc_attr($options['countdown_time']); ?>" aria-describedby="cmm_countdown_time_desc" />
<span id="cmm_countdown_time_desc"
    class="screen-reader-text"><?php esc_html_e('Selecciona la hora de finalización del modo mantenimiento.', 'custom-maintenance-mode'); ?></span>
<?php
}

function cmm_countdown_end_message_field_cb()
{
    $options = cmm_get_options();
?>
<label for="cmm_countdown_end_message"
    class="screen-reader-text"><?php esc_html_e('Mensaje al finalizar', 'custom-maintenance-mode'); ?></label>
<input type="text" id="cmm_countdown_end_message" name="cmm_maintenance_options[countdown_end_message]"
    value="<?php echo esc_attr($options['countdown_end_message']); ?>" style="width:100%;max-width:400px;"
    aria-describedby="cmm_countdown_end_message_desc" />
<p id="cmm_countdown_end_message_desc" class="description">
    <?php esc_html_e('Mensaje que se mostrará cuando el countdown llegue a cero.', 'custom-maintenance-mode'); ?></p>
<?php
}

// Colores
function cmm_primary_color_field_cb()
{
    $options = cmm_get_options();
    $primary_color = isset($options['primary_color']) ? esc_attr($options['primary_color']) : '#0F52BA';
?>
<label for="cmm_primary_color"
    class="screen-reader-text"><?php esc_html_e('Color principal', 'custom-maintenance-mode'); ?></label>
<input type="color" id="cmm_primary_color" name="cmm_maintenance_options[primary_color]"
    value="<?php echo $primary_color; ?>"
    aria-label="<?php esc_attr_e('Color principal', 'custom-maintenance-mode'); ?>" />
<span style="margin-left:8px;"><?php echo $primary_color; ?></span>
<?php
}

function cmm_secondary_color_field_cb()
{
    $options = cmm_get_options();
    $secondary_color = isset($options['secondary_color']) ? esc_attr($options['secondary_color']) : '#1E90FF';
?>
<label for="cmm_secondary_color"
    class="screen-reader-text"><?php esc_html_e('Color secundario', 'custom-maintenance-mode'); ?></label>
<input type="color" id="cmm_secondary_color" name="cmm_maintenance_options[secondary_color]"
    value="<?php echo $secondary_color; ?>"
    aria-label="<?php esc_attr_e('Color secundario', 'custom-maintenance-mode'); ?>" />
<span style="margin-left:8px;"><?php echo $secondary_color; ?></span>
<?php
}

// Sanitizar opciones

function cmm_sanitize_options($input)
{
    $output = cmm_get_default_options();
    $errors = array();


    // Validación avanzada de logo usando ID
    $logo_id = isset($input['logo_url']) ? intval($input['logo_url']) : 0;
    $logo_url = $logo_id ? wp_get_attachment_url($logo_id) : '';
    if ($logo_url) {
        $filetype = wp_check_filetype($logo_url);
        $allowed_types = array('image/png', 'image/jpeg', 'image/svg+xml');
        if (!in_array($filetype['type'], $allowed_types)) {
            $errors[] = __('El logo debe ser PNG, JPG o SVG.', 'custom-maintenance-mode');
            $logo_id = 0;
            $logo_url = '';
        } else {
            // Intentar obtener tamaño si es local
            $file_size = 0;
            $upload_dir = wp_upload_dir();
            if (strpos($logo_url, $upload_dir['baseurl']) === 0) {
                $file_path = str_replace($upload_dir['baseurl'], $upload_dir['basedir'], $logo_url);
                if (file_exists($file_path)) {
                    $file_size = filesize($file_path);
                }
            }
            if ($file_size > 5 * 1024 * 1024) {
                $errors[] = __('El logo no debe superar los 5MB.', 'custom-maintenance-mode');
                $logo_id = 0;
                $logo_url = '';
            }
        }
    }
    $output['logo_url'] = $logo_id;

    // Validación avanzada de GIF usando ID
    $gif_id = isset($input['gif_url']) ? intval($input['gif_url']) : 0;
    $gif_url = $gif_id ? wp_get_attachment_url($gif_id) : '';
    if ($gif_url) {
        $filetype = wp_check_filetype($gif_url);
        if ($filetype['type'] !== 'image/gif') {
            $errors[] = __('El GIF debe ser un archivo GIF animado.', 'custom-maintenance-mode');
            $gif_id = 0;
            $gif_url = '';
        } else {
            $file_size = 0;
            $upload_dir = wp_upload_dir();
            if (strpos($gif_url, $upload_dir['baseurl']) === 0) {
                $file_path = str_replace($upload_dir['baseurl'], $upload_dir['basedir'], $gif_url);
                if (file_exists($file_path)) {
                    $file_size = filesize($file_path);
                }
            }
            if ($file_size > 5 * 1024 * 1024) {
                $errors[] = __('El GIF no debe superar los 5MB.', 'custom-maintenance-mode');
                $gif_id = 0;
                $gif_url = '';
            }
        }
    }
    $output['gif_url'] = $gif_id;

    // Resto de campos
    $output['enabled'] = !empty($input['enabled']);
    $output['custom_message'] = isset($input['custom_message']) ? sanitize_textarea_field($input['custom_message']) : '';
    $output['show_typewriter'] = !empty($input['show_typewriter']);
    $output['countdown_enabled'] = !empty($input['countdown_enabled']);
    $output['countdown_date'] = isset($input['countdown_date']) ? sanitize_text_field($input['countdown_date']) : '';
    $output['countdown_time'] = isset($input['countdown_time']) ? sanitize_text_field($input['countdown_time']) : '';
    $output['countdown_end_message'] = isset($input['countdown_end_message']) ? sanitize_text_field($input['countdown_end_message']) : __('¡Ya casi estamos listos!', 'custom-maintenance-mode');
    $output['primary_color'] = isset($input['primary_color']) ? sanitize_hex_color($input['primary_color']) : '#0F52BA';
    $output['secondary_color'] = isset($input['secondary_color']) ? sanitize_hex_color($input['secondary_color']) : '#1E90FF';

    // Mostrar errores en el panel admin
    if (!empty($errors)) {
        add_settings_error('cmm_maintenance_options', 'cmm_file_error', implode('<br>', $errors), 'error');
    }
    return $output;
}