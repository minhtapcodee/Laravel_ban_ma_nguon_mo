

<?php $__env->startSection('title', 'Giao dịch - Tiền ra'); ?>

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
                pagination: {
                    limit: 10,
                    enabled: true
                }
            }).render($refs.wrapper);"
        >
            <div class="is-scrollbar-hidden min-w-full overflow-x-auto">
                <table x-ref="table" class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase 
                                       text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">#</th>
                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase 
                                       text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Tài khoản</th>
                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase 
                                       text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Ngân hàng</th>
                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase 
                                       text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Số tiền</th>
                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase 
                                       text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Nội dung</th>
                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase 
                                       text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Thời gian</th>
                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase 
                                       text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = App\Models\Transaction::where('transfer_type', 'out')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo e($item->id); ?></td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo e($item->account_number); ?></td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo e($item->gateway); ?></td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5 text-red-500">
                                -<?php echo e(number_format($item->transfer_amount, 0, ',', '.')); ?> đ
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo e($item->content); ?></td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo e($item->transaction_date); ?></td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <div class="flex justify-center space-x-2" x-data="{showModal:false}">
                                    <button @click="showModal = true"
                                        class="btn bg-slate-150 font-medium text-slate-800 hover:bg-slate-200 
                                               focus:bg-slate-200 active:bg-slate-200/80 
                                               dark:bg-navy-500 dark:text-navy-50 
                                               dark:hover:bg-navy-450 dark:focus:bg-navy-450 dark:active:bg-navy-450/90">
                                        Xem chi tiết
                                    </button>

                                    <!-- Modal -->
                                    <template x-teleport="#x-teleport-target">
                                        <div class="fixed inset-0 z-[100] flex flex-col items-center justify-center 
                                                    overflow-hidden px-4 py-6 sm:px-5" 
                                             x-show="showModal" role="dialog" 
                                             @keydown.window.escape="showModal = false">
                                            <div class="absolute inset-0 bg-slate-900/60 transition-opacity duration-300" 
                                                 @click="showModal = false" x-show="showModal"
                                                 x-transition:enter="ease-out" x-transition:enter-start="opacity-0"
                                                 x-transition:enter-end="opacity-100"
                                                 x-transition:leave="ease-in" x-transition:leave-start="opacity-100"
                                                 x-transition:leave-end="opacity-0"></div>

                                            <div class="relative flex w-full max-w-lg origin-top flex-col overflow-hidden 
                                                        rounded-lg bg-white shadow-lg transition-all duration-300 
                                                        dark:bg-navy-700" 
                                                 x-show="showModal"
                                                 x-transition:enter="easy-out" x-transition:enter-start="opacity-0 scale-95"
                                                 x-transition:enter-end="opacity-100 scale-100"
                                                 x-transition:leave="easy-in" x-transition:leave-start="opacity-100 scale-100"
                                                 x-transition:leave-end="opacity-0 scale-95">
                                                <div class="flex justify-between items-center rounded-t-lg bg-slate-200 
                                                            px-4 py-3 dark:bg-navy-800 sm:px-5">
                                                    <h3 class="text-lg font-semibold text-slate-700 dark:text-navy-100">
                                                        Chi tiết giao dịch
                                                    </h3>
                                                    <button @click="showModal = false" 
                                                            class="btn -mr-1.5 size-7 rounded-full p-0 
                                                                   hover:bg-slate-300/20 focus:bg-slate-300/20 
                                                                   active:bg-slate-300/25 
                                                                   dark:hover:bg-navy-300/20 dark:focus:bg-navy-300/20 
                                                                   dark:active:bg-navy-300/25">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" 
                                                             fill="none" viewBox="0 0 24 24" stroke="currentColor" 
                                                             stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" 
                                                                  d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>
                                                </div>

                                                <div class="flex flex-col space-y-2 text-base overflow-y-auto px-4 py-4 sm:px-5">
                                                    <div><strong>Tài khoản:</strong> <?php echo e($item->account_number); ?></div>
                                                    <div><strong>Ngân hàng:</strong> <?php echo e($item->gateway); ?></div>
                                                    <div><strong>Số tiền:</strong> -<?php echo e(number_format($item->transfer_amount, 0, ',', '.')); ?> đ</div>
                                                    <div><strong>Nội dung:</strong> <?php echo e($item->content); ?></div>
                                                    <div><strong>Thời gian:</strong> <?php echo e($item->transaction_date); ?></div>
                                                    <div><strong>Mã tham chiếu:</strong> <?php echo e($item->reference_code); ?></div>
                                                </div>

                                                <div class="flex justify-end space-x-2 p-4 border-t dark:border-navy-600">
                                                    <button @click="showModal = false"
                                                        class="btn min-w-[7rem] rounded-full border border-slate-300 
                                                               font-medium text-slate-800 hover:bg-slate-150 
                                                               focus:bg-slate-150 active:bg-slate-150/80 
                                                               dark:border-navy-450 dark:text-navy-50 
                                                               dark:hover:bg-navy-500 dark:focus:bg-navy-500 
                                                               dark:active:bg-navy-500/90">
                                                        Đóng
                                                    </button>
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


<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/transaction/withdraw.blade.php ENDPATH**/ ?>