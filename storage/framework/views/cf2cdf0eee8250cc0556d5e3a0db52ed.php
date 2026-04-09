

<?php $__env->startSection('title', 'Enrollments'); ?>
<?php $__env->startSection('header', isset($course) ? 'Học viên khóa: ' . $course->name : 'Danh sách đăng ký'); ?>

<?php $__env->startSection('content'); ?>
<?php if(isset($course)): ?>
    <div class="mb-3">
        <a href="<?php echo e(route('courses.enrollments.create', $course)); ?>" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Đăng ký học viên mới
        </a>
        <a href="<?php echo e(route('courses.show', $course)); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
<?php else: ?>
    <div class="mb-3">
        <a href="<?php echo e(route('enrollments.create')); ?>" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Đăng ký mới
        </a>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <?php
            $enrollmentList = isset($course) ? $enrollments : $enrollments->items();
        ?>
        
        <?php if(count($enrollmentList) > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <?php if(!isset($course)): ?><th>Khóa học</th><?php endif; ?>
                        <th>Học viên</th>
                        <th>Email</th>
                        <th>Giá khi đăng ký</th>
                        <th>Ngày đăng ký</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $enrollmentList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $enrollment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <?php if(!isset($course)): ?>
                        <td>
                            <a href="<?php echo e(route('courses.show', $enrollment->course)); ?>">
                                <?php echo e($enrollment->course->name); ?>

                            </a>
                        </td>
                        <?php endif; ?>
                        <td><?php echo e($enrollment->student->name); ?></td>
                        <td><?php echo e($enrollment->student->email); ?></td>
                        <td><?php echo e(number_format($enrollment->price_at_enrollment)); ?>đ</td>
                        <td><?php echo e($enrollment->created_at->format('d/m/Y H:i')); ?></td>
                        <td>
                            <?php if(isset($course)): ?>
                            <form action="<?php echo e(route('courses.enrollments.destroy', [$course, $enrollment])); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hủy đăng ký?')">
                                    <i class="fas fa-trash"></i> Hủy
                                </button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            
            <?php if(!isset($course)): ?>
            <div class="d-flex justify-content-center">
                <?php echo e($enrollments->links()); ?>

            </div>
            <?php endif; ?>
        <?php else: ?>
            <p class="text-muted">Chưa có đăng ký nào.</p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\course-management-system\resources\views/enrollments/index.blade.php ENDPATH**/ ?>