@extends('client.app')

@section('title', $news->title)

@section('css')
<style>
    .content-post p {
        margin-top: 20px;
    }
</style>
@endsection

@section('content')

<div class="mt-5 w-full">
    <nav class="bg-white px-6 shadow py-4 my-4 rounded-lg">
        <ol class="list-none p-0 inline-flex text-sm">
            <li class="flex items-center">
                <a href="#" class="text-blue-500"><i class="fa-solid fa-house"></i></a>
                <span class="mx-2">/</span>
            </li>
            <li class="flex items-center">
                <a href="#" class="text-blue-500">Tin tức</a>
                <span class="mx-2">/</span>
            </li>
            <li class="flex items-center">
                <a href="#" class="text-gray-700 hover:text-blue-500">{{ $news->title}}</a>
            </li>
        </ol>
    </nav>
    <div class="grid grid-cols-8 mt-5 gap-4">
        <div class="col-span-8 lg:col-span-6">
            <div class="bg-white px-5 py-5 rounded-2xl mb-6">
                <div class="font-semibold text-xl lg:text-2xl xl:text-3xl">
                    {{ $news->title}}
                </div>
               <img src="{{ $news->thumbnail ? asset('storage/' . $news->thumbnail) : asset('images/fallback.jpg') }}" alt="{{ $news->title }}" class="mt-5 aspect-[16/9] w-full rounded-lg">
                <div class="py-2 mb-3 content-post">
                    {!! $news->content!!}
                </div>
            </div>
        </div>
        <div class="col-span-8 lg:col-span-2">
            <div class="bg-white mt-6 shadow rounded-lg">
                <div class="py-3 px-3 w-full items-center flex justify-center font-semibold text-white rounded-t-lg bg-red-500">
                    Bài biết mới nhất
                </div>
                <div class="p-4 space-y-3">
                    @foreach(App\Models\Post::latest()->take(10)->get() as $news)

                    <div class="border-b pb-3 last:border-b-0">
                        <a href="{{ route('news.post', $news->id) }}">
                            <div class="block font-medium text-gray-900 hover:text-red-500 line-clamp-2">
                                🔥 {{$news->title}}
                            </div>
                            <div class="text-sm text-gray-500 flex items-center space-x-3 mt-1">
                                <span>📅 {{ $news->created_at->format('m/Y') }}</span>
                            </div>
                        </a>
                    </div>

                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@section('script')

@endsection