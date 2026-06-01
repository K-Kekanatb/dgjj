
<?php if (isset($component)) { $__componentOriginald68f29c80025f50b5cf5860d232d53d1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald68f29c80025f50b5cf5860d232d53d1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app-sidebar','data' => ['title' => 'PoziFynda','page' => 'home']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app-sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'PoziFynda','page' => 'home']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($role === 'student'): ?>
    
    <div class="panel-head">
      <div>
        <h1>Find Accommodation Near You</h1>
        <p class="muted">Browse verified student accommodation sorted by proximity to your location.</p>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      
      <div class="overflow-y-auto invisible-scrollbar pr-2">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
          <div class="res-card">
            <div class="left">
              <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->image_url): ?>
                <img src="<?php echo e(asset($listing->image_url)); ?>" alt="<?php echo e($listing->name); ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 12px;">
              <?php else: ?>
                <div class="img-placeholder" style="width: 100%; height: 200px;">No Image</div>
              <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
              <div class="res-title"><?php echo e($listing->name); ?></div>
              <div class="res-meta">
                <span><i class="fa-solid fa-location-dot"></i> <?php echo e($listing->address); ?></span>
                <span><i class="fa-solid fa-coins"></i> R<?php echo e(number_format($listing->price_monthly)); ?>/mo</span>
                <span><i class="fa-solid fa-bed"></i> <?php echo e($listing->available_rooms); ?> rooms</span>
                <span class="badge <?php echo e($listing->verified ? 'good' : 'warn'); ?>"><?php echo e($listing->verified ? 'Verified' : 'Pending'); ?></span>
              </div>
              <div style="margin-top:8px; display:flex; flex-wrap:wrap; gap:8px;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->nsfas_accredited): ?>
                  <span class="badge">NSFAS</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->backup_power): ?>
                  <span class="badge">Backup power</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
              </div>
            </div>
            <div class="res-actions">
              <a href="<?php echo e(route('payment.checkout', $listing->id)); ?>" class="btn small" type="button">
                <i class="fa-solid fa-key"></i> Rent Room
              </a>
            </div>
          </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
          <div class="card">
            <b>No listings found</b>
            <div class="muted small">Try adjusting your search or enable location services.</div>
          </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      </div>

      
      <div class="map-column" style="position: sticky; top: 0;">
        <div id="studentMap" style="width: 100%; height: 100%; min-height: 500px; border-radius: 8px;"></div>
      </div>
    </div>

    
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const map = L.map('studentMap').setView([-25.7479, 28.2293], 13);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '� OpenStreetMap contributors'
        }).addTo(map);

        const listings = <?php echo e(json_encode($listings)); ?>;
        const userLat = <?php echo e($userLat ?? 'null'); ?>;
        const userLng = <?php echo e($userLng ?? 'null'); ?>;

        if (userLat && userLng) {
          L.marker([userLat, userLng], {
            icon: L.divIcon({
              className: 'user-marker',
              html: '<div style="background: #3b82f6; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);"></div>',
              iconSize: [20, 20],
              iconAnchor: [10, 10]
            })
          }).addTo(map).bindPopup('You are here');
          map.setView([userLat, userLng], 14);
        }

        listings.forEach(function(listing) {
          if (listing.latitude && listing.longitude) {
            const priceMarker = L.divIcon({
              className: 'price-marker',
              html: '<div style="background: #f97316; color: white; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 12px; white-space: nowrap; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">R' + listing.price_monthly + '</div>',
              iconSize: [60, 24],
              iconAnchor: [30, 12]
            });

            L.marker([listing.latitude, listing.longitude], { icon: priceMarker })
              .addTo(map)
              .bindPopup('<b>' + listing.name + '</b><br>' + listing.address + '<br>R' + listing.price_monthly + '/mo');
          }
        });

        if (!userLat || !userLng) {
          if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
              const lat = position.coords.latitude;
              const lng = position.coords.longitude;
              window.location.href = '/home?lat=' + lat + '&lng=' + lng;
            }, function(error) {
              console.log('Geolocation error:', error);
            });
          }
        }
      });
    </script>

  <?php elseif($role === 'owner'): ?>
    
    <div class="panel-head">
      <div>
        <h1>Property Management Console</h1>
        <p class="muted">Manage your listings and track performance.</p>
      </div>
    </div>

    
    <div class="grid-3" style="margin-bottom: 24px;">
      <div class="card">
        <div class="muted small">Total Revenue</div>
        <div style="font-size: 32px; font-weight: bold; color: #10b981;">R<?php echo e(number_format($totalRevenue * 5000)); ?></div>
        <div class="muted small">Estimated monthly</div>
      </div>
      <div class="card">
        <div class="muted small">Active Listings</div>
        <div style="font-size: 32px; font-weight: bold; color: #3b82f6;"><?php echo e($activeListings); ?></div>
        <div class="muted small">Properties live</div>
      </div>
      <div class="card">
        <div class="muted small">Pending Inquiries</div>
        <div style="font-size: 32px; font-weight: bold; color: #f59e0b;"><?php echo e($pendingInquiries); ?></div>
        <div class="muted small">Awaiting response</div>
      </div>
    </div>

    
    <div class="card">
      <div class="card-head">
        <h2>Your Properties</h2>
        <button class="btn" type="button">Add Property</button>
      </div>
      
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid #e5e7eb;">
            <th style="text-align: left; padding: 12px;">Property</th>
            <th style="text-align: left; padding: 12px;">Address</th>
            <th style="text-align: left; padding: 12px;">Price</th>
            <th style="text-align: left; padding: 12px;">Status</th>
            <th style="text-align: left; padding: 12px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <tr style="border-bottom: 1px solid #f3f4f6;">
              <td style="padding: 12px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property->image_url): ?>
                    <img src="<?php echo e(asset($property->image_url)); ?>" alt="<?php echo e($property->name); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                  <?php else: ?>
                    <div class="img-placeholder" style="width: 60px; height: 60px;">No Image</div>
                  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                  <div>
                    <div style="font-weight: 500;"><?php echo e($property->name); ?></div>
                    <div class="muted small"><?php echo e($property->campus_name); ?></div>
                  </div>
                </div>
              </td>
              <td style="padding: 12px;"><?php echo e($property->address); ?></td>
              <td style="padding: 12px;">R<?php echo e(number_format($property->price_monthly)); ?>/mo</td>
              <td style="padding: 12px;">
                <span class="badge <?php echo e($property->verified ? 'good' : 'warn'); ?>">
                  <?php echo e($property->verified ? 'Active' : 'Pending'); ?>

                </span>
              </td>
              <td style="padding: 12px;">
                <button class="btn small ghost" type="button">Edit</button>
              </td>
            </tr>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <tr>
              <td colspan="5" style="padding: 24px; text-align: center;">
                <div class="muted">No properties listed yet.</div>
                <button class="btn" type="button" style="margin-top: 12px;">Add Your First Property</button>
              </td>
            </tr>
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
      </table>

      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($properties->hasPages()): ?>
        <div style="margin-top: 16px; display: flex; justify-content: center; gap: 8px;">
          <?php echo e($properties->links()); ?>

        </div>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

  <?php elseif($role === 'admin'): ?>
    
    <div class="panel-head">
      <div>
        <h1>Platform Analytics & Queue</h1>
        <p class="muted">Monitor platform metrics and manage verification requests.</p>
      </div>
    </div>

    
    <div class="grid-3" style="margin-bottom: 24px;">
      <div class="card">
        <div class="muted small">Total Users</div>
        <div style="font-size: 32px; font-weight: bold; color: #3b82f6;"><?php echo e($totalUsers); ?></div>
        <div class="muted small">Registered accounts</div>
      </div>
      <div class="card">
        <div class="muted small">Pending Verifications</div>
        <div style="font-size: 32px; font-weight: bold; color: #f59e0b;"><?php echo e($pendingVerifications); ?></div>
        <div class="muted small">Awaiting review</div>
      </div>
      <div class="card">
        <div class="muted small">Flagged Reports</div>
        <div style="font-size: 32px; font-weight: bold; color: #ef4444;"><?php echo e($flaggedReports); ?></div>
        <div class="muted small">Requires attention</div>
      </div>
    </div>

    
    <div class="card">
      <div class="card-head">
        <h2>Pending Property Approvals</h2>
        <div class="muted small"><?php echo e($pendingApprovals->count()); ?> requests</div>
      </div>
      
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid #e5e7eb;">
            <th style="text-align: left; padding: 12px;">Property</th>
            <th style="text-align: left; padding: 12px;">Owner</th>
            <th style="text-align: left; padding: 12px;">Submitted</th>
            <th style="text-align: left; padding: 12px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pendingApprovals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <tr style="border-bottom: 1px solid #f3f4f6;">
              <td style="padding: 12px;">
                <div style="font-weight: 500;"><?php echo e($approval->listing_name); ?></div>
                <div class="muted small"><?php echo e($approval->address); ?></div>
              </td>
              <td style="padding: 12px;">
                <div><?php echo e($approval->owner_name); ?></div>
                <div class="muted small"><?php echo e($approval->owner_email); ?></div>
              </td>
              <td style="padding: 12px;"><?php echo e(\Carbon\Carbon::parse($approval->created_at)->format('M j, Y')); ?></td>
              <td style="padding: 12px;">
                <div style="display: flex; gap: 8px;">
                  <button class="btn small" type="button" style="background: #10b981;">Approve</button>
                  <button class="btn small danger" type="button">Reject</button>
                </div>
              </td>
            </tr>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <tr>
              <td colspan="4" style="padding: 24px; text-align: center;">
                <div class="muted">No pending verification requests.</div>
              </td>
            </tr>
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
      </table>
    </div>

  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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

<?php /**PATH C:\dev\Pozi-Fyndar\resources\views/pozifynda/home.blade.php ENDPATH**/ ?>