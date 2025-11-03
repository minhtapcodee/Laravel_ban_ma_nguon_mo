

<?php $__env->startSection('title', 'Nạp tiền tài khoản'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid gap-6 grid-cols-2 mt-5">
    
    <div class="col-span-2 lg:col-span-1 space-y-6">
        
        
        <div class="bg-white shadow-md rounded-lg p-6">
            <h2 class="text-lg font-semibold mb-4">Nạp tiền qua SePay</h2>
            <form action="<?php echo e(route('payment.sepay')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <label for="amount" class="block mb-2 font-semibold">Nhập số tiền muốn nạp (VND)</label>
                <input type="number" name="amount" id="amount" class="border rounded px-3 py-2 w-full" min="1000" required>

                <button type="submit" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Tạo QR SePay
                </button>
            </form>

            <div class="mt-6 text-sm text-gray-600">
                <p><strong>Lưu ý:</strong></p>
                <ul class="list-disc list-inside">
                    <li>Vui lòng chuyển đúng số tiền và nội dung ghi rõ mã ID của bạn để hệ thống tự động cập nhật.</li>
                    <li>Thời gian xử lý giao dịch có thể mất từ 5-15 phút.</li>
                    <li>Liên hệ hỗ trợ nếu có thắc mắc về giao dịch.</li>
                </ul>
            </div>
        </div>

        
        <div class="bg-gray-50 shadow-inner rounded-lg p-6">
            <h3 class="text-md font-semibold mb-4">Phương án khác (VietQR)</h3>
            <div class="tabs">
                <ul class="grid grid-cols-[repeat(auto-fit,minmax(120px,1fr))] gap-2 mb-4">
                    <?php $__currentLoopData = $bank; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $get): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li id="<?php echo e(strtolower($get->code)); ?>"
                        class="tab cursor-pointer py-2 px-4 rounded-lg text-center bg-gray-200">
                        <?php echo e($get->name); ?>

                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>

                <div class="tab-content">
                    <?php $__currentLoopData = $bank; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $get): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="content hidden bg-white shadow-md rounded-lg py-6 px-4"
                         id="<?php echo e(strtolower($get->code)); ?>-content">
                        <div class="flex flex-col lg:flex-row">
                            <div class="flex justify-center items-center mb-4 lg:mb-0 lg:mr-6">
                                <img src="https://api.vietqr.io/<?php echo e(strtolower($get->code)); ?>/<?php echo e($get->account_number); ?>/0/<?php echo e(urlencode($get->account_name)); ?>/vietqr_net_2.jpg?amount=200000&accountName=<?php echo e(urlencode($get->account_name)); ?>"
                                    width="260" height="260" alt="<?php echo e($get->name); ?> QR Code"
                                    class="rounded-lg shadow" />
                            </div>
                            <table class="border text-sm">
                                <thead>
                                    <tr>
                                        <th class="border py-2 px-4" colspan="2">Thông tin nạp tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td class="py-2 px-4">Ngân hàng</td><td class="py-2 px-4"><?php echo e($get->name); ?></td></tr>
                                    <tr><td class="py-2 px-4">Số tài khoản</td><td class="py-2 px-4"><?php echo e($get->account_number); ?></td></tr>
                                    <tr><td class="py-2 px-4">Tên tài khoản</td><td class="py-2 px-4"><?php echo e($get->account_name); ?></td></tr>
                                    <tr><td class="py-2 px-4">Chi nhánh</td><td class="py-2 px-4"><?php echo e($get->address); ?></td></tr>
                                    <tr><td class="py-2 px-4">Trạng thái</td><td class="py-2 px-4"><?php echo e($get->status); ?></td></tr>
                                    <tr><td class="py-2 px-4">Nội dung</td><td class="py-2 px-4"><?php echo e($get->note); ?> <?php echo e(Auth::id()); ?></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>

    
<div class="col-span-2 lg:col-span-1">
    <div class="bg-white shadow-md mb-8 px-6 py-4 rounded-xl border border-gray-200">
        <div class="mb-5 font-semibold text-lg lg:text-xl text-gray-800">📑 Lịch sử giao dịch</div>
        
        <div class="overflow-x-auto">
            <table id="transactionHistory" class="min-w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-green-100 text-green-800 text-left">
                        <th class="px-4 py-3 rounded-tl-lg font-medium">#</th>
                        <th class="px-4 py-3 font-medium">Loại</th>
                        <th class="px-4 py-3 font-medium">Ngân hàng</th>
                        <th class="px-4 py-3 font-medium">Số tiền</th>
                        <th class="px-4 py-3 font-medium">Nội dung</th>
                        <th class="px-4 py-3 rounded-tr-lg font-medium">Thời gian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = App\Models\Transaction::where('email', Auth::user()->email)->orderBy('transaction_date', 'desc')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-green-50 transition-colors">
                            <td class="px-4 py-3 text-gray-700"><?php echo e($item->id); ?></td>
                            <td class="px-4 py-3">
                                <?php if($item->transfer_type == 'in'): ?>
                                    <span class="px-2 py-1 text-xs font-medium bg-green-200 text-green-800 rounded-full">Nạp</span>
                                <?php else: ?>
                                    <span class="px-2 py-1 text-xs font-medium bg-red-200 text-red-800 rounded-full">Rút</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-gray-700"><?php echo e($item->gateway); ?></td>
                            <td class="px-4 py-3 font-semibold text-green-700 <?php if($item->transfer_type == 'out'): ?> text-red-700 <?php endif; ?>">
                                <?php echo e(number_format($item->transfer_amount, 0, ',', '.')); ?> đ
                            </td>
                            <td class="px-4 py-3 text-gray-600 truncate max-w-[200px]"><?php echo e($item->content); ?></td>
                            <td class="px-4 py-3 text-gray-500 text-sm">
                                <?php echo e(\Carbon\Carbon::parse($item->transaction_date)->format('d/m/Y H:i')); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">Chưa có giao dịch nào</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


</div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('script'); ?>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.tailwindcss.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script>
    $(document).ready(function() {
        // Khởi tạo DataTable cho bảng transactionHistory
        $('#transactionHistory').DataTable({
            order: [[0, 'desc']],
            pageLength: 13,
            lengthMenu: [5, 10, 25, 50],
            language: {
                search: "Tìm kiếm:",
                lengthMenu: "Hiển thị _MENU_ giao dịch",
                zeroRecords: "Chưa có giao dịch nào",
                info: "Hiển thị _START_ đến _END_ trong _TOTAL_ giao dịch",
                infoEmpty: "Hiển thị 0 đến 0 trong 0 giao dịch",
                infoFiltered: "(lọc từ _MAX_ tổng giao dịch)",
                paginate: {
                    previous: "<",
                    next: ">"
                }
            },
            // Callback khi bảng được vẽ lại
            drawCallback: function() {
                // Kiểm tra nếu có giao dịch trong bảng
                if ($('#transactionHistory tbody tr').length > 0) {
                    // Lấy giao dịch mới nhất (dòng đầu tiên)
                    var latestTransaction = $('#transactionHistory tbody tr:first');
                    var type = latestTransaction.find('td:eq(1) span').text();
                    var amount = latestTransaction.find('td:eq(3)').text();
                    var time = latestTransaction.find('td:eq(5)').text();

                   Toastify({
    text: `Giao dịch thành công: ${type} ${amount} vào ${time}`,
    duration: 5000, // Tăng thời gian hiển thị lên 4 giây
    close: true, // Hiển thị nút đóng
    gravity: "top", // Vị trí: góc trên
    position: "right", // Căn phải
    backgroundColor: type === 'Nạp' ? "linear-gradient(to right, #10B981, #34D399)" : "linear-gradient(to right, #EF4444, #F87171)", // Gradient màu
    stopOnFocus: true,
    className: "custom-toast", // Thêm class để tùy chỉnh CSS
    avatar: type === 'Nạp' ? "✅" : "❌", // Thêm biểu tượng emoji
    escapeMarkup: false, // Cho phép sử dụng HTML trong text
}).showToast();
                }
            }
        });

        // Toggle tab
        $(".tab").click(function() {
            var tabId = $(this).attr("id");
            $(".tab").removeClass("bg-blue-600 text-white shadow-lg").addClass("bg-gray-200 text-gray-800");
            $(this).removeClass("bg-gray-200 text-gray-800").addClass("bg-blue-600 text-white shadow-lg");
            $(".content").addClass("hidden");
            $("#" + tabId + "-content").removeClass("hidden");
        });

        // Kích hoạt tab đầu tiên
        $(".tab:first").addClass("bg-blue-600 text-white shadow-lg").removeClass("bg-gray-200 text-gray-800");
        $(".content:first").removeClass("hidden");
    });
</script>
<?php $__env->stopSection(); ?>
<style>
    /* Tùy chỉnh CSS cho DataTables */
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #d1d5db; /* Viền xám nhạt */
        border-radius: 0.375rem; /* Bo góc */
        padding: 0.5rem;
        width: 200px; /* Độ rộng cố định */
    }

    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        padding: 0.25rem 0.5rem;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border: 1px solid #d1d5db;
        background-color: #f9fafb; /* Nền xám nhạt */
        color: #374151; /* Chữ xám đậm */
        padding: 0.25rem 0.75rem;
        margin: 0 2px;
        border-radius: 0.375rem;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background-color: #e5e7eb; /* Hover xám nhạt hơn */
        color: #1f2937;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background-color: #3b82f6; /* Màu xanh dương cho trang hiện tại */
        color: white;
        border-color: #3b82f6;
    }

    /* Tùy chỉnh header bảng */
    #transactionHistory thead th {
        background-color: #bfdbfe; /* Xanh dương nhạt */
        color: #1e40af; /* Xanh dương đậm */
    }

    /* Hover row */
    #transactionHistory tbody tr:hover {
        background-color: #dbeafe; /* Xanh dương rất nhạt */
    }
</style>
<?php echo $__env->make('client.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/payment/index.blade.php ENDPATH**/ ?>