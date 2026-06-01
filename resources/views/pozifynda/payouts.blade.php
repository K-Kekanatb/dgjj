<x-layouts.app-sidebar title="PoziFynda — My Payouts" page="payouts">
  <div class="panel-head">
    <div>
      <h1>Payouts</h1>
      <p class="muted">View your earnings and pending releases</p>
    </div>
  </div>

  {{-- Summary Cards --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6" style="margin-bottom: 24px;">
    <div class="card">
      <div class="muted small">Pending</div>
      <div style="font-size: 32px; font-weight: bold; color: #f59e0b;">{{ $pendingPayments->count() }}</div>
      <div class="muted small">Payments in escrow</div>
    </div>
    <div class="card">
      <div class="muted small">Pending Amount</div>
      <div style="font-size: 32px; font-weight: bold; color: #ef4444;">R{{ number_format($totalPending) }}</div>
      <div class="muted small">Awaiting admin release</div>
    </div>
    <div class="card">
      <div class="muted small">Total Earnings</div>
      <div style="font-size: 32px; font-weight: bold; color: #10b981;">R{{ number_format($totalReleased) }}</div>
      <div class="muted small">Released to date</div>
    </div>
  </div>

  {{-- Pending Payments Section --}}
  <section class="card overflow-y-auto invisible-scrollbar" style="margin-bottom: 24px;">
    <div class="card-head">
      <h2>Pending Payments</h2>
      <div class="muted small">{{ $pendingPayments->count() }} awaiting release</div>
    </div>

    @if($pendingPayments->count() > 0)
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid #e5e7eb;">
            <th style="text-align: left; padding: 12px;">Property</th>
            <th style="text-align: left; padding: 12px;">Student</th>
            <th style="text-align: left; padding: 12px;">Amount</th>
            <th style="text-align: left; padding: 12px;">Date Paid</th>
            <th style="text-align: left; padding: 12px;">Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($pendingPayments as $payment)
            <tr style="border-bottom: 1px solid #f3f4f6;">
              <td style="padding: 12px;">
                <div style="font-weight: 500;">{{ $payment->listing->name }}</div>
                <div class="muted small">{{ $payment->listing->address }}</div>
              </td>
              <td style="padding: 12px;">
                <div>{{ $payment->student->full_name }}</div>
                <div class="muted small">{{ $payment->student->email }}</div>
              </td>
              <td style="padding: 12px;">R{{ number_format($payment->amount) }}</td>
              <td style="padding: 12px;">{{ $payment->paid_at->format('M j, Y') }}</td>
              <td style="padding: 12px;">
                <span class="badge warn">In Escrow</span>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <div style="padding: 40px; text-align: center;">
        <div class="muted">No pending payments.</div>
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
            <th style="text-align: left; padding: 12px;">Student</th>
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
                <div>{{ $payment->student->full_name }}</div>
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
</x-layouts.app-sidebar>
