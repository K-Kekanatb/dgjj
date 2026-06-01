<x-layouts.app-sidebar title="PoziFynda — Report a Fault" page="report-fault">
  <div class="panel-head">
    <div>
      <h1>Report a Fault</h1>
      <p class="muted">Report maintenance issues for your rental property</p>
    </div>
  </div>

  <section class="card overflow-y-auto invisible-scrollbar" style="max-width: 800px; margin: 0 auto;">
    <form method="POST" action="{{ route('maintenance.store') }}">
      @csrf

      <div class="row">
        <label>Select Property</label>
        <select name="listing_id" required>
          <option value="">Choose a property...</option>
          @foreach($listings as $listing)
          <option value="{{ $listing->id }}">{{ $listing->name }} - {{ $listing->address }}</option>
          @endforeach
        </select>
      </div>

      <div class="row">
        <label>Category</label>
        <select name="category" required>
          <option value="">Choose a category...</option>
          <option value="plumbing">Plumbing</option>
          <option value="electrical">Electrical</option>
          <option value="structural">Structural</option>
          <option value="appliance">Appliance</option>
          <option value="other">Other</option>
        </select>
      </div>

      <div class="row">
        <label>Description</label>
        <textarea name="description" rows="5" placeholder="Describe the issue in detail..." required></textarea>
      </div>

      <div style="margin-top: 24px;">
        <button type="submit" class="btn">
          <i class="fa-solid fa-paper-plane"></i> Submit Report
        </button>
      </div>
    </form>
  </section>
  @if($listings->count() === 0)
  <div class="alert" style="margin-top: 16px;">
    <i class="fa-solid fa-info-circle"></i>
    You don't have any active bookings yet. <a href="{{ route('home') }}" style="text-decoration: underline;">Browse listings</a> to book a property first.
  </div>
  @endif
</x-layouts.app-sidebar>