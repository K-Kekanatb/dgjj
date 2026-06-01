<x-layouts.app-sidebar title="PoziFynda — My Fault Reports" page="student-faults">
  <div class="panel-head">
    <div>
      <h1>My Fault Reports</h1>
      <p class="muted">View and track your maintenance requests</p>
    </div>
    <a href="{{ route('maintenance.create') }}" class="btn">
      <i class="fa-solid fa-plus"></i> Report New Fault
    </a>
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
        <div class="muted">No fault reports yet.</div>
        <a href="{{ route('maintenance.create') }}" class="btn" style="margin-top: 12px; display: inline-block;">Report Your First Fault</a>
      </div>
    @endif
  </section>
</x-layouts.app-sidebar>
