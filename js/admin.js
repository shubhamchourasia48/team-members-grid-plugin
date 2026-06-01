jQuery(document).ready(function($) {
    var mediaUploader;

    $('#tmp_upload_button').click(function(e) {
        e.preventDefault();
        if (mediaUploader) {
            mediaUploader.open();
            return;
        }
        mediaUploader = wp.media.frames.file_frame = wp.media({
            title: 'Choose Profile Picture',
            button: { text: 'Select Picture' },
            multiple: false
        });
        mediaUploader.on('select', function() {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('#tmp_profile_picture').val(attachment.url);
            $('#tmp_profile_picture_preview').attr('src', attachment.url);
        });
        mediaUploader.open();
    });

    $('#tmp_remove_button').click(function() {
        $('#tmp_profile_picture').val('');
        $('#tmp_profile_picture_preview').attr('src', '');
    });
});
