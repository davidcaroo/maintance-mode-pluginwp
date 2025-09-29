// Scripts principales del panel admin para Custom Maintenance Mode Pro
jQuery(document).ready(function ($) {
    // Spinner HTML
    var spinnerHtml = '<span class="cmm-spinner" style="display:inline-block;vertical-align:middle;margin-left:8px;"><span class="dashicons dashicons-update spin"></span></span>';

    // Media uploader para logo
    $('.cmm-upload-logo').on('click', function (e) {
        e.preventDefault();
        var button = $(this);
        var target = $('#' + button.data('target'));
        var preview = $('#' + button.data('preview'));
        button.prop('disabled', true).after(spinnerHtml);
        var frame = wp.media({
            title: 'Seleccionar Logo',
            button: { text: 'Usar este logo' },
            multiple: false
        });
        frame.on('select', function () {
            var attachment = frame.state().get('selection').first().toJSON();
            if (attachment.type.match(/image\/(png|jpeg|svg\+xml)/)) {
                target.val(attachment.url);
                preview.attr('src', attachment.url);
                cmmShowNotice('Logo actualizado correctamente.', 'success');
            } else {
                cmmShowNotice('Formato no permitido. Solo PNG, JPG, SVG.', 'error');
            }
            button.prop('disabled', false).siblings('.cmm-spinner').remove();
        });
        frame.on('close', function () {
            button.prop('disabled', false).siblings('.cmm-spinner').remove();
        });
        frame.open();
    });
    $('.cmm-remove-logo').on('click', function (e) {
        e.preventDefault();
        if (!confirm('¿Seguro que deseas eliminar este elemento?')) return;
        var button = $(this);
        var target = $('#' + button.data('target'));
        var preview = $('#' + button.data('preview'));
        target.val('');
        preview.attr('src', preview.data('default'));
        cmmShowNotice('Logo eliminado.', 'success');
    });

    // Media uploader para GIF
    $('.cmm-upload-gif').on('click', function (e) {
        e.preventDefault();
        var button = $(this);
        var target = $('#' + button.data('target'));
        var preview = $('#' + button.data('preview'));
        button.prop('disabled', true).after(spinnerHtml);
        var frame = wp.media({
            title: 'Seleccionar GIF',
            button: { text: 'Usar este GIF' },
            multiple: false
        });
        frame.on('select', function () {
            var attachment = frame.state().get('selection').first().toJSON();
            if (attachment.type === 'image/gif') {
                target.val(attachment.url);
                preview.attr('src', attachment.url);
                cmmShowNotice('GIF actualizado correctamente.', 'success');
            } else {
                cmmShowNotice('Solo se permite GIF animado.', 'error');
            }
            button.prop('disabled', false).siblings('.cmm-spinner').remove();
        });
        frame.on('close', function () {
            button.prop('disabled', false).siblings('.cmm-spinner').remove();
        });
        frame.open();
    });
    $('.cmm-remove-gif').on('click', function (e) {
        e.preventDefault();
        if (!confirm('¿Seguro que deseas eliminar este elemento?')) return;
        var button = $(this);
        var target = $('#' + button.data('target'));
        var preview = $('#' + button.data('preview'));
        target.val('');
        preview.attr('src', preview.data('default'));
        cmmShowNotice('GIF eliminado.', 'success');
    });

    // Contador de caracteres en textarea
    $('#cmm_custom_message').on('input', function () {
        $('#cmm-char-count').text(this.value.length);
    });

    // Color pickers: preview
    $('input[type="color"]').on('input', function () {
        $(this).next('span').text($(this).val());
    });

    // Notificaciones visuales
    function cmmShowNotice(msg, type) {
        var notice = $('<div class="notice notice-' + type + ' is-dismissible"><p>' + msg + '</p></div>');
        $('.cmm-admin-wrap').prepend(notice);
        setTimeout(function () { notice.fadeOut(400, function () { $(this).remove(); }); }, 3500);
    }
});
