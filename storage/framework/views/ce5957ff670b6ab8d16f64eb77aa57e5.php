
<?php if (isset($component)) { $__componentOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.pozifynda','data' => ['title' => 'PoziFynda — Owner','page' => 'owner']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.pozifynda'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'PoziFynda — Owner','page' => 'owner']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<header class="topbar">
  <div class="brand">
    <div class="logo"><i class="fa-solid fa-location-dot"></i></div>
    <div>
      <div class="name">PoziFynda</div>
      <div class="tagline">Owner portal — publish and manage listings.</div>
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
        <div class="who" id="whoName">Owner</div>
        <div class="muted small">Residence Owner</div>
      </div>
      <i class="fa-solid fa-chevron-down"></i>

      <div class="menu" id="profileMenu" style="display:none;">
        <a class="menu-item" href="<?php echo e(route('home')); ?>"><i class="fa-solid fa-house"></i> Home</a>
        <a class="menu-item" href="<?php echo e(route('find')); ?>"><i class="fa-solid fa-compass"></i> Find Residence</a>
        <a class="menu-item" href="<?php echo e(route('admin')); ?>"><i class="fa-solid fa-shield-halved"></i> Admin</a>
        <div class="menu-sep"></div>
        <a class="menu-item danger" href="#" onclick="logout()" id="logoutBtn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      </div>
    </div>
  </div>

  <nav class="tabs" aria-label="PoziFynda main tabs">
    <a class="tab" href="<?php echo e(route('home')); ?>"><i class="fa-solid fa-house"></i> Home</a>
    <a class="tab" href="<?php echo e(route('find')); ?>"><i class="fa-solid fa-compass"></i> Find</a>
    <a class="tab active" href="<?php echo e(route('owner')); ?>"><i class="fa-solid fa-house-circle-check"></i> Owner</a>
    <a class="tab" href="<?php echo e(route('admin')); ?>"><i class="fa-solid fa-shield-halved"></i> Admin</a>
    <a class="tab" href="<?php echo e(route('login.page')); ?>"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
    <a class="tab" href="<?php echo e(route('signup.page')); ?>"><i class="fa-solid fa-user-plus"></i> Sign up</a>
  </nav>
</header>

<main class="shell">
  <div class="panel-head">
    <div>
      <h1>Owner Portal</h1>
      <p class="muted">Create and manage your student accommodation listings.</p>
    </div>

    <div class="panel-actions">
      <button class="btn ghost" id="seedDemoListings" type="button">
        <i class="fa-solid fa-wand-magic-sparkles"></i> Add sample listings
      </button>
      <button class="btn danger ghost" id="clearMyListings" type="button">
        <i class="fa-solid fa-trash"></i> Clear my listings
      </button>
    </div>
  </div>

  <div class="grid-2">
    <section class="card">
      <h2>New Listing</h2>

      <div class="form">
        <div class="row">
          <label>Campus</label>
          <select id="own_campus">
            <option value="">Select campus...</option>
          </select>
        </div>

        <div class="row">
          <label>Property name</label>
          <input id="own_name" placeholder="e.g. Hatfield Student Rooms" maxlength="80" />
        </div>

        <div class="row">
          <label>Address</label>
          <input id="own_address" placeholder="e.g. 12 Main Street, Hatfield, Pretoria" maxlength="100" />
        </div>

        <div class="row">
          <label>Monthly rent (ZAR)</label>
          <input id="own_price" type="number" inputmode="numeric" min="0" step="50" placeholder="e.g. 4500" />
        </div>

        <div class="row">
          <label>Available rooms</label>
          <input id="own_available" type="number" inputmode="numeric" min="0" step="1" placeholder="e.g. 4" />
        </div>

        <div class="row">
          <label>Amenities &amp; options</label>
          <div class="grid" style="gap:8px">
            <label class="muted small"><input type="checkbox" id="own_nsfas" /> NSFAS accredited</label>
            <label class="muted small"><input type="checkbox" id="own_backup" /> Backup power</label>
            <label class="muted small"><input type="checkbox" id="own_verified" /> Verified</label>
          </div>
        </div>

        <div class="inline">
          <button class="btn" id="ownerSave" type="button">
            <i class="fa-solid fa-floppy-disk"></i> Save listing
          </button>
          <button class="btn ghost" id="ownerReset" type="button">
            <i class="fa-solid fa-rotate-left"></i> Reset
          </button>
          <a class="btn ghost" href="<?php echo e(route('find')); ?>"><i class="fa-solid fa-compass"></i> View listings</a>
        </div>

        <div class="alert" id="ownerAlert" style="display:none;"></div>
      </div>
    </section>

    <section class="card">
      <div class="card-head">
        <h2>My Listings</h2>
        <div class="muted small" id="myCount">0 listings</div>
      </div>

      <div class="results" id="ownerListings"></div>
    </section>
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

    <div class="modal-body" id="notifBody">
      <div class="card" style="box-shadow:none">
        <b>You're all caught up</b>
        <div class="muted small">No new notifications at this time.</div>
      </div>
    </div>

    <div class="modal-foot">
      <button class="btn ghost" id="markNotifRead" type="button">Mark as read</button>
      <button class="btn ghost" onclick="document.getElementById('closeNotif').click()" type="button">Close</button>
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
<?php endif; ?><?php /**PATH C:\Users\khuts\OneDrive\Desktop\PoziFynda\resources\views/pozifynda/owner.blade.php ENDPATH**/ ?>