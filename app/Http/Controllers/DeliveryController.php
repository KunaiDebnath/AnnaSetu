<?php

namespace App\Http\Controllers;

use App\Models\FoodDonation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeliveryController extends Controller
{
    /**
     * Display a listing of deliveries/handovers for the organisation.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        $activeOrg = request()->attributes->get('activeOrganisation');

        if ($user->isAdmin()) {
            $baseQuery = FoodDonation::with(['organisation', 'approvedRequest.ngo', 'approvedRequest.requester'])
                ->whereIn('status', ['approved', 'picked_up', 'delivered', 'completed']);
        } elseif ($activeOrg) {
            $baseQuery = FoodDonation::with(['organisation', 'approvedRequest.ngo', 'approvedRequest.requester'])
                ->where('organisation_id', $activeOrg->id)
                ->whereIn('status', ['approved', 'picked_up', 'delivered', 'completed']);
        } else {
            $userOrgIds = $user->organisations()->pluck('organisations.id');
            $baseQuery = FoodDonation::with(['organisation', 'approvedRequest.ngo', 'approvedRequest.requester'])
                ->whereIn('organisation_id', $userOrgIds)
                ->whereIn('status', ['approved', 'picked_up', 'delivered', 'completed']);
        }

        $counts = [
            'all' => (clone $baseQuery)->count(),
            'scheduled' => (clone $baseQuery)->where('status', 'approved')->count(),
            'in_transit' => (clone $baseQuery)->where('status', 'picked_up')->count(),
            'completed' => (clone $baseQuery)->whereIn('status', ['delivered', 'completed'])->count(),
            'total_quantity' => (float) (clone $baseQuery)->whereIn('status', ['delivered', 'completed'])->sum('quantity'),
        ];

        $currentStatus = $request->query('status', 'all');
        $query = clone $baseQuery;

        if ($currentStatus === 'scheduled') {
            $query->where('status', 'approved');
        } elseif ($currentStatus === 'in_transit') {
            $query->where('status', 'picked_up');
        } elseif ($currentStatus === 'completed') {
            $query->whereIn('status', ['delivered', 'completed']);
        }

        $deliveries = $query->latest()->get();

        return view('deliveries.index', compact('deliveries', 'counts', 'currentStatus', 'activeOrg'));
    }

    /**
     * Confirm handover / Mark as picked up by the NGO.
     */
    public function confirmHandover(Request $request, FoodDonation $donation): RedirectResponse
    {
        $this->authorizeDonationManagement($donation);

        abort_unless(
            $donation->status === 'approved',
            400,
            'Only approved donations ready for pickup can be marked as handed over.'
        );

        $donation->update([
            'status' => 'picked_up',
        ]);

        return back()->with(
            'success',
            "Donation '{$donation->title}' has been successfully handed over to the NGO and is now in transit."
        );
    }

    /**
     * Confirm completion / Successful delivery.
     */
    public function confirmCompletion(Request $request, FoodDonation $donation): RedirectResponse
    {
        $this->authorizeDonationManagement($donation);

        abort_unless(
            in_array($donation->status, ['picked_up', 'delivered', 'approved'], true),
            400,
            'This donation cannot be completed in its current state.'
        );

        $donation->update([
            'status' => 'completed',
        ]);

        return back()->with(
            'success',
            "Delivery for '{$donation->title}' has been confirmed and marked as completed."
        );
    }

    /**
     * View/Print Gate Pass / Delivery Slip.
     */
    public function printSlip(FoodDonation $donation): View
    {
        $this->authorizeDonationManagement($donation);

        $donation->load(['organisation', 'approvedRequest.ngo', 'approvedRequest.requester']);

        return view('deliveries.slip', compact('donation'));
    }

    /**
     * Verify that the authenticated user belongs to the donor organisation owning this donation or is an admin.
     */
    protected function authorizeDonationManagement(FoodDonation $donation): void
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return;
        }

        $userOrgIds = $user->organisations()->pluck('organisations.id');

        abort_unless(
            $userOrgIds->contains($donation->organisation_id),
            403,
            'You do not have permission to manage deliveries for this organisation.'
        );
    }
}
