
@props([
    'name'              => null,
    'type'              => 'text',
    'value'             => '',
    'label'             => null,
    'labelClass'        => '',
    'wrapperClass'      => '',
    'inputClass'        => 'form-control',
    'devClass'          => '',
    'placeholder'       => null,
    'disabled'          => false,
    'readonly'          => false,
    'required'          => false,
    'autocomplete'      => null,
    'validationBag'     => null, // اختياري: تحديد bag معين (مثل: 'updatePassword')
])

@php
        $hasError = $errors->has($name);
    $errorMessage = $errors->first($name);

    if ($validationBag) {
        $bag = $errors->getBag($validationBag);
        if ($bag->has($name)) {
            $hasError = true;
            $errorMessage = $bag->first($name);
        }
    } elseif ($errors->any()) {
        foreach ($errors->getBags() as $bag) {
            if ($bag->has($name)) {
                $hasError = true;
                $errorMessage = $bag->first($name);
                break;
            }
        }
    }

@endphp

<div class="{{ $wrapperClass }}">
    <div class="{{ $labelClass }}">
        <label for="content">{{ __($label) }}</label>
    </div>
    <div class="{{ $devClass }}">
        <textarea name="{{ $name }}" id="content" cols="30" rows="10" class="{{$inputClass}}">
            {!! old("$name", $value ?? '') !!}
        </textarea>
    </div>
    @if($hasError && $errorMessage)
        <div class="invalid-feedback d-block">
            {{ $errorMessage }}
        </div>
    @endif
</div>
@push('styles')
    <style>
        .ck-editor .ck-editor__main .ck-editor__editable {
            height: 500px !important;
        }

        .tags-input-wrapper {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .badge {
            font-size: 0.9em;
        }

        .tag-remove:hover {
            opacity: 0.7;
        }
    </style>
@endpush
@push('scripts')
    <script src="{{ asset('dashboard/js/editor/ckeditor/ckeditor.custom.js') }}"></script>
    <script src="{{ asset('dashboard/js/editor/ckeditor/ckeditor.js') }}"></script>
    <script>
        class MyUploadAdapter {
            constructor(loader) {
                this.loader = loader;
            }

            upload() {
                return this.loader.file
                    .then(file => new Promise((resolve, reject) => {
                        let formData = new FormData();
                        formData.append('file', file);

                        fetch('{{ route('dashboard.uploads.image') }}', {
                                method: 'POST',
                                body: formData,
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.uploaded) {
                                    resolve({
                                        default: data.url
                                    });
                                } else {
                                    reject(data.error || 'Upload failed');
                                }
                            })
                            .catch(error => reject(error));
                    }));
            }

            abort() {
                // Abort logic if needed
            }
        }

        function MyAdapterPlugin(editor) {
            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                return new MyUploadAdapter(loader);
            };
        }

        ClassicEditor
            .create(document.querySelector('#content'), {
                extraPlugins: [MyAdapterPlugin],
                toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote',
                    'insertTable', 'mediaEmbed', 'undo', 'redo', 'imageUpload'
                ],
                height: '60vh'
            })
            .then(editor => {
                const originalContent = `{!! addslashes(old('content', $article->content ?? '')) !!}`;

                // عند حفظ النموذج (submit)
                document.querySelector('form').addEventListener('submit', function() {
                    const currentContent = editor.getData();

                    // استخراج كل URLs الصور من المحتوى الأصلي
                    const originalUrls = (originalContent.match(/src=["']([^"']+)["']/g) || [])
                        .map(match => match.match(/src=["']([^"']+)["']/)[1]);

                    // استخراج كل URLs الصور من المحتوى الجديد
                    const currentUrls = (currentContent.match(/src=["']([^"']+)["']/g) || [])
                        .map(match => match.match(/src=["']([^"']+)["']/)[1]);

                    // الصور اللي تم حذفها = موجودة في الأصلي ومش موجودة في الجديد
                    const deletedUrls = originalUrls.filter(url => !currentUrls.includes(url));

                    if (deletedUrls.length > 0) {
                        // نرسل طلب حذف للصور الغير مستخدمة
                        fetch('{{ route('dashboard.uploads.delete-unused') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                urls: deletedUrls
                            })
                        });
                    }
                });
            })
            .catch(error => {
                console.error(error);
            });
    </script>
@endpush
