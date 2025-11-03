

<?php $__env->startSection('title', 'Thêm bài viết'); ?>

<?php $__env->startSection('content'); ?>
<div class="card p-8 mt-10 shadow-xl rounded-xl bg-white dark:bg-navy-800 border border-slate-200 dark:border-navy-600 transition-all duration-300 hover:shadow-2xl">
    <h1 class="text-2xl font-bold text-slate-900 dark:text-navy-50 mb-8 flex items-center gap-2">
        <span class="text-blue-600">📝</span> Thêm bài viết mới
    </h1>

    <form method="POST" action="<?php echo e(route('admin.news.add')); ?>" enctype="multipart/form-data" class="space-y-8" submit-ajax-x="true">
        <?php echo csrf_field(); ?>

        <!-- Tiêu đề -->
        <div>
            <label class="block text-sm font-semibold text-slate-700 dark:text-navy-200 mb-2">
                Tiêu đề bài viết <span class="text-red-500">*</span>
            </label>
            <input type="text" name="title"
    class="rounded-xl border border-slate-300 dark:border-navy-500 px-5 py-3 bg-slate-50 dark:bg-navy-700 text-slate-700 dark:text-navy-100 placeholder:text-slate-400 dark:placeholder:text-navy-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
    style="width: 90%;"
    placeholder="Nhập tiêu đề bài viết">

        </div>

        <!-- Ảnh bìa -->
        <div>
            <label class="block text-sm font-semibold text-slate-700 dark:text-navy-200 mb-2">
                Ảnh bìa đại diện <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <input type="file" name="thumbnail"
                    class="rounded-xl border border-slate-300 dark:border-navy-500 px-4 py-3 bg-slate-50 dark:bg-navy-700 text-slate-700 dark:text-navy-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 file:bg-blue-100 file:border-0 file:rounded-lg file:px-4 file:py-2 file:text-blue-600 file:cursor-pointer hover:file:bg-blue-200"
                    style="width: 94%;">
                <span class="absolute inset-y-0 right-4 flex items-center text-slate-400 dark:text-navy-400 pointer-events-none">
                    <i class="fas fa-image"></i>
                </span>
            </div>
        </div>

        <!-- Nội dung -->
        <div>
            <label class="block text-sm font-semibold text-slate-700 dark:text-navy-200 mb-2">
                Nội dung bài viết <span class="text-red-500">*</span>
            </label>
            <div class="w-full mt-2">
                <!-- Quill Editor -->
                <div id="quill-editor" style="height: 350px; background: ;"></div>
                <!-- Input ẩn để lưu nội dung -->
                <input type="hidden" name="content" id="content-input">
            </div>
        </div>

        <!-- Nút gửi -->
        <div class="flex justify-end">
            <button type="submit"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-xl">
                <i class="fas fa-plus"></i> Thêm bài viết
            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('head'); ?>
<!-- Quill CSS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<!-- Quill JS -->
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    // Khởi tạo Quill
    const quill = new Quill('#quill-editor', {
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline', 'strike'],
                ['blockquote', 'code-block'],
                [{ header: 1 }, { header: 2 }],
                [{ list: 'ordered' }, { list: 'bullet' }],
                [{ script: 'sub' }, { script: 'super' }],
                [{ indent: '-1' }, { indent: '+1' }],
                [{ direction: 'rtl' }],
                [{ size: ['small', false, 'large', 'huge'] }],
                [{ header: [1, 2, 3, 4, 5, 6, false] }],
                [{ color: [] }, { background: [] }],
                [{ font: [] }],
                [{ align: [] }],
                ['clean']
            ],
        },
        placeholder: 'Nhập nội dung chi tiết...',
        theme: 'snow'
    });

    // Khi submit form, gán nội dung Quill vào input hidden
    $(document).on("submit", "form[submit-ajax-x='true']", function () {
        $('#content-input').val(quill.root.innerHTML);
    });

    // Class xử lý AJAX POST
    class POSTAPI {
        constructor(selector) {
            this.selector = selector;
            this.init();
        }

        static showToast(icon, title) {
            Swal.fire({
                toast: true,
                position: "top",
                timer: 1500,
                showConfirmButton: false,
                timerProgressBar: true,
                icon,
                title
            });
        }

        static setLoading(button, form, message) {
            if (!button) return;
            button.prop("disabled", true);
            form?.find("input, textarea, select, button").prop("disabled", true);
            if (!button.data("original-text")) button.data("original-text", button.html());
            button.html(`<i class="fas fa-spinner fa-spin"></i> ${message}`);
        }

        static unsetLoading(button, form) {
            if (!button) return;
            button.html(button.data("original-text") || "Thêm bài viết").prop("disabled", false);
            form?.find("input, textarea, select, button").prop("disabled", false);
        }

        async sendRequest(url, method, data, button, form) {
            POSTAPI.setLoading(button, form, "Đang xử lý...");
            try {
                let res = await $.ajax({
                    url,
                    type: method,
                    data,
                    contentType: false,
                    processData: false,
                    dataType: "json"
                });

                POSTAPI.showToast(res.status || "success", res.message || "Đăng bài thành công");

                if (res.status === "success" && res.redirect) {
                    setTimeout(() => {
                        if (res.redirect === "RELOAD") {
                            location.reload();
                        } else {
                            location.href = res.redirect;
                        }
                    }, 700);
                } else {
                    POSTAPI.unsetLoading(button, form);
                }
            } catch (error) {
                POSTAPI.showToast("error", error.responseJSON?.message || "Lỗi khi đăng bài");
                POSTAPI.unsetLoading(button, form);
            }
        }

        init() {
            $(document).on("submit", this.selector, async (e) => {
                e.preventDefault();
                let form = $(e.currentTarget),
                    button = form.find("button[type='submit']");
                let formData = new FormData(form[0]);
                this.sendRequest(form.attr("action"), form.attr("method") || "POST", formData, button, form);
            });
        }
    }

    new POSTAPI("form[submit-ajax-x='true']");
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/news/add.blade.php ENDPATH**/ ?>