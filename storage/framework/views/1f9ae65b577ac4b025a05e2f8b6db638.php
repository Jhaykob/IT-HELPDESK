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
    <div class="max-w-7xl mx-auto p-6">
        
        <div class="flex justify-between items-end mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Analytics Hub</h1>
                <p class="text-sm text-gray-500">
                    Showing data from <span class="font-bold"><?php echo e($startDate->format('M d, Y')); ?></span> to <span class="font-bold"><?php echo e($endDate->format('M d, Y')); ?></span>
                </p>
            </div>
            
            <div>
                <button onclick="window.print()" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-bold shadow hover:bg-black transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Print Report
                </button>
            </div>
        </div>

        <div class="bg-white p-4 rounded-lg shadow mb-8 border border-gray-100">
            <form method="GET" action="<?php echo e(route('admin.reports')); ?>" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Start Date</label>
                    <input type="date" name="start_date" value="<?php echo e($startDate->format('Y-m-d')); ?>" class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">End Date</label>
                    <input type="date" name="end_date" value="<?php echo e($endDate->format('Y-m-d')); ?>" class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Category</label>
                    <select name="category_id" class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Categories</option>
                        <?php $__currentLoopData = $allCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>" <?php echo e($categoryId == $category->id ? 'selected' : ''); ?>>
                                <?php echo e($category->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Agent</label>
                    <select name="agent_id" class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Agents</option>
                        <?php $__currentLoopData = $allAgents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($agent->id); ?>" <?php echo e($agentId == $agent->id ? 'selected' : ''); ?>>
                                <?php echo e($agent->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 rounded-md hover:bg-blue-700 transition shadow">
                        Apply Filters
                    </button>
                    <?php if(request()->hasAny(['start_date', 'category_id', 'agent_id'])): ?>
                        <a href="<?php echo e(route('admin.reports')); ?>" class="w-full bg-gray-100 text-gray-600 font-bold py-2 rounded-md hover:bg-gray-200 transition text-center border border-gray-300 flex items-center justify-center">
                            Clear
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow border-t-4 border-blue-500">
                <div class="text-gray-500 text-sm font-bold uppercase">Avg Resolution Time</div>
                <div class="text-3xl font-black text-gray-800 mt-2">
                    <?php echo e(number_format($mttr, 1)); ?> <span class="text-base font-normal text-gray-400">hours</span>
                </div>
                <div class="text-xs text-gray-500 mt-2">Target: &lt; 24h</div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow border-t-4 border-green-500">
                <div class="text-gray-500 text-sm font-bold uppercase">First Contact Resolution</div>
                <div class="text-3xl font-black text-gray-800 mt-2">
                    <?php echo e($fcrRate); ?>%
                </div>
                <div class="text-xs text-gray-500 mt-2">Based on <?php echo e($totalResolved); ?> resolved</div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow border-t-4 border-red-500">
                <div class="text-gray-500 text-sm font-bold uppercase">SLA Breach Rate</div>
                <div class="text-3xl font-black <?php echo e($breachRate > 10 ? 'text-red-600' : 'text-gray-800'); ?> mt-2">
                    <?php echo e($breachRate); ?>%
                </div>
                <div class="text-xs text-red-500 mt-2">Tickets missed deadline</div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow border-t-4 border-yellow-400">
                <div class="text-gray-500 text-sm font-bold uppercase">Customer Satisfaction</div>
                <div class="text-3xl font-black text-gray-800 mt-2 flex items-center">
                    <?php echo e(number_format($avgCsat, 1)); ?> <span class="text-yellow-400 text-2xl ml-1">★</span>
                </div>
                <div class="text-xs text-gray-400 mt-2">Based on surveys</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            
            <div class="bg-white p-6 rounded-lg shadow lg:col-span-2 flex flex-col">
                <h3 class="font-bold text-gray-700 mb-4">Ticket Volume Trends</h3>
                
                <div class="relative w-full flex-grow" style="min-height: 300px; height: 300px;">
                    <canvas id="trendChart"></canvas>
                </div>
                
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="font-bold text-gray-700 mb-4">Operational Insights</h3>
                
                <div class="mb-6">
                    <div class="text-xs text-gray-500 uppercase">Busiest Time of Day</div>
                    
                    <div class="text-2xl font-bold text-gray-800">
                        <?php if($busyHour !== null): ?>
                            <?php echo e(\Carbon\Carbon::createFromTime($busyHour, 0)->format('g:00 A')); ?>

                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </div>
                    
                    <div class="text-xs text-gray-400">Peak load detected in this period</div>
                </div>

                <div class="border-t pt-4">
                     <h4 class="font-bold text-sm text-gray-600 mb-3">Top Performing Agents</h4>
                     <ul class="space-y-3">
                        <?php $__empty_1 = true; $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <li class="flex justify-between items-center text-sm">
                                <span class="flex items-center text-gray-600">
                                    <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs mr-2 font-bold">
                                        <?php echo e(substr($agent->name, 0, 1)); ?>

                                    </span>
                                    <?php echo e($agent->name); ?>

                                </span>
                                <span class="font-bold text-gray-800"><?php echo e($agent->resolved_count); ?> Solved</span>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <li class="text-sm text-gray-500">No data for selected filters.</li>
                        <?php endif; ?>
                     </ul>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow mb-8">
            <div class="p-6 border-b border-gray-100">
                <h3 class="font-bold text-gray-700">Customer Feedback (Filtered)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-500 font-medium">
                        <tr>
                            <th class="px-6 py-3">Rating</th>
                            <th class="px-6 py-3">Comment</th>
                            <th class="px-6 py-3">Ticket</th>
                            <th class="px-6 py-3">Agent</th>
                            <th class="px-6 py-3">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php $__empty_1 = true; $__currentLoopData = $recentFeedback; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feedback): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <span class="font-bold <?php echo e($feedback->csat_rating >= 4 ? 'text-green-600' : ($feedback->csat_rating == 3 ? 'text-yellow-500' : 'text-red-600')); ?>">
                                    <?php echo e($feedback->csat_rating); ?> ★
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600 italic">
                                <?php echo e(Str::limit($feedback->csat_comment, 50) ?: 'No comment'); ?>

                            </td>
                            <td class="px-6 py-4">
                                <a href="<?php echo e(route('tickets.show', $feedback->id)); ?>" class="text-blue-600 hover:underline">
                                    <?php echo e($feedback->ticket_id); ?>

                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <?php echo e($feedback->assignedAgent->name ?? 'Unassigned'); ?>

                            </td>
                            <td class="px-6 py-4 text-gray-400">
                                <?php echo e($feedback->csat_submitted_at->format('M d, H:i')); ?>

                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-400">No feedback received for this selection.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('trendChart').getContext('2d');
        const trendChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chartLabels, 15, 512) ?>,
                datasets: [{
                    label: 'New Tickets',
                    data: <?php echo json_encode($chartValues, 15, 512) ?>,
                    borderColor: '#2563eb', // Blue-600
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, // This combined with the wrapper fix keeps it contained
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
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
<?php endif; ?><?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/admin/reports/index.blade.php ENDPATH**/ ?>