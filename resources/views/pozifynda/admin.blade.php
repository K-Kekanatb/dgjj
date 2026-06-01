{{-- admin --}}
<x-layouts.app-sidebar title="PoziFynda — Admin" page="admin">
  <div class="panel-head">
    <div>
      <h1>Moderation</h1>
      <p class="muted">Review, verify, and manage all accommodation listings.</p>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <section class="card overflow-y-auto invisible-scrollbar">
      <h2>Filters</h2>

      <form action="{{ route('admin') }}" method="GET" class="form">
        <div class="row">
          <label>Search</label>
          <input name="q" value="{{ request('q') }}" placeholder="Search by name, address or campus..." />
        </div>

        <div class="row">
          <label>Campus</label>
          <select name="campus">
            <option value="">All campuses</option>
            <option value="Soshanguve" {{ request('campus') == 'Soshanguve' ? 'selected' : '' }}>Soshanguve</option>
            <option value="Pretoria" {{ request('campus') == 'Pretoria' ? 'selected' : '' }}>Pretoria</option>
            <option value="Emalahleni" {{ request('campus') == 'Emalahleni' ? 'selected' : '' }}>Emalahleni</option>
            <option value="Ga-Rankuwa" {{ request('campus') == 'Ga-Rankuwa' ? 'selected' : '' }}>Ga-Rankuwa</option>
          </select>
        </div>

        <div class="row">
          <label>Status</label>
          <div class="grid" style="gap:8px">
            <label class="muted small">
              <input type="checkbox" name="unverified" value="1" {{ request('unverified') ? 'checked' : '' }} /> 
              Unverified only
            </label>
          </div>
        </div>

        <div class="inline">
          <a href="{{ route('admin') }}" class="btn ghost"><i class="fa-solid fa-rotate"></i> Reset</a>
          <button class="btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
        </div>

        <div class="card" style="box-shadow:none; background: rgba(255,122,0,.05); margin-top:12px">
          <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap">
            <div>
              <b>Showing</b>
              <div class="muted small">Listings matching filters</div>
            </div>
            <div class="pill">{{ isset($dbListings) ? $dbListings->count() : 0 }}</div>
          </div>
        </div>
      </form>

      <div class="inline" style="margin-top:12px">
        <form action="{{ route('admin.clearAll') }}" method="POST" onsubmit="return confirm('WARNING: This will delete EVERY listing in the database. Continue?')">
          @csrf
          <button class="btn danger ghost" type="submit">
            <i class="fa-solid fa-trash"></i> Clear all listings
          </button>
        </form>
      </div>
    </section>

    <section class="card overflow-y-auto invisible-scrollbar">
      <div class="card-head">
        <h2>Listings</h2>
        <div class="muted small">{{ isset($dbListings) ? $dbListings->count() : 0 }} results</div>
      </div>

      <div class="results" id="adminListings" data-db="1">
        @if (!isset($dbListings) || $dbListings->count() === 0)
          <div class="card">
            <b>No listings found</b>
            <div class="muted small">Your database has 0 rows in the listings table.</div>
          </div>
        @else
          @foreach ($dbListings as $l)
            <div class="res-card">
              <div class="left">
                <div class="res-title">{{ $l->name }}</div>
                <div class="res-meta">
                  <span><i class="fa-solid fa-location-dot"></i> {{ $l->address }}</span>
                  <span><i class="fa-solid fa-coins"></i> R{{ number_format((int) $l->price_monthly) }}/mo</span>
                  <span class="badge {{ $l->verified ? 'good' : 'warn' }}">
                    {{ $l->verified ? 'Verified' : 'Pending verification' }}
                  </span>
                  @if ($l->status !== 'available')
                    <span class="badge warn">{{ ucfirst($l->status) }}</span>
                  @endif
                </div>
                <div style="margin-top:8px; display:flex; flex-wrap:wrap; gap:8px;">
                  <span class="badge" style="background:#eee; color:#666;">{{ $l->campus }}</span>
                  @if ($l->nsfas_accredited) <span class="badge">NSFAS</span> @endif
                  @if ($l->backup_power) <span class="badge">Backup power</span> @endif
                </div>
              </div>

              <div class="res-actions" style="display:flex; gap:5px;">
                <form action="{{ route('admin.verify.toggle', $l->id) }}" method="POST">
                  @csrf
                  @method('PATCH')
                  @if($l->verified)
                    <button class="btn small ghost" type="submit" style="color: #666; border-color: #ccc;" title="Unverify">
                      <i class="fa-solid fa-xmark"></i> Unverify
                    </button>
                  @else
                    <button class="btn small" type="submit" title="Verify">
                      <i class="fa-solid fa-check"></i> Verify
                    </button>
                  @endif
                </form>

                <form action="{{ route('admin.delete', $l->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn small danger ghost" type="submit"><i class="fa-solid fa-trash"></i></button>
                </form>

                <button class="btn small ghost" type="button" onclick="showDetails({{ json_encode($l) }})">
                  <i class="fa-solid fa-eye"></i>
                </button>
              </div>
            </div>
          @endforeach
        @endif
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
</x-layouts.app-sidebar>