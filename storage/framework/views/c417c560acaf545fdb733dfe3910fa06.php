
<?php if (isset($component)) { $__componentOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.pozifynda','data' => ['title' => 'PoziFynda — Admin','page' => 'admin']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.pozifynda'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'PoziFynda — Admin','page' => 'admin']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<header class="topbar">
  <div class="brand">
    <div class="logo"><i class="fa-solid fa-location-dot"></i></div>
    <div>
      <div class="name">PoziFynda</div>
      <div class="tagline">Verify listings and protect students.</div>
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
        <div class="who" id="whoName">Admin</div>
        <div class="muted small">Moderator</div>
      </div>
      <i class="fa-solid fa-chevron-down"></i>

      <div class="menu" id="profileMenu" style="display:none;">
        <a class="menu-item" href="<?php echo e(route('home')); ?>"><i class="fa-solid fa-house"></i> Home</a>
        <a class="menu-item" href="<?php echo e(route('find')); ?>"><i class="fa-solid fa-compass"></i> Find Residence</a>
        <a class="menu-item" href="<?php echo e(route('owner')); ?>"><i class="fa-solid fa-house-circle-check"></i> Owner Portal</a>
        <div class="menu-sep"></div>
        <a class="menu-item danger" href="#" onclick="logout()" id="logoutBtn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      </div>
    </div>
  </div>

  <nav class="tabs" aria-label="PoziFynda main tabs">
    <a class="tab" href="<?php echo e(route('home')); ?>"><i class="fa-solid fa-house"></i> Home</a>
    <a class="tab" href="<?php echo e(route('find')); ?>"><i class="fa-solid fa-compass"></i> Find</a>
    <a class="tab" href="<?php echo e(route('owner')); ?>"><i class="fa-solid fa-house-circle-check"></i> Owner</a>
    <a class="tab active" href="<?php echo e(route('admin')); ?>"><i class="fa-solid fa-shield-halved"></i> Admin</a>
    <a class="tab" href="<?php echo e(route('login.page')); ?>"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
    <a class="tab" href="<?php echo e(route('signup.page')); ?>"><i class="fa-solid fa-user-plus"></i> Sign up</a>
  </nav>
</header>

<main class="shell">
  <div class="panel-head">
    <div>
      <h1>Moderation</h1>
      <p class="muted">Review, verify, and manage all accommodation listings.</p>
    </div>
  </div>

  <div class="grid-2">
    <!-- FILTERS -->
    <section class="card">
      <h2>Filters</h2>

      <div class="form">
        <div class="row">
          <label>Search</label>
          <input id="adm_q" placeholder="Search by name, address or campus..." />
        </div>

        <div class="row">
          <label>Campus</label>
          <select id="adm_campus">
            <option value="">All campuses</option>
          </select>
        </div>

        <div class="row">
          <label>Status</label>
          <div class="grid" style="gap:8px">
            <label class="muted small"><input type="checkbox" id="adm_showRemoved" /> Include removed</label>
            <label class="muted small"><input type="checkbox" id="adm_onlyUnverified" /> Unverified only</label>
          </div>
        </div>

        <div class="inline">
          <button class="btn ghost" id="adm_reset" type="button"><i class="fa-solid fa-rotate"></i> Reset</button>
          <button class="btn" id="adm_refresh" type="button"><i class="fa-solid fa-rotate-right"></i> Refresh</button>
        </div>

        <div class="card" style="box-shadow:none; background: rgba(255,122,0,.05); margin-top:12px">
          <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap">
            <div>
              <b>Showing</b>
              <div class="muted small">Listings matching filters</div>
            </div>
            <div class="pill" id="adm_count">0</div>
          </div>
        </div>

        <div class="inline" style="margin-top:12px">
          <button class="btn danger ghost" id="adm_clearAll" type="button">
            <i class="fa-solid fa-trash"></i> Clear all listings
          </button>
        </div>

        <div class="alert" id="adm_alert" style="display:none;"></div>
      </div>
    </section>

    <!-- LISTINGS -->
    <section class="card">
      <div class="card-head">
        <h2>Listings</h2>
        <div class="muted small" id="adm_subtitle">0 results</div>
      </div>

      <div class="results" id="adminListings"></div>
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
      <button class="icon-btn" id="closeNotif" aria-label="Close" type="button"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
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

<!-- Details Modal -->
<div class="backdrop" id="admDetailsBackdrop" aria-hidden="true">
  <div class="modal" role="dialog" aria-modal="true" aria-label="Listing details (admin)">
    <div class="modal-head">
      <div>
        <div class="modal-title" id="admDetailsTitle">Listing Details</div>
        <div class="muted small">Full property information.</div>
      </div>
      <button class="icon-btn" id="admCloseDetails" aria-label="Close" type="button"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body" id="admDetailsBody"></div>
    <div class="modal-foot">
      <button class="btn ghost" onclick="document.getElementById('admCloseDetails').click()" type="button">Close</button>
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
<?php endif; ?><?php /**PATH C:\Users\khuts\OneDrive\Desktop\PoziFynda\resources\views/pozifynda/admin.blade.php ENDPATH**/ ?>