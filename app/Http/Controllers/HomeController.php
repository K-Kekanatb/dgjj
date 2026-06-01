<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $role = strtoupper($user->role);

        switch ($role) {
            case 'STUDENT':
                return $this->studentDashboard($request);
            case 'OWNER':
                return $this->ownerDashboard();
            case 'ADMIN':
                return $this->adminDashboard();
            default:
                return redirect()->route('login.page');
        }
    }

    private function studentDashboard(Request $request)
    {
        $lat = $request->query('lat');
        $lng = $request->query('lng');
        $maxPrice = $request->query('max_price', 10000);

        $query = DB::table('listings')
            ->select([
                'listings.id',
                'listings.name',
                'listings.address',
                'listings.price_monthly',
                'listings.available_rooms',
                'listings.latitude',
                'listings.longitude',
                'listings.verified',
                'listings.nsfas_accredited',
                'listings.backup_power',
                'campuses.name as campus_name',
                DB::raw('COALESCE(
                    (SELECT url FROM listing_photos 
                     WHERE listing_photos.listing_id = listings.id 
                     ORDER BY sort_order ASC LIMIT 1), 
                    \'/assets/images/placeholder.jpg\'
                ) as image_url')
            ])
            ->join('campuses', 'listings.campus_id', '=', 'campuses.id')
            ->where('listings.status', 'active')
            ->where('listings.available_rooms', '>', 0);

        if ($maxPrice) {
            $query->where('listings.price_monthly', '<=', $maxPrice);
        }

        if ($lat && $lng) {
            $query->selectRaw(
                '(6371 * acos(cos(radians(?)) * cos(radians(listings.latitude)) * cos(radians(listings.longitude) - radians(?)) + sin(radians(?)) * sin(radians(listings.latitude)))) AS distance',
                [$lat, $lng, $lat]
            )->orderBy('distance');
        } else {
            $query->orderByDesc('listings.created_at');
        }

        $listings = $query->limit(50)->get();

        return view('pozifynda.home', [
            'role' => 'student',
            'listings' => $listings,
            'userLat' => $lat,
            'userLng' => $lng,
        ]);
    }

    private function ownerDashboard()
    {
        $ownerId = Auth::id();

        $activeListings = DB::table('listings')
            ->where('owner_id', $ownerId)
            ->where('status', 'active')
            ->count();

        $totalRevenue = DB::table('enquiries')
            ->join('listings', 'enquiries.listing_id', '=', 'listings.id')
            ->where('listings.owner_id', $ownerId)
            ->where('enquiries.status', '!=', 'closed')
            ->count();

        $pendingInquiries = DB::table('enquiries')
            ->join('listings', 'enquiries.listing_id', '=', 'listings.id')
            ->where('listings.owner_id', $ownerId)
            ->where('enquiries.status', 'new')
            ->count();

        $properties = DB::table('listings')
            ->select([
                'listings.id',
                'listings.name',
                'listings.address',
                'listings.price_monthly',
                'listings.available_rooms',
                'listings.verified',
                'listings.status',
                'listings.created_at',
                DB::raw('COALESCE(
                    (SELECT url FROM listing_photos 
                     WHERE listing_photos.listing_id = listings.id 
                     ORDER BY sort_order ASC LIMIT 1), 
                    \'/assets/images/placeholder.jpg\'
                ) as image_url')
            ])
            ->where('owner_id', $ownerId)
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pozifynda.home', [
            'role' => 'owner',
            'activeListings' => $activeListings,
            'totalRevenue' => $totalRevenue,
            'pendingInquiries' => $pendingInquiries,
            'properties' => $properties,
        ]);
    }

    private function adminDashboard()
    {
        $totalUsers = DB::table('users')->count();

        $pendingVerifications = DB::table('verification_requests')
            ->where('status', 'pending')
            ->count();

        $flaggedReports = DB::table('enquiries')
            ->where('status', 'new')
            ->count();

        $pendingApprovals = DB::table('verification_requests')
            ->select([
                'verification_requests.id',
                'verification_requests.created_at',
                'listings.name as listing_name',
                'listings.address',
                'users.full_name as owner_name',
                'users.email as owner_email',
            ])
            ->join('listings', 'verification_requests.listing_id', '=', 'listings.id')
            ->join('users', 'verification_requests.submitted_by', '=', 'users.id')
            ->where('verification_requests.status', 'pending')
            ->orderByDesc('verification_requests.created_at')
            ->limit(20)
            ->get();

        return view('pozifynda.home', [
            'role' => 'admin',
            'totalUsers' => $totalUsers,
            'pendingVerifications' => $pendingVerifications,
            'flaggedReports' => $flaggedReports,
            'pendingApprovals' => $pendingApprovals,
        ]);
    }
}
