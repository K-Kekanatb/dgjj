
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
    <a class="tab" href="<?php echo e(route('settings')); ?>"><i class="fa-solid fa-gear"></i> Settings</a>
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
    <section class="card">
      <h2>Filters</h2>

      <form action="<?php echo e(route('admin')); ?>" method="GET" class="form">
        <div class="row">
          <label>Search</label>
          <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Search by name, address or campus..." />
        </div>

        <div class="row">
          <label>Campus</label>
          <select name="campus">
            <option value="">All campuses</option>
            <option value="Soshanguve" <?php echo e(request('campus') == 'Soshanguve' ? 'selected' : ''); ?>>Soshanguve</option>
            <option value="Pretoria" <?php echo e(request('campus') == 'Pretoria' ? 'selected' : ''); ?>>Pretoria</option>
            <option value="Emalahleni" <?php echo e(request('campus') == 'Emalahleni' ? 'selected' : ''); ?>>Emalahleni</option>
            <option value="Ga-Rankuwa" <?php echo e(request('campus') == 'Ga-Rankuwa' ? 'selected' : ''); ?>>Ga-Rankuwa</option>
          </select>
        </div>

        <div class="row">
          <label>Status</label>
          <div class="grid" style="gap:8px">
            <label class="muted small">
              <input type="checkbox" name="unverified" value="1" <?php echo e(request('unverified') ? 'checked' : ''); ?> /> 
              Unverified only
            </label>
          </div>
        </div>

        <div class="inline">
          <a href="<?php echo e(route('admin')); ?>" class="btn ghost"><i class="fa-solid fa-rotate"></i> Reset</a>
          <button class="btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
        </div>

        <div class="card" style="box-shadow:none; background: rgba(255,122,0,.05); margin-top:12px">
          <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap">
            <div>
              <b>Showing</b>
              <div class="muted small">Listings matching filters</div>
            </div>
            <div class="pill"><?php echo e(isset($dbListings) ? $dbListings->count() : 0); ?></div>
          </div>
        </div>
      </form>

      <div class="inline" style="margin-top:12px">
        <form action="<?php echo e(route('admin.clearAll')); ?>" method="POST" onsubmit="return confirm('WARNING: This will delete EVERY listing in the database. Continue?')">
          <?php echo csrf_field(); ?>
          <button class="btn danger ghost" type="submit">
            <i class="fa-solid fa-trash"></i> Clear all listings
          </button>
        </form>
      </div>
    </section>

    <section class="card">
      <div class="card-head">
        <h2>Listings</h2>
        <div class="muted small"><?php echo e(isset($dbListings) ? $dbListings->count() : 0); ?> results</div>
      </div>

      <div class="results" id="adminListings" data-db="1">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!isset($dbListings) || $dbListings->count() === 0): ?>
          <div class="card">
            <b>No listings found</b>
            <div class="muted small">Your database has 0 rows in the listings table.</div>
          </div>
        <?php else: ?>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $dbListings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="res-card">
              <div class="left">
                <div class="res-title"><?php echo e($l->name); ?></div>
                <div class="res-meta">
                  <span><i class="fa-solid fa-location-dot"></i> <?php echo e($l->address); ?></span>
                  <span><i class="fa-solid fa-coins"></i> R<?php echo e(number_format((int) $l->price_monthly)); ?>/mo</span>
                  <span class="badge <?php echo e($l->verified ? 'good' : 'warn'); ?>">
                    <?php echo e($l->verified ? 'Verified' : 'Pending verification'); ?>

                  </span>
                  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($l->status !== 'available'): ?>
                    <span class="badge warn"><?php echo e(ucfirst($l->status)); ?></span>
                  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div style="margin-top:8px; display:flex; flex-wrap:wrap; gap:8px;">
                  <span class="badge" style="background:#eee; color:#666;"><?php echo e($l->campus); ?></span>
                  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($l->nsfas_accredited): ?> <span class="badge">NSFAS</span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($l->backup_power): ?> <span class="badge">Backup power</span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
              </div>

              <div class="res-actions" style="display:flex; gap:5px;">
                <form action="<?php echo e(route('admin.verify.toggle', $l->id)); ?>" method="POST">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('PATCH'); ?>
                  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($l->verified): ?>
                    <button class="btn small ghost" type="submit" style="color: #666; border-color: #ccc;" title="Unverify">
                      <i class="fa-solid fa-xmark"></i> Unverify
                    </button>
                  <?php else: ?>
                    <button class="btn small" type="submit" title="Verify">
                      <i class="fa-solid fa-check"></i> Verify
                    </button>
                  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </form>

                <form action="<?php echo e(route('admin.delete', $l->id)); ?>" method="POST" onsubmit="return confirm('Are you sure?')">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('DELETE'); ?>
                  <button class="btn small danger ghost" type="submit"><i class="fa-solid fa-trash"></i></button>
                </form>

                <button class="btn small ghost" type="button" onclick="showDetails(<?php echo e(json_encode($l)); ?>)">
                  <i class="fa-solid fa-eye"></i>
                </button>
              </div>
            </div>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      </div>
    </section>
  </div>
</main>

<div class="backdrop" id="notifBackdrop" aria-hidden="true">
  <div class="modal" role="dialog" aria-modal="true">
    <div class="modal-head">
      <div>
        <div class="modal-title">Notifications</div>
      </div>
      <button class="icon-btn" id="closeNotif" type="button"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div class="card" style="box-shadow:none">
        <b>You're all caught up</b>
      </div>
    </div>
    <div class="modal-foot">
      <button class="btn ghost" onclick="document.getElementById('closeNotif').click()" type="button">Close</button>
    </div>
  </div>
</div>

<div class="backdrop" id="admDetailsBackdrop" aria-hidden="true" style="display:none;">
  <div class="modal" role="dialog" style="max-width: 600px; width: 90%;">
    <div class="modal-head">
      <div>
        <div class="modal-title" id="admDetailsTitle">Listing Details</div>
      </div>
      <button class="icon-btn" id="admCloseDetails" type="button"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body" id="admDetailsBody" style="padding: 20px;"></div>
    <div class="modal-foot">
      <button class="btn ghost" onclick="document.getElementById('admCloseDetails').click()" type="button">Close</button>
    </div>
  </div>
</div>

<script>
function showDetails(listing) {
    const body = document.getElementById('admDetailsBody');
    const title = document.getElementById('admDetailsTitle');
    const backdrop = document.getElementById('admDetailsBackdrop');

    // Set Title
    title.innerHTML = `<i class="fa-solid fa-building"></i> ${listing.name}`;

    // Helper for Badges
    const getBadge = (val, trueText, falseText) => 
        val ? `<span class="badge good">${trueText}</span>` : `<span class="badge warn">${falseText}</span>`;

    // Format HTML
    body.innerHTML = `
        <div style="display: grid; gap: 20px;">
            <div style="border-bottom: 1px solid #eee; padding-bottom: 15px;">
                <div class="muted small" style="text-transform: uppercase; font-weight: bold; margin-bottom: 5px;">Primary Information</div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label class="muted small">Campus</label>
                        <div style="font-weight: 500;"><i class="fa-solid fa-graduation-cap"></i> ${listing.campus}</div>
                    </div>
                    <div>
                        <label class="muted small">Monthly Rent</label>
                        <div style="font-weight: 500; color: #28a745;"><i class="fa-solid fa-coins"></i> R${new Intl.NumberFormat().format(listing.price_monthly)}</div>
                    </div>
                </div>
                <div style="margin-top: 15px;">
                    <label class="muted small">Address</label>
                    <div style="font-weight: 500;"><i class="fa-solid fa-map-location-dot"></i> ${listing.address}</div>
                </div>
            </div>

            <div style="border-bottom: 1px solid #eee; padding-bottom: 15px;">
                <div class="muted small" style="text-transform: uppercase; font-weight: bold; margin-bottom: 10px;">Status & Amenities</div>
                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                    ${getBadge(listing.verified, 'Verified Property', 'Pending Verification')}
                    <span class="badge" style="background: #f0f0f0; color: #333;">${listing.status.toUpperCase()}</span>
                    ${listing.nsfas_accredited ? '<span class="badge good">NSFAS Accredited</span>' : ''}
                    ${listing.backup_power ? '<span class="badge good">Solar/Backup Power</span>' : ''}
                </div>
            </div>

            <div>
                <div class="muted small" style="text-transform: uppercase; font-weight: bold; margin-bottom: 5px;">Availability</div>
                <div style="font-size: 1.1rem; font-weight: 600;">
                    <i class="fa-solid fa-bed"></i> ${listing.available_rooms} Rooms Currently Available
                </div>
            </div>
        </div>
    `;

    backdrop.style.display = 'flex';
}

// Close logic
document.getElementById('admCloseDetails').onclick = () => {
    document.getElementById('admDetailsBackdrop').style.display = 'none';
}
</script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a)): ?>
<?php $attributes = $__attributesOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a; ?>
<?php unset($__attributesOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a)): ?>
<?php $component = $__componentOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a; ?>
<?php unset($__componentOriginala2178c8de0f3a2f2c711e4d7fb5a5d8a); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Pozi-Fyndar\resources\views/pozifynda/admin.blade.php ENDPATH**/ ?>