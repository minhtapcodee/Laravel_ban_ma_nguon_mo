

<?php $__env->startSection('content'); ?>
<div class="relative p-6 min-h-screen bg-black text-white overflow-hidden">

    
    <canvas id="snow-canvas" class="absolute top-0 left-0 w-full h-full pointer-events-none"></canvas>

    <h2 class="text-2xl font-bold mb-6 text-center z-10 relative">📂 Danh mục ngôn ngữ</h2>

    <div class="overflow-x-auto rounded-lg shadow-lg z-10 relative">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-800 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Tên danh mục</th>
                    <th class="px-4 py-3">Ảnh</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b border-slate-700 hover:bg-slate-900">
                        <td class="px-4 py-3 font-medium"><?php echo e($id); ?></td>
                        <td class="px-4 py-3"><?php echo e($name); ?></td>
                        <td class="px-4 py-3">
                            <img src="<?php echo e(\App\Actions\Categorys::getImage($id)); ?>" 
                                 alt="<?php echo e($name); ?>" 
                                 class="w-16 h-16 object-cover rounded-md border border-slate-600">
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", () => {
    const canvas = document.getElementById("snow-canvas");
    const ctx = canvas.getContext("2d");
    let width = canvas.width = window.innerWidth;
    let height = canvas.height = window.innerHeight;

    window.addEventListener("resize", () => {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
    });

    const numFlakes = 120;
    const flakes = [];

    function Snowflake(x, y, radius, speed) {
        this.x = x;
        this.y = y;
        this.radius = radius;
        this.speed = speed;
        this.wind = (Math.random() - 0.5) * 0.5;

        this.update = function() {
            this.y += this.speed;
            this.x += this.wind;

            if (this.y > height) {
                this.y = -this.radius;
                this.x = Math.random() * width;
            }
        };

        this.draw = function() {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
            ctx.fillStyle = "white";
            ctx.fill();
        };
    }

    for (let i = 0; i < numFlakes; i++) {
        flakes.push(
            new Snowflake(
                Math.random() * width,
                Math.random() * height,
                Math.random() * 3 + 1,
                Math.random() * 2 + 1
            )
        );
    }

    function animate() {
        ctx.clearRect(0, 0, width, height);
        flakes.forEach(flake => {
            flake.update();
            flake.draw();
        });
        requestAnimationFrame(animate);
    }

    animate();
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>