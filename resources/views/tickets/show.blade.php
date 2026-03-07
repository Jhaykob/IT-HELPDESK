<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Ticket Details') }} - #{{ $ticket->ticket_id }}
            </h2>
            <div class="flex gap-4">
                @if(Auth::user()->isAdmin() && $ticket->status === 'closed')
                    <form action="{{ route('tickets.update', $ticket) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="open">
                        <x-secondary-button type="submit" class="text-xs">Recall Ticket</x-secondary-button>
                    </form>
                @endif
                <a href="{{ route('tickets.index') }}" class="text-sm text-gray-600 hover:text-gray-900 flex items-center font-bold">
                    &larr; Back to Queue
                </a>
            </div>
        </div>
    </x-slot>

    @if($ticket->csat_rating)
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-8 {{ $ticket->csat_rating >= 4 ? 'border-green-500' : ($ticket->csat_rating == 3 ? 'border-yellow-400' : 'border-red-500') }}">
            <div class="p-6 text-gray-900 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-bold text-gray-700">Customer Feedback</h3>
                    <p class="text-sm text-gray-500">Submitted {{ $ticket->csat_submitted_at?->diffForHumans() }}</p>
                    @if($ticket->csat_comment)
                        <p class="mt-2 text-gray-800 italic">"{{ $ticket->csat_comment }}"</p>
                    @else
                        <p class="mt-2 text-gray-400 italic">No additional comment provided.</p>
                    @endif
                </div>
                <div class="text-center">
                    <div class="text-3xl font-black {{ $ticket->csat_rating >= 4 ? 'text-green-600' : ($ticket->csat_rating == 3 ? 'text-yellow-500' : 'text-red-600') }}">
                        {{ $ticket->csat_rating }} / 5
                    </div>
                    <div class="flex text-yellow-400 text-xl mt-1">
                        @foreach(range(1, 5) as $i)
                            <span>{{ $i <= $ticket->csat_rating ? '★' : '☆' }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="md:col-span-2 space-y-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b border-gray-200">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-bold">{{ $ticket->title }}</h3>
                        <span class="text-xs text-gray-400 font-mono">ID: {{ $ticket->ticket_id }}</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-500 mb-6 border-b pb-4 space-x-4">
                        <span>Posted by <strong>{{ $ticket->user->name }}</strong></span>
                        <span>{{ $ticket->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="prose max-w-none text-gray-700 bg-gray-50 p-6 rounded-lg leading-relaxed">
                        {!! nl2br(e($ticket->message)) !!}
                    </div>

                    @if(!empty($ticket->attachment) && is_array($ticket->attachment) && count($ticket->attachment) > 0)
                        <div class="mt-6 border-t border-gray-200 pt-6">
                            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Attachments ({{ count($ticket->attachment) }})</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach($ticket->attachment as $filePath)
                                    @php
                                        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);
                                    @endphp

                                    <div class="p-3 bg-white border border-gray-200 rounded-lg flex items-center justify-between shadow-sm hover:shadow transition">
                                        <div class="flex items-center space-x-3 overflow-hidden">
                                            @if($isImage)
                                                <a href="{{ asset('storage/' . $filePath) }}" target="_blank" class="shrink-0 w-10 h-10 bg-gray-100 rounded block overflow-hidden border border-gray-200 hover:opacity-80 transition">
                                                    <img src="{{ asset('storage/' . $filePath) }}" alt="Attachment" class="object-cover w-full h-full">
                                                </a>
                                            @else
                                                <div class="shrink-0 w-10 h-10 bg-blue-50 text-blue-500 rounded flex items-center justify-center border border-blue-100">
                                                    <span class="text-[10px] font-black uppercase">{{ $ext }}</span>
                                                </div>
                                            @endif

                                            <div class="truncate">
                                                <p class="text-xs font-bold text-gray-700 truncate">{{ basename($filePath) }}</p>
                                            </div>
                                        </div>

                                        <a href="{{ asset('storage/' . $filePath) }}" target="_blank" download class="shrink-0 ml-2 text-gray-400 hover:text-blue-600 transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">
                    <div class="p-4 border-b border-gray-100 bg-gray-50">
                        <h4 class="font-bold text-gray-700 uppercase text-xs tracking-wider">Discussion Thread</h4>
                    </div>

                    <div id="discussion-container" class="p-6 space-y-4 max-h-[500px] overflow-y-auto scroll-smooth">
                        @forelse($ticket->comments->reverse() as $comment)
                            @if(!$comment->is_internal || Auth::user()->isAgent())
                                <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4
                                    {{ $comment->is_internal ? 'border-orange-400 bg-orange-50' : ($comment->user->isAgent() ? 'border-green-500' : 'border-blue-500') }} border border-gray-100">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="font-bold {{ $comment->user->isAgent() ? 'text-green-700' : 'text-blue-700' }}">
                                            {{ $comment->user->name }}
                                            @if($comment->user->isAgent()) <span class="text-[10px] bg-green-100 text-green-800 px-2 py-0.5 rounded ml-2 uppercase font-black">Staff</span> @endif
                                            @if($comment->is_internal) <span class="text-[10px] bg-orange-200 text-orange-900 px-2 py-0.5 rounded ml-2 uppercase font-black">Internal Note</span> @endif
                                        </span>
                                        <span class="text-[10px] text-gray-400 font-bold uppercase">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-gray-700 text-sm leading-relaxed">{{ $comment->message }}</p>

                                    @if(!empty($comment->attachment) && is_array($comment->attachment) && count($comment->attachment) > 0)
                                        <div class="mt-4 border-t border-gray-100 {{ $comment->is_internal ? 'border-orange-200' : '' }} pt-4">
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                @foreach($comment->attachment as $filePath)
                                                    @php
                                                        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);
                                                    @endphp
                                                    <div class="p-2 bg-white border border-gray-200 rounded-md flex items-center justify-between shadow-sm hover:shadow transition">
                                                        <div class="flex items-center space-x-2 overflow-hidden">
                                                            @if($isImage)
                                                                <a href="{{ asset('storage/' . $filePath) }}" target="_blank" class="shrink-0 w-8 h-8 bg-gray-100 rounded block overflow-hidden border border-gray-200 hover:opacity-80 transition">
                                                                    <img src="{{ asset('storage/' . $filePath) }}" alt="Attachment" class="object-cover w-full h-full">
                                                                </a>
                                                            @else
                                                                <div class="shrink-0 w-8 h-8 bg-blue-50 text-blue-500 rounded flex items-center justify-center border border-blue-100">
                                                                    <span class="text-[8px] font-black uppercase">{{ $ext }}</span>
                                                                </div>
                                                            @endif
                                                            <div class="truncate">
                                                                <p class="text-[10px] font-bold text-gray-600 truncate">{{ basename($filePath) }}</p>
                                                            </div>
                                                        </div>
                                                        <a href="{{ asset('storage/' . $filePath) }}" target="_blank" download class="shrink-0 ml-2 text-gray-400 hover:text-blue-600 transition">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @empty
                            <div class="text-center py-8 text-gray-400">
                                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                <p class="text-sm font-semibold">No replies yet.</p>
                                <p class="text-xs">Be the first to start the conversation.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                @if(!$ticket->isReadOnly() || Auth::user()->isAdmin())
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <form action="{{ route('tickets.comments.store', $ticket) }}" method="POST" enctype="multipart/form-data">
                            @csrf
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
                                @if(Auth::user()->isAgent())
                                    <label class="inline-flex items-center text-sm text-gray-600 cursor-pointer">
                                        <input type="checkbox" name="is_internal" value="1" class="rounded border-gray-300 text-orange-600">
                                        <span class="ml-2 font-semibold">Post as Internal Note</span>
                                    </label>
                                @else
                                    <div></div>
                                @endif
                                <button type="submit" class="bg-gray-800 text-white font-bold py-2 px-8 rounded-lg hover:bg-gray-700 transition uppercase text-xs">Post Reply</button>
                            </div>
                        </form>
                    </div>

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
                @endif
            </div>

            <div class="md:col-span-1 space-y-6">

                <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-100">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Ticket Stats</h4>
                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Status:</span>
                            @php
                                $colors = ['new' => 'bg-purple-100 text-purple-800', 'open' => 'bg-green-100 text-green-800', 'pending_customer' => 'bg-yellow-100 text-yellow-800', 'resolved' => 'bg-blue-100 text-blue-800', 'closed' => 'bg-gray-100 text-gray-800', 'cancelled' => 'bg-red-100 text-red-800'];
                                $color = $colors[$ticket->status] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase {{ $color }}">
                                {{ str_replace('_', ' ', $ticket->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                @if(Auth::user()->isAgent())
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-100">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Ticket Owner</h4>
                        @if($ticket->assigned_to)
                            <div class="flex items-center gap-3 p-3 bg-indigo-50 rounded-lg border border-indigo-100 mb-4">
                                <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-black text-sm">
                                    {{ substr($ticket->assignedAgent->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-indigo-900">{{ $ticket->assignedAgent->name }}</p>
                                    <p class="text-[10px] text-indigo-500 font-bold uppercase">Assigned Staff</p>
                                </div>
                            </div>
                            <x-primary-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'reassign-modal')" class="w-full justify-center text-xs">
                                Reassign Ticket
                            </x-primary-button>
                        @endif
                    </div>
                @endif

                @if(Auth::id() === $ticket->assigned_to || Auth::user()->isAdmin())
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-100">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Collaborators</h4>
                        <div class="mb-4 space-y-2">
                            @foreach($ticket->collaborators as $collab)
                                <div class="flex items-center text-xs font-bold text-gray-600">
                                    <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
                                    {{ $collab->name }}
                                </div>
                            @endforeach
                        </div>
                        <x-secondary-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'collab-modal')" class="w-full justify-center text-xs">
                            Manage Collaborators
                        </x-secondary-button>
                    </div>
                @endif

                @if(Auth::user()->isAdmin() || (Auth::user()->isAgent() && $ticket->assigned_to === Auth::id()))
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-100">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Update Progress</h4>
                        <form action="{{ route('tickets.update', $ticket) }}" method="POST" class="mb-6">
                            @csrf @method('PATCH')
                            <select name="status" class="w-full border-gray-300 rounded-md text-xs mb-3 shadow-sm">
                                <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Open</option>
                                <option value="pending_customer" {{ $ticket->status == 'pending_customer' ? 'selected' : '' }}>Pending Customer</option>
                                <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                <option value="closed" {{ $ticket->status == 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                            <button type="submit" class="w-full bg-gray-800 text-white text-[10px] font-black py-2.5 rounded-lg uppercase tracking-widest hover:bg-black transition">Save Status</button>
                        </form>

                        <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'cancel-modal')" class="w-full text-red-600 border-2 border-red-600 hover:bg-red-600 hover:text-white text-[10px] font-black py-2.5 rounded-lg uppercase tracking-widest transition-all">
                            Terminate Ticket
                        </button>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <x-modal name="reassign-modal" focusable>
        <div class="p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Reassign Ticket #{{ $ticket->ticket_id }}</h2>
            <form action="{{ route('tickets.reassign', $ticket) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-black text-gray-500 uppercase mb-2">Select Staff Member</label>
                    <select name="assigned_to" class="w-full text-sm border-gray-300 rounded-md shadow-sm" required>
                        <option value="">Choose technician...</option>
                        @foreach(\App\Models\User::whereIn('role', ['agent', 'admin'])->where('id', '!=', $ticket->assigned_to)->get() as $staff)
                            <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-black text-gray-400 uppercase mb-2">Reason for Change</label>
                    <textarea name="reason" rows="3" class="w-full text-sm border-gray-300 rounded-md shadow-sm" required></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <x-secondary-button x-on:click="$dispatch('close')">Cancel</x-secondary-button>
                    <x-primary-button class="bg-indigo-600">Update Assignment</x-primary-button>
                </div>
            </form>
        </div>
    </x-modal>

    <x-modal name="collab-modal" focusable>
        <div class="p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Manage Collaborators</h2>
            <form action="{{ route('tickets.collaborators.store', $ticket) }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-xs font-black text-gray-500 uppercase mb-2">Add Technical Staff</label>
                    <select name="user_id" class="w-full text-sm border-gray-300 rounded-md shadow-sm" required>
                        <option value="">Select Staff...</option>
                        @foreach(\App\Models\User::whereIn('role', ['agent', 'admin'])->where('id', '!=', Auth::id())->get() as $staff)
                            <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-3">
                    <x-secondary-button x-on:click="$dispatch('close')">Cancel</x-secondary-button>
                    <x-primary-button>Add to Ticket</x-primary-button>
                </div>
            </form>
        </div>
    </x-modal>

    <x-modal name="cancel-modal" focusable>
        <div class="p-6">
            <h2 class="text-lg font-bold text-red-600 mb-4">Terminate Ticket</h2>
            <form action="{{ route('tickets.cancel', $ticket) }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-xs font-black text-red-500 uppercase mb-2">Reason for Cancellation</label>
                    <textarea name="reason" rows="3" class="w-full text-sm border-red-100 bg-red-50 rounded-md" required></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <x-secondary-button x-on:click="$dispatch('close')">Cancel</x-secondary-button>
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md font-bold text-xs uppercase tracking-widest">Confirm Termination</button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>
