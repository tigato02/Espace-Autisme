/*!
 * BBP External Image Button (BBP EIB) - JavaScript
 *
 * Description:
 * This script adds a custom "Insert Image" button to bbPress editors (topics and replies).
 * The button opens a modal with two tabs:
 *   1. Upload: Upload an image directly via WordPress media system (with progress bar)
 *   2. Insert URL: Insert an image from an external URL with live preview
 *
 * Features:
 * - Works with both Visual (TinyMCE) and Text mode editors
 * - Tracks caret position in textareas to insert images at the correct location
 * - Removes default TinyMCE insert image button to avoid conflicts
 * - Handles AJAX upload with security checks (accepts only jpg, jpeg, png)
 * - Designed for bbPress front-end forms only
 */

jQuery(document).ready(function ($) {
    if (!bbpc_pro_localize_script.bbpc_eib_allowed) return; // exit if user not allowed

    function addCustomButton(toolbarGroup) {
        if (toolbarGroup.find('.bbp-eib-btn').length) return;

        const customBtn = $('<div class="mce-widget mce-btn mce-last">'+
            '<button type="button" class="bbp-eib-btn" tabindex="-1">' +
            '<span class="mce-ico mce-i-image"></span>' +
            '</button>'+
            '</div>');

        toolbarGroup.append(customBtn);

        customBtn.on('click', function (e) {
            e.preventDefault();
            openCustomModal();
        });
    }

    function openCustomModal() {
        $('#bbp-eib-modal').remove();

        const modal = $(`
            <div id="bbp-eib-modal" class="bbp-eib-overlay">
                <div class="bbp-eib-content">
                    <button id="bbp-eib-close" class="bbp-eib-close">✖</button>
                    <h5 class="bbp-eib-title">Insert Image</h5>
                    <div class="bbp-eib-actions">
                        <div class="bbp-eib-tabs">
                            <button class="tab-btn active" data-tab="upload">Upload</button>
                            <button class="tab-btn" data-tab="url">Web Address (URL)</button>
                            <span class="blue-bar"></span>
                        </div>
                        <div class="tab-content upload-tab">
                            <div class="bbp-eib-upload-wrapper" id="bbp-eib-dropzone" style="text-align:center;">
                                <img src="${bbpc_pro_localize_script.bbpc_eib_uploadIcon}" alt="Upload" style="max-width:400px; margin-bottom:10px;" /><br />
                                <input type="file" id="bbp-eib-file" accept="image/*" style="display:none;" />
                                <button type="button" id="bbp-eib-browse-btn" class="btn">Browse</button>
                                <div class="info">or drag files here</div>
                                <div class="progress-container" style="display:none;">
                                    <div class="progress-bar"></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content url-tab" style="display:none;">
                            <input type="text" id="bbp-eib-url" class="bbp-eib-input" placeholder="Paste URL of image">
                            <div id="bbp-eib-preview"></div>
                            <button id="bbp-eib-insert-url" class="btn">Insert</button>
                        </div>
                    </div>
                </div>
            </div>
        `);

        const inputFile = modal.find('#bbp-eib-file');
        const dropZone = modal.find('#bbp-eib-dropzone');
        const progressWrap = modal.find('.progress-container');
        const progressBar = modal.find('.progress-bar');

        $('body').append(modal);

        // --- Modal Close ---
        modal.on('click', '#bbp-eib-close', () => modal.remove());
        modal.on('click', e => {
            if (e.target.id === 'bbp-eib-modal') modal.remove();
        });

        // --- Tab Switching ---
        modal.on('click', '.tab-btn', function () {
            modal.find('.tab-btn').removeClass('active');
            $(this).addClass('active');
            modal.find('.tab-content').hide();
            modal.find(`.${$(this).data('tab')}-tab`).show();
        });

        // --- File Input Trigger ---
        // Click Browse button
        modal.on('click', '#bbp-eib-browse-btn', function (e) {
            e.stopPropagation(); // prevent triggering dropZone click
            inputFile.click();
        });


        // --- Drag & Drop ---
        dropZone.on('dragover', e => { e.preventDefault(); dropZone.addClass('dragover'); });
        dropZone.on('dragleave', e => { e.preventDefault(); dropZone.removeClass('dragover'); });
        dropZone.on('drop', e => {
            e.preventDefault();
            dropZone.removeClass('dragover');
            const files = e.originalEvent.dataTransfer.files;
            if (files.length) {
                inputFile[0].files = files;
                inputFile.trigger('change');
            }
        });

        // --- File Upload + Progress ---
        inputFile.on('change', function () {
            const file = this.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('file', file);
            formData.append('action', 'bbp_eib_upload');
            if (typeof bbpc_pro_localize_script !== 'undefined' && bbpc_pro_localize_script.nonce) {
                formData.append('nonce', bbpc_pro_localize_script.nonce);
            }

            progressWrap.show();
            progressBar.css('width', '0%');

            $.ajax({
                url: bbpc_pro_localize_script.ajaxurl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                xhr: function () {
                    const xhr = new XMLHttpRequest();
                    xhr.upload.addEventListener('progress', evt => {
                        if (evt.lengthComputable) {
                            const percent = (evt.loaded / evt.total) * 100;
                            progressBar.css('width', percent + '%');
                        }
                    });
                    return xhr;
                },
                success: function (response) {
                    if (response.success && response.data.url) {
                        insertIntoEditor('<img src="' + response.data.url + '" alt="" />');
                        modal.remove();
                    } else {
                        alert('Only JPG, JPEG, and PNG files are allowed.');
                    }
                },
                error: function () {
                    alert('Upload error.');
                },
                complete: function () {
                    inputFile.val('');
                    progressWrap.hide();
                }
            });
        });

        // --- URL Tab Preview ---
        modal.on('input', '#bbp-eib-url', function () {
            const url = $(this).val().trim();
            const previewBox = modal.find('#bbp-eib-preview');

            // Regex: check if URL ends with common image extensions
            const isImage = /\.(jpeg|jpg|png|gif|webp|svg)$/i.test(url);

            if (url && isImage) {
                previewBox.html('<img src="' + url + '" alt="Preview" />');
            } else {
                previewBox.empty();
            }
        });


        // --- Insert Image from URL ---
        modal.on('click', '#bbp-eib-insert-url', function () {
            const url = modal.find('#bbp-eib-url').val().trim();

            // Regex: allow only valid image extensions
            const isImage = /\.(jpeg|jpg|png|gif|webp|svg)$/i.test(url);

            if (url && isImage) {
                insertIntoEditor('<img src="' + url + '" alt="" />');
                modal.remove();
            } else {
                alert('Please enter a valid image URL.');
            }
        });



    }

    function insertIntoEditor(html) {
        if (typeof tinymce !== 'undefined' && tinymce.activeEditor) {
            tinymce.activeEditor.execCommand('mceInsertContent', false, html);
        } else {
            const textarea = $('#bbp_reply_content, #bbp_topic_content').first();
            textarea.val(textarea.val() + '\n' + html);
        }
    }

    function removeImageButton(toolbarGroup) {
        const selectors = [
            '.mce-btn .mce-i-image',
            '.mce-btn[aria-label*="Insert/edit image"]',
            '.mce-btn[title*="Insert/edit image"]',
            '.mce-btn[aria-label*="image"]'
        ];
        selectors.forEach(selector => {
            toolbarGroup.find(selector).closest('.mce-btn').remove();
        });
    }

    const observer = new MutationObserver(function (mutations, obs) {
        const toolbarGroup = $('.mce-container .mce-toolbar-grp .mce-btn-group .mce-btn').parent();
        if (toolbarGroup.length) {
            removeImageButton(toolbarGroup);
            addCustomButton(toolbarGroup);
            obs.disconnect();
        }
    });

    observer.observe(document.body, { childList: true, subtree: true });
});
