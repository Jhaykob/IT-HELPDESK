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
            <?php echo e(isset($ticket) ? __('Generate Job Card from Ticket #') . $ticket->id : __('Create New Standalone Job')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <?php if($errors->any()): ?>
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-400 text-red-700 shadow-sm rounded-r-lg">
                    <p class="font-bold mb-2 text-sm uppercase">Please fix the following errors:</p>
                    <ul class="list-disc list-inside text-xs">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('admin.job-cards.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                
                <?php if(isset($ticket)): ?>
                    <input type="hidden" name="ticket_id" value="<?php echo e($ticket->id); ?>">
                <?php endif; ?>

                <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block font-bold text-gray-700 mb-2">Job Title</label>
                            
                            <input type="text" name="title" 
                                class="w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 <?php echo e($errors->has('title') ? 'border-red-500' : 'border-gray-300'); ?>" 
                                required 
                                value="<?php echo e(old('title', isset($ticket) ? 'Fix: ' . $ticket->title : '')); ?>">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-2">Assign Technician</label>
                            <select name="technician_id" 
                                class="w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 <?php echo e($errors->has('technician_id') ? 'border-red-500' : 'border-gray-300'); ?>" 
                                required>
                                <option value="">Select Technician...</option>
                                <?php $__currentLoopData = $technicians; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($tech->id); ?>" <?php echo e(old('technician_id') == $tech->id ? 'selected' : ''); ?>>
                                        <?php echo e($tech->name); ?> (<?php echo e(ucfirst($tech->role)); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block font-bold text-gray-700 mb-2">Priority</label>
                            <select name="priority" class="w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                                <option value="low" <?php echo e(old('priority') == 'low' ? 'selected' : ''); ?>>Low</option>
                                <option value="medium" <?php echo e(old('priority', 'medium') == 'medium' ? 'selected' : ''); ?>>Standard</option>
                                <option value="high" <?php echo e(old('priority') == 'high' ? 'selected' : ''); ?>>High / Critical</option>
                                <option value="emergency" <?php echo e(old('priority') == 'emergency' ? 'selected' : ''); ?>>Emergency</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-2">Location / Site</label>
                            <input type="text" name="location" 
                                class="w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 <?php echo e($errors->has('location') ? 'border-red-500' : 'border-gray-300'); ?>" 
                                required
                                value="<?php echo e(old('location')); ?>"
                                placeholder="e.g. Server Room">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-2">Device Name (Asset)</label>
                            <input type="text" name="device_name" 
                                class="w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm" 
                                value="<?php echo e(old('device_name')); ?>"
                                placeholder="e.g. LAPTOP-001">
                        </div>
                    </div>

                    <hr class="border-gray-100">

                    <div>
                        <label class="block font-bold text-gray-700 mb-2">Scope of Work (Technical Instructions)</label>
                        <textarea name="scope_of_work" rows="5" 
                            class="w-full rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 <?php echo e($errors->has('scope_of_work') ? 'border-red-500' : 'border-gray-300'); ?>" 
                            required 
                            placeholder="Describe exactly what steps the technician needs to take..."><?php echo e(old('scope_of_work', isset($ticket) ? "User reported: " . $ticket->message . "\n\nTechnician Steps:\n1. Diagnose issue\n2. ..." : "")); ?></textarea>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-2">Checklist (Optional)</label>
                        <p class="text-xs text-gray-500 mb-2 italic">Enter items separated by commas (e.g., Scan Disk, Clean Fan).</p>
                        <input type="text" name="checklist" 
                            class="w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm" 
                            value="<?php echo e(old('checklist')); ?>"
                            placeholder="e.g. Backup Data, Install Driver, Clean Fan">
                    </div>

                    <div class="flex justify-end items-center gap-4 pt-4">
                        <a href="<?php echo e(url()->previous()); ?>" class="text-sm text-gray-600 hover:text-gray-900 underline">Cancel</a>
                        <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-8 rounded shadow-md hover:bg-blue-700 transition">
                            Issue Job Card
                        </button>
                    </div>
                </div>
            </form>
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
<?php endif; ?><?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/admin/job-cards/create.blade.php ENDPATH**/ ?>