

<?php $__env->startSection('content'); ?>
<h2>Add Student</h2>

<form method="POST" action="index.php?page=store">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="text" name="course" placeholder="Course" required><br><br>
    <button class="btn">Save</button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\FullStackDevelopment\Workshop8\app\views/students/create.blade.php ENDPATH**/ ?>