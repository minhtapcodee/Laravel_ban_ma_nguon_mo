```html


<?php $__env->startSection('title', 'Giao dịch tiền vào'); ?>

<?php $__env->startSection('content'); ?>
<div class="card pb-4 mt-8">
  <div class="my-3 px-4 sm:px-5">
    <h1 class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
        Giao dịch tiền vào
    </h1>
    <div class="mt-3">
        <button id="exportExcel" class="btn bg-blue-600 text-white hover:bg-blue-700">
            Xuất Excel
        </button>
    </div>
</div>


    <div class="px-6">
        <div
            x-data
            x-init="$el._x_grid = new Gridjs.Grid({
                from: $refs.table,
                sort: true,
                search: true,
                pagination: { limit: 10, enabled: true }
            }).render($refs.wrapper);">
            
            <div class="is-scrollbar-hidden min-w-full overflow-x-auto">
                <table x-ref="table" class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100">#</th>
                            <th class="bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100">Ngân hàng</th>
                            <th class="bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100">Số TK</th>
                            <th class="bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100">Nội dung</th>
                            <th class="bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100">Số tiền</th>
                            <th class="bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100">Thời gian</th>
                            <th class="bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100">Email</th>
                            <th class="bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tran): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="px-4 py-3"><?php echo e($tran->id); ?></td>
                            <td class="px-4 py-3"><?php echo e($tran->gateway); ?></td>
                            <td class="px-4 py-3"><?php echo e($tran->account_number); ?></td>
                            <td class="px-4 py-3 truncate max-w-xs"><?php echo e($tran->content); ?></td>
                            <td class="px-4 py-3 text-green-600 font-semibold">+<?php echo e(number_format($tran->transfer_amount, 0, ',', '.')); ?> đ</td>
                            <td class="px-4 py-3"><?php echo e($tran->transaction_date); ?></td>
                            <td class="px-4 py-3"><?php echo e($tran->email); ?></td>
                            <td class="px-4 py-3">
                                <div x-data="{showModal:false}">
                                    <button @click="showModal = true" class="btn bg-slate-150 text-slate-800 hover:bg-slate-200">Xem chi tiết</button>

                                    
                                    <template x-teleport="#x-teleport-target">
                                        <div class="fixed inset-0 z-[100] flex items-center justify-center px-4 py-6" x-show="showModal">
                                            <div class="absolute inset-0 bg-slate-900/60" @click="showModal = false"></div>
                                            <div class="relative w-full max-w-lg rounded-lg bg-white p-6 shadow-lg dark:bg-navy-700">
                                                <h3 class="text-lg font-semibold mb-4">Chi tiết giao dịch</h3>
                                                <div class="space-y-2">
                                                    <div><strong>Ngân hàng:</strong> <?php echo e($tran->gateway); ?></div>
                                                    <div><strong>Số TK:</strong> <?php echo e($tran->account_number); ?></div>
                                                    <div><strong>Nội dung:</strong> <?php echo e($tran->content); ?></div>
                                                    <div><strong>Số tiền:</strong> +<?php echo e(number_format($tran->transfer_amount, 0, ',', '.')); ?> đ</div>
                                                    <div><strong>Thời gian:</strong> <?php echo e($tran->transaction_date); ?></div>
                                                    <div><strong>Email:</strong> <?php echo e($tran->email); ?></div>
                                                </div>
                                                <div class="mt-4 flex justify-end">
                                                    <button @click="showModal = false" class="btn bg-slate-150 hover:bg-slate-200">Đóng</button>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <div><div x-ref="wrapper"></div></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<style>
    .my-3.flex {
        align-items: center; /* Đảm bảo căn giữa theo chiều dọc */
    }
    #exportExcel {
        margin-left: 10px; /* Khoảng cách giữa nút và tiêu đề */
    
    }
    input[type="text"] {
        height: 32px; /* Điều chỉnh chiều cao của thanh tìm kiếm */
        width: 200px; /* Độ rộng mong muốn cho thanh tìm kiếm */
    }
</style>
<script>
    document.getElementById('exportExcel').addEventListener('click', function() {
        // Lấy dữ liệu từ bảng
        const table = document.querySelector('table[x-ref="table"]');
        const rows = table.querySelectorAll('tbody tr');
        const data = [];

        // Thêm tiêu đề
        const headers = ['ID', 'Ngân hàng', 'Số TK', 'Nội dung', 'Số tiền', 'Thời gian', 'Email'];
        data.push(headers);

        // Lấy dữ liệu từ các dòng
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            const rowData = [
                cells[0].innerText, // ID
                cells[1].innerText, // Ngân hàng
                cells[2].innerText, // Số TK
                cells[3].innerText, // Nội dung
                cells[4].innerText, // Số tiền
                cells[5].innerText, // Thời gian
                cells[6].innerText  // Email
            ];
            data.push(rowData);
        });

        // Tạo workbook và worksheet
        const ws = XLSX.utils.aoa_to_sheet(data);
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, 'Transactions');

        // Xuất file Excel
        XLSX.writeFile(wb, 'LichSuGiaoDich.xlsx');
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/transaction/deposit.blade.php ENDPATH**/ ?>