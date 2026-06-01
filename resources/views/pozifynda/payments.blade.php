<x-layouts.app-sidebar title="PoziFynda — My Payments" page="payments">
  <div class="panel-head">
    <div>
      <h1>Bookings & Payments</h1>
      <p class="muted">View your payment history and booking status</p>
    </div>
  </div>

  <section class="card overflow-y-auto invisible-scrollbar">
    <div class="card-head">
      <h2>Payment History</h2>
    </div>

    @if($payments->count() > 0)
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid #e5e7eb;">
            <th style="text-align: left; padding: 12px;">Property</th>
            <th style="text-align: left; padding: 12px;">Amount</th>
            <th style="text-align: left; padding: 12px;">Status</th>
            <th style="text-align: left; padding: 12px;">Date</th>
          </tr>
        </thead>
        <tbody>
          @foreach($payments as $payment)
            <tr style="border-bottom: 1px solid #f3f4f6;">
              <td style="padding: 12px;">
                <div style="font-weight: 500;">{{ $payment->listing->name }}</div>
                <div class="muted small">{{ $payment->listing->address }}</div>
              </td>
              <td style="padding: 12px;">R{{ number_format($payment->amount) }}</td>
              <td style="padding: 12px;">
                @if($payment->status === 'held_by_admin')
                  <span class="badge warn">In Escrow</span>
                @elseif($payment->status === 'released_to_owner')
                  <span class="badge good">Released</span>
                @elseif($payment->status === 'refunded')
                  <span class="badge" style="background: #ef4444;">Refunded</span>
                @endif
              </td>
              <td style="padding: 12px;">{{ $payment->paid_at ? $payment->paid_at->format('M j, Y') : 'N/A' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>

      @if($payments->hasPages())
        <div style="margin-top: 16px; display: flex; justify-content: center;">
          {{ $payments->links() }}
        </div>
      @endif
    @else
      <div style="padding: 40px; text-align: center;">
        <div class="muted">No payments yet.</div>
        <a href="{{ route('home') }}" class="btn" style="margin-top: 12px; display: inline-block;">Browse Listings</a>
      </div>
    @endif
  </section>
</x-layouts.app-sidebar>
