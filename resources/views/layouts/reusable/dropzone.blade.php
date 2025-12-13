<div class="upload-container">
    <div class="dropzone" id="dropzone">
        <p>Drag & drop images or click to select</p>
        <input type="file" id="fileInput" accept="image/png, image/jpeg, image/webp, image/jpg" multiple hidden>
    </div>
    <div id="previewContainer" style="margin-top:10px; display:flex; flex-wrap:wrap; gap:10px;"></div>
</div>
{{-- <form class="form" id="DropZoneForm" method="POST" action="{{ route('a.SaveProductImage') }}"
    enctype="multipart/form-data">
    @csrf
    <input type="hidden" id="product_id" name="product_id">
    @include('layouts.reusable.dropzone')

</form> --}}
<style>
    .dropzone {
        border: 2px dashed #ccc;
        border-radius: 10px;
        padding: 40px;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.3s, background-color 0.3s;
    }

    .dropzone.dragover {
        border-color: #4caf50;
        background-color: #f0fff0;
    }

    .dropzone p {
        margin: 0;
        font-size: 16px;
        color: #666;
    }

    .preview-image-wrapper {
        position: relative;
        width: 100px;
        height: 100px;
    }

    .preview-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    .remove-btn {
        position: absolute;
        top: -6px;
        right: -6px;
        background-color: #ff4d4f;
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        font-size: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
<script>
    (function() {
        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('fileInput');
        const previewContainer = document.getElementById('previewContainer');
        const form = document.getElementById('DropZoneForm');

        let selectedFiles = [];

        const allowedExtensions = ['png', 'jpg', 'jpeg', 'webp'];

        const allowedTypes = [
            'image/png',
            'image/jpg',
            'image/jpeg',
            'image/webp'
        ];

        const maxFiles = 5;

        dropzone.addEventListener('click', () => fileInput.click());

        fileInput.addEventListener('change', (e) => handleFiles(e.target.files));

        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('dragover');
        });

        dropzone.addEventListener('dragleave', (e) => {
            e.preventDefault();
            dropzone.classList.remove('dragover');
        });

        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('dragover');
            handleFiles(e.dataTransfer.files);
        });

        function handleFiles(files) {
            for (let file of files) {
                if (!allowedTypes.includes(file.type)) {
                    alert(`Only ${allowedExtensions.join(', ').toUpperCase()} files are allowed.`);
                    continue;
                }

                if (selectedFiles.length >= maxFiles) {
                    alert(`You can only upload up to ${maxFiles} images.`);
                    break;
                }

                selectedFiles.push(file);
                const reader = new FileReader();

                reader.onload = function(e) {
                    const wrapper = document.createElement('div');
                    wrapper.classList.add('preview-image-wrapper');

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.classList.add('preview-image');

                    const btn = document.createElement('button');
                    btn.classList.add('remove-btn');
                    btn.innerHTML = '×';

                    btn.addEventListener('click', () => {
                        // Remove from selectedFiles
                        selectedFiles = selectedFiles.filter(f => f !== file);
                        wrapper.remove();
                    });

                    wrapper.appendChild(img);
                    wrapper.appendChild(btn);
                    previewContainer.appendChild(wrapper);
                };

                reader.readAsDataURL(file);
            }
        }

        form.addEventListener('submit', (e) => {
            if (!selectedFiles.length) {
                alert('Please select at least one image.');
                e.preventDefault();
                return;
            }

            // Remove old hidden inputs
            form.querySelectorAll('input[name="images[]"]').forEach(i => i.remove());

            selectedFiles.forEach(file => {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'file';
                hiddenInput.name = 'images[]';
                const dt = new DataTransfer();
                dt.items.add(file);
                hiddenInput.files = dt.files;
                hiddenInput.style.display = 'none';
                form.appendChild(hiddenInput);
            });
        });
    })();
</script>

{{-- CONTROLLER --}}
{{-- public function saveImages(Request $request)
{
    // $request->file('images') is an array of uploaded files
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $path = $image->store('uploads', 'public'); // save to storage/app/public/uploads
            // Save $path to DB if needed
        }
    }

    return back()->with('success', 'Images uploaded successfully!');
} --}}


{{-- VALIDATION --}}
{{-- $request->validate([
    'images.*' => 'mimes:png,jpg,jpeg,webp|max:2048'
]); --}}
