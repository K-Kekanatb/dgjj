<x-layouts.app-sidebar title="PoziFynda — System Faults" page="admin-faults">
  <div class="panel-head">
    <div>
      <h1>System Faults</h1>
      <p class="muted">Monitor and manage all maintenance requests across the platform</p>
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
            @if($fault->status === 'pending')
              <span class="badge warn">Pending</span>
            @elseif($fault->status === 'in_progress')
              <span class="badge" style="background: #3b82f6;">In Progress</span>
            @elseif($fault->status === 'resolved')
              <span class="badge good">Resolved</span>
            @endif
          </div>

          <div style="margin-bottom: 8px;">
            <span class="badge">{{ $fault->getCategoryLabel() }}</span>
            <span class="muted small" style="margin-left: 8px;">Reported by {{ $fault->user->full_name }} ({{ $fault->user->email }})</span>
            <span class="muted small" style="margin-left: 8px;">Owner: {{ $fault->owner->full_name }}</span>
            <span class="muted small" style="margin-left: 8px;">{{ $fault->created_at->format('M j, Y g:i A') }}</span>
          </div>

          <div style="background: #f9fafb; padding: 12px; border-radius: 6px; margin-bottom: 12px;">
            {{ $fault->description }}
          </div>

          <div style="display: flex; gap: 12px; align-items: center;">
            <select 
              id="status-{{ $fault->id }}"
              style="padding: 6px 12px; border-radius: 4px; border: 1px solid #d1d5db;"
            >
              <option value="pending" {{ $fault->status === 'pending' ? 'selected' : '' }}>Pending</option>
              <option value="in_progress" {{ $fault->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
              <option value="resolved" {{ $fault->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
            </select>
            <input 
              type="text" 
              id="notes-{{ $fault->id }}" 
              placeholder="Admin notes..." 
              value="{{ $fault->admin_notes ?? '' }}"
              style="flex: 1; padding: 6px 12px; border-radius: 4px; border: 1px solid #d1d5db;"
            />
            <button 
              class="btn small" 
              onclick="updateFault('{{ $fault->id }}')"
            >
              Update
            </button>
          </div>
        </div>
      @endforeach

      @if($faults->hasPages())
        <div style="margin-top: 16px; display: flex; justify-content: center;">
          {{ $faults->links() }}
        </div>
      @endif
    @else
      <div style="padding: 40px; text-align: center;">
        <div class="muted">No fault reports yet.</div>
      </div>
    @endif
  </section>
</div>

<script>
function updateFault(faultId) {
  const status = document.getElementById(`status-${faultId}`).value;
  const notes = document.getElementById(`notes-${faultId}`).value;

  fetch(`/maintenance/${faultId}/admin-update`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({ status: status, admin_notes: notes })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert(data.message);
      location.reload();
    } else {
      alert(data.error || 'Failed to update fault');
    }
  })
  .catch(error => {
    alert('An error occurred. Please try again.');
  });
}
</script>
</x-layouts.app-sidebar>
