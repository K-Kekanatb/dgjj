
<?php if (isset($component)) { $__componentOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.pozifynda','data' => ['title' => 'PoziFynda — Login','page' => 'auth']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.pozifynda'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'PoziFynda — Login','page' => 'auth']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<header class="topbar">
  <div class="brand">
    <div class="logo"><i class="fa-solid fa-location-dot"></i></div>
    <div>
      <div class="name">PoziFynda</div>
      <div class="tagline">Find student accommodation near your campus.</div>
    </div>
  </div>

  <nav class="tabs" aria-label="PoziFynda main tabs">
    <a class="tab" href="<?php echo e(route('home')); ?>"><i class="fa-solid fa-house"></i> Home</a>
    <a class="tab" href="<?php echo e(route('find')); ?>"><i class="fa-solid fa-compass"></i> Find</a>
    <a class="tab" href="<?php echo e(route('owner')); ?>"><i class="fa-solid fa-house-circle-check"></i> Owner</a>
    <a class="tab" href="<?php echo e(route('admin')); ?>"><i class="fa-solid fa-shield-halved"></i> Admin</a>
    <a class="tab active" href="<?php echo e(route('login.page')); ?>"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
    <a class="tab" href="<?php echo e(route('signup.page')); ?>"><i class="fa-solid fa-user-plus"></i> Sign up</a>
  </nav>
</header>

<main class="shell">
  <div class="panel-head">
    <div>
      <h1>Login</h1>
      <p class="muted">Welcome back. Enter your credentials to continue.</p>
    </div>
  </div>

  <section class="card" style="max-width:560px; margin: 0 auto;">
    <h2 style="text-align: center;">Sign in to your account</h2>

    <div class="form">
      <div class="row">
        <label style="text-align: center;">Role</label>
        <select id="authRole" style="margin: 0 auto; display: block;">
          <option value="student">Student / User</option>
          <option value="owner">Residence Owner</option>
          <option value="admin">Administrator</option>
        </select>
      </div>

      <div class="row">
        <label style="text-align: center;">Display name</label>
        <input id="authName"  autocomplete="name" style="margin: 0 auto; display: block;" />
      </div>

      <div class="row">
        <label style="text-align: center;">Email address</label>
        <input id="authEmail" type="email"  autocomplete="email" style="margin: 0 auto; display: block;" />
      </div>

      <div class="row">
        <label style="text-align: center;">Password</label>
        <input id="authPass" type="password"  autocomplete="current-password" style="margin: 0 auto; display: block;" />
      </div>

      <div class="inline" style="text-align: center;">
        <button class="btn" id="loginBtn" type="button">
          <i class="fa-solid fa-right-to-bracket"></i> Login
        </button>
      </div>

      <div class="alert" id="authAlert" style="display:none;"></div>

      <div class="muted small" style="margin-top:10px">
        Don't have an account?
        <a href="<?php echo e(route('signup.page')); ?>"><b>Sign up</b></a>
      </div>
    </div>
  </section>
</main>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a)): ?>
<?php $attributes = $__attributesOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a; ?>
<?php unset($__attributesOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a)): ?>
<?php $component = $__componentOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a; ?>
<?php unset($__componentOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a); ?>
<?php endif; ?><?php /**PATH C:\Users\khuts\OneDrive\Desktop\PoziFynda\resources\views/pozifynda/login.blade.php ENDPATH**/ ?>