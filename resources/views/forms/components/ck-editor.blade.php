<div>
    @vite('resources/js/ckeditor/main.js')
    <x-dynamic-component wire:ignore :component="$getFieldWrapperView()" :field="$field">
        <div class="hidden">
            {{ $getAction('open_curator_picker') }}
        </div>
        <div wire:ignore x-init="" x-data="{
            state: @entangle($getStatePath())
        }">
            <textarea title="content" placeholder="content" name="content" x-model="state" class="prose" id="content" x-html="state"></textarea>
        </div>
    </x-dynamic-component>
    <script defer>
        document.addEventListener('livewire:initialized', async () => {
            const editor = await ClassicEditor
                .create(document.querySelector('#content'), {
                    simpleFileUpload: {
                        4: true,
                        // Headers sent along with the XMLHttpRequest to the upload server.
                        headers: {
                            // Use Laravel csrf_token()
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        fileTypes: [
                            '.pdf',
                            // '.doc',
                            // '.docx',
                            // '.xls',
                            // '.xlsx'
                        ]
                    },
                    simpleUpload: {
                        // The URL that the images are uploaded to.
                        // Use Laravel route here
                        uploadUrl: '{{ route('admin.ckeditor.upload') }}',
                        // Enable the XMLHttpRequest.withCredentials property.
                        withCredentials: true,
                        // Headers sent along with the XMLHttpRequest to the upload server.
                        headers: {
                            // Use Laravel csrf_token()
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        }
                    }
                })
                .then(editor => {
                    editor.model.document.on('change:data', () => {
                        @this.set('{{ $getStatePath() }}', editor.getData(), false);
                    });

                    editor.on('openMediaPicker', () => {
                        console.log('openMediaPicker')
                        @this.mountFormComponentAction('{{ $getStatePath() }}',
                            'open_curator_picker');
                    })

                    @this.on('insert-media', (data) => {
                        if (data.statePath != '{{ $getStatePath() }}') {
                            return;
                        }
                        let media = data.media[0]
                        const viewFragment =
                            editor.data.processor.toView(
                                `
                        <embed src="/storage/${media.path}#toolbar=0&amp;navpanes=0&amp;scrollbar=0" type="application/pdf" width="100%" class="pdf-embed-element">`
                            );
                        const modelFragment = editor.data.toModel(viewFragment);

                        editor.model.insertContent(
                            modelFragment,
                            editor.model.document.selection
                        );
                    });
                })
                .catch(error => {
                    console.error(error);
                    // alert('Đã có lỗi xảy ra.')
                });
        })
    </script>
</div>
