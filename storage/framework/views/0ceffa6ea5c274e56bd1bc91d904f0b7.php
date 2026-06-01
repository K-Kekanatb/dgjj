
<?php if (isset($component)) { $__componentOriginald68f29c80025f50b5cf5860d232d53d1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald68f29c80025f50b5cf5860d232d53d1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app-sidebar','data' => ['title' => 'PoziFynda — Find','page' => 'find']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app-sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'PoziFynda — Find','page' => 'find']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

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

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <section class="card overflow-y-auto invisible-scrollbar">
      <h2>Search Filters</h2>
      <div class="form">
        <div class="row">
          <label>Select a Campus</label>
          <select id="campus">
            <option value="">Any campus</option>
          </select>
        </div>

        <div class="row">
          <label>Sort By</label>
          <select id="sortBy">
            <option value="">Recommended</option>
            <option value="price_asc">Price: Low → High</option>
            <option value="price_desc">Price: High → Low</option>
            <option value="distance">Distance from campus</option>
            <option value="rating">Rating</option>
            <option value="popular">Most popular</option>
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
            <label class="muted small"><input type="checkbox" id="onlyVerified" checked /> <i class="fa-solid fa-shield-halved" style="color:var(--good); margin-right:4px;"></i> Verified listings only</label>
            <label class="muted small"><input type="checkbox" id="onlyAvailable" /> <i class="fa-solid fa-bed" style="color:var(--accent); margin-right:4px;"></i> Available rooms only</label>
            <label class="muted small"><input type="checkbox" id="onlyNSFAS" /> <i class="fa-solid fa-graduation-cap" style="color:var(--accent); margin-right:4px;"></i> NSFAS accredited</label>
            <label class="muted small"><input type="checkbox" id="onlyBackup" /> <i class="fa-solid fa-bolt" style="color:var(--warn); margin-right:4px;"></i> Backup power</label>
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

    <section class="card overflow-y-auto invisible-scrollbar">
      <div class="card-head">
        <h2>Listings</h2>
        <div class="muted small" id="resultsCount">0 results</div>
      </div>

      <div class="row" style="padding:0 0 8px;">
        <label>Search residence by name or location</label>
        <input type="text" id="searchText" placeholder="e.g. Soshanguve" />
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
<?php if (isset($__attributesOriginald68f29c80025f50b5cf5860d232d53d1)): ?>
<?php $attributes = $__attributesOriginald68f29c80025f50b5cf5860d232d53d1; ?>
<?php unset($__attributesOriginald68f29c80025f50b5cf5860d232d53d1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald68f29c80025f50b5cf5860d232d53d1)): ?>
<?php $component = $__componentOriginald68f29c80025f50b5cf5860d232d53d1; ?>
<?php unset($__componentOriginald68f29c80025f50b5cf5860d232d53d1); ?>
<?php endif; ?>

<?php /**PATH C:\dev\Pozi-Fyndar\resources\views/pozifynda/find.blade.php ENDPATH**/ ?>