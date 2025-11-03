@extends('client.app')

@section('title', 'Hộp tin nhắn')

@section('content')

<nav class="bg-white px-6 shadow py-4 my-4 rounded-lg">
    <ol class="list-none p-0 inline-flex text-base">
        <li class="flex items-center">
            <a href="#" class="text-blue-500"><i class="fa-solid fa-house"></i></a>
            <span class="mx-2">/</span>
        </li>
        <li class="flex items-center">
            <a href="{{ route('profile') }}" class="text-blue-500">Hồ sơ</a>
            <span class="mx-2">/</span>
        </li>
        <li class="flex items-center">
            <a href="{{ route('profile.notify') }}" class="text-gray-700 hover:text-blue-500">Hộp tin nhắn</a>
        </li>
    </ol>
</nav>
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-16">
    @include('client.profile.menu')

    <!-- NỘI DUNG CHÍNH -->
    <section class="md:col-span-3 space-y-6">
        <div class="bg-white border border-gray-200 rounded-md shadow-sm p-6">
            <div class="mb-5 font-semibold text-lg lg:text-xl">
                Hộp tin nhắn
            </div>
            <div class="relative overflow-x-auto">
                <table id="example" class="display w-full text-nowrap">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Tiêu đề</th>
                            <th>Nội dung</th>
                            <th>Thời gian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(App\Models\Notify::all() as $key)
                        <tr>
                            <td>{{ $key->id}}</td>
                            <td>{{ $key->title}}</td>
                            <td>{{ $key->content}}</td>
                            <td>{{ $key->time_since_joined }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</div>


@endsection


@section('script')
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
<script src=" https://cdn.datatables.net/2.2.1/js/dataTables.tailwindcss.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/38.1.0/classic/ckeditor.js"></script>
<script src=" /assets/js/menu.js"></script>

<script>
    $(document).ready(function() {
        var table = $("#example").DataTable();
    });
</script>
@endsection