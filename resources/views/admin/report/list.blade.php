@extends('admin.app')

@section('title', 'Welcome')

@section('content')
<div class="card pb-4 mt-8">
    <div class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1 class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Báo cáo
        </h1>
       
    </div>
    <div class="px-6">
        <div x-data x-init="$el._x_grid = new Gridjs.Grid({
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
                                #</th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Tài khoản báo</th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Cửa hàng</th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Sản phẩm</th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Loại</th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Nội dung</th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Trạng thái</th>
                            @if($type == "=")

                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Hành động</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (App\Models\Report::where('status', $type, $status)->get() as $report)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">{{ $report->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                @php
                                $user = App\Models\User::find($report->UserID);
                                @endphp
                                {{ $user->fullname }} ({{ $user->phone }})
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                {{ $report->StoreID }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <a href="/product/{{ $report->ProductID }}"
                                    class="btn bg-warning font-medium text-white hover:bg-warning-focus focus:bg-warning-focus active:bg-warning-focus/90 disabled:pointer-events-none disabled:select-none disabled:opacity-60 text-sm">Xem</a>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                {{ $report->title }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                {!! $report->content !!}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                 @status($report->status)
                            </td>
                            @if($type == "=")
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <span>
                                    <div class="flex justify-center space-x-2">
                                        <form method="POST" action="/api/admin/report/{{ $report->id}}/done" submit-ajax="true">
                                            @csrf
                                            <button type="submit" class="btn w-full px-3 py-2 size-8 text-success bg-success/10 ">
                                                Đã xử lý
                                            </button>
                                        </form>
                                    </div>
                                </span>
                            </td>
                            @endif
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