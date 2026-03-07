<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Write New Article') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('admin.articles.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block font-bold text-gray-700 mb-2">Title</label>
                        <input type="text" name="title" class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500" required placeholder="e.g. How to install the printer">
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold text-gray-700 mb-2">Category</label>
                        <select name="category_id" class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            @foreach(\App\Models\Category::all() as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold text-gray-700 mb-2">Content</label>
                        <input id="x" type="hidden" name="content">
                        <trix-editor input="x" class="min-h-[300px] bg-white border-gray-300 rounded shadow-sm"></trix-editor>
                    </div>

                    <div class="mb-6 flex items-center">
                        <input type="checkbox" name="is_published" id="pub" class="rounded border-gray-300 text-blue-600 shadow-sm" value="1">
                        <label for="pub" class="ml-2 font-bold text-gray-700">Publish Immediately</label>
                    </div>

                    <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-6 rounded shadow hover:bg-blue-500">
                        Save Article
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>