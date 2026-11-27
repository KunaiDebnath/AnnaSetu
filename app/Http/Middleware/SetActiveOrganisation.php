<?php

namespace App\Http\Middleware;

use App\Models\DonationRequest;
use App\Models\FoodDonation;
use App\Models\Organisation;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetActiveOrganisation
{
    /**
     * Handle an incoming request.
     *
     * Sets the active organisation and prepares role-specific sidebar data.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (! $user) {
            return $next($request);
        }

        $organisations = $user
            ->organisations()
            ->wherePivot('status', 'active')
            ->get();

        $activeOrganisation = $organisations->firstWhere(
            'id',
            session('active_organisation_id')
        );

        if (! $activeOrganisation) {
            $activeOrganisation = $organisations->first();

            if ($activeOrganisation) {
                session([
                    'active_organisation_id' => $activeOrganisation->id,
                ]);
            } else {
                session()->forget('active_organisation_id');
            }
        }

        $request->attributes->set('activeOrganisation', $activeOrganisation);
        View::share('activeOrganisation', $activeOrganisation);

        // Prepare dynamic role-based sidebar data for the active user
        $role = $user->role ?? User::ROLE_NGO;
        $counters = [];

        if ($user->isAdmin()) {
            $roleLabel = 'Platform Admin';
            $counters['pendingVerifications'] = Organisation::where('verification_status', 'pending')->count();
        } elseif ($user->isOrganization()) {
            $roleLabel = 'Food Donor';
            $counters['pendingRequests'] = $activeOrganisation
                ? DonationRequest::whereHas('donation', fn ($q) => $q->where('organisation_id', $activeOrganisation->id))->where('status', 'pending')->count()
                : 0;
            $counters['activeDonations'] = $activeOrganisation
                ? FoodDonation::where('organisation_id', $activeOrganisation->id)->where('status', 'available')->where('expires_at', '>', now())->count()
                : 0;
            $counters['activeDeliveries'] = $activeOrganisation
                ? FoodDonation::where('organisation_id', $activeOrganisation->id)->whereIn('status', ['approved', 'picked_up'])->count()
                : 0;
        } else {
            $roleLabel = 'NGO Partner';
            $counters['availableFood'] = FoodDonation::where('status', 'available')
                ->where('expires_at', '>', now())
                ->count();
            $counters['pendingRequests'] = $activeOrganisation
                ? DonationRequest::where('ngo_organisation_id', $activeOrganisation->id)->where('status', 'pending')->count()
                : DonationRequest::where('requested_by', $user->id)->where('status', 'pending')->count();
        }

        $sidebarData = [
            'role' => $role,
            'roleLabel' => $roleLabel,
            'counters' => $counters,
        ];

        $request->attributes->set('sidebarData', $sidebarData);
        View::share('sidebarData', $sidebarData);

        return $next($request);
    }
}
