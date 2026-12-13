jQuery(function ($) {
  'use strict';

  $(document).on('click', '.domag-media-upload', function (e) {
    e.preventDefault();
    const btn = $(this);
    const targetInput = $(btn.data('target'));
    const title = btn.data('title') || 'Select File';

    const frame = wp.media({
      title: title,
      button: { text: 'Use selected file' },
      multiple: false
    });

    frame.on('select', function () {
      const attachment = frame.state().get('selection').first().toJSON();
      if (attachment && attachment.url) {
        targetInput.val(attachment.url).trigger('change');
      }
    });

    frame.open();
  });
});
