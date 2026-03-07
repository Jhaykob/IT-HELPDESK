<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit User: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <x-input-label for="name" value="Full Name" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="email" value="Email Address" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="role" value="User Role" />
                        <select name="role" class="w-full border-gray-300 rounded-md shadow-sm text-sm mt-1">
                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User (Customer)</option>
                            <option value="agent" {{ $user->role == 'agent' ? 'selected' : '' }}>Agent (Technician)</option>
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                    </div>

                    <hr class="my-6 border-gray-100">

                    <p class="text-xs text-gray-400 mb-4 uppercase font-bold tracking-widest">Update Password (Leave blank to keep current)</p>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <x-input-label for="password" value="New Password" />
                            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                        </div>
                        <div>
                            <x-input-label for="password_confirmation" value="Confirm New Password" />
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" />
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Update Account</x-primary-button>
                        <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-gray-400 uppercase tracking-widest hover:text-gray-600">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>