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
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <?php echo e(__('Job Card')); ?> #JC-<?php echo e($jobCard->id); ?>

            </h2>
            <div class="flex gap-2">
                <a href="<?php echo e(route('admin.job-cards.index')); ?>" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 text-sm font-bold">
                    &larr; Back to Board
                </a>
                <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm font-bold flex items-center gap-2">
                    Print Sheet
                </button>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-600">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900"><?php echo e($jobCard->title); ?></h3>
                                <p class="text-sm text-gray-500">Service for: <?php echo e($jobCard->device_name ?? 'N/A'); ?></p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-sm font-bold bg-blue-50 text-blue-800 uppercase">
                                <?php echo e($jobCard->priority); ?>

                            </span>
                        </div>
                        <div class="text-sm text-gray-700 whitespace-pre-line border-t pt-4">
                            <h4 class="font-bold uppercase text-xs text-gray-500 mb-2">Scope of Work</h4>
                            <?php echo e($jobCard->scope_of_work); ?>

                        </div>
                    </div>

                    <div>
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Materials Used</label>
                                    <textarea name="materials_used" rows="2" class="w-full border-gray-300 rounded text-sm" placeholder="Parts/Cables..."><?php echo e($jobCard->materials_used); ?></textarea>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Technician Notes</label>
                                    <textarea name="technician_notes" rows="3" class="w-full border-gray-300 rounded text-sm" placeholder="Work summary..."><?php echo e($jobCard->technician_notes); ?></textarea>
                                </div>

                    <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-200">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2 text-sm uppercase">
                            <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Client Acceptance
                        </h4>
                        <?php if($jobCard->signature_url): ?>
                            <div class="text-center bg-green-50 p-6 rounded border border-green-200">
                                <img src="<?php echo e(asset($jobCard->signature_url)); ?>" class="mx-auto h-24 border-b border-gray-300">
                                <p class="text-xs text-gray-400 mt-2 italic">Signed <?php echo e($jobCard->signed_at->format('M d, Y h:i A')); ?></p>
                            </div>
                        <?php else: ?>
                            <form action="<?php echo e(route('admin.job-cards.sign', $jobCard)); ?>" method="POST" id="signature-form">
                                <?php echo csrf_field(); ?>
                                <div class="border rounded bg-gray-50 mb-4">
                                    <canvas id="signature-pad" class="w-full h-40"></canvas>
                                </div>
                                <input type="hidden" name="signature" id="signature-input">
                                <div class="flex justify-between">
                                    <button type="button" id="clear-btn" class="text-xs text-red-500 font-bold underline uppercase">Clear</button>
                                    <button type="button" onclick="submitSignature()" class="bg-green-600 text-white px-6 py-2 rounded font-bold text-sm">Sign & Close Job</button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="md:col-span-1 space-y-6">
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-200">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2 text-sm uppercase">
                            <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2H-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            Live Progress Tracker
                        </h4>

                        <form action="<?php echo e(route('admin.job-cards.update', $jobCard)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>

                            <div class="space-y-2 mb-6">
                                <?php
                                    $items = is_string($jobCard->checklist) ? explode(',', $jobCard->checklist) : ($jobCard->checklist ?? []);
                                ?>
                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(trim($item)): ?>
                                        <label class="flex items-center p-2 bg-gray-50 rounded border border-gray-100 cursor-pointer hover:bg-blue-50">
                                            <input type="checkbox" name="completed_tasks[]" value="<?php echo e($item); ?>" 
                                                   class="rounded border-gray-300 text-blue-600 mr-3" checked>
                                            <span class="text-xs text-gray-700"><?php echo e(trim($item)); ?></span>
                                        </label>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <div class="space-y-4 pt-4 border-t border-gray-100">
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Status</label>
                                    <select name="status" class="w-full border-gray-300 rounded text-sm">
                                        <option value="In Progress" <?php echo e($jobCard->status == 'In Progress' ? 'selected' : ''); ?>>In Progress</option>
                                        <option value="On Hold" <?php echo e($jobCard->status == 'On Hold' ? 'selected' : ''); ?>>On Hold</option>
                                        <option value="Completed" <?php echo e($jobCard->status == 'Completed' ? 'selected' : ''); ?>>Completed</option>
                                    </select>
                                </div>
                                
                            </div>

                            <button type="submit" class="w-full mt-6 bg-blue-600 text-white font-bold py-3 rounded shadow hover:bg-blue-700 transition text-sm">
                                Update Work Log
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var canvas = document.getElementById('signature-pad');
            if (canvas) {
                var signaturePad = new SignaturePad(canvas);
                function resize() {
                    var ratio = Math.max(window.devicePixelRatio || 1, 1);
                    canvas.width = canvas.offsetWidth * ratio;
                    canvas.height = canvas.offsetHeight * ratio;
                    canvas.getContext("2d").scale(ratio, ratio);
                }
                window.onresize = resize;
                resize();
                document.getElementById('clear-btn').addEventListener('click', () => signaturePad.clear());
                window.submitSignature = function() {
                    if (signaturePad.isEmpty()) return alert("Signature required.");
                    document.getElementById('signature-input').value = signaturePad.toDataURL();
                    document.getElementById('signature-form').submit();
                };
            }
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/admin/job-cards/show.blade.php ENDPATH**/ ?>