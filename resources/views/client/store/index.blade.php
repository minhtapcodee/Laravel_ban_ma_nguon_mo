@extends('client.app')

@section('title', 'Cửa Hàng:'.$store->fullname)

@section('content')
<div class="grid lg:grid-cols-8 mt-6 gap-4 mb-12">
    <div class="col-span-8 lg:col-span-2">
        <div class="bg-blue-500 shadow rounded-lg">
            <div class="py-3 px-6 flex flex-row items-center space-x-3">
                <!-- Avatar người dùng -->
                <img class="rounded-full" src="{{ $store->avatar }}" width="80" height="80">

                <div class="flex flex-col items-start space-y-2">
                    <!-- Tên người dùng -->
                    <span class="text-lg font-semibold text-white">
                        {{ $store->fullname }}
                        <!-- Tên người dùng -->
                    </span>
                    <div>
                        <!-- Nếu chưa đăng nhập, hiển thị "Đăng nhập để theo dõi" -->
                        @if(auth()->check())
                        <!-- Nếu đã đăng nhập, kiểm tra xem có theo dõi không -->
                        <form method="POST" action="/api/store/{{ $store->id }}/{{ auth()->user()->isFollowing($store->id) ? 'unfollow' : 'follow' }}" submit-ajax="true">
                            @csrf
                            <button type="submit"
                                class="border {{ auth()->user()->isFollowing($store->id) ? 'border-yellow-300 text-yellow-300 hover:bg-yellow-300 hover:text-black' : 'border-white text-white hover:bg-blue-500 hover:text-white' }} px-6 text-base py-1.5 rounded-md">
                                {{ auth()->user()->isFollowing($store->id) ? 'Bỏ theo dõi' : 'Theo dõi' }}
                            </button>
                        </form>
                        @else
                        <!-- Nếu chưa đăng nhập, hiển thị nút yêu cầu đăng nhập -->
                        <a href="{{ route('login') }}"
                            class="border border-white text-white px-6 text-base py-1.5 rounded-md">
                            Đăng nhập
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-b-lg">
                <div class="grid grid-cols-2 gap-0 py-3 px-3">
                    <div class="col-span-1">
                        <div class="flex flex-col items-center justify-center md:text-sm text-base">
                            <div class="text-center text-gray-500">Người theo dõi</div>
                            <div class="text-center text-blue-500">{{ count($store->followers ?? []) }}</div>
                            <!-- Số người theo dõi -->
                        </div>
                    </div>
                    <div class="col-span-1">
                        <div class="flex flex-col items-center justify-center md:text-sm text-base">
                            <div class="text-center text-gray-500">Đang theo dõi</div>
                            <div class="text-center text-blue-500">{{ count($store->following ?? []) }}</div>
                            <!-- Số người đang theo dõi -->
                        </div>
                    </div>
                </div>
                <hr class="w-full">
                <div class="grid grid-cols-2 gap-0 py-3 px-3">
                    <div class="col-span-1 pr-3">
                        <div class="flex flex-col items-center justify-center md:text-sm text-base">
                            <div class="text-gray-500">
                                <i class="text-center fas fa-laptop-code"></i>
                            </div>
                            <div class="text-center text-gray-500">Source code</div>
                            <div class="text-center text-blue-500">{{ $store->product_upload }}</div>
                            <!-- Số lượng sản phẩm đã tải lên -->
                        </div>
                    </div>
                    <div class="col-span-1">
                        <div class="flex flex-col border-l pl-3 items-center justify-center md:text-sm text-base">
                            <div class="text-center text-gray-500">
                                <i class="far fa-newspaper"></i>
                            </div>
                            <div class="text-center text-gray-500">Đã bán</div>
                            <div class="text-center text-blue-500">{{ $store->product_sell }}</div>
                            <!-- Số lượng sản phẩm đã bán -->
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <div class="col-span-8 lg:col-span-6">
        <!-- Bộ lọc sản phẩm -->
        <div class="py-3 px-5 bg-white shadow rounded-lg">
            <div class="flex flex-col gap-4 md:flex-row md:flex-wrap md:items-center">
                <!-- Từ khóa -->
                <div class="flex flex-col w-full md:mx-1 md:flex-row md:items-center md:w-auto">
                    <label for="keyword" class="mr-2 text-black mb-2 md:mb-0">Từ khóa:</label>
                    <input type="text" id="keyword" placeholder="Nhập từ khóa..."
                        class="bg-gray-100 text-black rounded p-2 outline-0 w-full md:w-64">
                </div>

                <!-- Sắp xếp theo ngày đăng -->
                <div class="flex flex-col w-full md:mx-1 md:flex-row md:items-center md:w-auto">
                    <label for="sort_by" class="mr-2 text-black mb-2 md:mb-0">Sắp xếp:</label>
                    <select id="sort_by" class="bg-[#f0f0f0] text-black rounded p-2 outline-0 w-full md:w-auto">
                        <option value="all" selected>Tất cả</option>
                        <option value="newest">Mới nhất</option>
                        <option value="oldest">Cũ nhất</option>
                    </select>
                </div>

                <!-- Sắp xếp theo tên -->
                <div class="flex flex-col w-full md:mx-1 md:flex-row md:items-center md:w-auto">
                    <label for="sort_name" class="mr-2 text-black mb-2 md:mb-0">Theo tên:</label>
                    <select id="sort_name" class="bg-[#f0f0f0] text-black rounded p-2 outline-0 w-full md:w-auto">
                        <option value="all" selected>Tất cả</option>
                        <option value="asc">Từ A-Z</option>
                        <option value="desc">Từ Z-A</option>
                    </select>
                </div>

                <!-- Sắp xếp theo lượt xem -->
                <div class="flex flex-col w-full md:mx-1 md:flex-row md:items-center md:w-auto">
                    <label for="view_sort" class="mr-2 text-black mb-2 md:mb-0">Lượt xem:</label>
                    <select id="view_sort" class="bg-[#f0f0f0] text-black rounded p-2 outline-0 w-full md:w-auto">
                        <option value="all" selected>Tất cả</option>
                        <option value="most_view">Nhiều lượt xem</option>
                        <option value="least_view">Ít lượt xem</option>
                    </select>
                </div>

                <!-- Sắp xếp theo giá -->
                <div class="flex flex-col w-full md:mx-1 md:flex-row md:items-center md:w-auto">
                    <label for="price" class="mr-2 text-black mb-2 md:mb-0">Giá:</label>
                    <select id="price" class="bg-[#f0f0f0] text-black rounded p-2 outline-0 w-full md:w-auto">
                        <option value="all" selected>Tất cả</option>
                        <option value="low-to-high">Thấp đến cao</option>
                        <option value="high-to-low">Cao đến thấp</option>
                    </select>
                </div>

                <!-- Lọc theo Danh mục (render qua Blade) -->
                <div class="flex flex-col w-full md:mx-1 md:flex-row md:items-center md:w-auto">
                    <label for="type" class="mr-2 text-black mb-2 md:mb-0">Thể loại:</label>
                    <select id="type" class="bg-[#f0f0f0] text-black rounded p-2 outline-0 w-full md:w-auto">
                        <option value="all">Tất cả</option>
                        @foreach(\App\Actions\Type::$list as $key => $value)
                        <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col w-full md:mx-1 md:flex-row md:items-center md:w-auto">
                    <label for="type" class="mr-2 text-black mb-2 md:mb-0">Danh mục:</label>
                    <select id="category" class="bg-[#f0f0f0] text-black rounded p-2 outline-0 w-full md:w-auto">
                        <option value="all">Tất cả</option>
                        @foreach(\App\Actions\Categorys::$list as $key => $value)
                        <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Nút Áp dụng -->
                <div class="flex w-full md:w-auto">
                    <button id="applyFilters" class="bg-green-500 text-white px-4 py-2 rounded w-full md:w-auto">Áp
                        dụng</button>
                </div>
            </div>
        </div>

        <!-- Danh sách sản phẩm -->
        <div class="product-grid grid mb-10 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 mt-6">
            @include('client.store.partials.product', ['products' => $products])
        </div>
        <div class="pagination-container">
            {!! $products->links() !!}
            <!-- Đảm bảo gọi phân trang từ controller -->
        </div>
        <!-- (Có thể có phần phân trang tại đây) -->
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        // Thiết lập CSRF token cho tất cả các yêu cầu AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Xử lý sự kiện nhấn nút "Áp dụng" để filter danh sách sản phẩm
        $('#applyFilters').on('click', function(e) {
            e.preventDefault();

            // Lấy giá trị từ các input/select trong bộ lọc
            var filters = {
                keyword: $('#keyword').val(),
                sort_by: $('#sort_by').val(),
                sort_name: $('#sort_name').val(),
                view_sort: $('#view_sort').val(),
                price: $('#price').val(),
                category: $('#category').val(),
                type: $('#type').val(),
                userid: "{{ $store->id }}"
            };

            // Gửi AJAX request đến endpoint filter
            $.ajax({
                url: '/api/search/filter', // Endpoint đã định nghĩa trong routes/api.php
                method: 'GET',
                data: filters,
                success: function(response) {
                    if (response.status === 'success') {
                        // Cập nhật lại danh sách sản phẩm
                        $('.product-grid').html(response.html);
                        // Cập nhật lại phân trang
                        $('.pagination-container').html(response.pagination);
                    }
                },
                error: function() {
                    alert('Có lỗi xảy ra khi tải danh sách sản phẩm.');
                }
            });
        });
    });
</script>
@endsection