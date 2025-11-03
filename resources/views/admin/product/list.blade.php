@extends('admin.app')

@section('title', 'Welcome')

@section('content')
<div x-data="{ openModal: false, selectedProduct: {} }" class="card pb-4 mt-8">
    <div class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1 class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Danh sách sản phẩm
        </h1>
    </div>
    <div class="px-6">
        <div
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
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Tài khoản</th>
                            <th class="px-4 py-3">Tiêu đề</th>
                            <th class="px-4 py-3">Demo</th>
                            <th class="px-4 py-3">Tải xuống</th>
                            <th class="px-4 py-3">Thể loại</th>
                            <th class="px-4 py-3">Danh mục</th>
                            <th class="px-4 py-3">Lượt tải</th>
                            <th class="px-4 py-3">Lượt xem</th>
                            <th class="px-4 py-3">Đánh giá</th>
                            <th class="px-4 py-3">Trạng thái</th>
                            <th class="px-4 py-3">Thời gian</th>
                            <th class="px-4 py-3">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $products = ($status == "ALL") 
                                ? App\Models\Product::all() 
                                : App\Models\Product::where('status', $status)->get();
                        @endphp

                        @foreach ($products as $key)
                        <tr>
                            <td class="px-4 py-3">{{ $key->id }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $user = App\Models\User::find($key->UserID);
                                @endphp
                                {{ $user->fullname }} ({{ $user->phone }})
                            </td>
                            <td class="px-4 py-3 max-w-[200px] truncate" title="{{ $key->title }}">
                                {{ $key->title }}
                            </td>
                            <td class="px-4 py-3">
                                @if($key->demo)
                                    <a href="{{ $key->demo }}" target="_blank" class="text-blue-600 hover:underline">Xem Demo</a>
                                @else
                                    <span class="text-gray-400">Không có</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($key->link)
                                    <a href="{{ $key->link }}" target="_blank" class="text-green-600 hover:underline">Tải xuống</a>
                                @else
                                    <span class="text-gray-400">Không có</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ App\Actions\Categorys::$list[$key->category] }}</td>
                            <td class="px-4 py-3">{{ App\Actions\Type::$list[$key->type] }}</td>
                            <td class="px-4 py-3">{{ $key->downloads }}</td>
                            <td class="px-4 py-3">{{ $key->views }}</td>
                            <td class="px-4 py-3">
                                {{ $key->reviews == 0 ? '0' : $key->reviews }} sao
                                ({{ $key->rating_count }} đánh giá)
                            </td>
                            <td class="p-2 border">@status($key->status)</td>
                            <td class="p-2 border">{{ $key->time_since_created }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-col space-y-1">
                                    {{-- Nút Xem chi tiết --}}
                                    <button 
                                        type="button"
                                        class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600"
                                        @click="openModal = true; selectedProduct = {{ $key->toJson() }}">
                                        Xem chi tiết
                                    </button>

                                    {{-- Duyệt / Từ chối --}}
                                    <div class="flex space-x-2">
                                        @if($status != "active")
                                        <form method="POST" action="/api/admin/product/{{ $key->id }}/done" submit-ajax="true">
                                            @csrf
                                            <button type="submit" class="btn w-full px-3 py-1 text-success bg-success/10 ">
                                                Duyệt
                                            </button>
                                        </form>
                                        @endif
                                        @if($status != "cancel")
                                        <form method="POST" action="/api/admin/product/{{ $key->id }}/cancel" submit-ajax="true">
                                            @csrf
                                            <button type="submit" class="btn w-full px-3 py-1 text-error bg-error/10 ">
                                                Từ chối
                                            </button>
                                        </form>
                                        @endif
                                    </div>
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

    {{-- Modal chi tiết sản phẩm --}}
    <div 
        x-show="openModal"
        x-cloak
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
    >
        <div class="bg-white dark:bg-navy-800 rounded-lg shadow-lg w-11/12 md:w-2/3 lg:w-1/2 p-6 relative">
            <button 
                class="absolute top-3 right-3 text-gray-600 hover:text-gray-800"
                @click="openModal = false">
                ✕
            </button>

            <h2 class="text-xl font-semibold mb-4">Chi tiết sản phẩm</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Hình ảnh --}}
               

                {{-- Thông tin --}}
                <div class="space-y-3">
                    <p><strong>Tiêu đề:</strong> <span x-text="selectedProduct.title"></span></p>
                    <p><strong>Thể loại:</strong> <span x-text="selectedProduct.category"></span></p>
                    <p><strong>Danh mục:</strong> <span x-text="selectedProduct.type"></span></p>
                    <p><strong>Lượt xem:</strong> <span x-text="selectedProduct.views"></span></p>
                    <p><strong>Lượt tải:</strong> <span x-text="selectedProduct.downloads"></span></p>
                    <p><strong>Trạng thái:</strong> <span x-text="selectedProduct.status"></span></p>
                </div>
            </div>

            {{-- Mô tả --}}
            <div class="mt-4">
                <p class="font-semibold mb-1">Mô tả:</p>
                <div class="p-3 border rounded bg-slate-50 dark:bg-navy-700 max-h-40 overflow-y-auto" 
                     x-text="selectedProduct.description">
                </div>
            </div>

            <div class="mt-6 text-right">
                <button 
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600"
                    @click="openModal = false">
                    Đóng
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
@endsection
