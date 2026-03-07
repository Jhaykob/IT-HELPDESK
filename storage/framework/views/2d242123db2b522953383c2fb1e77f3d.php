<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="max-w-md mx-auto mt-10 bg-white p-6 rounded-lg shadow-lg border-t-4 border-red-600">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">How did we do?</h2>
            <p class="text-gray-500 text-sm mt-2">Ticket: <?php echo e($ticket->ticket_id); ?> - <?php echo e($ticket->title); ?></p>
        </div>

        <form method="POST" action="<?php echo e(URL::signedRoute('tickets.rate.store', $ticket->id)); ?>">
            <?php echo csrf_field(); ?>
            
            <div class="flex justify-center space-x-2 mb-6 flex-row-reverse">
                <?php $__currentLoopData = range(5, 1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <input type="radio" id="star<?php echo e($i); ?>" name="rating" value="<?php echo e($i); ?>" class="peer hidden" required />
                    <label for="star<?php echo e($i); ?>" class="text-3xl text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-400 cursor-pointer transition">★</label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Any additional comments?</label>
                <textarea name="comment" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500" placeholder="Agent was helpful..."></textarea>
            </div>

            <button type="submit" class="w-full bg-red-600 text-white font-bold py-2 rounded hover:bg-red-700 transition">
                Submit Feedback
            </button>
        </form>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?><?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/tickets/rate.blade.php ENDPATH**/ ?>