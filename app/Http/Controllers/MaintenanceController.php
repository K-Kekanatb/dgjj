<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\MaintenanceFault;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MaintenanceController extends Controller
{
    /**
     * Show fault reporting form for students
     */
    public function create()
    {
        $student = Auth::user();
        
        if ($student->role !== 'STUDENT') {
            return redirect()->route('home')->with('error', 'Only students can report faults.');
        }

        // Get listings the student has paid for (has released payments)
        $paidListings = Payment::where('student_id', $student->id)
            ->where('status', 'released_to_owner')
            ->with('listing')
            ->get()
            ->pluck('listing');

        return view('pozifynda.report-fault', [
            'listings' => $paidListings,
        ]);
    }

    /**
     * Store fault report
     */
    public function store(Request $request)
    {
        $request->validate([
            'listing_id' => 'required|exists:listings,id',
            'category' => 'required|in:plumbing,electrical,structural,appliance,other',
            'description' => 'required|string|min:10|max:1000',
        ]);

        $student = Auth::user();
        $listing = Listing::findOrFail($request->listing_id);

        $fault = MaintenanceFault::create([
            'id' => Str::uuid(),
            'user_id' => $student->id,
            'listing_id' => $listing->id,
            'owner_id' => $listing->owner_id,
            'category' => $request->category,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return redirect()->route('maintenance.student')->with('success', 'Fault reported successfully. The property owner has been notified.');
    }

    /**
     * Show student's fault reports
     */
    public function studentFaults()
    {
        $student = Auth::user();
        
        if ($student->role !== 'STUDENT') {
            return redirect()->route('home')->with('error', 'Access denied.');
        }

        $faults = MaintenanceFault::where('user_id', $student->id)
            ->with(['listing', 'owner'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pozifynda.student-faults', [
            'faults' => $faults,
        ]);
    }

    /**
     * Show owner's maintenance requests
     */
    public function ownerRequests()
    {
        $owner = Auth::user();
        
        if ($owner->role !== 'OWNER') {
            return redirect()->route('home')->with('error', 'Access denied.');
        }

        $faults = MaintenanceFault::where('owner_id', $owner->id)
            ->with(['user', 'listing'])
            ->orderByDesc('created_at')
            ->paginate(20);

        $pendingCount = MaintenanceFault::where('owner_id', $owner->id)
            ->where('status', 'pending')
            ->count();

        return view('pozifynda.owner-maintenance', [
            'faults' => $faults,
            'pendingCount' => $pendingCount,
        ]);
    }

    /**
     * Update fault status (for owners)
     */
    public function updateStatus(Request $request, $faultId)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,resolved',
        ]);

        $owner = Auth::user();
        
        if ($owner->role !== 'OWNER') {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $fault = MaintenanceFault::findOrFail($faultId);

        if ($fault->owner_id !== $owner->id) {
            return response()->json(['error' => 'You do not own this property'], 403);
        }

        $fault->status = $request->status;
        $fault->save();

        return response()->json([
            'success' => true,
            'message' => 'Fault status updated successfully.',
        ]);
    }

    /**
     * Show admin system faults page
     */
    public function adminFaults()
    {
        $admin = Auth::user();
        
        if ($admin->role !== 'ADMIN') {
            return redirect()->route('home')->with('error', 'Access denied.');
        }

        $faults = MaintenanceFault::with(['user', 'listing', 'owner'])
            ->orderByDesc('created_at')
            ->paginate(20);

        $pendingCount = MaintenanceFault::where('status', 'pending')->count();

        return view('pozifynda.admin-faults', [
            'faults' => $faults,
            'pendingCount' => $pendingCount,
        ]);
    }

    /**
     * Admin updates fault with notes
     */
    public function adminUpdate(Request $request, $faultId)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,resolved',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $admin = Auth::user();
        
        if ($admin->role !== 'ADMIN') {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $fault = MaintenanceFault::findOrFail($faultId);

        $fault->status = $request->status;
        $fault->admin_notes = $request->admin_notes;
        $fault->save();

        return response()->json([
            'success' => true,
            'message' => 'Fault updated successfully.',
        ]);
    }
}
