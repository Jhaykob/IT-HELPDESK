<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Create New Support Ticket')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
<<<<<<< HEAD

=======
                    
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
                    <form action="<?php echo e(route('tickets.store')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>

                        <div class="mb-4">
                            <label for="title" class="block text-sm font-medium text-gray-700">Ticket Title</label>
                            <input type="text" name="title" id="title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>

                        <div class="mb-4">
                            <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                            <select name="category_id" id="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="priority" class="block text-sm font-medium text-gray-700">Priority</label>
                            <select name="priority" id="priority" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="message" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="message" id="message" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
                        </div>

                        <div class="mb-6">
<<<<<<< HEAD
                            <label class="block text-sm font-medium text-gray-700 mb-2">Attachments (Up to 5 files, Max 2MB each)</label>

                            <div class="flex flex-col w-full">
                                <label id="drop-zone" for="attachments" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition relative overflow-hidden group mb-4">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6 pointer-events-none">
                                        <svg class="w-8 h-8 mb-2 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                        <p class="text-sm text-gray-500"><span class="font-semibold text-blue-600">Click to upload</span> or drag and drop</p>
                                    </div>

                                    <input id="attachments" name="attachments[]" type="file" class="hidden" multiple accept="image/*,.pdf,.txt,.zip,.csv,.doc,.docx" />
                                </label>

                                <p id="file-error" class="hidden text-sm text-red-600 font-medium mb-2"></p>

                                <ul id="file-list" class="space-y-2"></ul>
=======
                            <label class="block text-sm font-medium text-gray-700 mb-2">Attachment (Optional)</label>
                            
                            <div class="flex items-center justify-center w-full">
                                <label id="drop-zone" for="attachment" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition relative overflow-hidden">
                                    
                                    <div id="upload-ui" class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                        <p class="text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                        <p class="text-xs text-gray-500">SVG, PNG, JPG or GIF (Max 2MB)</p>
                                    </div>

                                    <div id="preview-container" class="hidden absolute inset-0 w-full h-full flex items-center justify-center bg-gray-50">
                                        <img id="preview-image" src="#" alt="Preview" class="max-h-full max-w-full object-contain p-2" />
                                        <div class="absolute bottom-2 right-2 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-75">
                                            Click to Change
                                        </div>
                                    </div>

                                    <input id="attachment" name="attachment" type="file" class="hidden" accept="image/*" />
                                </label>
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
                            </div>
                        </div>

                        <script>
                            const dropZone = document.getElementById('drop-zone');
<<<<<<< HEAD
                            const fileInput = document.getElementById('attachments');
                            const fileList = document.getElementById('file-list');
                            const fileError = document.getElementById('file-error');

                            const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2MB
                            const MAX_FILES = 5;

                            // The virtual container for our files
                            const dataTransfer = new DataTransfer();

                            function updateUI() {
                                fileList.innerHTML = ''; // Clear list
                                fileInput.files = dataTransfer.files; // Sync with real input

                                Array.from(dataTransfer.files).forEach((file, index) => {
                                    const li = document.createElement('li');
                                    li.className = "flex items-center justify-between p-3 bg-white border border-gray-200 rounded-md shadow-sm";

                                    const isImage = file.type.startsWith('image/');
                                    const iconHtml = isImage
                                        ? `<svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>`
                                        : `<svg class="w-5 h-5 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>`;

                                    li.innerHTML = `
                                        <div class="flex items-center truncate w-full">
                                            ${iconHtml}
                                            <span class="text-sm font-medium text-gray-700 truncate">${file.name}</span>
                                            <span class="text-xs text-gray-400 ml-2">(${(file.size / 1024 / 1024).toFixed(2)} MB)</span>
                                        </div>
                                        <button type="button" class="ml-4 text-red-500 hover:text-red-700 focus:outline-none remove-btn" data-index="${index}">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    `;
                                    fileList.appendChild(li);
                                });

                                // Attach remove events
                                document.querySelectorAll('.remove-btn').forEach(btn => {
                                    btn.addEventListener('click', function() {
                                        removeFile(parseInt(this.getAttribute('data-index')));
                                    });
                                });
                            }

                            function removeFile(index) {
                                const newDt = new DataTransfer();
                                Array.from(dataTransfer.files).forEach((file, i) => {
                                    if (i !== index) newDt.items.add(file);
                                });
                                dataTransfer.items.clear();
                                Array.from(newDt.files).forEach(file => dataTransfer.items.add(file));
                                updateUI();
                            }

                            function handleFiles(newFiles) {
                                fileError.classList.add('hidden');
                                dropZone.classList.remove('border-red-500', 'bg-red-50', 'border-blue-500', 'bg-blue-50');

                                Array.from(newFiles).forEach(file => {
                                    if (dataTransfer.items.length >= MAX_FILES) {
                                        fileError.textContent = `You can only upload up to ${MAX_FILES} files.`;
                                        fileError.classList.remove('hidden');
                                        return;
                                    }
                                    if (file.size > MAX_FILE_SIZE) {
                                        fileError.textContent = `File "${file.name}" exceeds the 2MB limit and was skipped.`;
                                        fileError.classList.remove('hidden');
                                        return;
                                    }

                                    // Prevent duplicates
                                    let isDuplicate = Array.from(dataTransfer.files).some(f => f.name === file.name && f.size === file.size);
                                    if (!isDuplicate) {
                                        dataTransfer.items.add(file);
                                    }
                                });
                                updateUI();
                            }

                            fileInput.addEventListener('change', function() {
                                handleFiles(this.files);
                            });

=======
                            const fileInput = document.getElementById('attachment');
                            const uploadUI = document.getElementById('upload-ui');
                            const previewContainer = document.getElementById('preview-container');
                            const previewImage = document.getElementById('preview-image');

                            // Helper: Read and display the file
                            function showPreview(file) {
                                if (file && file.type.startsWith('image/')) {
                                    const reader = new FileReader();
                                    reader.onload = function(e) {
                                        previewImage.src = e.target.result;
                                        uploadUI.classList.add('hidden');       // Hide the icon
                                        previewContainer.classList.remove('hidden'); // Show the image
                                    }
                                    reader.readAsDataURL(file);
                                }
                            }

                            // 1. Handle Click Selection
                            fileInput.addEventListener('change', function() {
                                if (this.files.length > 0) {
                                    showPreview(this.files[0]);
                                }
                            });

                            // 2. Drag Events
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
                            dropZone.addEventListener('dragover', (e) => {
                                e.preventDefault();
                                dropZone.classList.add('border-blue-500', 'bg-blue-50');
                            });
<<<<<<< HEAD
                            dropZone.addEventListener('dragleave', () => {
                                dropZone.classList.remove('border-blue-500', 'bg-blue-50');
                            });
                            dropZone.addEventListener('drop', (e) => {
                                e.preventDefault();
                                handleFiles(e.dataTransfer.files);
                            });
                        </script>
=======

                            dropZone.addEventListener('dragleave', () => {
                                dropZone.classList.remove('border-blue-500', 'bg-blue-50');
                            });

                            dropZone.addEventListener('drop', (e) => {
                                e.preventDefault();
                                dropZone.classList.remove('border-blue-500', 'bg-blue-50');

                                if (e.dataTransfer.files.length > 0) {
                                    fileInput.files = e.dataTransfer.files; // Sync input
                                    showPreview(e.dataTransfer.files[0]);   // Show image
                                }
                            });
                        </script>

>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
                        <div class="flex justify-end">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Submit Ticket
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<<<<<<< HEAD
<?php endif; ?>
<?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/tickets/create.blade.php ENDPATH**/ ?>
=======
<?php endif; ?><?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/tickets/create.blade.php ENDPATH**/ ?>
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
