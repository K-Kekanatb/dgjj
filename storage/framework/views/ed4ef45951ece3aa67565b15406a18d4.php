
<?php if (isset($component)) { $__componentOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.pozifynda','data' => ['title' => 'PoziFynda — Find','page' => 'find']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.pozifynda'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'PoziFynda — Find','page' => 'find']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<header class="topbar">
  <div class="brand">
    <div class="logo"><i class="fa-solid fa-location-dot"></i></div>
    <div>
      <div class="name">PoziFynda</div>
      <div class="tagline">Find verified residence within your radius.</div>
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
        <a class="menu-item" href="<?php echo e(route('owner')); ?>"><i class="fa-solid fa-house-circle-check"></i> Owner Portal</a>
        <a class="menu-item" href="<?php echo e(route('admin')); ?>"><i class="fa-solid fa-shield-halved"></i> Admin</a>
        <div class="menu-sep"></div>
        <a class="menu-item danger" href="#" onclick="logout()" id="logoutBtn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      </div>
    </div>
  </div>

  <nav class="tabs" aria-label="PoziFynda main tabs">
    <a class="tab" href="<?php echo e(route('home')); ?>"><i class="fa-solid fa-house"></i> Home</a>
    <a class="tab active" href="<?php echo e(route('find')); ?>"><i class="fa-solid fa-compass"></i> Find</a>
    <a class="tab" href="<?php echo e(route('owner')); ?>"><i class="fa-solid fa-house-circle-check"></i> Owner</a>
    <a class="tab" href="<?php echo e(route('admin')); ?>"><i class="fa-solid fa-shield-halved"></i> Admin</a>
    <a class="tab" href="<?php echo e(route('settings')); ?>"><i class="fa-solid fa-gear"></i> Settings</a>
    <a class="tab" href="<?php echo e(route('login.page')); ?>"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
    <a class="tab" href="<?php echo e(route('signup.page')); ?>"><i class="fa-solid fa-user-plus"></i> Sign up</a>
  </nav>
</header>

<main class="shell">
  <div class="panel-head">
    <div>
      <h1>Find Residence</h1>
      <p class="muted">Filter by campus, price, and amenities to find your ideal accommodation.</p>
    </div>
    <div class="panel-actions">
      <button class="btn ghost" id="resetSearch" type="button"><i class="fa-solid fa-rotate"></i> Reset</button>
      <button class="btn" id="runSearch" type="button"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
    </div>
  </div>

  <div class="grid-2">
    <section class="card">
      <h2>Search Filters</h2>
      <div class="form">
        <div class="row">
          <label>Campus</label>
          <select id="campus">
            <option value="">Any campus</option>
          </select>
        </div>

        <div class="row">
          <label>Radius <span class="pill" id="radiusLabel">5 km</span></label>
          <input type="range" id="radiusKm" min="1" max="25" step="1" value="5" />
        </div>

        <div class="row">
          <label>Maximum price (ZAR / month)</label>
          <input type="number" id="maxPrice" value="6000" placeholder="e.g. 6000" min="0" step="50" />
        </div>

        <div class="row">
          <label>Filters</label>
          <div class="grid" style="gap:8px">
            <label class="muted small"><input type="checkbox" id="onlyVerified" checked /> Verified listings only</label>
            <label class="muted small"><input type="checkbox" id="onlyAvailable" /> Available rooms only</label>
            <label class="muted small"><input type="checkbox" id="onlyNSFAS" /> NSFAS accredited</label>
            <label class="muted small"><input type="checkbox" id="onlyBackup" /> Backup power</label>
          </div>
        </div>

        <div class="card" style="box-shadow:none; background: rgba(255,122,0,.05)">
          <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap">
            <div>
              <b>Results</b>
              <div class="muted small">Listings matching your criteria</div>
            </div>
            <div class="pill" id="resultsPillTop">0</div>
          </div>
        </div>

        <div class="inline" style="margin-top:12px">
          <a class="btn ghost" href="<?php echo e(route('owner')); ?>"><i class="fa-solid fa-plus"></i> List a property</a>
        </div>

        <div class="alert" id="findAlert" style="display:none;"></div>
      </div>
    </section>

    <section class="card">
      <div class="card-head">
        <h2>Listings</h2>
        <div class="muted small" id="resultsCount">0 results</div>
      </div>
      <div class="results" id="resultsList"></div>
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
<div class="backdrop" id="detailsBackdrop" aria-hidden="true">
  <div class="modal" role="dialog" aria-modal="true" aria-label="Listing details">
    <div class="modal-head">
      <div>
        <div class="modal-title" id="detailsTitle">Listing Details</div>
        <div class="muted small">Full property information.</div>
      </div>
      <button class="icon-btn" id="closeDetails" aria-label="Close" type="button"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body" id="detailsBody"></div>
    <div class="modal-foot">
      <button class="btn ghost" onclick="document.getElementById('closeDetails').click()" type="button">Close</button>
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Pozi-Fyndar-main\Pozi-Fyndar\resources\views/pozifynda/find.blade.php ENDPATH**/ ?>