<x-layouts.app-sidebar title="PoziFynda — Financial Releases" page="financial-releases">
  <div class="panel-head">
    <div>
      <h1>Financial Releases</h1>
      <p class="muted">Manage escrow payments and release funds to property owners</p>
    </div>
  </div>

  {{-- Summary Cards --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6" style="margin-bottom: 24px;">
    <div class="card">
      <div class="muted small">Held in Escrow</div>
      <div style="font-size: 32px; font-weight: bold; color: #f59e0b;">{{ $heldPayments->count() }}</div>
      <div class="muted small">Payments awaiting release</div>
    </div>
    <div class="card">
      <div class="muted small">Total Held Amount</div>
      <div style="font-size: 32px; font-weight: bold; color: #ef4444;">R{{ number_format($totalHeld) }}</div>
      <div class="muted small">Pending release to owners</div>
    </div>
    <div class="card">
      <div class="muted small">Released This Month</div>
      <div style="font-size: 32px; font-weight: bold; color: #10b981;">{{ $releasedPayments->count() }}</div>
      <div class="muted small">Payments completed</div>
    </div>
  </div>

  {{-- Held Payments Section --}}
  <section class="card overflow-y-auto invisible-scrollbar" style="margin-bottom: 24px;">
    <div class="card-head">
      <h2>Payments in Escrow</h2>
      <div class="muted small">{{ $heldPayments->count() }} pending</div>
    </div>

    @if($heldPayments->count() > 0)
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid #e5e7eb;">
            <th style="text-align: left; padding: 12px;">Property</th>
            <th style="text-align: left; padding: 12px;">Student</th>
            <th style="text-align: left; padding: 12px;">Owner</th>
            <th style="text-align: left; padding: 12px;">Amount</th>
            <th style="text-align: left; padding: 12px;">Date</th>
            <th style="text-align: left; padding: 12px;">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($heldPayments as $payment)
            <tr style="border-bottom: 1px solid #f3f4f6;">
              <td style="padding: 12px;">
                <div style="font-weight: 500;">{{ $payment->listing->name }}</div>
                <div class="muted small">{{ $payment->listing->address }}</div>
              </td>
              <td style="padding: 12px;">
                <div>{{ $payment->student->full_name }}</div>
                <div class="muted small">{{ $payment->student->email }}</div>
              </td>
              <td style="padding: 12px;">
                <div>{{ $payment->owner->full_name }}</div>
                <div class="muted small">{{ $payment->owner->email }}</div>
              </td>
              <td style="padding: 12px;">R{{ number_format($payment->amount) }}</td>
              <td style="padding: 12px;">{{ $payment->paid_at->format('M j, Y') }}</td>
              <td style="padding: 12px;">
                <button 
                  class="btn small" 
                  type="button" 
                  style="background: #10b981;"
                  onclick="releasePayment('{{ $payment->id }}')"
                >
                  <i class="fa-solid fa-money-bill-transfer"></i> Release
                </button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <div style="padding: 40px; text-align: center;">
        <div class="muted">No payments currently held in escrow.</div>
      </div>
    @endif
  </section>

  {{-- Released Payments Section --}}
  <section class="card overflow-y-auto invisible-scrollbar">
    <div class="card-head">
      <h2>Released Payments</h2>
      <div class="muted small">{{ $releasedPayments->total() }} completed</div>
    </div>

    @if($releasedPayments->count() > 0)
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid #e5e7eb;">
            <th style="text-align: left; padding: 12px;">Property</th>
            <th style="text-align: left; padding: 12px;">Owner</th>
            <th style="text-align: left; padding: 12px;">Amount</th>
            <th style="text-align: left; padding: 12px;">Released Date</th>
          </tr>
        </thead>
        <tbody>
          @foreach($releasedPayments as $payment)
            <tr style="border-bottom: 1px solid #f3f4f6;">
              <td style="padding: 12px;">
                <div style="font-weight: 500;">{{ $payment->listing->name }}</div>
                <div class="muted small">{{ $payment->listing->address }}</div>
              </td>
              <td style="padding: 12px;">
                <div>{{ $payment->owner->full_name }}</div>
              </td>
              <td style="padding: 12px;">R{{ number_format($payment->amount) }}</td>
              <td style="padding: 12px;">{{ $payment->released_at ? $payment->released_at->format('M j, Y g:i A') : 'N/A' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>

      @if($releasedPayments->hasPages())
        <div style="margin-top: 16px; display: flex; justify-content: center;">
          {{ $releasedPayments->links() }}
        </div>
      @endif
    @else
      <div style="padding: 40px; text-align: center;">
        <div class="muted">No released payments yet.</div>
      </div>
    @endif
  </section>

<script>
function releasePayment(paymentId) {
  if (!confirm('Are you sure you want to release these funds to the owner? This action cannot be undone.')) {
    return;
  }

  fetch(`/payments/${paymentId}/release`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    }
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert(data.message);
      location.reload();
    } else {
      alert(data.error || 'Failed to release funds');
    }
  })
  .catch(error => {
    alert('An error occurred. Please try again.');
  });
}
</script>
</x-layouts.app-sidebar>
