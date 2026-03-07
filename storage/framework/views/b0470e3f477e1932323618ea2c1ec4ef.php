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
            <?php echo e(__('Knowledge Base')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="bg-blue-600 py-12 mb-8">
        <div class="max-w-3xl mx-auto px-4 text-center text-white">
            <h1 class="text-3xl font-bold mb-4">How can we help you today?</h1>
            <form action="<?php echo e(route('kb.index')); ?>" method="GET" class="relative">
                <input type="text" name="search" placeholder="Search for answers (e.g. Reset Password)" 
                       class="w-full rounded-full border-none px-6 py-4 text-gray-800 shadow-lg focus:ring-2 focus:ring-blue-300"
                       value="<?php echo e(request('search')); ?>">
                <button type="submit" class="absolute right-2 top-2 bg-blue-800 text-white rounded-full px-6 py-2 font-bold hover:bg-blue-900 transition">
                    Search
                </button>
            </form>
        </div>
    </div>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pb-12">
        
        <?php if($articles->count() > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('kb.show', $article)); ?>" class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition duration-200 border border-gray-100 block group">
                        <div class="p-6">
                            <span class="inline-block px-2 py-1 mb-2 text-xs font-bold text-blue-800 bg-blue-100 rounded">
                                <?php echo e($article->category->name ?? 'General'); ?>

                            </span>
                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition">
                                <?php echo e($article->title); ?>

                            </h3>
                            <p class="text-gray-500 mt-2 text-sm">
                                <?php echo e(Str::limit(strip_tags($article->content), 100)); ?>

                            </p>
                            <div class="mt-4 text-xs text-gray-400">
                                Published <?php echo e($article->created_at->diffForHumans()); ?>

                            </div>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <div class="mt-8">
                <?php echo e($articles->links()); ?>

            </div>
        <?php else: ?>
            <div class="text-center py-12 text-gray-500">
                <p class="text-xl">No articles found.</p>
                <a href="<?php echo e(route('kb.index')); ?>" class="text-blue-600 hover:underline">Clear Search</a>
            </div>
        <?php endif; ?>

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
<?php endif; ?><?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/kb/index.blade.php ENDPATH**/ ?>