{{-- home --}}
<x-layouts.app-sidebar title="PoziFynda" page="home">
  @if($role === 'student')
    {{-- STUDENT DASHBOARD --}}
    <div class="panel-head">
      <div>
        <h1>Find Accommodation Near You</h1>
        <p class="muted">Browse verified student accommodation sorted by proximity to your location.</p>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      {{-- LEFT COLUMN: LISTINGS FEED --}}
      <div class="overflow-y-auto invisible-scrollbar pr-2">
        @forelse($listings as $listing)
          <div class="res-card">
            <div class="left">
              @if($listing->image_url)
                <img src="{{ asset($listing->image_url) }}" alt="{{ $listing->name }}" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 12px;">
              @else
                <div class="img-placeholder" style="width: 100%; height: 200px;">No Image</div>
              @endif
              <div class="res-title">{{ $listing->name }}</div>
              <div class="res-meta">
                <span><i class="fa-solid fa-location-dot"></i> {{ $listing->address }}</span>
                <span><i class="fa-solid fa-coins"></i> R{{ number_format($listing->price_monthly) }}/mo</span>
                <span><i class="fa-solid fa-bed"></i> {{ $listing->available_rooms }} rooms</span>
                <span class="badge {{ $listing->verified ? 'good' : 'warn' }}">{{ $listing->verified ? 'Verified' : 'Pending' }}</span>
              </div>
              <div style="margin-top:8px; display:flex; flex-wrap:wrap; gap:8px;">
                @if($listing->nsfas_accredited)
                  <span class="badge">NSFAS</span>
                @endif
                @if($listing->backup_power)
                  <span class="badge">Backup power</span>
                @endif
              </div>
            </div>
            <div class="res-actions">
              <a href="{{ route('payment.checkout', $listing->id) }}" class="btn small" type="button">
                <i class="fa-solid fa-key"></i> Rent Room
              </a>
            </div>
          </div>
        @empty
          <div class="card">
            <b>No listings found</b>
            <div class="muted small">Try adjusting your search or enable location services.</div>
          </div>
        @endforelse
      </div>

      {{-- RIGHT COLUMN: MAP --}}
      <div class="map-column" style="position: sticky; top: 0;">
        <div id="studentMap" style="width: 100%; height: 100%; min-height: 500px; border-radius: 8px;"></div>
      </div>
    </div>

    {{-- LEAFLET MAP INITIALIZATION --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const map = L.map('studentMap').setView([-25.7479, 28.2293], 13);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '� OpenStreetMap contributors'
        }).addTo(map);

        const listings = {{ json_encode($listings) }};
        const userLat = {{ $userLat ?? 'null' }};
        const userLng = {{ $userLng ?? 'null' }};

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

  @elseif($role === 'owner')
    {{-- OWNER DASHBOARD --}}
    <div class="panel-head">
      <div>
        <h1>Property Management Console</h1>
        <p class="muted">Manage your listings and track performance.</p>
      </div>
    </div>

    {{-- STATISTICS CARDS --}}
    <div class="grid-3" style="margin-bottom: 24px;">
      <div class="card">
        <div class="muted small">Total Revenue</div>
        <div style="font-size: 32px; font-weight: bold; color: #10b981;">R{{ number_format($totalRevenue * 5000) }}</div>
        <div class="muted small">Estimated monthly</div>
      </div>
      <div class="card">
        <div class="muted small">Active Listings</div>
        <div style="font-size: 32px; font-weight: bold; color: #3b82f6;">{{ $activeListings }}</div>
        <div class="muted small">Properties live</div>
      </div>
      <div class="card">
        <div class="muted small">Pending Inquiries</div>
        <div style="font-size: 32px; font-weight: bold; color: #f59e0b;">{{ $pendingInquiries }}</div>
        <div class="muted small">Awaiting response</div>
      </div>
    </div>

    {{-- PROPERTIES TABLE --}}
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
          @forelse($properties as $property)
            <tr style="border-bottom: 1px solid #f3f4f6;">
              <td style="padding: 12px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                  @if($property->image_url)
                    <img src="{{ asset($property->image_url) }}" alt="{{ $property->name }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                  @else
                    <div class="img-placeholder" style="width: 60px; height: 60px;">No Image</div>
                  @endif
                  <div>
                    <div style="font-weight: 500;">{{ $property->name }}</div>
                    <div class="muted small">{{ $property->campus_name }}</div>
                  </div>
                </div>
              </td>
              <td style="padding: 12px;">{{ $property->address }}</td>
              <td style="padding: 12px;">R{{ number_format($property->price_monthly) }}/mo</td>
              <td style="padding: 12px;">
                <span class="badge {{ $property->verified ? 'good' : 'warn' }}">
                  {{ $property->verified ? 'Active' : 'Pending' }}
                </span>
              </td>
              <td style="padding: 12px;">
                <button class="btn small ghost" type="button">Edit</button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="padding: 24px; text-align: center;">
                <div class="muted">No properties listed yet.</div>
                <button class="btn" type="button" style="margin-top: 12px;">Add Your First Property</button>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>

      @if($properties->hasPages())
        <div style="margin-top: 16px; display: flex; justify-content: center; gap: 8px;">
          {{ $properties->links() }}
        </div>
      @endif
    </div>

  @elseif($role === 'admin')
    {{-- ADMIN DASHBOARD --}}
    <div class="panel-head">
      <div>
        <h1>Platform Analytics & Queue</h1>
        <p class="muted">Monitor platform metrics and manage verification requests.</p>
      </div>
    </div>

    {{-- METRIC CARDS --}}
    <div class="grid-3" style="margin-bottom: 24px;">
      <div class="card">
        <div class="muted small">Total Users</div>
        <div style="font-size: 32px; font-weight: bold; color: #3b82f6;">{{ $totalUsers }}</div>
        <div class="muted small">Registered accounts</div>
      </div>
      <div class="card">
        <div class="muted small">Pending Verifications</div>
        <div style="font-size: 32px; font-weight: bold; color: #f59e0b;">{{ $pendingVerifications }}</div>
        <div class="muted small">Awaiting review</div>
      </div>
      <div class="card">
        <div class="muted small">Flagged Reports</div>
        <div style="font-size: 32px; font-weight: bold; color: #ef4444;">{{ $flaggedReports }}</div>
        <div class="muted small">Requires attention</div>
      </div>
    </div>

    {{-- PENDING APPROVALS TABLE --}}
    <div class="card">
      <div class="card-head">
        <h2>Pending Property Approvals</h2>
        <div class="muted small">{{ $pendingApprovals->count() }} requests</div>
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
          @forelse($pendingApprovals as $approval)
            <tr style="border-bottom: 1px solid #f3f4f6;">
              <td style="padding: 12px;">
                <div style="font-weight: 500;">{{ $approval->listing_name }}</div>
                <div class="muted small">{{ $approval->address }}</div>
              </td>
              <td style="padding: 12px;">
                <div>{{ $approval->owner_name }}</div>
                <div class="muted small">{{ $approval->owner_email }}</div>
              </td>
              <td style="padding: 12px;">{{ \Carbon\Carbon::parse($approval->created_at)->format('M j, Y') }}</td>
              <td style="padding: 12px;">
                <div style="display: flex; gap: 8px;">
                  <button class="btn small" type="button" style="background: #10b981;">Approve</button>
                  <button class="btn small danger" type="button">Reject</button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" style="padding: 24px; text-align: center;">
                <div class="muted">No pending verification requests.</div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

  @endif
</x-layouts.app-sidebar>

