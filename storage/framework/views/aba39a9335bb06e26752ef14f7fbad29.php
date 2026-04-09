

<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('header', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Tổng số khóa học</h5>
                <h2 class="mb-0"><?php echo e($totalCourses); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Tổng số học viên</h5>
                <h2 class="mb-0"><?php echo e($totalStudents); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Tổng doanh thu</h5>
                <h2 class="mb-0"><?php echo e(number_format($totalRevenue)); ?>đ</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Khóa học HOT nhất</h5>
                <h6 class="mb-0"><?php echo e($topCourse->name ?? 'Chưa có'); ?></h6>
                <small><?php echo e($topCourse->students_count ?? 0); ?> học viên</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>5 khóa học mới nhất</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    <?php $__currentLoopData = $latestCourses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?php echo e($course->name); ?>

                            <span class="badge bg-primary rounded-pill"><?php echo e($course->lessons_count); ?> bài học</span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Doanh thu theo khóa học</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    <?php $__currentLoopData = $revenueByCourse; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?php echo e($course->name); ?>

                            <span class="badge bg-success rounded-pill"><?php echo e(number_format($course->enrollments_sum_price_at_enrollment)); ?>đ</span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\course-management-system\resources\views/dashboard.blade.php ENDPATH**/ ?>