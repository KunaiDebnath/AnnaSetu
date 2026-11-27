<?php

namespace App\Http\Controllers;

use App\Models\DonationRequest;
use App\Models\FoodDonation;
use App\Models\Organisation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the appropriate dashboard view based on the user's role.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard($request);
        }

        if ($user->isOrganization()) {
            return $this->organizationDashboard($request);
        }

        return $this->ngoDashboard($request);
    }

    /**
     * Admin dashboard with system-wide analytics, pending verifications, and platform activity.
     */
    protected function adminDashboard(Request $request): View
    {
        $totalOrganisations = Organisation::count();
        $pendingOrganisationsCount = Organisation::where('verification_status', 'pending')->count();
        $verifiedOrganisationsCount = Organisation::where('verification_status', 'verified')->count();
        $donorsCount = Organisation::where('type', 'donor')->count();
        $ngosCount = Organisation::where('type', 'ngo')->count();
        $volunteersCount = Organisation::where('type', 'volunteer')->count();

        $totalDonationsCount = FoodDonation::count();
        $availableDonationsCount = FoodDonation::where('status', 'available')
            ->where('expires_at', '>', now())
            ->count();
        $completedDonationsCount = FoodDonation::whereIn('status', ['completed', 'delivered', 'approved'])->count();

        $totalRequestsCount = DonationRequest::count();
        $pendingRequestsCount = DonationRequest::where('status', 'pending')->count();
        $approvedRequestsCount = DonationRequest::where('status', 'approved')->count();

        $totalUsersCount = User::count();

        $pendingOrganisations = Organisation::where('verification_status', 'pending')
            ->latest()
            ->take(6)
            ->get();

        $recentDonations = FoodDonation::with(['organisation', 'creator'])
            ->latest()
            ->take(5)
            ->get();

        $recentRequests = DonationRequest::with(['donation', 'ngo', 'requester'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboards.admin', compact(
            'totalOrganisations',
            'pendingOrganisationsCount',
            'verifiedOrganisationsCount',
            'donorsCount',
            'ngosCount',
            'volunteersCount',
            'totalDonationsCount',
            'availableDonationsCount',
            'completedDonationsCount',
            'totalRequestsCount',
            'pendingRequestsCount',
            'approvedRequestsCount',
            'totalUsersCount',
            'pendingOrganisations',
            'recentDonations',
            'recentRequests'
        ));
    }

    /**
     * Donor / Food business dashboard with donation inventory, incoming NGO requests, and fulfillment metrics.
     */
    protected function organizationDashboard(Request $request): View
    {
        $user = $request->user();
        /** @var Organisation|null $activeOrganisation */
        $activeOrganisation = $request->attributes->get('activeOrganisation');

        if ($activeOrganisation) {
            $totalDonations = FoodDonation::where('organisation_id', $activeOrganisation->id)->count();

            $activeDonations = FoodDonation::where('organisation_id', $activeOrganisation->id)
                ->where('status', 'available')
                ->where('expires_at', '>', now())
                ->count();

            $completedDonations = FoodDonation::where('organisation_id', $activeOrganisation->id)
                ->whereIn('status', ['completed', 'delivered', 'approved'])
                ->count();

            $totalQuantityDonated = (float) FoodDonation::where('organisation_id', $activeOrganisation->id)
                ->sum('quantity');

            $pendingIncomingRequestsCount = DonationRequest::whereHas('donation', function ($query) use ($activeOrganisation) {
                $query->where('organisation_id', $activeOrganisation->id);
            })->where('status', 'pending')->count();

            $recentDonations = FoodDonation::where('organisation_id', $activeOrganisation->id)
                ->latest()
                ->take(5)
                ->get();

            $incomingRequests = DonationRequest::with(['donation', 'ngo', 'requester'])
                ->whereHas('donation', function ($query) use ($activeOrganisation) {
                    $query->where('organisation_id', $activeOrganisation->id);
                })
                ->latest()
                ->take(5)
                ->get();
        } else {
            $userOrgIds = $user->organisations()->pluck('organisations.id');
            $totalDonations = FoodDonation::whereIn('organisation_id', $userOrgIds)->count();
            $activeDonations = 0;
            $completedDonations = 0;
            $totalQuantityDonated = 0.0;
            $pendingIncomingRequestsCount = 0;
            $recentDonations = collect();
            $incomingRequests = collect();
        }

        return view('dashboards.organization', compact(
            'activeOrganisation',
            'totalDonations',
            'activeDonations',
            'completedDonations',
            'totalQuantityDonated',
            'pendingIncomingRequestsCount',
            'recentDonations',
            'incomingRequests'
        ));
    }

    /**
     * NGO / Charity dashboard with available rescue opportunities, request tracking, and food distribution metrics.
     */
    protected function ngoDashboard(Request $request): View
    {
        $user = $request->user();
        /** @var Organisation|null $activeOrganisation */
        $activeOrganisation = $request->attributes->get('activeOrganisation');

        if ($activeOrganisation) {
            $myRequestsCount = DonationRequest::where('ngo_organisation_id', $activeOrganisation->id)->count();

            $pendingRequestsCount = DonationRequest::where('ngo_organisation_id', $activeOrganisation->id)
                ->where('status', 'pending')
                ->count();

            $approvedRequestsCount = DonationRequest::where('ngo_organisation_id', $activeOrganisation->id)
                ->where('status', 'approved')
                ->count();

            $recentRequests = DonationRequest::with(['donation', 'donation.organisation'])
                ->where('ngo_organisation_id', $activeOrganisation->id)
                ->latest()
                ->take(5)
                ->get();
        } else {
            $myRequestsCount = DonationRequest::where('requested_by', $user->id)->count();

            $pendingRequestsCount = DonationRequest::where('requested_by', $user->id)
                ->where('status', 'pending')
                ->count();

            $approvedRequestsCount = DonationRequest::where('requested_by', $user->id)
                ->where('status', 'approved')
                ->count();

            $recentRequests = DonationRequest::with(['donation', 'donation.organisation'])
                ->where('requested_by', $user->id)
                ->latest()
                ->take(5)
                ->get();
        }

        $availableDonationsCount = FoodDonation::where('status', 'available')
            ->where('expires_at', '>', now())
            ->count();

        $availableDonations = FoodDonation::with('organisation')
            ->where('status', 'available')
            ->where('expires_at', '>', now())
            ->latest()
            ->take(6)
            ->get();

        return view('dashboards.ngo', compact(
            'activeOrganisation',
            'myRequestsCount',
            'pendingRequestsCount',
            'approvedRequestsCount',
            'availableDonationsCount',
            'availableDonations',
            'recentRequests'
        ));
    }
}
