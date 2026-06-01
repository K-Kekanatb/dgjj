
<?php if (isset($component)) { $__componentOriginald68f29c80025f50b5cf5860d232d53d1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald68f29c80025f50b5cf5860d232d53d1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app-sidebar','data' => ['title' => 'PoziFynda — Settings','page' => 'settings']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app-sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'PoziFynda — Settings','page' => 'settings']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>


  <style>
    /* =========================
   BASE
========================= */

    * {
      box-sizing: border-box;
    }

    /* Dark Mode Styles */
    body.dark {
      background: #1a1c23;
      color: #e5e7eb;
    }

    body.dark .sidebar,
    body.dark .top-header,
    body.dark .settings-form-card,
    body.dark .card {
      background: #252830;
      border-color: #3f424e;
    }

    body.dark .nav-item:hover {
      background: #2d3038;
      color: #e5e7eb;
    }

    body.dark .nav-item.active {
      background: #fff2e8;
      color: #ff7a00;
    }

    body.dark .settings-tab-btn:hover {
      background: #2d3038;
      color: #e5e7eb;
    }

    body.dark input,
    body.dark select,
    body.dark textarea {
      background: #1a1c23;
      border-color: #3f424e;
      color: #e5e7eb;
    }

    body.dark .form-group label {
      color: #9ca3af;
    }

    /* Dark Mode Toggle Switch */
    .dark-mode-toggle {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      margin: 6px 10px;
      border-radius: 12px;
      background: #f7f7fb;
      cursor: pointer;
    }

    body.dark .dark-mode-toggle {
      background: #2d3038;
    }

    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 24px;
    }

    .switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      transition: .3s;
      border-radius: 24px;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 18px;
      width: 18px;
      left: 3px;
      bottom: 3px;
      background-color: white;
      transition: .3s;
      border-radius: 50%;
    }

    input:checked+.slider {
      background-color: #ff7a00;
    }

    input:checked+.slider:before {
      transform: translateX(26px);
    }

    /* =========================
   SETTINGS CONTAINER
========================= */

    .settings-container {
      max-width: 900px;
      margin: 0 auto;
    }

    /* =========================
   TABS (IMPORTANT FOR JS)
========================= */

    .settings-tabs {
      display: flex;
      gap: 8px;
      border-bottom: 1px solid #e7e9f0;
      margin-bottom: 16px;
      flex-wrap: wrap;
    }

    .settings-tab-btn {
      padding: 10px 14px;
      border: none;
      background: transparent;
      cursor: pointer;
      color: #5d667a;
      border-radius: 10px 10px 0 0;
      font-weight: 600;
      transition: .15s ease;
    }

    .settings-tab-btn:hover {
      background: #f7f7fb;
      color: #101321;
    }

    /* ACTIVE TAB (JS uses this) */
    .settings-tab-btn.active-tab {
      color: #ff7a00;
      border-bottom: 2px solid #ff7a00;
      background: rgba(255, 122, 0, .06);
    }

    /* =========================
   TAB PANES (CRITICAL FIX)
========================= */

    .tab-pane {
      display: none;
    }

    .tab-pane.active-pane {
      display: block;
      animation: fade .2s ease;
    }

    @keyframes fade {
      from {
        opacity: 0;
        transform: translateY(6px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* =========================
   CARDS
========================= */

    .settings-form-card {
      background: #fff;
      border: 1px solid #e7e9f0;
      border-radius: 18px;
      padding: 18px;
      box-shadow: 0 10px 30px rgba(16, 19, 33, .06);
    }

    /* =========================
   FORMS
========================= */

    .form-group {
      display: grid;
      gap: 6px;
      margin-bottom: 14px;
    }

    .form-group label {
      font-size: 12px;
      color: #5d667a;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 10px 12px;
      border-radius: 12px;
      border: 1px solid #e7e9f0;
      outline: none;
      transition: .15s ease;
      background: #fff;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      border-color: #ff7a00;
      box-shadow: 0 0 0 4px rgba(255, 122, 0, .12);
    }

    /* =========================
   SAVE BUTTON
========================= */

    .save-btn {
      width: 100%;
      padding: 12px;
      border-radius: 999px;
      border: 1px solid rgba(255, 122, 0, .4);
      background: linear-gradient(135deg, rgba(255, 122, 0, .15), rgba(255, 154, 61, .08));
      cursor: pointer;
      font-weight: 700;
      transition: .15s ease;
      color: #ff7a00;
    }

    .save-btn:hover {
      transform: translateY(-1px);
      background: linear-gradient(135deg, rgba(255, 122, 0, .25), rgba(255, 154, 61, .15));
    }

    /* Profile Picture Styles */
    .profile-picture-section {
      text-align: center;
      margin-bottom: 24px;
      padding-bottom: 24px;
      border-bottom: 1px solid #e7e9f0;
    }

    body.dark .profile-picture-section {
      border-bottom-color: #3f424e;
    }

    .profile-avatar {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: linear-gradient(135deg, #ff7a00, #ff9a3d);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 36px;
      font-weight: bold;
      color: white;
      margin: 0 auto 16px;
      overflow: hidden;
    }

    .profile-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .profile-picture-buttons {
      display: flex;
      gap: 12px;
      justify-content: center;
    }

    .profile-picture-btn {
      padding: 6px 16px;
      border-radius: 20px;
      border: 1px solid #e7e9f0;
      background: white;
      cursor: pointer;
      font-size: 13px;
      transition: .15s ease;
    }

    body.dark .profile-picture-btn {
      background: #2d3038;
      border-color: #3f424e;
      color: #e5e7eb;
    }

    .profile-picture-btn:hover {
      border-color: #ff7a00;
      color: #ff7a00;
    }

    #removePictureBtn {
      display: none;
    }

    /* Alert messages */
    .alert {
      padding: 12px 16px;
      border-radius: 12px;
      margin-bottom: 16px;
      font-size: 14px;
    }

    .alert-success {
      background: rgba(34, 197, 94, 0.1);
      border: 1px solid rgba(34, 197, 94, 0.3);
      color: #22c55e;
    }

    body.dark .alert-success {
      background: rgba(34, 197, 94, 0.15);
      border-color: rgba(34, 197, 94, 0.4);
      color: #86efac;
    }
  </style>

  <header class="topbar">
    <div class="brand">
      <div class="logo"><i class="fa-solid fa-location-dot"></i></div>
      <div>
        <div class="name">PoziFynda</div>
        <div class="tagline">Manage your application settings.</div>
      </div>
    </div>

    <div class="top-actions">
      <button class="icon-btn" id="openNotifications" aria-label="Notifications" type="button">
        <i class="fa-solid fa-bell"></i>
        <span class="dot" id="notifDot" aria-hidden="true" style="display:none;"></span>
      </button>

      <div class="profile-chip" id="profileChip" role="button" tabindex="0" aria-label="Profile menu" aria-expanded="false">
        <div class="avatar" id="headerAvatar"><i class="fa-solid fa-user"></i></div>
        <div class="profile-text">
          <div class="who" id="whoName"><?php echo e(auth()->user()->full_name ?? 'User'); ?></div>
          <div class="muted small"><?php echo e(strtoupper(auth()->user()->role ?? 'Student')); ?></div>
        </div>
        <i class="fa-solid fa-chevron-down"></i>

        <div class="menu" id="profileMenu" style="display:none;">
          <a class="menu-item" href="<?php echo e(route('home')); ?>"><i class="fa-solid fa-house"></i> Home</a>
          <a class="menu-item" href="<?php echo e(route('find')); ?>"><i class="fa-solid fa-compass"></i> Find Residence</a>
          <a class="menu-item" href="<?php echo e(route('owner')); ?>"><i class="fa-solid fa-house-circle-check"></i> Owner Portal</a>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?>
          <a class="menu-item" href="<?php echo e(route('admin')); ?>"><i class="fa-solid fa-shield-halved"></i> Admin</a>
          <?php endif; ?>
          <div class="menu-sep"></div>
          <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline;">
            <?php echo csrf_field(); ?>
            <button type="submit" class="menu-item danger" style="width:100%;text-align:left;"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
          </form>
        </div>
      </div>
    </div>

    <nav class="tabs" aria-label="PoziFynda main tabs">
      <a class="tab" href="<?php echo e(route('home')); ?>"><i class="fa-solid fa-house"></i> Home</a>
      <a class="tab" href="<?php echo e(route('find')); ?>"><i class="fa-solid fa-compass"></i> Find</a>
      <a class="tab" href="<?php echo e(route('owner')); ?>"><i class="fa-solid fa-house-circle-check"></i> Owner</a>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?>
      <a class="tab" href="<?php echo e(route('admin')); ?>"><i class="fa-solid fa-shield-halved"></i> Admin</a>
      <?php endif; ?>
      <a class="tab active" href="<?php echo e(route('settings')); ?>"><i class="fa-solid fa-gear"></i> Settings</a>
    </nav>
  </header>

  <main class="shell">
    <div class="panel-head">
      <div>
        <h1>Settings</h1>
        <p class="muted">Customize your PoziFynda experience.</p>
      </div>
    </div>

    <div class="card overflow-y-auto invisible-scrollbar">
      <!-- Settings Content with TABS -->
      <main style="padding: 1rem;">
        <div class="settings-container">

          <!-- TABS -->
          <div class="settings-tabs">
            <button class="settings-tab-btn active-tab" data-tab="profile-tab">Profile</button>
            <button class="settings-tab-btn" data-tab="security-tab">Security</button>
            <button class="settings-tab-btn" data-tab="preferences-tab">Preferences</button>
          </div>

          <!-- PROFILE TAB -->
          <div id="profile-tab" class="tab-pane active-pane">
            <div class="settings-form-card">
              <h2>Profile Settings</h2>

              <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
              <div class="alert alert-success"><?php echo e(session('success')); ?></div>
              <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

              <!-- Profile Picture Section -->
              <div class="profile-picture-section">
                <div class="profile-avatar" id="profileAvatarPreview">
                  <?php echo e(strtoupper(substr(auth()->user()->full_name ?? 'U', 0, 1))); ?>

                </div>
                <div class="profile-picture-buttons">
                  <input type="file" id="profilePictureInput" accept="image/*" style="display: none;">
                  <button type="button" class="profile-picture-btn" id="uploadPictureBtn">
                    <i class="fa-solid fa-upload"></i> Upload Photo
                  </button>
                  <button type="button" class="profile-picture-btn" id="removePictureBtn">
                    <i class="fa-solid fa-trash"></i> Remove
                  </button>
                </div>
              </div>

              <form method="POST" action="<?php echo e(route('settings.update.profile')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="active_tab" value="profile-tab">

                <div class="form-group">
                  <label>Full Name</label>
                  <input type="text" name="full_name" id="fullNameInput"
                    value="<?php echo e(old('full_name', auth()->user()->full_name ?? '')); ?>">
                  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['full_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #ef4444; font-size: 12px;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="form-group">
                  <label>Email</label>
                  <input type="email" name="email"
                    value="<?php echo e(old('email', auth()->user()->email ?? '')); ?>">
                  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #ef4444; font-size: 12px;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="form-group">
                  <label>Phone (Optional)</label>
                  <input type="tel" name="phone"
                    value="<?php echo e(old('phone', auth()->user()->phone ?? '')); ?>">
                </div>

                <button type="submit" class="save-btn">Update Profile</button>
              </form>
            </div>
          </div>

          <!-- SECURITY TAB -->
          <div id="security-tab" class="tab-pane">
            <div class="settings-form-card">
              <h2>Security Settings</h2>

              <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('password_success')): ?>
              <div class="alert alert-success"><?php echo e(session('password_success')); ?></div>
              <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

              <form method="POST" action="<?php echo e(route('settings.update.password')); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="active_tab" value="security-tab">

                <div class="form-group">
                  <label>Current Password</label>
                  <input type="password" name="current_password">
                  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #ef4444; font-size: 12px;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="form-group">
                  <label>New Password</label>
                  <input type="password" name="password">
                  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #ef4444; font-size: 12px;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="form-group">
                  <label>Confirm Password</label>
                  <input type="password" name="password_confirmation">
                </div>

                <button type="submit" class="save-btn">Change Password</button>
              </form>
            </div>
          </div>

          <!-- PREFERENCES TAB -->
          <div id="preferences-tab" class="tab-pane">
            <div class="settings-form-card">
              <h2>Preferences</h2>

              <form method="POST" action="<?php echo e(route('settings.update.preferences')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="active_tab" value="preferences-tab">

                <div class="form-group">
                  <label>Language</label>
                  <select name="language">
                    <option value="en">English</option>
                    <option value="fr">French</option>
                  </select>
                </div>

                <!-- Dark Mode Toggle -->
                <div class="form-group">
                  <label>Dark Mode</label>
                  <div class="dark-mode-toggle">
                    <i class="fa-solid fa-sun"></i>
                    <label class="switch">
                      <input type="checkbox" id="dark-mode-checkbox">
                      <span class="slider"></span>
                    </label>
                    <i class="fa-solid fa-moon"></i>
                  </div>
                </div>

                <button type="submit" class="save-btn">Save Preferences</button>
              </form>
            </div>
          </div>

        </div>
      </main>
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
        <button class="btn ghost" id="closeNotif2" type="button">Close</button>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {

      // ==================== TABS ====================
      const tabBtns = document.querySelectorAll('.settings-tab-btn');
      const tabPanes = document.querySelectorAll('.tab-pane');

      function switchTab(tabId) {
        tabPanes.forEach(p => p.classList.remove('active-pane'));
        tabBtns.forEach(b => b.classList.remove('active-tab'));

        const activePane = document.getElementById(tabId);
        if (activePane) activePane.classList.add('active-pane');

        const activeBtn = [...tabBtns].find(b => b.dataset.tab === tabId);
        if (activeBtn) activeBtn.classList.add('active-tab');

        localStorage.setItem('activeSettingsTab', tabId);
      }

      tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
          const tabId = btn.dataset.tab;
          if (tabId) switchTab(tabId);
        });
      });

      const savedTab = localStorage.getItem('activeSettingsTab');
      if (savedTab && document.getElementById(savedTab)) {
        switchTab(savedTab);
      }


      // ==================== DARK MODE ====================
      const darkModeCheckbox = document.getElementById('dark-mode-checkbox');

      function setDarkMode(enabled) {
        document.body.classList.toggle('dark', enabled);
        if (darkModeCheckbox) darkModeCheckbox.checked = enabled;
        localStorage.setItem('theme', enabled ? 'dark' : 'light');
      }

      const savedTheme = localStorage.getItem('theme');
      if (savedTheme) {
        setDarkMode(savedTheme === 'dark');
      } else {
        setDarkMode(window.matchMedia('(prefers-color-scheme: dark)').matches);
      }

      if (darkModeCheckbox) {
        darkModeCheckbox.addEventListener('change', e => setDarkMode(e.target.checked));
      }


      // ==================== PROFILE PICTURE ====================
      const profilePictureInput = document.getElementById('profilePictureInput');
      const uploadPictureBtn = document.getElementById('uploadPictureBtn');
      const removePictureBtn = document.getElementById('removePictureBtn');
      const profileAvatarPreview = document.getElementById('profileAvatarPreview');
      const headerAvatar = document.getElementById('headerAvatar');
      const whoName = document.getElementById('whoName');
      const fullNameInput = document.getElementById('fullNameInput');

      function getInitials(name) {
        if (!name || name === 'User') return 'U';
        const parts = name.trim().split(' ');
        if (parts.length === 1) {
          return parts[0][0].toUpperCase();
        }
        return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
      }

      function updateAvatar(imageUrl, name) {
        const displayName = name || 'User';

        // Update header avatar (profile chip)
        if (headerAvatar) {
          if (imageUrl) {
            headerAvatar.innerHTML = `<img src="${imageUrl}" alt="Profile">`;
          } else {
            const initials = getInitials(displayName);
            headerAvatar.innerHTML = initials;
            headerAvatar.style.fontSize = '16px';
            headerAvatar.style.fontWeight = 'bold';
            headerAvatar.style.display = 'flex';
            headerAvatar.style.alignItems = 'center';
            headerAvatar.style.justifyContent = 'center';
            headerAvatar.style.background = 'linear-gradient(135deg, #ff7a00, #ff9a3d)';
            headerAvatar.style.color = 'white';
          }
        }

        // Update who name
        if (whoName && displayName) {
          whoName.textContent = displayName.split(' ')[0];
        }

        // Update profile page avatar
        if (profileAvatarPreview) {
          if (imageUrl) {
            profileAvatarPreview.innerHTML = `<img src="${imageUrl}" alt="Profile Avatar">`;
            profileAvatarPreview.style.fontSize = '36px';
            profileAvatarPreview.style.fontWeight = 'bold';
          } else {
            const initials = getInitials(displayName);
            profileAvatarPreview.innerHTML = initials;
            profileAvatarPreview.style.fontSize = '36px';
            profileAvatarPreview.style.fontWeight = 'bold';
            profileAvatarPreview.style.display = 'flex';
            profileAvatarPreview.style.alignItems = 'center';
            profileAvatarPreview.style.justifyContent = 'center';
          }
        }

        // Show/hide remove button
        if (removePictureBtn) {
          removePictureBtn.style.display = imageUrl ? 'inline-block' : 'none';
        }
      }

      function loadAvatar() {
        const savedImage = localStorage.getItem('user_profile_picture');
        const currentName = fullNameInput ? fullNameInput.value : (whoName ? whoName.textContent : 'User');
        updateAvatar(savedImage, currentName);

        // Also update the name in whoName if fullNameInput exists
        if (fullNameInput && fullNameInput.value && whoName) {
          whoName.textContent = fullNameInput.value.split(' ')[0];
        }
      }

      function handleFileUpload(file) {
        if (!file) return;

        if (!file.type.startsWith('image/')) {
          alert('Please upload a valid image file (JPEG, PNG, GIF, etc.)');
          return;
        }

        if (file.size > 5 * 1024 * 1024) {
          alert('Image size should be less than 5MB');
          return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
          const imageData = e.target.result;
          localStorage.setItem('user_profile_picture', imageData);
          const currentName = fullNameInput ? fullNameInput.value : (whoName ? whoName.textContent : 'User');
          updateAvatar(imageData, currentName);
        };
        reader.onerror = function() {
          alert('Error reading file. Please try again.');
        };
        reader.readAsDataURL(file);
      }

      if (uploadPictureBtn && profilePictureInput) {
        uploadPictureBtn.addEventListener('click', function() {
          profilePictureInput.click();
        });
      }

      if (profilePictureInput) {
        profilePictureInput.addEventListener('change', function(e) {
          if (e.target.files && e.target.files[0]) {
            handleFileUpload(e.target.files[0]);
          }
        });
      }

      if (removePictureBtn) {
        removePictureBtn.addEventListener('click', function() {
          localStorage.removeItem('user_profile_picture');
          const currentName = fullNameInput ? fullNameInput.value : (whoName ? whoName.textContent : 'User');
          updateAvatar(null, currentName);
        });
      }

      if (fullNameInput) {
        fullNameInput.addEventListener('input', function() {
          const savedImage = localStorage.getItem('user_profile_picture');
          updateAvatar(savedImage, this.value);
          if (whoName) {
            whoName.textContent = this.value.split(' ')[0] || 'User';
          }
        });
      }

      // Load initial avatar
      loadAvatar();

      // Fix for closeNotif2 button
      const closeNotifBtn = document.getElementById('closeNotif');
      const closeNotif2Btn = document.getElementById('closeNotif2');
      if (closeNotif2Btn && closeNotifBtn) {
        closeNotif2Btn.addEventListener('click', function() {
          closeNotifBtn.click();
        });
      }
    });
  </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald68f29c80025f50b5cf5860d232d53d1)): ?>
<?php $attributes = $__attributesOriginald68f29c80025f50b5cf5860d232d53d1; ?>
<?php unset($__attributesOriginald68f29c80025f50b5cf5860d232d53d1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald68f29c80025f50b5cf5860d232d53d1)): ?>
<?php $component = $__componentOriginald68f29c80025f50b5cf5860d232d53d1; ?>
<?php unset($__componentOriginald68f29c80025f50b5cf5860d232d53d1); ?>
<?php endif; ?><?php /**PATH C:\dev\Pozi-Fyndar\resources\views/pozifynda/settings.blade.php ENDPATH**/ ?>