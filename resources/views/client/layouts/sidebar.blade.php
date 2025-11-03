<div
    id="sidebar"
    class="fixed  overflow-auto pb-12 lg:hidden transition-all duration-300 left-[-140rem] top-0 pt-[5rem] sm:w-[25rem] md:w-[22rem] w-[22rem] bg-white shadow-lg h-full z-[500]">
    <form class="flex items-center mt-3 px-5 border-b pb-5 " action="{{ route('search') }}" autocomplete="off">
        <select class="bg-white text-center text-sm border text-base py-3 px-1  focus:outline-none"
            name="category">
            <option value="all">Tất cả</option>
            @foreach(\App\Actions\Categorys::$list as $key => $value)
            <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <input type="text" name="keyword"
            class="bg-white text-sm border text-gray-700 py-3 px-2 w-full focus:outline-none"
            placeholder="Tìm kiếm source code" />

        <div class="relative">
            <button class="bg-green-500 text-white text-sm py-3 px-4  focus:outline-none" type="submit">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </form>
    <ul class="px-3 py-2 space-y-3">
        <!-- Mục đơn -->
        <li>
            <a
                href="{{ route('home')}}"
                class="flex items-center space-x-2 p-2 rounded-md text-gray-700 hover:bg-gray-100 transition menu-icon">
                <span>Trang chủ</span>
            </a>
        </li>
        <li>
            <a
                href="{{ route('news.list')}}"
                class="flex items-center space-x-2 p-2 rounded-md text-gray-700 hover:bg-gray-100 transition menu-icon">
                <span>Tin tức</span>
            </a>
        </li>
        <li>
            <a
                href="{{ route('payment')}}"
                class="flex items-center space-x-2 p-2 rounded-md text-gray-700 hover:bg-gray-100 transition menu-icon">
                <span>Nạp tiền</span>
            </a>
        </li>
        <li>
            <a
                href="{{ route('profile.upload')}}"
                class="flex items-center space-x-2 p-2 rounded-md text-gray-700 hover:bg-gray-100 transition menu-icon">
                <span>Tải lên</span>
            </a>
        </li>

        <li>
            <button
                class="w-full flex items-center justify-between space-x-2 p-2 rounded-md text-gray-700 hover:bg-gray-100 transition dropdown-toggle menu-icon">
                <div class="flex space-x-2 items-center">
                    <span>Danh mục</span>
                </div>
                <i class="fas fa-chevron-right text-xs"></i>
            </button>
            <ul class="mt-1 hidden pl-2 space-y-1">

                @foreach(App\Actions\Categorys::$list as $chunk => $key)
                <li>
                    <a
                        href="/search?category={{$chunk}}"
                        class="block p-2 rounded-md text-gray-600 hover:bg-gray-100 transition">
                        {{$key}}
                    </a>
                </li>
                @endforeach
            </ul>
        </li>
<li>
    <button
        class="w-full flex items-center justify-between space-x-2 p-2 rounded-md text-gray-700 hover:bg-gray-100 transition dropdown-toggle menu-icon">
        <div class="flex space-x-2 items-center">
            <span>Thể loại</span>
        </div>
        <i class="fas fa-chevron-right text-xs"></i>
    </button>
    <ul class="mt-1 hidden pl-2 space-y-1">
        @foreach(App\Actions\Type::$list as $key => $value)
        <li>
            <a
                href="/search?type={{$key}}"
                class="block p-2 rounded-md text-gray-600 hover:bg-gray-100 transition">
                {{$value}}
            </a>
        </li>
        @endforeach
    </ul>
</li>

    </ul>
    </li>

    </ul>
</div>