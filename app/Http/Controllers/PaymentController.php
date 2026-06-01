<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /**
     * Show checkout page for a listing
     */
    public function checkout($listingId)
    {
        $listing = Listing::findOrFail($listingId);
        $student = Auth::user();

        if ($student->role !== 'STUDENT') {
            return redirect()->route('home')->with('error', 'Only students can book listings.');
        }

        return view('pozifynda.checkout', [
            'listing' => $listing,
            'student' => $student,
        ]);
    }

    /**
     * Process payment (dummy payment)
     */
    public function process(Request $request, $listingId)
    {
        $request->validate([
            'card_number' => 'required|string|min:16|max:19',
            'expiry' => 'required|string',
            'cvv' => 'required|string|min:3|max:4',
        ]);

        $listing = Listing::findOrFail($listingId);
        $student = Auth::user();

        // Create payment record in escrow
        $payment = Payment::create([
            'id' => Str::uuid(),
            'student_id' => $student->id,
            'listing_id' => $listing->id,
            'owner_id' => $listing->owner_id,
            'amount' => $listing->price_monthly,
            'status' => 'held_by_admin',
            'card_last_four' => substr($request->card_number, -4),
            'transaction_id' => 'TXN-' . strtoupper(Str::random(8)),
            'paid_at' => now(),
        ]);

        return redirect()->route('payments.student')->with('success', 'Payment processed successfully! Funds are held in escrow pending release.');
    }

    /**
     * Show student's payment history
     */
    public function studentPayments()
    {
        $student = Auth::user();
        $payments = Payment::where('student_id', $student->id)
            ->with(['listing', 'owner'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pozifynda.payments', [
            'payments' => $payments,
        ]);
    }

    /**
     * Show admin financial releases page
     */
    public function adminReleases()
    {
        $user = Auth::user();
        
        if ($user->role !== 'ADMIN') {
            return redirect()->route('home')->with('error', 'Access denied.');
        }

        $heldPayments = Payment::where('status', 'held_by_admin')
            ->with(['student', 'listing', 'owner'])
            ->orderByDesc('created_at')
            ->get();

        $releasedPayments = Payment::where('status', 'released_to_owner')
            ->with(['student', 'listing', 'owner'])
            ->orderByDesc('released_at')
            ->paginate(20);

        // Calculate total held amount
        $totalHeld = $heldPayments->sum('amount');

        return view('pozifynda.financial-releases', [
            'heldPayments' => $heldPayments,
            'releasedPayments' => $releasedPayments,
            'totalHeld' => $totalHeld,
        ]);
    }

    /**
     * Release funds to owner
     */
    public function releaseFunds(Request $request, $paymentId)
    {
        $user = Auth::user();
        
        if ($user->role !== 'ADMIN') {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $payment = Payment::findOrFail($paymentId);

        if (!$payment->isHeld()) {
            return response()->json(['error' => 'Payment is not in escrow'], 400);
        }

        // Release payment
        $payment->release();

        return response()->json([
            'success' => true,
            'message' => 'Funds released to owner successfully.',
            'payment_id' => $payment->id,
        ]);
    }

    /**
     * Show owner payouts page
     */
    public function ownerPayouts()
    {
        $owner = Auth::user();
        
        if ($owner->role !== 'OWNER') {
            return redirect()->route('home')->with('error', 'Access denied.');
        }

        $releasedPayments = Payment::where('owner_id', $owner->id)
            ->where('status', 'released_to_owner')
            ->with(['student', 'listing'])
            ->orderByDesc('released_at')
            ->paginate(20);

        $pendingPayments = Payment::where('owner_id', $owner->id)
            ->where('status', 'held_by_admin')
            ->with(['student', 'listing'])
            ->orderByDesc('created_at')
            ->get();

        $totalReleased = $releasedPayments->sum('amount');
        $totalPending = $pendingPayments->sum('amount');

        return view('pozifynda.payouts', [
            'releasedPayments' => $releasedPayments,
            'pendingPayments' => $pendingPayments,
            'totalReleased' => $totalReleased,
            'totalPending' => $totalPending,
        ]);
    }
}
