<section class="card">
  <h2>New Listing</h2>

  <form action="<?php echo e(route('listings.store')); ?>" method="POST" class="form">
    <?php echo csrf_field(); ?>

    
    <div class="row">
      <label>Campus</label>
      <select id="own_campus" name="campus" required>
        <option value="">Select campus...</option>
        <option value="Soshanguve">Soshanguve</option>
        <option value="Pretoria">Pretoria</option>
        <option value="Emalahleni">Emalahleni</option>
        <option value="Ga-Rankuwa">Ga-Rankuwa</option>
      </select>
    </div>

    <div class="row">
      <label>Property name</label>
      <input id="own_name" name="name" placeholder="e.g. Hatfield Student Rooms" maxlength="80" required />
    </div>

    <div class="row">
      <label>Address</label>
      <input id="own_address" name="address" placeholder="e.g. 12 Main Street, Hatfield, Pretoria" maxlength="100" required />
    </div>

    <div class="row">
      <label>Monthly rent (ZAR)</label>
      <input id="own_price" name="price_monthly" type="number" inputmode="numeric" min="0" step="50" placeholder="e.g. 4500" required />
    </div>

    <div class="row">
      <label>Available rooms</label>
      <input id="own_available" name="available_rooms" type="number" inputmode="numeric" min="0" step="1" placeholder="e.g. 4" required />
    </div>

    <div class="row">
      <label>Amenities &amp; options</label>
      <div class="grid" style="gap:8px">
        <label class="muted small"><input type="checkbox" name="nsfas_accredited" value="1" id="own_nsfas" /> NSFAS accredited</label>
        <label class="muted small"><input type="checkbox" name="backup_power" value="1" id="own_backup" /> Backup power</label>
        <label class="muted small"><input type="checkbox" name="verified" value="1" id="own_verified" /> Verified</label>
      </div>
    </div>

    <div class="inline">
      <button class="btn" id="ownerSave" type="submit">
        <i class="fa-solid fa-floppy-disk"></i> Save listing
      </button>
      <button class="btn ghost" id="ownerReset" type="reset">
        <i class="fa-solid fa-rotate-left"></i> Reset
      </button>
      <a class="btn ghost" href="<?php echo e(route('find')); ?>"><i class="fa-solid fa-compass"></i> View listings</a>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="alert success" style="margin-top: 15px; color: #28a745; font-weight: bold;">
            <i class="fa-solid fa-check-circle"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </form>
</section><?php /**PATH C:\xampp\htdocs\Pozi-Fyndar\resources\views/pozifynda/owner.blade.php ENDPATH**/ ?>