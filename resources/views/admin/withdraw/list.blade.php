@extends('admin.app')

@section('title', 'Welcome')

@section('content')
<div class="card pb-4 mt-8">
    <div
        class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1
            class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Yêu cầu rút tiền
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
                                Tài khoản
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Họ và tên
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Ngân hàng
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Số tài khoản
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Số tiền rút
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Ghi chú
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Trạng thái
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Thời gian
                            </th>
                            @if($type == "=")
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Hành động
                            </th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (App\Models\Withdraw::where('status', $type, $status)->get() as $key)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                {{ $key->id}}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                {{ App\Models\User::find($key->UserID)->fullname }} ( {{ App\Models\User::find($key->UserID)->phone }})
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                {{ $key->fullname}}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                {{ $key->bank}}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                {{ $key->account}}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                {{ $key->balance}}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                {{ $key->note}}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <span class="text-info"> @status($key->status)
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                {{ $key->time_since_joined }}
                            </td>
                            @if($type == "=")
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <span>
                                    <div class="flex justify-center space-x-2">
                                        <form method="POST" action="/api/admin/withdraw/{{ $key->id}}/done" submit-ajax="true">
                                            @csrf
                                            <button type="submit" class="btn w-full px-3 py-2 size-8 text-success bg-success/10 ">
                                                Hoàn thành
                                            </button>
                                        </form>
                                        <form method="POST" action="/api/admin/withdraw/{{ $key->id}}/cancel" submit-ajax="true">
                                            @csrf
                                            <button type="submit" class="btn w-full px-3 py-2 size-8 text-error bg-error/10 ">
                                                Từ chối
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