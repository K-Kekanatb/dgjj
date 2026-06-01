<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo e($title ?? 'PoziFynda'); ?></title>
  <link rel="stylesheet" href="<?php echo e(asset('assets/styles.css')); ?>" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    .sidebar-nav-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 20px;
      color: #d1d5db;
      text-decoration: none;
      transition: all 0.2s;
      border-left: 4px solid transparent;
    }

    .sidebar-nav-item:hover {
      background: #2d3748;
      color: white;
    }

    .sidebar-nav-item.active {
      background: #c25e1a;
      color: white;
      border-left-color: #f59e0b;
    }

    .sidebar-nav-item-content {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .sidebar-nav-item i {
      width: 20px;
      text-align: center;
      flex-shrink: 0;
    }

    .sidebar-nav-item span {
      white-space: nowrap;
    }

    .notification-badge {
      background: #ef4444;
      color: white;
      font-size: 11px;
      padding: 2px 8px;
      border-radius: 9999px;
      font-weight: 600;
      flex-shrink: 0;
    }

    .notification-badge.blue {
      background: #3b82f6;
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      background: #c25e1a;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      flex-shrink: 0;
    }

    .logout-btn {
      background: none;
      border: none;
      color: #d1d5db;
      cursor: pointer;
      padding: 8px;
      transition: color 0.2s;
    }

    .logout-btn:hover {
      color: white;
    }

    /* Invisible scrollbar */
    .invisible-scrollbar::-webkit-scrollbar {
      width: 8px;
    }

    .invisible-scrollbar::-webkit-scrollbar-track {
      background: transparent;
    }

    .invisible-scrollbar::-webkit-scrollbar-thumb {
      background: rgba(0, 0, 0, 0.1);
      border-radius: 4px;
    }

    .invisible-scrollbar::-webkit-scrollbar-thumb:hover {
      background: rgba(0, 0, 0, 0.2);
    }

    .invisible-scrollbar {
      scrollbar-width: thin;
      scrollbar-color: rgba(0, 0, 0, 0.1) transparent;
    }
  </style>
</head>

<body data-page="<?php echo e($page ?? ''); ?>">
  <div class="flex h-screen w-screen overflow-hidden bg-[#fbf9f4]">
    <!-- Side Navigation -->
    <aside class="w-64 h-full bg-[#1c2434] text-white flex flex-col justify-between flex-shrink-0 z-50">
      <div>
        <!-- Brand Header -->
        <div class="p-6 border-b border-gray-700">
          <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3 text-white text-decoration-none">
            <div class="text-2xl text-amber-500 flex-shrink-0"><i class="fa-solid fa-location-dot"></i></div>
            <span class="text-lg font-semibold whitespace-nowrap">PoziFynda</span>
          </a>
        </div>

        <!-- Navigation Links -->
        <nav class="py-4">
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
          <?php
          $user = auth()->user();
          $role = strtoupper($user->role);
          $pendingFaults = \App\Models\MaintenanceFault::where('status', 'pending')->count();
          $ownerPendingFaults = $role === 'OWNER' ? \App\Models\MaintenanceFault::where('owner_id', $user->id)->where('status', 'pending')->count() : 0;
          $heldPayments = $role === 'ADMIN' ? \App\Models\Payment::where('status', 'held_by_admin')->count() : 0;
          ?>

          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($role === 'STUDENT'): ?>
          <a href="<?php echo e(route('home')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-house"></i>
              <span>Dashboard</span>
            </div>
          </a>
          <a href="<?php echo e(route('find')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('find') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-compass"></i>
              <span>Explore Accommodation</span>
            </div>
          </a>
          <a href="<?php echo e(route('payments.student')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('payments.student') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-credit-card"></i>
              <span>My Bookings</span>
            </div>
          </a>
          <a href="<?php echo e(route('maintenance.create')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('maintenance.create') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-wrench"></i>
              <span>Report Maintenance</span>
            </div>
          </a>
          <a href="<?php echo e(route('settings')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('settings') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-gear"></i>
              <span>Account Settings</span>
            </div>
          </a>

          <?php elseif($role === 'OWNER'): ?>
          <a href="<?php echo e(route('owner')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('owner') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-chart-line"></i>
              <span>Manager Dashboard</span>
            </div>
          </a>
          <a href="<?php echo e(route('owner')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('owner') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-plus-circle"></i>
              <span>List a Property</span>
            </div>
          </a>
          <a href="<?php echo e(route('maintenance.owner')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('maintenance.owner') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-wrench"></i>
              <span>Maintenance Jobs</span>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ownerPendingFaults > 0): ?>
            <span class="notification-badge"><?php echo e($ownerPendingFaults); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
          </a>
          <a href="<?php echo e(route('payments.owner')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('payments.owner') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-money-bill-wave"></i>
              <span>Earnings & Payouts</span>
            </div>
          </a>
          <a href="<?php echo e(route('settings')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('settings') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-gear"></i>
              <span>Account Settings</span>
            </div>
          </a>

          <?php elseif($role === 'ADMIN'): ?>
          <a href="<?php echo e(route('admin')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('admin') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-gauge-high"></i>
              <span>System Control Panel</span>
            </div>
          </a>
          <a href="<?php echo e(route('maintenance.admin')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('maintenance.admin') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-triangle-exclamation"></i>
              <span>Platform Faults Queue</span>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingFaults > 0): ?>
            <span class="notification-badge"><?php echo e($pendingFaults); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
          </a>
          <a href="<?php echo e(route('payments.admin')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('payments.admin') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-vault"></i>
              <span>Escrow Financial Releases</span>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($heldPayments > 0): ?>
            <span class="notification-badge blue"><?php echo e($heldPayments); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
          </a>
          <a href="<?php echo e(route('settings')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('settings') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-gear"></i>
              <span>Account Settings</span>
            </div>
          </a>
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
          <?php else: ?>
          <a href="<?php echo e(route('login.page')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('login.page') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-right-to-bracket"></i>
              <span>Login</span>
            </div>
          </a>
          <a href="<?php echo e(route('signup.page')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('signup.page') ? 'active' : ''); ?>">
            <div class="sidebar-nav-item-content">
              <i class="fa-solid fa-user-plus"></i>
              <span>Sign Up</span>
            </div>
          </a>
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </nav>
      </div>

      <!-- User Profile Section (Anchored at Bottom) -->
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
      <div class="p-4 border-t border-gray-700">
        <div class="flex items-center gap-3">
          <div class="user-avatar">
            <?php echo e(strtoupper(substr($user->full_name, 0, 1))); ?>

          </div>
          <div class="flex-1 min-w-0">
            <div class="text-sm font-medium text-white truncate"><?php echo e($user->full_name); ?></div>
            <div class="text-xs text-gray-400 uppercase"><?php echo e($role); ?></div>
          </div>
          <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline;">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn">
              <i class="fa-solid fa-right-from-bracket"></i>
            </button>
          </form>
        </div>
      </div>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 h-full flex flex-col overflow-hidden">
      <div class="flex-1 p-8 overflow-y-auto invisible-scrollbar">
        <div class="max-w-6xl mx-auto">
          <?php echo e($slot); ?>

        </div>
      </div>
    </main>
  </div>

  <script src="<?php echo e(asset('js/app.js')); ?>"></script>
</body>

</html><?php /**PATH C:\dev\Pozi-Fyndar\resources\views/components/layouts/app-sidebar.blade.php ENDPATH**/ ?>