<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Knowledge Base') }}
        </h2>
    </x-slot>

    <div class="bg-blue-600 py-12 mb-8">
        <div class="max-w-3xl mx-auto px-4 text-center text-white">
            <h1 class="text-3xl font-bold mb-4">How can we help you today?</h1>
            <form action="{{ route('kb.index') }}" method="GET" class="relative">
                <input type="text" name="search" placeholder="Search for answers (e.g. Reset Password)" 
                       class="w-full rounded-full border-none px-6 py-4 text-gray-800 shadow-lg focus:ring-2 focus:ring-blue-300"
                       value="{{ request('search') }}">
                <button type="submit" class="absolute right-2 top-2 bg-blue-800 text-white rounded-full px-6 py-2 font-bold hover:bg-blue-900 transition">
                    Search
                </button>
            </form>
        </div>
    </div>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pb-12">
        
        @if($articles->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($articles as $article)
                    <a href="{{ route('kb.show', $article) }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition duration-200 border border-gray-100 block group">
                        <div class="p-6">
                            <span class="inline-block px-2 py-1 mb-2 text-xs font-bold text-blue-800 bg-blue-100 rounded">
                                {{ $article->category->name ?? 'General' }}
                            </span>
                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition">
                                {{ $article->title }}
                            </h3>
                            <p class="text-gray-500 mt-2 text-sm">
                                {{ Str::limit(strip_tags($article->content), 100) }}
                            </p>
                            <div class="mt-4 text-xs text-gray-400">
                                Published {{ $article->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            
            <div class="mt-8">
                {{ $articles->links() }}
            </div>
        @else
            <div class="text-center py-12 text-gray-500">
                <p class="text-xl">No articles found.</p>
                <a href="{{ route('kb.index') }}" class="text-blue-600 hover:underline">Clear Search</a>
            </div>
        @endif

    </div>
</x-app-layout>