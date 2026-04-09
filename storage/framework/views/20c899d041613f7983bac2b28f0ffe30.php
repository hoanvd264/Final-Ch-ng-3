

<?php $__env->startSection('title', $course->name); ?>
<?php $__env->startSection('header', $course->name); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-4">
        <?php if($course->image): ?>
            <img src="<?php echo e(Storage::url($course->image)); ?>" class="img-fluid rounded" alt="<?php echo e($course->name); ?>">
        <?php endif; ?>
        
        <div class="card mt-3">
            <div class="card-body">
                <h5>Thông tin khóa học</h5>
                <p><strong>Giá:</strong> <?php echo e(number_format($course->price)); ?>đ</p>
                <p><strong>Trạng thái:</strong> <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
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
<?php endif; ?></p>
                <p><strong>Số bài học:</strong> <?php echo e($course->lessons->count()); ?></p>
                <p><strong>Số học viên:</strong> <?php echo e($course->students->count()); ?></p>
                <p><strong>Doanh thu:</strong> <?php echo e(number_format($course->revenue)); ?>đ</p>
            </div>
        </div>
        
        <div class="mt-3">
            <div class="d-grid gap-2">
                <a href="<?php echo e(route('courses.edit', $course)); ?>" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Sửa khóa học
                </a>
                <a href="<?php echo e(route('courses.lessons.create', $course)); ?>" class="btn btn-success">
                    <i class="fas fa-plus"></i> Thêm bài học
                </a>
                <a href="<?php echo e(route('courses.enrollments.create', $course)); ?>" class="btn btn-info">
                    <i class="fas fa-user-plus"></i> Đăng ký học viên
                </a>
                <form action="<?php echo e(route('courses.destroy', $course)); ?>" method="POST" 
                      onsubmit="return confirm('Xóa khóa học <?php echo e($course->name); ?>?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fas fa-trash"></i> Xóa khóa học
                    </button>
                </form>
                <a href="<?php echo e(route('courses.index')); ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Mô tả khóa học</h5>
            </div>
            <div class="card-body">
                <p><?php echo e($course->description ?: 'Chưa có mô tả'); ?></p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Danh sách bài học</h5>
                <a href="<?php echo e(route('courses.lessons.create', $course)); ?>" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Thêm bài học
                </a>
            </div>
            <div class="card-body">
                <?php if($course->lessons->count() > 0): ?>
                    <div class="list-group">
                        <?php $__currentLoopData = $course->lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Bài <?php echo e($lesson->order); ?>: <?php echo e($lesson->title); ?></h6>
                                        <small class="text-muted"><?php echo e(Str::limit($lesson->content, 100)); ?></small>
                                        <?php if($lesson->video_url): ?>
                                            <br><small><i class="fas fa-video"></i> Có video</small>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <a href="<?php echo e(route('courses.lessons.edit', [$course, $lesson])); ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="<?php echo e(route('courses.lessons.destroy', [$course, $lesson])); ?>" method="POST" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Xóa bài học này?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Chưa có bài học nào</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Danh sách học viên</h5>
                <a href="<?php echo e(route('courses.enrollments.create', $course)); ?>" class="btn btn-sm btn-info">
                    <i class="fas fa-user-plus"></i> Đăng ký học viên
                </a>
            </div>
            <div class="card-body">
                <?php if($course->enrollments->count() > 0): ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tên học viên</th>
                                <th>Email</th>
                                <th>Ngày đăng ký</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $course->enrollments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $enrollment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($index + 1); ?></td>
                                <td><?php echo e($enrollment->student->name); ?></td>
                                <td><?php echo e($enrollment->student->email); ?></td>
                                <td><?php echo e($enrollment->created_at->format('d/m/Y')); ?></td>
                                <td>
                                    <form action="<?php echo e(route('courses.enrollments.destroy', [$course, $enrollment])); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hủy đăng ký học viên này?')">
                                            <i class="fas fa-user-minus"></i> Hủy
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted">Chưa có học viên nào</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\course-management-system\resources\views/courses/show.blade.php ENDPATH**/ ?>