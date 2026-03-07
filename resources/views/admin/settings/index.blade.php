<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <a href="{{ route('admin.categories.index') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-50 transition">
                    <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">📂 Categories</h5>
                    <p class="font-normal text-gray-700">Add, edit, or hide ticket categories (Hardware, Billing, etc).</p>
                </a>

                <a href="{{ route('admin.users.index') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-50 transition">
                    <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">👥 Users & Staff</h5>
                    <p class="font-normal text-gray-700">Manage admins, agents, and user roles.</p>
                </a>

                <a href="{{ route('admin.sla-policies.index') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-50 transition">
                    <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">⏱️ SLA Policies</h5>
                    <p class="font-normal text-gray-700">Set response times and automated deadlines.</p>
                </a>

            </div>
        </div>
    </div>
</x-app-layout>