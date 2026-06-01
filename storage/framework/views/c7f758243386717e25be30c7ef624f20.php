<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo e($title ?? 'PoziFynda'); ?></title>
  <link rel="stylesheet" href="<?php echo e(asset('assets/styles.css')); ?>" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>

<body data-page="<?php echo e($page ?? ''); ?>">
<?php echo e($slot); ?>

<script src="<?php echo e(asset('js/app.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Pozi-Fyndar-main\Pozi-Fyndar\resources\views/components/layouts/pozifynda.blade.php ENDPATH**/ ?>