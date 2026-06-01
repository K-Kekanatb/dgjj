<?php

use App\Models\Listing;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MaintenanceController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::view('/', 'pozifynda.login')->name('login.page');
Route::view('/signup', 'pozifynda.signup')->name('signup.page');
Route::redirect('/auth', '/');

Route::get('/home', [HomeController::class, 'index'])->middleware('auth')->name('home');

Route::view('/find', 'pozifynda.find')->name('find');
Route::view('/owner', 'pozifynda.owner')->name('owner');

Route::get('/admin', function (Illuminate\Http\Request $request) {
    // 1. Start the query
    $query = DB::table('listings');

    // 2. Filter by Search Query (Name or Address)
    if ($request->filled('q')) {
        $q = $request->q;
        $query->where(function ($query) use ($q) {
            $query->where('name', 'LIKE', "%{$q}%")
                ->orWhere('address', 'LIKE', "%{$q}%")
                ->orWhere('campus', 'LIKE', "%{$q}%");
        });
    }

    // 3. Filter by Campus
    if ($request->filled('campus')) {
        $query->where('campus', $request->campus);
    }

    // 4. Filter by Unverified only
    if ($request->has('unverified')) {
        $query->where('verified', false);
    }

    // 5. Get the results
    $listings = $query->orderByDesc('created_at')->get();

    return view('pozifynda.admin', [
        'dbListings' => $listings,
    ]);
})->middleware(['auth', 'admin'])->name('admin');

// Settings Routes (with authentication)
Route::middleware('auth')->group(function () {
    Route::get('/settings', [SettingsController::class, 'show'])->name('settings');
    Route::post('/settings/update-profile', [SettingsController::class, 'updateProfile'])->name('settings.update.profile');
    Route::put('/settings/update-password', [SettingsController::class, 'updatePassword'])->name('settings.update.password');
    Route::post('/settings/preferences', [SettingsController::class, 'updatePreferences'])->name('settings.update.preferences');
});

Route::get('/profile', fn() => redirect()->route('settings'))->name('profile.edit');
Route::get('/security', fn() => redirect()->route('settings'))->name('security.edit');
Route::get('/appearance', fn() => redirect()->route('settings'))->name('appearance.edit');

Route::get('/db-health', function () {
    try {
        $dbName = DB::connection()->getDatabaseName();
        DB::select('select 1 as ok');

        return response()->json([
            'ok' => true,
            'connection' => config('database.default'),
            'database' => $dbName,
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'ok' => false,
            'connection' => config('database.default'),
            'error' => $e->getMessage(),
        ], 500);
    }
});

// Remove default dashboard route to prevent conflicts
// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::view('dashboard', 'dashboard')->name('dashboard');
// });

Route::post('/listings/store', function (Request $request) {
    $data = $request->validate([
        'campus' => 'required|string', // Added this
        'name' => 'required|string|max:80',
        'address' => 'required|string|max:100',
        'price_monthly' => 'required|numeric',
        'available_rooms' => 'required|integer',
    ]);

    $data['nsfas_accredited'] = $request->has('nsfas_accredited');
    $data['backup_power'] = $request->has('backup_power');
    $data['verified'] = $request->has('verified');
    $data['status'] = 'available';

    Listing::create($data);

    return redirect()->back()->with('success', 'Listing added to ' . $request->campus . ' campus!');
})->name('listings.store');

// Verify a listing
// Toggle Verify/Unverify
Route::patch('/admin/listings/{id}/verify-toggle', function ($id) {
    $listing = DB::table('listings')->where('id', $id)->first();

    if ($listing) {
        // This flips the boolean: if verified is 1 (true), it becomes 0 (false)
        $newStatus = !$listing->verified;

        DB::table('listings')->where('id', $id)->update(['verified' => $newStatus]);

        $message = $newStatus ? 'Listing verified!' : 'Listing unverified.';
        return redirect()->back()->with('success', $message);
    }

    return redirect()->back()->with('error', 'Listing not found.');
})->middleware(['auth', 'admin'])->name('admin.verify.toggle');

// Delete a listing
Route::delete('/admin/listings/{id}/delete', function ($id) {
    DB::table('listings')->where('id', $id)->delete();
    return redirect()->back()->with('success', 'Listing removed permanently.');
})->middleware(['auth', 'admin'])->name('admin.delete');

// Clear ALL listings (For your 'Clear All' button)
Route::post('/admin/listings/clear-all', function () {
    DB::table('listings')->truncate();
    return redirect()->back()->with('success', 'All listings have been cleared.');
})->middleware(['auth', 'admin'])->name('admin.clearAll');

// Payment Routes
Route::middleware('auth')->group(function () {
    // Student payment routes
    Route::get('/checkout/{listingId}', [PaymentController::class, 'checkout'])->name('payment.checkout');
    Route::post('/payment/process/{listingId}', [PaymentController::class, 'process'])->name('payment.process');
    Route::get('/payments/student', [PaymentController::class, 'studentPayments'])->name('payments.student');
    
    // Owner payout routes
    Route::get('/payments/owner', [PaymentController::class, 'ownerPayouts'])->name('payments.owner');
    
    // Admin financial releases
    Route::get('/payments/admin', [PaymentController::class, 'adminReleases'])->name('payments.admin')->middleware('admin');
    Route::post('/payments/{paymentId}/release', [PaymentController::class, 'releaseFunds'])->name('payment.release')->middleware('admin');
});

// Maintenance/Fault Routes
Route::middleware('auth')->group(function () {
    // Student fault reporting
    Route::get('/maintenance/report', [MaintenanceController::class, 'create'])->name('maintenance.create');
    Route::post('/maintenance/report', [MaintenanceController::class, 'store'])->name('maintenance.store');
    Route::get('/maintenance/student', [MaintenanceController::class, 'studentFaults'])->name('maintenance.student');
    
    // Owner maintenance requests
    Route::get('/maintenance/owner', [MaintenanceController::class, 'ownerRequests'])->name('maintenance.owner');
    Route::post('/maintenance/{faultId}/update', [MaintenanceController::class, 'updateStatus'])->name('maintenance.update');
    
    // Admin system faults
    Route::get('/maintenance/admin', [MaintenanceController::class, 'adminFaults'])->name('maintenance.admin')->middleware('admin');
    Route::post('/maintenance/{faultId}/admin-update', [MaintenanceController::class, 'adminUpdate'])->name('maintenance.admin-update')->middleware('admin');
});
