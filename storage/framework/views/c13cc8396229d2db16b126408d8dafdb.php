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
            <?php echo e(Auth::user()->isAgent() ? __('Ticket Queue') : __('My Tickets')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-end mb-4">
                <a href="<?php echo e(route('tickets.create')); ?>" class="bg-blue-600 text-white font-bold py-2 px-4 rounded shadow hover:bg-blue-500 transition">
                    Open New Ticket
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <?php if($tickets->count() > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">Ticket ID</th>
                                    <th class="px-6 py-3">Title</th>
                                    <th class="px-6 py-3">Category</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">SLA Target</th>
                                    <th class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                        <?php echo e($ticket->ticket_id); ?>

                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        <?php echo e(Str::limit($ticket->title, 35)); ?>

                                    </td>
                                    <td class="px-6 py-4">
                                        <?php echo e($ticket->category->name ?? 'Unassigned'); ?>

                                    </td>
                                    <td class="px-6 py-4">
                                        <?php
                                            $colors = [
                                                'new' => 'bg-purple-100 text-purple-800', 
                                                'open' => 'bg-green-100 text-green-800', 
                                                'pending_customer' => 'bg-yellow-100 text-yellow-800', 
                                                'resolved' => 'bg-blue-100 text-blue-800', 
                                                'closed' => 'bg-gray-100 text-gray-800',
                                                'cancelled' => 'bg-red-100 text-red-800'
                                            ];
                                            $color = $colors[$ticket->status] ?? 'bg-gray-100 text-gray-800';
                                        ?>
                                        <span class="px-2 py-1 rounded-full text-xs font-bold <?php echo e($color); ?>">
                                            <?php echo e(str_replace('_', ' ', ucfirst($ticket->status))); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if($ticket->status === 'closed' || $ticket->status === 'resolved'): ?>
                                            <span class="text-gray-400 text-xs flex items-center gap-1">✓ Completed</span>
                                        <?php elseif($ticket->sla_due_at): ?>
                                            <span class="<?php echo e($ticket->sla_due_at->isPast() ? 'bg-red-100 text-red-800' : 'text-gray-600'); ?> text-xs font-bold px-2 py-1 rounded">
                                                <?php echo e($ticket->sla_due_at->isPast() ? 'Overdue ' : 'Due '); ?><?php echo e($ticket->sla_due_at->diffForHumans(null, true, true, 2)); ?>

                                            </span>
                                        <?php else: ?>
                                            <span class="text-gray-400 text-xs">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2">
                                        <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'overview-<?php echo e($ticket->id); ?>')" class="text-xs font-bold text-gray-600 hover:underline uppercase tracking-tighter mr-2">
                                            Quick View
                                        </button>
                                        
                                        <?php if(Auth::user()->isAdmin()): ?>
                                            <button onclick="openAssignModal(<?php echo e($ticket->id); ?>, '<?php echo e($ticket->ticket_id); ?>', '<?php echo e($ticket->assigned_to ? 'Reassign' : 'Assign'); ?>')" 
                                                class="bg-indigo-600 text-white text-[10px] font-bold py-1.5 px-3 rounded uppercase tracking-widest hover:bg-indigo-700 transition shadow-sm">
                                                <?php echo e($ticket->assigned_to ? 'Reassign' : 'Assign'); ?>

                                            </button>
                                        <?php elseif(Auth::user()->isAgent() && !$ticket->assigned_to): ?>
                                            <form action="<?php echo e(route('tickets.claim', $ticket)); ?>" method="POST" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="bg-blue-600 text-white text-[10px] font-bold py-1.5 px-3 rounded uppercase tracking-widest hover:bg-blue-700 transition shadow-sm">
                                                    Claim
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <a href="<?php echo e(route('tickets.show', $ticket)); ?>" class="bg-gray-800 text-white text-[10px] font-bold py-1.5 px-3 rounded uppercase tracking-widest hover:bg-gray-700 transition">Open</a>
                                    </td>
                                </tr>

                                
                                <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'overview-'.e($ticket->id).'','focusable' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'overview-'.e($ticket->id).'','focusable' => true]); ?>
                                    <div class="p-6 text-left">
                                        <div class="flex justify-between items-start mb-6">
                                            <div>
                                                <h2 class="text-lg font-bold text-gray-900 leading-tight"><?php echo e($ticket->ticket_id); ?></h2>
                                                <p class="text-sm font-medium text-gray-500 mt-1"><?php echo e($ticket->title); ?></p>
                                            </div>
                                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase <?php echo e($color); ?>">
                                                <?php echo e(str_replace('_', ' ', $ticket->status)); ?>

                                            </span>
                                        </div>

                                        <div class="grid grid-cols-2 gap-4 mb-6 border-y border-gray-100 py-4">
                                            <div>
                                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Category</p>
                                                <p class="text-sm font-bold text-gray-700"><?php echo e($ticket->category->name ?? 'None'); ?></p>
                                            </div>
                                            <div>
                                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Priority</p>
                                                <p class="text-sm font-bold <?php echo e($ticket->priority == 'high' ? 'text-red-600' : 'text-gray-700'); ?> uppercase">
                                                    <?php echo e($ticket->priority); ?>

                                                </p>
                                            </div>
                                            <div>
                                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Assigned To</p>
                                                <p class="text-sm font-bold text-gray-700"><?php echo e($ticket->assignedAgent->name ?? 'Unassigned'); ?></p>
                                            </div>
                                            <div>
                                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">SLA Target</p>
                                                <p class="text-sm font-bold text-gray-700">
                                                    <?php echo e($ticket->sla_due_at ? $ticket->sla_due_at->format('M d, H:i') : 'No SLA'); ?>

                                                </p>
                                            </div>
                                        </div>

                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 mb-6 shadow-inner">
                                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 italic underline decoration-indigo-200">Description Snippet:</p>
                                            <p class="text-sm text-gray-700 leading-relaxed italic font-medium">
                                                "<?php echo e(Str::limit($ticket->message, 400)); ?>"
                                            </p>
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
<?php $component->withAttributes(['x-on:click' => '$dispatch(\'close\')']); ?>Close <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af)): ?>
<?php $attributes = $__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af; ?>
<?php unset($__attributesOriginal3b0e04e43cf890250cc4d85cff4d94af); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b0e04e43cf890250cc4d85cff4d94af)): ?>
<?php $component = $__componentOriginal3b0e04e43cf890250cc4d85cff4d94af; ?>
<?php unset($__componentOriginal3b0e04e43cf890250cc4d85cff4d94af); ?>
<?php endif; ?>

                                            <?php if(Auth::user()->isAgent() && !$ticket->assigned_to): ?>
                                                <form action="<?php echo e(route('tickets.claim', $ticket)); ?>" method="POST">
                                                    <?php echo csrf_field(); ?>
                                                    <?php if (isset($component)) { $__componentOriginald411d1792bd6cc877d687758b753742c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald411d1792bd6cc877d687758b753742c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.primary-button','data' => ['class' => 'bg-indigo-600 hover:bg-indigo-700']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('primary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-indigo-600 hover:bg-indigo-700']); ?>Claim & Work <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $attributes = $__attributesOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__attributesOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $component = $__componentOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__componentOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
                                                </form>
                                            <?php endif; ?>
                                            
                                            <a href="<?php echo e(route('tickets.show', $ticket)); ?>" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                                                View Discussion
                                            </a>
                                        </div>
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
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        <?php echo e($tickets->links()); ?>

                    </div>

                    <?php else: ?>
                        <div class="text-center py-10 text-gray-500 italic">No tickets found in the queue.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div id="assignModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 overflow-y-auto h-full w-full z-50 items-center justify-center">
        <div class="relative p-6 border w-96 shadow-2xl rounded-xl bg-white mx-auto">
            <div class="flex justify-between items-center mb-4 border-b pb-2">
                <h3 class="text-lg font-bold text-gray-800" id="assignModalTitle">Assign Ticket</h3>
                <button onclick="closeAssignModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <form id="assignForm" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Select Staff Member</label>
                    <select name="assigned_to" class="w-full rounded-md border-gray-300 text-sm focus:ring-indigo-500 shadow-sm" required>
                        <option value="">Choose technician...</option>
                        <?php $__currentLoopData = \App\Models\User::whereIn('role', ['agent', 'admin'])->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($staff->id); ?>"><?php echo e($staff->name); ?> (<?php echo e(ucfirst($staff->role)); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                
                
                <input type="hidden" name="reason" value="Quick update from ticket queue.">

                <div class="flex gap-3">
                    <button type="button" onclick="closeAssignModal()" class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-md font-bold text-xs uppercase tracking-widest border border-gray-200">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-md font-bold text-xs uppercase tracking-widest hover:bg-indigo-700 shadow-md">Confirm</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAssignModal(ticketId, ticketRef, actionType) {
            const modal = document.getElementById('assignModal');
            const form = document.getElementById('assignForm');
            form.action = `/tickets/${ticketId}/reassign`;
            document.getElementById('assignModalTitle').innerText = actionType + ' ' + ticketRef;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeAssignModal() {
            const modal = document.getElementById('assignModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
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
<?php endif; ?><?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/tickets/index.blade.php ENDPATH**/ ?>