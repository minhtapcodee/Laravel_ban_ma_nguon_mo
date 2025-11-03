@extends('client.app')

@section('title', 'Tin Tức')

@section('content')
<div class="container mx-auto py-8">
    <div class="text-center font-semibold text-lg lg:text-xl xl:text-2xl">
        TIN TỨC - SỰ KIỆN
    </div>
    <hr class="w-full text-gray-400 my-4">

    <form action="{{ route('news.search') }}" method="GET" class="flex justify-center mb-6">
        <input type="text" name="query" class="px-4 py-2 border rounded-lg w-auto outline-0 lg:w-[34rem]" placeholder="Tìm kiếm bài viết..." value="{{ request('query') }}">
        <button type="submit" class="ml-2 px-4 py-2 bg-blue-500 text-white rounded-lg">Tìm kiếm</button>
    </form>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($posts as $post)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <a href="{{ route('news.post', $post->id) }}">
                <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-40 object-cover">
                <div class="p-4">
                    <h2 class="font-semibold text-lg">{{ $post->title }}</h2>
                    <p class="text-gray-500 text-sm mt-1">{{ $post->getTimeSinceJoinedAttribute() }}</p>
                    <p class="text-gray-600 mt-2 line-clamp-3">{{ Str::limit(strip_tags($post->content), 150) }}</p>
                    <span class="text-blue-500 mt-2 inline-block">Xem thêm</span>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    <!-- Phân trang -->
    <div class="flex justify-center items-center text-sm space-x-1 p-4 mt-6">
        @if ($posts->onFirstPage())
        <span class="px-3 py-2 text-gray-300">&lt;</span>
        @else
        <a href="{{ $posts->previousPageUrl() }}" class="px-3 py-2 rounded-lg text-gray-500 hover:bg-gray-200">&lt;</a>
        @endif

        @for ($i = 1; $i <= $posts->lastPage(); $i++)
            <a href="{{ $posts->url($i) }}" class="px-3 py-2 {{ $i == $posts->currentPage() ? 'bg-blue-500 text-white font-bold' : 'text-gray-500 hover:bg-gray-200' }} rounded-lg">
                {{ $i }}
            </a>
        @endfor

        @if ($posts->hasMorePages())
        <a href="{{ $posts->nextPageUrl() }}" class="px-3 py-2 rounded-lg text-gray-500 hover:bg-gray-200">&gt;</a>
        @else
        <span class="px-3 py-2 text-gray-300">&gt;</span>
        @endif
    </div>
</div>
@endsection