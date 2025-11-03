@extends('admin.app')

@section('title', 'Welcome')

@section('content')
<div class="card pb-4 mt-8">
    <div
        class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1
            class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Danh sách bài viết
        </h1>
       
    </div>
    <div class="px-6">
        <div
            x-data
            x-init="$el._x_grid = new Gridjs.Grid({
    from: $refs.table,
    sort: true,
    search: true,
    pagination: {
        limit: 10,
        enabled: true
    }
}).render($refs.wrapper);">
            <div class="is-scrollbar-hidden min-w-full overflow-x-auto">
                <table x-ref="table" class="w-full text-left">
                    <thead>
                        <tr>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                #
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Ảnh bìa
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Tiêu đề
                            </th>

                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Thời gian
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Hành động
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (App\Models\Post::all() as $key)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                {{ $key->id}}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                               <img src="{{ asset('storage/' . $key->thumbnail) }}" class="rounded-lg" height="30" width="150" />

                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                {{ $key->title}}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                {{ $key->time_since_joined }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <div class="flex justify-center space-x-2">

                                    <a href="/admin/news/{{ $key->id}}/edit" class="btn size-8 p-0 text-info hover:bg-info/20 focus:bg-info/20 active:bg-info/25">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form method="POST" action="/api/admin/news/{{ $key->id}}/delete" submit-ajax="true">
                                        @csrf
                                        @method("DELETE")
                                        <button type="submit" class="btn w-full px-3 py-2 size-8 text-error bg-error/10 ">
                                            <i class="fa fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div>
                <div x-ref="wrapper"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')

@endsection