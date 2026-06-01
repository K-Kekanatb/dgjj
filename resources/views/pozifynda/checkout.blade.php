<x-layouts.app-sidebar title="PoziFynda — Checkout" page="checkout">
  <div class="panel-head">
    <div>
      <h1>Checkout</h1>
      <p class="muted">Complete your booking for {{ $listing->name }}</p>
    </div>
  </div>

  <section class="card overflow-y-auto invisible-scrollbar" style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; gap: 24px; margin-bottom: 24px;">
      @if($listing->image_url)
        <img src="{{ asset($listing->image_url) }}" alt="{{ $listing->name }}" style="width: 200px; height: 150px; object-fit: cover; border-radius: 8px;">
      @else
        <div class="img-placeholder" style="width: 200px; height: 150px;">No Image</div>
      @endif
      <div style="flex: 1;">
        <h2>{{ $listing->name }}</h2>
        <div class="muted small">{{ $listing->address }}</div>
        <div style="font-size: 24px; font-weight: bold; color: #10b981; margin-top: 8px;">
          R{{ number_format($listing->price_monthly) }}/mo
        </div>
      </div>
    </div>

    <form method="POST" action="{{ route('payment.process', $listing->id) }}">
      @csrf

      <h3 style="margin-bottom: 16px;">Payment Details</h3>
      
      <div class="row">
        <label>Card Number</label>
        <input name="card_number" type="text" placeholder="1234 5678 9012 3456" required maxlength="19" />
      </div>

      <div style="display: flex; gap: 16px;">
        <div class="row" style="flex: 1;">
          <label>Expiry Date</label>
          <input name="expiry" type="text" placeholder="MM/YY" required maxlength="5" />
        </div>
        <div class="row" style="flex: 1;">
          <label>CVV</label>
          <input name="cvv" type="text" placeholder="123" required maxlength="4" />
        </div>
      </div>

      <div class="alert" style="background: #fef3c7; border-color: #f59e0b; color: #92400e; margin-bottom: 16px;">
        <i class="fa-solid fa-shield-halved"></i>
        <strong>Secure Payment:</strong> Your payment will be held in escrow by the platform administrator until you confirm the property meets expectations.
      </div>

      <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 24px;">
        <div>
          <div class="muted small">Total Amount</div>
          <div style="font-size: 28px; font-weight: bold;">R{{ number_format($listing->price_monthly) }}</div>
        </div>
        <button type="submit" class="btn" style="font-size: 16px; padding: 12px 24px;">
          <i class="fa-solid fa-lock"></i> Pay Now
        </button>
      </div>
    </form>
  </section>

  <div class="muted small" style="text-align: center; margin-top: 16px;">
    <i class="fa-solid fa-info-circle"></i>
    This is a demo payment. No actual charges will be made.
  </div>
</x-layouts.app-sidebar>
