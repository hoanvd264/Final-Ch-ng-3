

<?php $__env->startSection('title', 'Courses Management'); ?>
<?php $__env->startSection('header', 'Danh sách khóa học'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-3">
    <div class="col-md-6">
        <a href="<?php echo e(route('courses.create')); ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Thêm khóa học mới
        </a>
        
        <?php if(request('trashed')): ?>
            <a href="<?php echo e(route('courses.index')); ?>" class="btn btn-secondary">
                <i class="fas fa-list"></i> Danh sách khóa học
            </a>
        <?php else: ?>
            <a href="<?php echo e(route('courses.index', ['trashed' => 'true'])); ?>" class="btn btn-warning">
                <i class="fas fa-trash-restore"></i> Thùng rác 
                (<?php echo e(App\Models\Course::onlyTrashed()->count()); ?>)
            </a>
        <?php endif; ?>
    </div>
    <div class="col-md-6">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm..." value="<?php echo e(request('search')); ?>">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    <option value="published" <?php echo e(request('status') == 'published' ? 'selected' : ''); ?>>Published</option>
                    <option value="draft" <?php echo e(request('status') == 'draft' ? 'selected' : ''); ?>>Draft</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary w-100">Lọc</button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <?php if($course->image): ?>
                    <img src="<?php echo e(Storage::url($course->image)); ?>" class="card-img-top" alt="<?php echo e($course->name); ?>" style="height: 200px; object-fit: cover;">
                <?php else: ?>
                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-image fa-3x text-white"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?php echo e($course->name); ?></h5>
                    <p class="card-text text-muted"><?php echo e(Str::limit($course->description, 100)); ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 text-primary"><?php echo e(number_format($course->price)); ?>đ</span>
                        <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['status' => $course->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($course->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">
                            <i class="fas fa-book"></i> <?php echo e($course->lessons->count()); ?> bài học
                        </small>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <?php if($course->trashed()): ?>
                        <div class="d-flex gap-1">
                            <form action="<?php echo e(route('courses.restore', $course->id)); ?>" method="POST" class="flex-fill">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="btn btn-sm btn-success w-100">
                                    <i class="fas fa-trash-restore"></i> Khôi phục
                                </button>
                            </form>
                            <form action="<?php echo e(route('courses.force-delete', $course->id)); ?>" method="POST" class="flex-fill" 
                                  onsubmit="return confirm('Xóa vĩnh viễn khóa học này? Không thể khôi phục!')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger w-100">
                                    <i class="fas fa-trash"></i> Xóa vĩnh viễn
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="d-flex gap-1">
                            <a href="<?php echo e(route('courses.show', $course)); ?>" class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="fas fa-eye"></i> Xem
                            </a>
                            <a href="<?php echo e(route('courses.edit', $course)); ?>" class="btn btn-sm btn-outline-warning flex-fill">
                                <i class="fas fa-edit"></i> Sửa
                            </a>
                            <form action="<?php echo e(route('courses.destroy', $course)); ?>" method="POST" class="flex-fill" 
                                  onsubmit="return confirm('Xóa khóa học <?php echo e($course->name); ?>?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                    <i class="fas fa-trash"></i> Xóa
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="d-flex justify-content-center">
    <?php echo e($courses->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\course-management-system\resources\views/courses/index.blade.php ENDPATH**/ ?>