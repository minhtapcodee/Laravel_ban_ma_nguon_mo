

<?php $__env->startSection('title', 'Welcome'); ?>

<?php $__env->startSection('content'); ?>
<div class="card pb-4 mt-8">
    <div
        class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1
            class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Đăng bài
        </h1>
    </div>
    <form class="px-5" method="POST" action="/api/admin/news/<?php echo e($get->id); ?>/edit" submit-ajax-x="true">
        <?php echo csrf_field(); ?>
        <div class="space-y-4">
            <label class="block mt-3">
                <span class="text-gray-700 dark:text-navy-200">Tiêu đề bài viết</span>
                <input class="mt-2 form-input w-full rounded-lg bg-slate-150 px-3 py-2.5 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="title" placeholder="Tiêu đề bài viết" value="<?php echo e($get->title); ?>" type="text" />
            </label>
            <label class="block mt-3">
                <span class="text-gray-700 dark:text-navy-200">Nội dung</span>
                <div class="w-full mt-2">
                    <div
                        style="height:350px"
                        name="content"
                        x-init="$el._x_quill = new Quill($el,{
                    modules : {
                      toolbar: [
                        ['bold', 'italic', 'underline', 'strike'], // toggled buttons
                        ['blockquote', 'code-block'],
                        [{ header: 1 }, { header: 2 }], // custom button values
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        [{ script: 'sub' }, { script: 'super' }], // superscript/subscript
                        [{ indent: '-1' }, { indent: '+1' }], // outdent/indent
                        [{ direction: 'rtl' }], // text direction
                        [{ size: ['small', false, 'large', 'huge'] }], // custom dropdown
                        [{ header: [1, 2, 3, 4, 5, 6, false] }],
                        [{ color: [] }, { background: [] }], // dropdown with defaults from theme
                        [{ font: [] }],
                        [{ align: [] }],
                        ['clean'], // remove formatting button
                      ],
                    },
                    placeholder: 'Enter your content...',
                    theme: 'snow',
                  })">  <?php echo $get->content; ?></div>

                </div>
            </label>
        </div>
        <div class="mt-6">
            <button type="submit" class="w-full px-4 py-3 bg-primary text-white rounded-lg ">
                Cập nhập
            </button>
        </div>
    </form>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    class POSTAPI {
        constructor(selector) {
            this.selector = selector;
            this.toast = Swal.mixin({
                toast: true,
                position: "top",
                showConfirmButton: false,
                timer: 1500,
                timerProgressBar: true,
                customClass: {
                    popup: "colored-toast"
                }
            });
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
            button.html(button.data("original-text") || "Gửi").prop("disabled", false);
            form?.find("input, textarea, select, button").prop("disabled", false);
        }

        async uploadImage(canvas) {
            if (!canvas) return null;
            POSTAPI.setLoading($("button[type='submit']"), null, "Đang tải ...");
            return new Promise((resolve) => {
                canvas.toBlob(async (blob) => {
                    if (!blob) return resolve(null);
                    let formData = new FormData();
                    formData.append("image", blob, "upload.png");

                    try {
                        let res = await $.ajax({
                            url: "https://api.imgur.com/3/image",
                            type: "POST",
                            headers: {
                                Authorization: "Client-ID <?php echo e(App\Models\Setting::first()->client_id ?? 'tungmmo'); ?>"
                            },
                            data: formData,
                            contentType: false,
                            processData: false,
                            dataType: "json"
                        });
                        resolve(res.data.link);
                    } catch {
                        resolve(null);
                    }
                }, "image/png");
            });
        }

        async prepareFormData(form) {
            let formData = new FormData(form[0]);

            form.find("input[name], textarea[name], select[name]").each(function() {
                if (this.type === "file") return;
                formData.append(this.name, $(this).val());
            });

            let quillEditor = form.find(".ql-editor");
            if (quillEditor.length) {
                formData.append("content", quillEditor.html());
            }

            let canvas = $(".filepond--image-bitmap canvas")[0];
            let imageUrl = await this.uploadImage(canvas);
            if (imageUrl) formData.append("thumbnail", imageUrl);
            return formData;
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

                POSTAPI.showToast(res.status || "error", res.message || "Lỗi API");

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
                POSTAPI.showToast("error", error.responseJSON?.message || "Lỗi API");
                POSTAPI.unsetLoading(button, form);
            }

        }

        init() {
            $(document).on("submit", this.selector, async (e) => {
                e.preventDefault();
                let form = $(e.currentTarget),
                    button = form.find("button[type='submit']");
                POSTAPI.setLoading(button, form, "Đang xử lý...");
                let formData = await this.prepareFormData(form);
                this.sendRequest(form.attr("action"), form.attr("method") || "POST", formData, button, form);
            });
        }
    }

    new POSTAPI("form[submit-ajax-x='true']");
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/news/edit.blade.php ENDPATH**/ ?>