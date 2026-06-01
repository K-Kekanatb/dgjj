<x-layouts.app-sidebar title="PoziFynda — Maintenance Requests" page="owner-maintenance">
  <div class="panel-head">
    <div>
      <h1>Maintenance Requests</h1>
      <p class="muted">Manage maintenance issues reported by your tenants</p>
    </div>
    @if($pendingCount > 0)
      <div class="pill" style="background: #ef4444; color: white;">{{ $pendingCount }} Pending</div>
    @endif
  </div>

  <section class="card overflow-y-auto invisible-scrollbar">
    @if($faults->count() > 0)
      @foreach($faults as $fault)
        <div style="border-bottom: 1px solid #f3f4f6; padding: 16px 0;">
          <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 8px;">
            <div>
              <h3 style="margin: 0;">{{ $fault->listing->name }}</h3>
              <div class="muted small">{{ $fault->listing->address }}</div>
            </div>
            <select 
              onchange="updateFaultStatus('{{ $fault->id }}', this.value)"
              style="padding: 6px 12px; border-radius: 4px; border: 1px solid #d1d5db;"
            >
              <option value="pending" {{ $fault->status === 'pending' ? 'selected' : '' }}>Pending</option>
              <option value="in_progress" {{ $fault->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
              <option value="resolved" {{ $fault->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
            </select>
          </div>

          <div style="margin-bottom: 8px;">
            <span class="badge">{{ $fault->getCategoryLabel() }}</span>
            <span class="muted small" style="margin-left: 8px;">Reported by {{ $fault->user->full_name }}</span>
            <span class="muted small" style="margin-left: 8px;">{{ $fault->created_at->format('M j, Y g:i A') }}</span>
          </div>

          <div style="background: #f9fafb; padding: 12px; border-radius: 6px; margin-bottom: 8px;">
            {{ $fault->description }}
          </div>

          @if($fault->admin_notes)
            <div style="background: #fef3c7; padding: 12px; border-radius: 6px; font-size: 14px;">
              <strong>Admin Note:</strong> {{ $fault->admin_notes }}
            </div>
          @endif
        </div>
      @endforeach

      @if($faults->hasPages())
        <div style="margin-top: 16px; display: flex; justify-content: center;">
          {{ $faults->links() }}
        </div>
      @endif
    @else
      <div style="padding: 40px; text-align: center;">
        <div class="muted">No maintenance requests yet.</div>
      </div>
    @endif
  </section>
</div>

<script>
function updateFaultStatus(faultId, status) {
  fetch(`/maintenance/${faultId}/update`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({ status: status })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      // Status updated successfully
      location.reload();
    } else {
      alert(data.error || 'Failed to update status');
    }
  })
  .catch(error => {
    alert('An error occurred. Please try again.');
  });
}
</script>
</x-layouts.app-sidebar>
