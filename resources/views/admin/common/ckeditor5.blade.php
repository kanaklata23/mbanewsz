@once
<script src="https://cdn.ckeditor.com/ckeditor5/38.1.1/classic/ckeditor.js"></script>
<script>
    (function() {
        if (window.mbaCKE5Bootstrapped) {
            return;
        }
        window.mbaCKE5Bootstrapped = true;
        window.mbaCKE5Editors = window.mbaCKE5Editors || {};

        class MbaCKE5UploadAdapter {
            constructor(loader) {
                this.loader = loader;
            }

            upload() {
                return this.loader.file
                    .then(file => new Promise((resolve, reject) => {
                        this._initRequest();
                        this._initListeners(resolve, reject, file);
                        this._sendRequest(file);
                    }));
            }

            abort() {
                if (this.xhr) {
                    this.xhr.abort();
                }
            }

            _initRequest() {
                const xhr = this.xhr = new XMLHttpRequest();
                xhr.open('POST', '{{ url("common/upload_ckeditor_image?responseType=json") }}', true);
                xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                xhr.responseType = 'json';
            }

            _initListeners(resolve, reject, file) {
                const xhr = this.xhr;
                const loader = this.loader;
                const genericErrorText = `Couldn't upload file: ${file.name}.`;

                xhr.addEventListener('error', () => reject(genericErrorText));
                xhr.addEventListener('abort', () => reject());
                xhr.addEventListener('load', () => {
                    const response = xhr.response;

                    if (!response || response.error) {
                        return reject(response && response.error ? response.error.message : genericErrorText);
                    }

                    resolve({
                        default: response.url
                    });
                });

                if (xhr.upload) {
                    xhr.upload.addEventListener('progress', evt => {
                        if (evt.lengthComputable) {
                            loader.uploadTotal = evt.total;
                            loader.uploaded = evt.loaded;
                        }
                    });
                }
            }

            _sendRequest(file) {
                const data = new FormData();
                data.append('upload', file);
                this.xhr.send(data);
            }
        }

        function mbaCKE5UploadAdapterPlugin(editor) {
            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                return new MbaCKE5UploadAdapter(loader);
            };
        }

        window.initMbaCKE5 = function(selector, key, options) {
            options = options || {};
            const element = document.querySelector(selector);
            if (!element) {
                return Promise.resolve(null);
            }

            key = key || selector;

            return ClassicEditor.create(element, {
                extraPlugins: [mbaCKE5UploadAdapterPlugin],
            }).then(function(editor) {
                window.mbaCKE5Editors[key] = editor;
                const minHeight = options.minHeight || '400px';
                if (editor.ui.view.editable && editor.ui.view.editable.element) {
                    editor.ui.view.editable.element.style.minHeight = minHeight;
                }
                return editor;
            }).catch(function(error) {
                console.error(error);
                return null;
            });
        };

        window.syncMbaCKE5Editors = function() {
            Object.keys(window.mbaCKE5Editors).forEach(function(key) {
                const editor = window.mbaCKE5Editors[key];
                if (editor) {
                    editor.updateSourceElement();
                }
            });
        };
    })();
</script>
@endonce
