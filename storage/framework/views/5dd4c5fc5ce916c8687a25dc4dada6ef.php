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
    <div class="bg-white min-h-screen">
<<<<<<< HEAD

=======
        
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
        <div class="border-b border-gray-100 sticky top-0 bg-white/80 backdrop-blur-md z-10">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center">
                <nav class="flex text-sm font-medium text-gray-500 hover:text-gray-700">
                    <a href="<?php echo e(route('kb.index')); ?>" class="hover:text-blue-600 transition flex items-center gap-2 group">
                        <span class="bg-gray-100 p-1 rounded-md group-hover:bg-blue-50 transition">
                            <svg class="w-4 h-4 text-gray-500 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        </span>
                        Back to Knowledge Base
                    </a>
                    <span class="mx-3 text-gray-300">/</span>
                    <span class="text-gray-900 truncate max-w-xs"><?php echo e($article->title); ?></span>
                </nav>
            </div>
        </div>

        <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
<<<<<<< HEAD

            <article class="prose prose-blue prose-lg max-w-none">

=======
            
            <article class="prose prose-blue prose-lg max-w-none">
                
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
                <header class="mb-10 pb-8 border-b border-gray-100">
                    <div class="flex flex-wrap items-center gap-4 mb-6">
                        <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-bold uppercase tracking-wide border border-blue-100">
                            <?php echo e($article->category->name ?? 'General Guide'); ?>

                        </span>
                        <span class="text-gray-400 text-sm flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Last updated <?php echo e($article->updated_at->format('F j, Y')); ?>

                        </span>
                    </div>
<<<<<<< HEAD

=======
                    
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
                    <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight leading-tight">
                        <?php echo e($article->title); ?>

                    </h1>
                </header>

                <div class="text-gray-800 leading-8 text-lg">
                    <?php echo $article->content; ?>

                </div>

            </article>

            <div class="mt-20 pt-10 border-t border-gray-100">
                <div class="bg-gray-50 rounded-2xl p-8 sm:p-12 flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Still stuck?</h3>
                        <p class="text-gray-500">We can help you solve this quickly.</p>
                    </div>
                    <a href="<?php echo e(route('tickets.create')); ?>" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-lg font-medium rounded-xl text-white bg-blue-600 hover:bg-blue-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        Contact Support
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>

        </main>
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
<?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/kb/show.blade.php ENDPATH**/ ?>
=======
<?php endif; ?><?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/kb/show.blade.php ENDPATH**/ ?>
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
