

<?php if (isset($component)) { $__componentOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.pozifynda','data' => ['title' => 'PoziFynda','page' => 'home']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.pozifynda'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'PoziFynda','page' => 'home']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<header class="topbar">
  <div class="brand">
    <div class="logo"><i class="fa-solid fa-location-dot"></i></div>
    <div>
      <div class="name">PoziFynda</div>
      <div class="tagline">Find student accommodation near your campus.</div>
    </div>
  </div>


 
  <div class="top-actions">
    <button class="icon-btn" id="openNotifications" aria-label="Notifications" type="button">
      <i class="fa-solid fa-bell"></i>
      <span class="dot" id="notifDot" aria-hidden="true" style="display:none;"></span>
    </button>

    
  </div>
 
<!-- BOTTOM NAVIGATION -->
<nav class="tabs bottom-tabs" aria-label="PoziFynda main tabs">
  <a class="tab active" href="<?php echo e(route('home')); ?>">
    <i class="fa-solid fa-house"></i> Home
  </a>

  <a class="tab" href="<?php echo e(route('find')); ?>">
    <i class="fa-solid fa-compass"></i> Find
  </a>

  <a class="tab" href="<?php echo e(route('owner')); ?>">
    <i class="fa-solid fa-house-circle-check"></i> Owner
  </a>

  <a class="tab" href="<?php echo e(route('settings')); ?>">
    <i class="fa-solid fa-gear"></i> Settings
  </a>

  <a class="tab" href="<?php echo e(route('login.page')); ?>">
    <i class="fa-solid fa-right-to-bracket"></i> Login
  </a>
</nav>
  
  
</header>
<!-- ✅ NOTIFICATION MODAL (MUST BE OUTSIDE HEADER) -->
<div id="notifBackdrop" class="backdrop">
  <div class="modal">
    <button id="closeNotif">X</button>
    <button id="closeNotif2">Close</button>
    <p>No notifications</p>
  </div>
</div>
<main class="shell">
  
  <div class="panel-head">
    <div>
      <h1>Welcome to PoziFynda</h1>
      <p class="muted">Discover verified student accommodation close to your campus.</p>
    </div>

    <section class="hero">
  <h1>Find student accommodation near your campus</h1>
  <p>Safe, verified and affordable housing for students.</p>

  <form class="hero-search" method="GET" action="<?php echo e(route('find')); ?>">
    
    <input 
      type="text" 
      name="query"
      placeholder="Search campus, location or price..." 
    />

    <input 
      type="number" 
      name="min_price"
      placeholder="Min price"
    />

    <input 
      type="number" 
      name="max_price"
      placeholder="Max price"
    />

    <button class="btn" type="submit">
      <i class="fa-solid fa-magnifying-glass"></i> Search
    </button>

  </form>
</section>
    
  </div>

 

    <div class="card">
      <h2><i class="fa-solid fa-house-circle-check"></i> Owner</h2>
      <div class="muted">
        List your property and reach students looking for accommodation near their campus.
      </div>
      <div style="margin-top:12px"><a class="btn small" href="<?php echo e(route('owner')); ?>">Manage Listings</a></div>
    </div>

    <div class="card">
      <h2><i class="fa-solid fa-shield-halved"></i> Admin</h2>
      <div class="muted">
        Verify listings and ensure students have access to safe, quality accommodation.
      </div>
      <div style="margin-top:12px"><a class="btn small" href="<?php echo e(route('admin')); ?>">Moderation</a></div>
    </div>
  </div>

  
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Pozi-Fyndar-main\Pozi-Fyndar\resources\views/pozifynda/home.blade.php ENDPATH**/ ?>