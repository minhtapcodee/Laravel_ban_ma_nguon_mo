

<?php $__env->startSection('title', 'Sửa mã nguồn'); ?>

<?php $__env->startSection('content'); ?>

<nav class="bg-white px-6 shadow py-4 my-4 rounded-lg">
    <ol class="list-none p-0 inline-flex text-base">
        <li class="flex items-center">
            <a href="#" class="text-blue-500"><i class="fa-solid fa-house"></i></a>
            <span class="mx-2">/</span>
        </li>
        <li class="flex items-center">
            <a href="<?php echo e(route('profile.withdraw')); ?>" class="text-gray-700 hover:text-blue-500">Sửa mã nguồn</a>
        </li>
    </ol>
</nav>
<div class="bg-white py-4 px-6 rounded-lg border-t border-t-2 mb-10 border-t-blue-500">
    <div class="mb-5 font-semibold text-lg lg:text-xl xl:text-2xl">
        Chỉnh sửa Source Code #<?php echo e($get->id); ?>

    </div>
    <div class="grid grid-cols-8 mt-5 gap-8">
        <div class="col-span-8 lg:col-span-3">
            <input type="file" id="avatarInput" accept="image/*" hidden />
            <input type="file" id="subImageInput" accept="image/*" hidden multiple />

            <div id="thumbnail"
                class="w-full h-auto relative bg-gray-300 rounded-lg aspect-[16/9] flex items-center justify-center cursor-pointer">
                <div class="flex items-center justify-center flex-col">
                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                        width="32" height="32" x="0" y="0" viewBox="0 0 36.174 36.174"
                        style="enable-background: new 0 0 512 512" xml:space="preserve" class="">
                        <g>
                            <path
                                d="M23.921 20.528c0 3.217-2.617 5.834-5.834 5.834s-5.833-2.617-5.833-5.834 2.616-5.834 5.833-5.834 5.834 2.618 5.834 5.834zm12.253-8.284v16.57a4 4 0 0 1-4 4H4a4 4 0 0 1-4-4v-16.57a4 4 0 0 1 4-4h4.92V6.86a3.5 3.5 0 0 1 3.5-3.5h11.334a3.5 3.5 0 0 1 3.5 3.5v1.383h4.92c2.209.001 4 1.792 4 4.001zm-9.253 8.284c0-4.871-3.963-8.834-8.834-8.834-4.87 0-8.833 3.963-8.833 8.834s3.963 8.834 8.833 8.834c4.871 0 8.834-3.963 8.834-8.834z"
                                fill="currentColor" opacity="1" data-original="currentColor" class=""></path>
                        </g>
                    </svg>
                    <span class="mt-1 lg:text-lg text-base">Tải ảnh lên</span>
                </div>
            </div>
            <div class="mt-3">
                <button id="upload_thumbnail2" class="bg-green-500 w-full rounded-lg py-3 px-6 text-white">
                    Tải lên ảnh phụ
                </button>
            </div>
            <div id="items-thumbnail2"
                class="my-5 grid grid-cols-3 md:grid-cols-5 lg:grid-cols-4 xl:grid-cols-4 2xl:grid-cols-4 gap-2"></div>
        </div>
        <div class="col-span-8 lg:col-span-5">
            <form method="POST" id="upload-product" action="/api/profile/product/<?php echo e($get->id); ?>/edit">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="block text-black mb-2">Tiêu Đề Code *</label>
                    <input type="text" name="title" value="<?php echo e($get->title); ?>" autocomplete="on"
                        class="w-full rounded-lg border px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="mb-3">
                    <label class="block text-black mb-2">Danh mục *</label>
                    <select
                        class="w-full rounded-lg border px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        name="category">
                        <?php $__currentLoopData = \App\Actions\Categorys::$list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php if($get->category == $key): ?> selected="selected" <?php endif; ?>><?php echo e($value); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="block text-black mb-2">Thể loại *</label>
                    <select
                        class="w-full rounded-lg border px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        name="type">
                        <?php $__currentLoopData = \App\Actions\Type::$list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php if($get->type == $key): ?> selected="selected" <?php endif; ?>><?php echo e($value); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="block text-black mb-2">Link tải source code *</label>
                    <input type="text" name="link" value="<?php echo e($get->link); ?>" autocomplete="on"
                        class="w-full rounded-lg border px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="mb-3">
                    <label class="block text-black mb-2">Link demo *</label>
                    <input type="text" name="demo" value="<?php echo e($get->demo); ?>" autocomplete="on"
                        class="w-full rounded-lg border px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="mb-3">
                    <label class="block text-black mb-2">Phí tải Source Code *
                    </label>
                    <input type="text" name="price" value="<?php echo e($get->price); ?>" autocomplete="on"
                        class="w-full rounded-lg border px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="mb-3">
                    <label class="block text-black mb-2">Mô tả tóm tắt *</label>
                    <input type="text" name="short_description" value="<?php echo e($get->short_description); ?>" autocomplete="on"
                        class="w-full rounded-lg border px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="mb-3">
                    <label class="block text-black mb-2">Cam kết *</label>
                    <input type="text" name="commitment" value="<?php echo e($get->commitment); ?>" autocomplete="on"
                        class="w-full rounded-lg border px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="mb-3">
                    <label class="block text-black mb-2">Mô tả chi tiết *</label>
                    <textarea id="description" name="detailed_description"
                        class="w-full p-2 border border-gray-300 rounded-md"><?php echo e($get->detailed_description); ?></textarea>
                </div>
                <div class="mb-5">
                    <label class="block text-black mb-2">Hướng dẫn cài đặt *</label>
                    <textarea id="instructions" name="installation_guide"
                        class="w-full p-2 border border-gray-300 rounded-md"><?php echo e($get->installation_guide); ?></textarea>
                </div>
                <div class="mb-3">
                    <button type="submit" class="bg-blue-500 py-4 rounded px-5 w-full text-white">Cập nhập</button>
                </div>
            </form>
        </div>
    </div>
</div>


<?php $__env->stopSection(); ?>


<?php $__env->startSection('script'); ?>
<script src="https://cdn.ckeditor.com/ckeditor5/38.1.0/classic/ckeditor.js"></script>
<script>
ClassicEditor.create($("#instructions")[0], {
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
ClassicEditor.create($("#description")[0], {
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
$(function() {
    const $avatarInput = $("#avatarInput"),
          $subImageInput = $("#subImageInput");

    let data = { thumbnail: {}, subImage: [] };

    const spinner = () => `
      <div class="absolute inset-0 flex items-center justify-center bg-white/75">
        <i class="fas fa-spinner fa-spin text-2xl"></i>
      </div>`;

    function updateHTML() {
        if (data.thumbnail.url) {
            $("#thumbnail").html(`
                <div class='relative w-full h-full'>
                    <img src="${data.thumbnail.url}" class="w-full h-full object-cover rounded-lg" />
                    <button class='absolute top-1 right-1 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs' onclick='removeThumbnail()'>&times;</button>
                </div>
            `);
        } else {
            $("#thumbnail").html(`
                <div class='flex items-center justify-center flex-col'>
                    <i class="fas fa-upload text-2xl"></i>
                    <span class="mt-1 text-base">Tải ảnh lên</span>
                </div>
            `);
        }

        const $subContainer = $("#items-thumbnail2").empty();
        data.subImage.forEach(image => {
            $subContainer.append(`
                <div class='relative w-24 h-24 bg-gray-200 rounded-lg overflow-hidden'>
                    <img src="${image.url}" class="w-full h-full object-cover" />
                    <button class='absolute top-1 right-1 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs' onclick='removeSubImage("${image.id}")'>&times;</button>
                </div>
            `);
        });
    }

    window.removeThumbnail = function() {
        data.thumbnail = {};
        updateHTML();
    };

    window.removeSubImage = function(id) {
        data.subImage = data.subImage.filter(img => img.id !== id);
        updateHTML();
    };

    // Chọn thumbnail
    $("#thumbnail").on("click", () => $avatarInput.click());
    $avatarInput.on("change", e => {
        const file = e.target.files[0];
        if (file) {
            $("#thumbnail").html(spinner());
            uploadToServer(file, "thumbnail");
        }
    });

    // Chọn nhiều ảnh phụ
    $("#upload_thumbnail2").on("click", () => $subImageInput.click());
    $subImageInput.on("change", e => {
        const files = Array.from(e.target.files);
        files.forEach(file => {
            const $temp = $(
              `<div class='temp relative w-24 h-24 bg-gray-200 rounded-lg overflow-hidden'>${spinner()}</div>`
            );
            $("#items-thumbnail2").append($temp);
            uploadToServer(file, "subImage", $temp);
        });
    });

    // Hàm upload về Laravel
    function uploadToServer(file, type, $loading) {
        const formData = new FormData();
        formData.append("image", file);

        $.ajax({
            url: "<?php echo e(route('upload.image')); ?>",
            type: "POST",
            headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content') },
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                if (res.success) {
                    if (type === "thumbnail") {
                        data.thumbnail = { id: Date.now().toString(), url: res.url, path: res.path };
                    } else {
                        data.subImage.push({ id: Date.now().toString(), url: res.url, path: res.path });
                        if ($loading) $loading.remove();
                    }
                    updateHTML();
                } else {
                    alert(res.message || "Upload thất bại");
                    if ($loading) $loading.remove();
                    updateHTML();
                }
            },
            error: function(xhr) {
                if ($loading) $loading.remove();
                updateHTML();
                if (xhr.status === 419) {
                    alert("Lỗi CSRF (419). Hãy reload trang hoặc kiểm tra meta csrf-token.");
                } else if (xhr.status === 413) {
                    alert("File quá lớn (413). Hãy giảm dung lượng hoặc tăng upload_max_filesize.");
                } else {
                    alert("Đã xảy ra lỗi khi tải ảnh lên.");
                }
            }
        });
    }

    // Submit form lớn (giữ AjaxHandler như bạn đang dùng)
    $("#upload-product").on("submit", function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const $form = $(this);
        const $submitButton = $form.find('button[type="submit"]');

        if (data.thumbnail.url) formData.append("thumbnail", data.thumbnail.url);
        if (data.subImage.length) {
            data.subImage.forEach((img, i) => formData.append(`subImage[${i}]`, img.url));
        }

        new AjaxHandler().sendRequest(
            $form.attr("action"),
            $form.attr("method") || "POST",
            formData,
            $submitButton,
            $form
        );
    });

    updateHTML();
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('client.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/profile/product/edit.blade.php ENDPATH**/ ?>