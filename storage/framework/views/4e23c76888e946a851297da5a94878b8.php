

<?php $__env->startSection('title', 'Lessons of ' . $course->name); ?>
<?php $__env->startSection('header', 'Bài học: ' . $course->name); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-3">
    <a href="<?php echo e(route('courses.lessons.create', $course)); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Thêm bài học mới
    </a>
    <a href="<?php echo e(route('courses.show', $course)); ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if($lessons->count() > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Thứ tự</th>
                        <th>Tiêu đề</th>
                        <th>Nội dung</th>
                        <th>Video</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($lesson->order); ?></td>
                        <td><strong><?php echo e($lesson->title); ?></strong></td>
                        <td><?php echo e(Str::limit($lesson->content, 50)); ?></td>
                        <td>
                            <?php if($lesson->video_url): ?>
                                <a href="<?php echo e($lesson->video_url); ?>" target="_blank" class="btn btn-sm btn-info">
                                    <i class="fas fa-play"></i> Xem
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Không có</span>
                            <?php endif; ?>
                        </td>
                        <td>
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
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-muted">Chưa có bài học nào trong khóa học này.</p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\course-management-system\resources\views/lessons/index.blade.php ENDPATH**/ ?>