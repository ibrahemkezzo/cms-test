
// Tags input with create new
document.addEventListener('DOMContentLoaded', function () {
    const tagsInput = document.getElementById('tags-input');
    const container = document.getElementById('tags-container');

    tagsInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && this.value.trim()) {
            e.preventDefault();
            const tagName = this.value.trim();

            // Add as hidden input (name only, backend will handle create/find)
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'tags[]';
            hiddenInput.value = tagName;

            const badge = document.createElement('span');
            badge.className = 'badge bg-primary me-1 mb-1 p-2';
            badge.innerHTML = tagName + ' <i class="fa fa-times text-white ms-2 tag-remove" style="cursor:pointer;"></i>';
            badge.appendChild(hiddenInput);

            container.appendChild(badge);
            this.value = '';

            // Remove tag
            badge.querySelector('.tag-remove').addEventListener('click', () => {
                badge.remove();
            });
        }
    });

    // Remove existing tags
    document.querySelectorAll('.tag-remove').forEach(btn => {
        btn.addEventListener('click', () => {
            btn.parentElement.remove();
        });
    });

    // Delete featured media
    // document.querySelectorAll('.delete-media-btn').forEach(btn => {
    //     btn.addEventListener('click', function () {
    //         if (confirm('{{ __("Are you sure you want to delete this image?") }}')) {
    //             const mediaId = this.dataset.mediaId;
    //             fetch('{{ route("dashboard.articles.delete-media", ":id") }}'.replace(':id', mediaId), {
    //                 method: 'DELETE',
    //                 headers: {
    //                     'X-CSRF-TOKEN': '{{ csrf_token() }}'
    //                 }
    //             }).then(() => {
    //                 this.closest('.col-md-3').remove();
    //             });
    //         }
    //     });
    // });
});

