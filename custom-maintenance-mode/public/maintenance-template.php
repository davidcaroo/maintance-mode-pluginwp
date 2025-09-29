<?php
if (!defined('ABSPATH')) exit;
$options = cmm_get_options();
?>
<!DOCTYPE html>
<html lang="<?php echo esc_attr(get_locale()); ?>">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php esc_html_e('Sitio en Mantenimiento', 'custom-maintenance-mode'); ?></title>
    <link rel="stylesheet" href="<?php echo esc_url(CMM_PLUGIN_URL . 'public/maintenance-styles.css'); ?>">
    <?php wp_head(); ?>
</head>

<body>
    <div class="maintenance-wrapper">
        <div class="maintenance-container">
            <div class="maintenance-content">
                <!-- Logo -->
                <div class="logo-section">
                    <img src="<?php echo esc_url($options['logo_url'] ? $options['logo_url'] : CMM_PLUGIN_URL . 'assets/default-logo.png'); ?>" alt="Logo" class="company-logo" loading="lazy" decoding="async" fetchpriority="high">
                </div>
                <!-- GIF de Constructores -->
                <div class="animation-section">
                    <img src="<?php echo esc_url($options['gif_url'] ? $options['gif_url'] : CMM_PLUGIN_URL . 'assets/construction-workers.gif'); ?>" alt="En construcción" class="construction-gif" loading="lazy" decoding="async" fetchpriority="low">
                </div>
                <!-- Frase Personalizada con efecto typewriter -->
                <?php
                $custom_message = apply_filters('maintenance_mode_message', $options['custom_message']);
                if (!empty($custom_message)): ?>
                    <div class="message-section">
                        <h2 class="typed-message"></h2>
                    </div>
                <?php endif; ?>
                <!-- Countdown Timer -->
                <?php if (!empty($options['countdown_enabled'])): ?>
                    <div class="countdown-section">
                        <div class="countdown-timer">
                            <div class="time-unit">
                                <span class="time-number" id="days">00</span>
                                <span class="time-label"><?php esc_html_e('Días', 'custom-maintenance-mode'); ?></span>
                            </div>
                            <div class="time-unit">
                                <span class="time-number" id="hours">00</span>
                                <span class="time-label"><?php esc_html_e('Horas', 'custom-maintenance-mode'); ?></span>
                            </div>
                            <div class="time-unit">
                                <span class="time-number" id="minutes">00</span>
                                <span class="time-label"><?php esc_html_e('Minutos', 'custom-maintenance-mode'); ?></span>
                            </div>
                            <div class="time-unit">
                                <span class="time-number" id="seconds">00</span>
                                <span class="time-label"><?php esc_html_e('Segundos', 'custom-maintenance-mode'); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="<?php echo esc_url(CMM_PLUGIN_URL . 'public/maintenance-scripts.js'); ?>"></script>
    <?php wp_footer(); ?>
</body>

</html>