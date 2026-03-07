<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Article') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('admin.articles.update', $article) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block font-bold text-gray-700 mb-2">Title</label>
                        <input type="text" name="title" value="{{ old('title', $article->title) }}" class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold text-gray-700 mb-2">Category</label>
                        <select name="category_id" class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            @foreach(\App\Models\Category::all() as $category)
                                <option value="{{ $category->id }}" {{ $article->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold text-gray-700 mb-2">Content</label>
                        <input id="x" type="hidden" name="content" value="{{ old('content', $article->content) }}">
                        <trix-editor input="x" class="min-h-[300px] bg-white border-gray-300 rounded shadow-sm"></trix-editor>
                    </div>

                    <div class="mb-6 flex items-center justify-between">
                        <div class="flex items-center">
                            <input type="checkbox" name="is_published" id="pub" class="rounded border-gray-300 text-blue-600 shadow-sm" value="1" {{ $article->is_published ? 'checked' : '' }}>
                            <label for="pub" class="ml-2 font-bold text-gray-700">Published</label>
                        </div>
                        
                        <button type="button" onclick="document.getElementById('del').submit()" class="text-red-500 hover:text-red-700 text-sm font-bold underline">
                            Delete Article
                        </button>
                    </div>

                    <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-6 rounded shadow hover:bg-blue-500">
                        Update Article
                    </button>
                </form>

                <form id="del" action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="hidden">
                    @csrf @method('DELETE')
                </form>

            </div>
        </div>
    </div>
</x-app-layout>