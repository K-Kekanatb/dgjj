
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

    <div class="profile-chip" id="profileChip" role="button" tabindex="0" aria-label="Profile menu" aria-expanded="false">
      <div class="avatar"><i class="fa-solid fa-user"></i></div>
      <div class="profile-text">
        <div class="who" id="whoName">User</div>
        <div class="muted small">Student</div>
      </div>
      <i class="fa-solid fa-chevron-down"></i>

      <div class="menu" id="profileMenu" style="display:none;">
        <a class="menu-item" href="<?php echo e(route('home')); ?>"><i class="fa-solid fa-house"></i> Home</a>
        <a class="menu-item" href="<?php echo e(route('find')); ?>"><i class="fa-solid fa-compass"></i> Find Residence</a>
        <a class="menu-item" href="<?php echo e(route('owner')); ?>"><i class="fa-solid fa-house-circle-check"></i> Owner Portal</a>
        <a class="menu-item" href="<?php echo e(route('admin')); ?>"><i class="fa-solid fa-shield-halved"></i> Admin</a>
        <div class="menu-sep"></div>
        <a class="menu-item danger" href="#" onclick="logout()" id="logoutBtn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      </div>
    </div>
  </div>

  <nav class="tabs" aria-label="PoziFynda main tabs">
    <a class="tab active" href="<?php echo e(route('home')); ?>"><i class="fa-solid fa-house"></i> Home</a>
    <a class="tab" href="<?php echo e(route('find')); ?>"><i class="fa-solid fa-compass"></i> Find</a>
    <a class="tab" href="<?php echo e(route('owner')); ?>"><i class="fa-solid fa-house-circle-check"></i> Owner</a>
    <a class="tab" href="<?php echo e(route('admin')); ?>"><i class="fa-solid fa-shield-halved"></i> Admin</a>
    <a class="tab" href="<?php echo e(route('login.page')); ?>"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
    <a class="tab" href="<?php echo e(route('signup.page')); ?>"><i class="fa-solid fa-user-plus"></i> Sign up</a>
  </nav>
</header>

<main class="shell">
  <div class="panel-head">
    <div>
      <h1>Welcome to PoziFynda</h1>
      <p class="muted">Discover verified student accommodation close to your campus.</p>
    </div>
    <div class="panel-actions">
      <a class="btn" href="<?php echo e(route('find')); ?>"><i class="fa-solid fa-magnifying-glass"></i> Search Listings</a>
      <a class="btn ghost" href="<?php echo e(route('owner')); ?>"><i class="fa-solid fa-plus"></i> Add Listing</a>
    </div>
  </div>

  <div class="grid-3">
    <div class="card">
      <h2><i class="fa-solid fa-compass"></i> Find</h2>
      <div class="muted">
        Search by campus, price range, and amenities. View detailed listing information instantly.
      </div>
      <div style="margin-top:12px"><a class="btn small" href="<?php echo e(route('find')); ?>">Browse Listings</a></div>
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

  <div class="card" style="margin-top:16px">
    <h2>Quick actions</h2>

    <div class="inline" style="margin-top:10px">
      <button class="btn ghost" id="seedDemoListings" type="button">
        <i class="fa-solid fa-wand-magic-sparkles"></i> Add sample listings
      </button>

      <button class="btn danger ghost" id="clearAllListings" type="button">
        <i class="fa-solid fa-trash"></i> Clear all listings
      </button>
    </div>

    <div class="alert" id="homeAlert" style="display:none; margin-top:12px;"></div>
  </div>
</main>

<!-- Notifications Modal -->
<div class="backdrop" id="notifBackdrop" aria-hidden="true">
  <div class="modal" role="dialog" aria-modal="true" aria-label="Notifications">
    <div class="modal-head">
      <div>
        <div class="modal-title">Notifications</div>
        <div class="muted small">Your recent activity and updates.</div>
      </div>
      <button class="icon-btn" id="closeNotif" aria-label="Close" type="button">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div class="modal-body">
      <div class="card" style="box-shadow:none">
        <b>You're all caught up</b>
        <div class="muted small">No new notifications at this time.</div>
      </div>
    </div>

    <div class="modal-foot">
      <button class="btn ghost" id="markNotifRead" type="button">Mark as read</button>
      <button class="btn ghost" id="closeNotif2" onclick="document.getElementById('closeNotif').click()" type="button">Close</button>
    </div>
  </div>
</div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a)): ?>
<?php $attributes = $__attributesOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a; ?>
<?php unset($__attributesOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a)): ?>
<?php $component = $__componentOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a; ?>
<?php unset($__componentOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a); ?>
<?php endif; ?><?php /**PATH C:\Users\khuts\OneDrive\Desktop\PoziFynda\resources\views/pozifynda/home.blade.php ENDPATH**/ ?>