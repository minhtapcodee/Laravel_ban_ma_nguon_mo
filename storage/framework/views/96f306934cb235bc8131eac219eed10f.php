

<?php $__env->startSection('title', 'Yêu cầu hỗ trợ'); ?>

<?php $__env->startSection('content'); ?>

<!-- Breadcrumb -->
<nav class="bg-white px-6 shadow py-4 my-4 rounded-lg">
    <ol class="list-none p-0 inline-flex text-base">
        <li class="flex items-center">
            <a href="#" class="text-blue-500"><i class="fa-solid fa-house"></i></a>
            <span class="mx-2">/</span>
        </li>
        <li class="flex items-center">`
            <a href="<?php echo e(route('profile')); ?>" class="text-blue-500">Hồ sơ</a>
            <span class="mx-2">/</span>
        </li>
        <li class="flex items-center">
            <a href="<?php echo e(route('profile.ticket')); ?>" class="text-gray-700 hover:text-blue-500">Yêu cầu hỗ trợ</a>
        </li>
    </ol>
</nav>


<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-16">
    <?php echo $__env->make('client.profile.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- NỘI DUNG CHÍNH -->
    <section class="md:col-span-3 space-y-6">
        <div class="bg-white border border-gray-200 rounded-md shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800">
                Tạo yêu cầu hỗ trợ
            </h2>

            <form class="mt-3" method="POST" action="/api/profile/ticket" submit-ajax="true" loading="not">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block font-medium mb-1">Tiêu đề</label>
                    <input
                        type="text" name="title"
                        class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Nhập tiêu đề yêu cầu" />
                </div>
                <div>
                    <label class="block font-medium mb-1">Thông tin liên hệ</label>
                    <input
                        type="text" name="contact"
                        class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Nhập thông tin liên hệ" />
                </div>
                <div>
                    <label class="block font-medium mb-1">Nội dung</label>
                    <textarea
                        class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        rows="4" id="content" name="content"
                        placeholder="Mô tả vấn đề bạn gặp phải"></textarea>
                </div>
                <button
                    type="submit"
                    class="bg-blue-500 mt-3 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition">
                    Gửi yêu cầu
                </button>
            </form>
        </div>
        <div class="bg-white border border-gray-200 rounded-md shadow-sm p-6">
            <div class="mb-5 font-semibold text-lg lg:text-xl">
                Lịch sử gửi yêu cầu hỗ trợ
            </div>
            <div class="relative overflow-x-auto">
                <table id="example" class="display w-full text-nowrap">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Tiêu đề</th>
                            <th>Thông tin liên hệ</th>
                            <th>Trạng thái</th>
                            <th>Thời gian</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = App\Models\Ticket::where(['UserID'=>Auth::user()->id])->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($key->id); ?></td>
                            <td><?php echo e($key->title); ?></td>
                            <td><?php echo e($key->contact); ?></td>
                            <td><?php
                    echo match($key->status) {
                        'active'  => 'Hoạt động',
                        'success' => 'Thành công',
                        'pending' => 'Chờ duyệt',
                        'cancel'  => 'Từ chối',
                        'lock'    => 'Tạm khóa',
                        default   => 'Không xác định',
                    };
                ?></td>
                            <td><?php echo e($key->time_since_joined); ?></td>
                            <td><button class="bg-blue-500/10 text-blue-500 px-3 py-2 rounded-lg open-modal" data-id="<?php echo e($key->id); ?>"
                                    data-title="<?php echo e($key->title); ?>"
                                    data-contact="<?php echo e($key->contact); ?>"
                                    data-status="<?php echo e($key->status); ?>"
                                    data-time="<?php echo e($key->time_since_joined); ?>"
                                    data-content="<?php echo e($key->content); ?>">Chi tiết</button></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</div>


<!-- Modal -->
<!-- Modal -->
<!-- Modal -->
<div id="modal-detail" class="fixed inset-0 bg-black/50 z-[1000] hidden items-center justify-center transition-opacity duration-300">
    <div id="modal-box" class="bg-white rounded-2xl p-6 w-[450px] shadow-2xl transform scale-90 opacity-0 transition-all duration-300">
        <!-- Header -->
        <div class="flex justify-between items-center border-b pb-4">
            <h2 class="text-2xl font-semibold text-gray-800">Chi tiết Ticket</h2>
            <button id="close-modal" class="text-gray-500 hover:text-red-500 transition">
                ✖
            </button>
        </div>

        <!-- Nội dung -->
        <div class="mt-4 space-y-3 text-gray-700">
            <p><strong class="text-gray-900">ID:</strong> <span id="modal-id"></span></p>
            <p><strong class="text-gray-900">Tiêu đề:</strong> <span id="modal-title"></span></p>
            <p><strong class="text-gray-900">Thông tin liên hệ:</strong> <span id="modal-contact"></span></p>
            <p><strong class="text-gray-900">Trạng thái:</strong> <span id="modal-status" class="px-2 py-1 rounded-lg text-white"></span></p>
            <p><strong class="text-gray-900">Thời gian:</strong> <span id="modal-time"></span></p>
            
            <div class="mt-3">
                <p class="text-lg font-medium text-gray-900">Nội dung:</p>
                <div id="modal-content" class="mt-1 text-gray-700 border border-gray-300 p-4 rounded-xl bg-gray-50 max-h-60 overflow-auto"></div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-6 flex justify-end">
            <button id="close-modal-btn" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                Đóng
            </button>
        </div>
    </div>
</div>



<?php $__env->stopSection(); ?>


<?php $__env->startSection('script'); ?>
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
<script src=" https://cdn.datatables.net/2.2.1/js/dataTables.tailwindcss.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/38.1.0/classic/ckeditor.js"></script>
<script src=" /assets/js/menu.js"></script>

<script>
    $(document).ready(function() {
        $(".open-modal").click(function() {
            let ticketId = $(this).data("id");
            let ticketTitle = $(this).data("title");
            let ticketContact = $(this).data("contact");
            let ticketStatus = $(this).data("status");
            let ticketTime = $(this).data("time");
            let ticketContent = $(this).data("content");

            // Cập nhật nội dung modal
            $("#modal-id").text(ticketId);
            $("#modal-title").text(ticketTitle);
            $("#modal-contact").text(ticketContact);
            $("#modal-status").text(ticketStatus);
            $("#modal-time").text(ticketTime);
            $("#modal-content").html(ticketContent); // Hiển thị nội dung HTML

            // Hiển thị modal với hiệu ứng
            $("#modal-detail").removeClass("hidden").addClass("flex");

            setTimeout(() => {
                $("#modal-box").removeClass("scale-90 opacity-0").addClass("scale-100 opacity-100");
            }, 10);
        });

        $("#close-modal").click(function() {
            $("#modal-box").removeClass("scale-100 opacity-100").addClass("scale-90 opacity-0");
            setTimeout(() => {
                $("#modal-detail").addClass("hidden");
            }, 300);
        });

        $("#modal-detail").click(function(e) {
            if (e.target.id === "modal-detail") {
                $("#modal-box").removeClass("scale-100 opacity-100").addClass("scale-90 opacity-0");
                setTimeout(() => {
                    $("#modal-detail").addClass("hidden");
                }, 300);
            }
        });
    });
</script>
<script>
    ClassicEditor.create($("#content")[0], {
            toolbar: {
                items: [
                    "heading",
                    "|",
                    "bold",
                    "italic",
                    "underline",
                    "link",
                    "|",
                    "bulletedList",
                    "numberedList",
                    "|",
                    "blockQuote",
                    "|",
                    "undo",
                    "redo",
                ],
            },
            language: "vi",
        })
        .then((editor) => {
            // Sử dụng jQuery để thay đổi CSS của vùng soạn thảo
            $(editor.ui.view.editable.element).css("min-height", "150px");

            // Ví dụ: lắng nghe sự kiện click trên vùng soạn thảo
            $(editor.ui.view.editable.element).on("click", function() {
                console.log("Bạn đã click vào vùng soạn thảo!");
            });
        })
        .catch((error) => {
            console.error(error);
        });
</script>
<script>
    $(document).ready(function() {
        var table = $("#example").DataTable();
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('client.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/profile/ticket.blade.php ENDPATH**/ ?>