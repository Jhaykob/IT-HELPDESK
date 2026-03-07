<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Identity & Contact Info') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information, contact details, and avatar.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="flex flex-col items-center justify-center space-y-4 bg-gray-50 p-6 rounded-lg border border-gray-100" x-data="{ removed: false }">

                <input type="hidden" name="remove_avatar" x-bind:value="removed ? 1 : 0">

                <div class="h-24 w-24 rounded-full overflow-hidden bg-gray-200 border-4 border-white shadow-md flex items-center justify-center">
                    @if($user->avatar)
                        <img x-show="!removed" src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="h-full w-full object-cover">
                        <span x-show="removed" style="display: none;" class="text-3xl font-black text-gray-400">{{ substr($user->name, 0, 1) }}</span>
                    @else
                        <span class="text-3xl font-black text-gray-400">{{ substr($user->name, 0, 1) }}</span>
                    @endif
                </div>

                <div class="w-full text-center">
                    <x-input-label for="avatar" :value="__('Profile Picture')" class="text-center" />
                    <input id="avatar" name="avatar" type="file" x-on:change="removed = false" class="mt-1 block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" accept="image/*" />
                    <x-input-error class="mt-2 text-center" :messages="$errors->get('avatar')" />

                    @if($user->avatar)
                        <button type="button" x-show="!removed" x-on:click="removed = true; document.getElementById('avatar').value = '';" class="mt-3 text-xs font-semibold text-red-600 hover:text-red-800 transition">
                            Remove Avatar
                        </button>
                        <button type="button" x-show="removed" style="display: none;" x-on:click="removed = false" class="mt-3 text-xs font-semibold text-gray-500 hover:text-gray-800 transition">
                            Undo Removal
                        </button>
                    @endif
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <x-input-label for="name" :value="__('Full Name')" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full text-sm" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="email" :value="__('Email Address')" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full text-sm" :value="old('email', $user->email)" required autocomplete="username" />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
                </div>

                <div>
                    <x-input-label for="phone" :value="__('Phone / Ext.')" />
                    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full text-sm" :value="old('phone', $user->phone)" placeholder="e.g. Ext 1234" />
                    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                </div>

                <div>
                    <x-input-label for="department" :value="__('Department')" />
                    <x-text-input id="department" name="department" type="text" class="mt-1 block w-full text-sm" :value="old('department', $user->department)" placeholder="e.g. HR, Finance" />
                    <x-input-error class="mt-2" :messages="$errors->get('department')" />
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
            <x-primary-button>{{ __('Save Changes') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm font-bold text-green-600">
                    {{ __('Saved Successfully.') }}
                </p>
            @endif
        </div>
    </form>
</section>
