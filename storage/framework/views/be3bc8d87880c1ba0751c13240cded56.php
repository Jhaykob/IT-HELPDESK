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
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <?php echo e(__('Ticket Details')); ?> - #<?php echo e($ticket->ticket_id); ?>

            </h2>
            <div class="flex gap-4">
                <?php if(Auth::user()->isAdmin() && $ticket->status === 'closed'): ?>
                    <form action="<?php echo e(route('tickets.update', $ticket)); ?>" method="POST">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <input type="hidden" name="status" value="open">
                        <?php if (isset($component)) { $__componentOriginal3b0e04e43cf890250cc4d85cff4d94af = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.secondary-button','data' => ['type' => 'submit','class' => 'text-xs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('secondary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','class' => 'text-xs']); ?>Recall Ticket <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af)): ?>
<?php $attributes = $__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af; ?>
<?php unset($__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b0e04e43cf890250cc4d85cff4d94af)): ?>
<?php $component = $__componentOriginal3b0e04e43cf890250cc4d85cff4d94af; ?>
<?php unset($__componentOriginal3b0e04e43cf890250cc4d85cff4d94af); ?>
<?php endif; ?>
                    </form>
                <?php endif; ?>
                <a href="<?php echo e(route('tickets.index')); ?>" class="text-sm text-gray-600 hover:text-gray-900 flex items-center font-bold">
                    &larr; Back to Queue
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <?php if($ticket->csat_rating): ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-8 <?php echo e($ticket->csat_rating >= 4 ? 'border-green-500' : ($ticket->csat_rating == 3 ? 'border-yellow-400' : 'border-red-500')); ?>">
            <div class="p-6 text-gray-900 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-bold text-gray-700">Customer Feedback</h3>
                    <p class="text-sm text-gray-500">Submitted <?php echo e($ticket->csat_submitted_at?->diffForHumans()); ?></p>
                    <?php if($ticket->csat_comment): ?>
                        <p class="mt-2 text-gray-800 italic">"<?php echo e($ticket->csat_comment); ?>"</p>
                    <?php else: ?>
                        <p class="mt-2 text-gray-400 italic">No additional comment provided.</p>
                    <?php endif; ?>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-black <?php echo e($ticket->csat_rating >= 4 ? 'text-green-600' : ($ticket->csat_rating == 3 ? 'text-yellow-500' : 'text-red-600')); ?>">
                        <?php echo e($ticket->csat_rating); ?> / 5
                    </div>
                    <div class="flex text-yellow-400 text-xl mt-1">
                        <?php $__currentLoopData = range(1, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span><?php echo e($i <= $ticket->csat_rating ? '★' : '☆'); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="md:col-span-2 space-y-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b border-gray-200">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-bold"><?php echo e($ticket->title); ?></h3>
                        <span class="text-xs text-gray-400 font-mono">ID: <?php echo e($ticket->ticket_id); ?></span>
                    </div>
                    <div class="flex items-center text-sm text-gray-500 mb-6 border-b pb-4 space-x-4">
                        <span>Posted by <strong><?php echo e($ticket->user->name); ?></strong></span>
                        <span><?php echo e($ticket->created_at->diffForHumans()); ?></span>
                    </div>
                    <div class="prose max-w-none text-gray-700 bg-gray-50 p-6 rounded-lg leading-relaxed">
                        <?php echo nl2br(e($ticket->message)); ?>

                    </div>
<<<<<<< HEAD

                    <?php if(!empty($ticket->attachment) && is_array($ticket->attachment) && count($ticket->attachment) > 0): ?>
                        <div class="mt-6 border-t border-gray-200 pt-6">
                            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Attachments (<?php echo e(count($ticket->attachment)); ?>)</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <?php $__currentLoopData = $ticket->attachment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filePath): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);
                                    ?>

                                    <div class="p-3 bg-white border border-gray-200 rounded-lg flex items-center justify-between shadow-sm hover:shadow transition">
                                        <div class="flex items-center space-x-3 overflow-hidden">
                                            <?php if($isImage): ?>
                                                <a href="<?php echo e(asset('storage/' . $filePath)); ?>" target="_blank" class="shrink-0 w-10 h-10 bg-gray-100 rounded block overflow-hidden border border-gray-200 hover:opacity-80 transition">
                                                    <img src="<?php echo e(asset('storage/' . $filePath)); ?>" alt="Attachment" class="object-cover w-full h-full">
                                                </a>
                                            <?php else: ?>
                                                <div class="shrink-0 w-10 h-10 bg-blue-50 text-blue-500 rounded flex items-center justify-center border border-blue-100">
                                                    <span class="text-[10px] font-black uppercase"><?php echo e($ext); ?></span>
                                                </div>
                                            <?php endif; ?>

                                            <div class="truncate">
                                                <p class="text-xs font-bold text-gray-700 truncate"><?php echo e(basename($filePath)); ?></p>
                                            </div>
                                        </div>

                                        <a href="<?php echo e(asset('storage/' . $filePath)); ?>" target="_blank" download class="shrink-0 ml-2 text-gray-400 hover:text-blue-600 transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        </a>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">
                    <div class="p-4 border-b border-gray-100 bg-gray-50">
                        <h4 class="font-bold text-gray-700 uppercase text-xs tracking-wider">Discussion Thread</h4>
                    </div>

                    <div id="discussion-container" class="p-6 space-y-4 max-h-[500px] overflow-y-auto scroll-smooth">
                        <?php $__empty_1 = true; $__currentLoopData = $ticket->comments->reverse(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php if(!$comment->is_internal || Auth::user()->isAgent()): ?>
                                <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4
                                    <?php echo e($comment->is_internal ? 'border-orange-400 bg-orange-50' : ($comment->user->isAgent() ? 'border-green-500' : 'border-blue-500')); ?> border border-gray-100">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="font-bold <?php echo e($comment->user->isAgent() ? 'text-green-700' : 'text-blue-700'); ?>">
                                            <?php echo e($comment->user->name); ?>

                                            <?php if($comment->user->isAgent()): ?> <span class="text-[10px] bg-green-100 text-green-800 px-2 py-0.5 rounded ml-2 uppercase font-black">Staff</span> <?php endif; ?>
                                            <?php if($comment->is_internal): ?> <span class="text-[10px] bg-orange-200 text-orange-900 px-2 py-0.5 rounded ml-2 uppercase font-black">Internal Note</span> <?php endif; ?>
                                        </span>
                                        <span class="text-[10px] text-gray-400 font-bold uppercase"><?php echo e($comment->created_at->diffForHumans()); ?></span>
                                    </div>
                                    <p class="text-gray-700 text-sm leading-relaxed"><?php echo e($comment->message); ?></p>

                                    <?php if(!empty($comment->attachment) && is_array($comment->attachment) && count($comment->attachment) > 0): ?>
                                        <div class="mt-4 border-t border-gray-100 <?php echo e($comment->is_internal ? 'border-orange-200' : ''); ?> pt-4">
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                <?php $__currentLoopData = $comment->attachment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filePath): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php
                                                        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);
                                                    ?>
                                                    <div class="p-2 bg-white border border-gray-200 rounded-md flex items-center justify-between shadow-sm hover:shadow transition">
                                                        <div class="flex items-center space-x-2 overflow-hidden">
                                                            <?php if($isImage): ?>
                                                                <a href="<?php echo e(asset('storage/' . $filePath)); ?>" target="_blank" class="shrink-0 w-8 h-8 bg-gray-100 rounded block overflow-hidden border border-gray-200 hover:opacity-80 transition">
                                                                    <img src="<?php echo e(asset('storage/' . $filePath)); ?>" alt="Attachment" class="object-cover w-full h-full">
                                                                </a>
                                                            <?php else: ?>
                                                                <div class="shrink-0 w-8 h-8 bg-blue-50 text-blue-500 rounded flex items-center justify-center border border-blue-100">
                                                                    <span class="text-[8px] font-black uppercase"><?php echo e($ext); ?></span>
                                                                </div>
                                                            <?php endif; ?>
                                                            <div class="truncate">
                                                                <p class="text-[10px] font-bold text-gray-600 truncate"><?php echo e(basename($filePath)); ?></p>
                                                            </div>
                                                        </div>
                                                        <a href="<?php echo e(asset('storage/' . $filePath)); ?>" target="_blank" download class="shrink-0 ml-2 text-gray-400 hover:text-blue-600 transition">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                                        </a>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-center py-8 text-gray-400">
                                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                <p class="text-sm font-semibold">No replies yet.</p>
                                <p class="text-xs">Be the first to start the conversation.</p>
                            </div>
                        <?php endif; ?>
                    </div>
=======
                </div>

                <div class="space-y-4">
                    <h4 class="font-bold text-gray-700 uppercase text-xs tracking-wider">Discussion Thread</h4>
                    <?php $__currentLoopData = $ticket->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(!$comment->is_internal || Auth::user()->isAgent()): ?>
                            <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 
                                <?php echo e($comment->is_internal ? 'border-orange-400 bg-orange-50' : ($comment->user->isAgent() ? 'border-green-500' : 'border-blue-500')); ?>">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="font-bold <?php echo e($comment->user->isAgent() ? 'text-green-700' : 'text-blue-700'); ?>">
                                        <?php echo e($comment->user->name); ?> 
                                        <?php if($comment->user->isAgent()): ?> <span class="text-[10px] bg-green-100 text-green-800 px-2 py-0.5 rounded ml-2 uppercase font-black">Staff</span> <?php endif; ?>
                                        <?php if($comment->is_internal): ?> <span class="text-[10px] bg-orange-200 text-orange-900 px-2 py-0.5 rounded ml-2 uppercase font-black">Internal Note</span> <?php endif; ?>
                                    </span>
                                    <span class="text-[10px] text-gray-400 font-bold uppercase"><?php echo e($comment->created_at->diffForHumans()); ?></span>
                                </div>
                                <p class="text-gray-700 text-sm leading-relaxed"><?php echo e($comment->message); ?></p>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
                </div>

                <?php if(!$ticket->isReadOnly() || Auth::user()->isAdmin()): ?>
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
<<<<<<< HEAD
                        <form action="<?php echo e(route('tickets.comments.store', $ticket)); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <textarea name="message" rows="4" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" placeholder="Type your reply..."></textarea>

                            <div class="mt-4 mb-4">
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Attach Files (Optional)</label>

                                <div class="flex flex-col w-full">
                                    <label id="comment-drop-zone" for="comment-attachments" class="flex flex-col items-center justify-center w-full h-20 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition relative overflow-hidden group mb-2">
                                        <div class="flex flex-col items-center justify-center pointer-events-none">
                                            <svg class="w-6 h-6 mb-1 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                            </svg>
                                            <p class="text-xs text-gray-500"><span class="font-semibold text-blue-600">Click to attach</span> or drag and drop</p>
                                        </div>
                                        <input id="comment-attachments" name="attachments[]" type="file" class="hidden" multiple accept="image/*,.pdf,.txt,.zip,.csv,.doc,.docx" />
                                    </label>

                                    <p id="comment-file-error" class="hidden text-xs text-red-600 font-medium mb-2"></p>
                                    <ul id="comment-file-list" class="space-y-1"></ul>
                                </div>
                            </div>

                            <div class="mt-4 flex justify-between items-center border-t pt-4">
=======
                        <form action="<?php echo e(route('tickets.comments.store', $ticket)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <textarea name="message" rows="4" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" placeholder="Type your reply..."></textarea>
                            
                            <div class="mt-4 flex justify-between items-center">
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
                                <?php if(Auth::user()->isAgent()): ?>
                                    <label class="inline-flex items-center text-sm text-gray-600 cursor-pointer">
                                        <input type="checkbox" name="is_internal" value="1" class="rounded border-gray-300 text-orange-600">
                                        <span class="ml-2 font-semibold">Post as Internal Note</span>
                                    </label>
                                <?php else: ?>
                                    <div></div>
                                <?php endif; ?>
                                <button type="submit" class="bg-gray-800 text-white font-bold py-2 px-8 rounded-lg hover:bg-gray-700 transition uppercase text-xs">Post Reply</button>
                            </div>
                        </form>
                    </div>
<<<<<<< HEAD

                    <script>
                        // AUTO-SCROLL LOGIC FOR THREAD
                        document.addEventListener("DOMContentLoaded", function() {
                            const discussionContainer = document.getElementById('discussion-container');
                            if (discussionContainer) {
                                discussionContainer.scrollTop = discussionContainer.scrollHeight;
                            }
                        });

                        // ATTACHMENT LOGIC
                        const commentDropZone = document.getElementById('comment-drop-zone');
                        const commentFileInput = document.getElementById('comment-attachments');
                        const commentFileList = document.getElementById('comment-file-list');
                        const commentFileError = document.getElementById('comment-file-error');

                        const COMMENT_MAX_FILE_SIZE = 2 * 1024 * 1024; // 2MB
                        const COMMENT_MAX_FILES = 5;
                        const commentDataTransfer = new DataTransfer();

                        function updateCommentUI() {
                            commentFileList.innerHTML = '';
                            commentFileInput.files = commentDataTransfer.files;

                            Array.from(commentDataTransfer.files).forEach((file, index) => {
                                const li = document.createElement('li');
                                li.className = "flex items-center justify-between p-2 bg-white border border-gray-200 rounded shadow-sm";

                                const isImage = file.type.startsWith('image/');
                                const iconHtml = isImage
                                    ? `<svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>`
                                    : `<svg class="w-4 h-4 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>`;

                                li.innerHTML = `
                                    <div class="flex items-center truncate w-full text-xs">
                                        ${iconHtml}
                                        <span class="font-medium text-gray-700 truncate">${file.name}</span>
                                        <span class="text-gray-400 ml-2">(${(file.size / 1024 / 1024).toFixed(2)} MB)</span>
                                    </div>
                                    <button type="button" class="ml-3 text-red-500 hover:text-red-700 focus:outline-none comment-remove-btn" data-index="${index}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                `;
                                commentFileList.appendChild(li);
                            });

                            document.querySelectorAll('.comment-remove-btn').forEach(btn => {
                                btn.addEventListener('click', function() {
                                    removeCommentFile(parseInt(this.getAttribute('data-index')));
                                });
                            });
                        }

                        function removeCommentFile(index) {
                            const newDt = new DataTransfer();
                            Array.from(commentDataTransfer.files).forEach((file, i) => {
                                if (i !== index) newDt.items.add(file);
                            });
                            commentDataTransfer.items.clear();
                            Array.from(newDt.files).forEach(file => commentDataTransfer.items.add(file));
                            updateCommentUI();
                        }

                        function handleCommentFiles(newFiles) {
                            commentFileError.classList.add('hidden');
                            commentDropZone.classList.remove('border-red-500', 'bg-red-50', 'border-blue-500', 'bg-blue-50');

                            Array.from(newFiles).forEach(file => {
                                if (commentDataTransfer.items.length >= COMMENT_MAX_FILES) {
                                    commentFileError.textContent = `You can only upload up to ${COMMENT_MAX_FILES} files.`;
                                    commentFileError.classList.remove('hidden');
                                    return;
                                }
                                if (file.size > COMMENT_MAX_FILE_SIZE) {
                                    commentFileError.textContent = `File "${file.name}" exceeds 2MB limit.`;
                                    commentFileError.classList.remove('hidden');
                                    return;
                                }

                                let isDuplicate = Array.from(commentDataTransfer.files).some(f => f.name === file.name && f.size === file.size);
                                if (!isDuplicate) {
                                    commentDataTransfer.items.add(file);
                                }
                            });
                            updateCommentUI();
                        }

                        commentFileInput.addEventListener('change', function() {
                            handleCommentFiles(this.files);
                            // Do not clear this.value so submission works!
                        });

                        commentDropZone.addEventListener('dragover', (e) => {
                            e.preventDefault();
                            commentDropZone.classList.add('border-blue-500', 'bg-blue-50');
                        });
                        commentDropZone.addEventListener('dragleave', () => {
                            commentDropZone.classList.remove('border-blue-500', 'bg-blue-50');
                        });
                        commentDropZone.addEventListener('drop', (e) => {
                            e.preventDefault();
                            handleCommentFiles(e.dataTransfer.files);
                        });
                    </script>
                <?php endif; ?>
            </div>

            <div class="md:col-span-1 space-y-6">

=======
                <?php endif; ?>
            </div>
            

            <div class="md:col-span-1 space-y-6">
                
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
                <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-100">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Ticket Stats</h4>
                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Status:</span>
                            <?php
                                $colors = ['new' => 'bg-purple-100 text-purple-800', 'open' => 'bg-green-100 text-green-800', 'pending_customer' => 'bg-yellow-100 text-yellow-800', 'resolved' => 'bg-blue-100 text-blue-800', 'closed' => 'bg-gray-100 text-gray-800', 'cancelled' => 'bg-red-100 text-red-800'];
                                $color = $colors[$ticket->status] ?? 'bg-gray-100 text-gray-800';
                            ?>
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase <?php echo e($color); ?>">
                                <?php echo e(str_replace('_', ' ', $ticket->status)); ?>

                            </span>
                        </div>
                    </div>
                </div>

                <?php if(Auth::user()->isAgent()): ?>
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-100">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Ticket Owner</h4>
                        <?php if($ticket->assigned_to): ?>
                            <div class="flex items-center gap-3 p-3 bg-indigo-50 rounded-lg border border-indigo-100 mb-4">
                                <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-black text-sm">
                                    <?php echo e(substr($ticket->assignedAgent->name, 0, 1)); ?>

                                </div>
                                <div>
                                    <p class="text-sm font-bold text-indigo-900"><?php echo e($ticket->assignedAgent->name); ?></p>
                                    <p class="text-[10px] text-indigo-500 font-bold uppercase">Assigned Staff</p>
                                </div>
                            </div>
                            <?php if (isset($component)) { $__componentOriginald411d1792bd6cc877d687758b753742c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald411d1792bd6cc877d687758b753742c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.primary-button','data' => ['xData' => '','xOn:click.prevent' => '$dispatch(\'open-modal\', \'reassign-modal\')','class' => 'w-full justify-center text-xs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('primary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-data' => '','x-on:click.prevent' => '$dispatch(\'open-modal\', \'reassign-modal\')','class' => 'w-full justify-center text-xs']); ?>
                                Reassign Ticket
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $attributes = $__attributesOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__attributesOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $component = $__componentOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__componentOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if(Auth::id() === $ticket->assigned_to || Auth::user()->isAdmin()): ?>
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-100">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Collaborators</h4>
                        <div class="mb-4 space-y-2">
                            <?php $__currentLoopData = $ticket->collaborators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $collab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center text-xs font-bold text-gray-600">
                                    <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
                                    <?php echo e($collab->name); ?>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php if (isset($component)) { $__componentOriginal3b0e04e43cf890250cc4d85cff4d94af = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.secondary-button','data' => ['xData' => '','xOn:click.prevent' => '$dispatch(\'open-modal\', \'collab-modal\')','class' => 'w-full justify-center text-xs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('secondary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-data' => '','x-on:click.prevent' => '$dispatch(\'open-modal\', \'collab-modal\')','class' => 'w-full justify-center text-xs']); ?>
                            Manage Collaborators
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af)): ?>
<?php $attributes = $__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af; ?>
<?php unset($__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b0e04e43cf890250cc4d85cff4d94af)): ?>
<?php $component = $__componentOriginal3b0e04e43cf890250cc4d85cff4d94af; ?>
<?php unset($__componentOriginal3b0e04e43cf890250cc4d85cff4d94af); ?>
<?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if(Auth::user()->isAdmin() || (Auth::user()->isAgent() && $ticket->assigned_to === Auth::id())): ?>
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-100">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Update Progress</h4>
                        <form action="<?php echo e(route('tickets.update', $ticket)); ?>" method="POST" class="mb-6">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <select name="status" class="w-full border-gray-300 rounded-md text-xs mb-3 shadow-sm">
                                <option value="open" <?php echo e($ticket->status == 'open' ? 'selected' : ''); ?>>Open</option>
                                <option value="pending_customer" <?php echo e($ticket->status == 'pending_customer' ? 'selected' : ''); ?>>Pending Customer</option>
                                <option value="resolved" <?php echo e($ticket->status == 'resolved' ? 'selected' : ''); ?>>Resolved</option>
                                <option value="closed" <?php echo e($ticket->status == 'closed' ? 'selected' : ''); ?>>Closed</option>
                            </select>
                            <button type="submit" class="w-full bg-gray-800 text-white text-[10px] font-black py-2.5 rounded-lg uppercase tracking-widest hover:bg-black transition">Save Status</button>
                        </form>

                        <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'cancel-modal')" class="w-full text-red-600 border-2 border-red-600 hover:bg-red-600 hover:text-white text-[10px] font-black py-2.5 rounded-lg uppercase tracking-widest transition-all">
                            Terminate Ticket
                        </button>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'reassign-modal','focusable' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'reassign-modal','focusable' => true]); ?>
        <div class="p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Reassign Ticket #<?php echo e($ticket->ticket_id); ?></h2>
            <form action="<?php echo e(route('tickets.reassign', $ticket)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-4">
                    <label class="block text-xs font-black text-gray-500 uppercase mb-2">Select Staff Member</label>
                    <select name="assigned_to" class="w-full text-sm border-gray-300 rounded-md shadow-sm" required>
                        <option value="">Choose technician...</option>
                        <?php $__currentLoopData = \App\Models\User::whereIn('role', ['agent', 'admin'])->where('id', '!=', $ticket->assigned_to)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($staff->id); ?>"><?php echo e($staff->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-black text-gray-400 uppercase mb-2">Reason for Change</label>
                    <textarea name="reason" rows="3" class="w-full text-sm border-gray-300 rounded-md shadow-sm" required></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <?php if (isset($component)) { $__componentOriginal3b0e04e43cf890250cc4d85cff4d94af = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.secondary-button','data' => ['xOn:click' => '$dispatch(\'close\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('secondary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-on:click' => '$dispatch(\'close\')']); ?>Cancel <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af)): ?>
<?php $attributes = $__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af; ?>
<?php unset($__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b0e04e43cf890250cc4d85cff4d94af)): ?>
<?php $component = $__componentOriginal3b0e04e43cf890250cc4d85cff4d94af; ?>
<?php unset($__componentOriginal3b0e04e43cf890250cc4d85cff4d94af); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginald411d1792bd6cc877d687758b753742c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald411d1792bd6cc877d687758b753742c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.primary-button','data' => ['class' => 'bg-indigo-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('primary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-indigo-600']); ?>Update Assignment <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $attributes = $__attributesOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__attributesOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $component = $__componentOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__componentOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
                </div>
            </form>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>

    <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'collab-modal','focusable' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'collab-modal','focusable' => true]); ?>
        <div class="p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Manage Collaborators</h2>
            <form action="<?php echo e(route('tickets.collaborators.store', $ticket)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-6">
                    <label class="block text-xs font-black text-gray-500 uppercase mb-2">Add Technical Staff</label>
                    <select name="user_id" class="w-full text-sm border-gray-300 rounded-md shadow-sm" required>
                        <option value="">Select Staff...</option>
                        <?php $__currentLoopData = \App\Models\User::whereIn('role', ['agent', 'admin'])->where('id', '!=', Auth::id())->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($staff->id); ?>"><?php echo e($staff->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="flex justify-end gap-3">
                    <?php if (isset($component)) { $__componentOriginal3b0e04e43cf890250cc4d85cff4d94af = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.secondary-button','data' => ['xOn:click' => '$dispatch(\'close\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('secondary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-on:click' => '$dispatch(\'close\')']); ?>Cancel <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af)): ?>
<?php $attributes = $__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af; ?>
<?php unset($__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b0e04e43cf890250cc4d85cff4d94af)): ?>
<?php $component = $__componentOriginal3b0e04e43cf890250cc4d85cff4d94af; ?>
<?php unset($__componentOriginal3b0e04e43cf890250cc4d85cff4d94af); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginald411d1792bd6cc877d687758b753742c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald411d1792bd6cc877d687758b753742c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.primary-button','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('primary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Add to Ticket <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $attributes = $__attributesOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__attributesOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $component = $__componentOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__componentOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
                </div>
            </form>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>

    <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'cancel-modal','focusable' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'cancel-modal','focusable' => true]); ?>
        <div class="p-6">
            <h2 class="text-lg font-bold text-red-600 mb-4">Terminate Ticket</h2>
            <form action="<?php echo e(route('tickets.cancel', $ticket)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-6">
                    <label class="block text-xs font-black text-red-500 uppercase mb-2">Reason for Cancellation</label>
                    <textarea name="reason" rows="3" class="w-full text-sm border-red-100 bg-red-50 rounded-md" required></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <?php if (isset($component)) { $__componentOriginal3b0e04e43cf890250cc4d85cff4d94af = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.secondary-button','data' => ['xOn:click' => '$dispatch(\'close\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('secondary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-on:click' => '$dispatch(\'close\')']); ?>Cancel <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af)): ?>
<?php $attributes = $__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af; ?>
<?php unset($__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b0e04e43cf890250cc4d85cff4d94af)): ?>
<?php $component = $__componentOriginal3b0e04e43cf890250cc4d85cff4d94af; ?>
<?php unset($__componentOriginal3b0e04e43cf890250cc4d85cff4d94af); ?>
<?php endif; ?>
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md font-bold text-xs uppercase tracking-widest">Confirm Termination</button>
                </div>
            </form>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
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
<?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/tickets/show.blade.php ENDPATH**/ ?>
=======
<?php endif; ?><?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/tickets/show.blade.php ENDPATH**/ ?>
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
