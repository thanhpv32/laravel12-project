
document.addEventListener('DOMContentLoaded', function () {
    tinymce.init({

        height : 300,
        selector : '.tinymce-editor',
        indentation : '14px',
        relative_urls : false,
        remove_script_host : false,
        convert_urls : true,
        plugins : [
                'advlist autolink lists link image media charmap print preview hr anchor pagebreak',
                'searchreplace wordcount visualblocks visualchars code fullscreen',
                'insertdatetime media nonbreaking save table contextmenu directionality',
                'emoticons template paste textcolor colorpicker textpattern imagetools' ],
        toolbar1 : 'undo redo | fontselect | fontsizeselect | styleselect | bold italic | forecolor backcolor | table | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat link image media | preview | code',
        font_formats : 'Roboto=roboto, Andale Mono=andale mono,times;Arial=arial,helvetica,sans-serif;Arial Black=arial black,avant garde;Book Antiqua=book antiqua,palatino;Comic Sans MS=comic sans ms,sans-serif;Courier New=courier new,courier;Georgia=georgia,palatino;Helvetica=helvetica;Impact=impact,chicago;Symbol=symbol;Tahoma=tahoma,arial,helvetica,sans-serif;Terminal=terminal,monaco;Times New Roman=times new roman,times;Trebuchet MS=trebuchet ms,geneva;Verdana=verdana,geneva;Webdings=webdings;Wingdings=wingdings,zapf dingbats',
        fontsize_formats : '8px 9px 10px 11px 12px 13px 14px 15px 16px 17px 18px 19px 20px 21px 22px 23px 24px 26px 28px 30px 32px 34px 36px',
        fullpage_default_font_family : "Roboto,Helvetica,Verdana,Georgia, Serif;",
        content_style: 'body {font-size:14px }',
        
        // Upload file với laravel-filemanager
        relative_urls: false,
        file_picker_types: 'file image media',
        file_picker_callback : function(callback, value, meta) {
            var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;
            var y = window.innerHeight|| document.documentElement.clientHeight|| document.getElementsByTagName('body')[0].clientHeight;

            var cmsURL = '/admin/filemanager?editor=' + meta.fieldname;
            cmsURL = cmsURL + "&type=other";

            tinyMCE.activeEditor.windowManager.openUrl({
                url : cmsURL,
                title : 'Filemanager',
                width : x * 0.8,
                height : y * 0.8,
                resizable : "yes",
                close_previous : "no",
                onMessage: (api, message) => {
                callback(message.content);
                }
            });
        },

        // Cấu hình bổ sung
        language: 'vi', // Ngôn ngữ tiếng Việt (cần tải file ngôn ngữ)
        branding: false, // Ẩn logo TinyMCE
        automatic_uploads: true,
        paste_data_images: true, // Dán ảnh vào vị trí con trỏ
        default_link_target: '_blank', // Liên kết mở tab mới
        paste_as_text: true, // Dán dạng văn bản thuần
        // images_upload_url: '/upload-image', // URL upload ảnh (nếu dùng thay file_picker_callback)
        images_upload_handler: function (blobInfo, success, failure) {
            var xhr, formData;
            xhr = new XMLHttpRequest();
            xhr.withCredentials = false;
            xhr.open('POST', window.appConfig.uploadImageUrl);
            var token = document.querySelector('meta[name="csrf-token"]').content;
            xhr.setRequestHeader("X-CSRF-Token", token);
            xhr.onload = function () {
                var json;
                if (xhr.status !== 200) {
                    failure('HTTP Error: ' + xhr.status);
                    return;
                }
                json = JSON.parse(xhr.responseText);
                if (!json || typeof json.location !== 'string') {
                    failure('Invalid JSON: ' + xhr.responseText);
                    return;
                }
                success(json.location);
            };
            formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());
            xhr.send(formData);
        },
        setup: function (editor) {
            editor.on('change', function () {
                console.log('Nội dung đã thay đổi!');
            });
        }
    });
});
