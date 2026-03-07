<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manage Users</h2>
            <x-primary-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'register-user')">
                Register New User
            </x-primary-button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Success/Error Alerts --}}
            @if (session('status'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 text-xs font-bold uppercase tracking-widest">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th class="px-6 py-3">Name</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3">Role</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-6 py-4 font-bold text-gray-900">{{ $user->name }}</td>
                            <td class="px-6 py-4">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-[10px] font-black uppercase 
                                    {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-700' : ($user->role == 'agent' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right flex justify-end gap-2">
                                {{-- Edit Button --}}
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-xs font-bold text-gray-400 hover:text-indigo-600 uppercase tracking-widest px-3 py-1 border rounded transition">Edit</a>
                                
                                {{-- Password Reset Link Button --}}
                                <form action="{{ route('admin.users.reset-link', $user) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-xs font-bold text-indigo-400 hover:text-indigo-600 uppercase tracking-widest px-3 py-1 border border-indigo-100 rounded transition">
                                        Reset Link
                                    </button>
                                </form>

                                {{-- Delete Button (Self-deletion prevention) --}}
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Permanently delete this user?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-red-400 hover:text-red-600 uppercase tracking-widest px-3 py-1 border border-red-100 rounded transition">Delete</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Registration Modal --}}
    <x-modal name="register-user" focusable>
        <div class="p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Register New System User</h2>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <x-input-label for="name" value="Full Name" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required />
                    </div>
                    <div>
                        <x-input-label for="email" value="Email Address" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" required />
                    </div>
                </div>

                <div class="mb-4">
                    <x-input-label for="role" value="Assign Role" />
                    <select name="role" class="w-full border-gray-300 rounded-md shadow-sm text-sm mt-1">
                        <option value="user">User (Customer)</option>
                        <option value="agent">Agent (Technician)</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <x-input-label for="password" value="Password" />
                        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required />
                    </div>
                    <div>
                        <x-input-label for="password_confirmation" value="Confirm Password" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" required />
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <x-secondary-button x-on:click="$dispatch('close')">Cancel</x-secondary-button>
                    <x-primary-button>Create Account</x-primary-button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>