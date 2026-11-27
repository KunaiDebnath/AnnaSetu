<?php

namespace App\Http\Controllers;

use App\Models\DonationRequest;
use App\Models\FoodDonation;
use Illuminate\Http\Request;

class DonationRequestController extends Controller
{
    public function index()
    {
        $donations = FoodDonation::with('organisation')
            ->where('status', 'available')
            ->where('expires_at', '>', now())
            ->latest()
            ->get();

        return view('requests.index', compact('donations'));
    }

    public function create(FoodDonation $donation)
    {
        abort_unless(
            $donation->status === 'available'
            && $donation->expires_at > now(),
            404
        );

        $organisations = auth()->user()->organisations()
            ->where('organisations.type', 'ngo')
            ->wherePivot('status', 'active')
            ->get();

        return view('requests.create', compact(
            'donation',
            'organisations'
        ));
    }

    public function store(Request $request, FoodDonation $donation)
    {
        abort_unless(
            $donation->status === 'available'
            && $donation->expires_at > now(),
            403
        );

        $data = $request->validate([
            'ngo_organisation_id' => 'required|exists:organisations,id',
            'requested_quantity' => [
                'required',
                'numeric',
                'min:0.1',
                'max:'.$donation->quantity,
            ],
            'purpose' => 'required|string|max:1000',
        ]);

        $isMember = auth()->user()->organisations()
            ->where('organisations.id', $data['ngo_organisation_id'])
            ->where('organisations.type', 'ngo')
            ->wherePivot('status', 'active')
            ->exists();

        abort_unless($isMember, 403);

        DonationRequest::create([
            'food_donation_id' => $donation->id,
            'ngo_organisation_id' => $data['ngo_organisation_id'],
            'requested_by' => auth()->id(),
            'requested_quantity' => $data['requested_quantity'],
            'purpose' => $data['purpose'],
        ]);

        return redirect()->route('requests.index')
            ->with('success', 'Donation request submitted successfully.');
    }

    public function incoming(Request $request)
    {
        $user = auth()->user();
        $activeOrg = request()->attributes->get('activeOrganisation');

        if ($user->isAdmin()) {
            $query = DonationRequest::with(['donation', 'donation.organisation', 'ngo', 'requester']);
        } elseif ($activeOrg) {
            $query = DonationRequest::with(['donation', 'ngo', 'requester'])
                ->whereHas('donation', function ($q) use ($activeOrg) {
                    $q->where('organisation_id', $activeOrg->id);
                });
        } else {
            $userOrgIds = $user->organisations()->pluck('organisations.id');
            $query = DonationRequest::with(['donation', 'ngo', 'requester'])
                ->whereHas('donation', function ($q) use ($userOrgIds) {
                    $q->whereIn('organisation_id', $userOrgIds);
                });
        }

        $counts = [
            'all' => (clone $query)->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'rejected' => (clone $query)->where('status', 'rejected')->count(),
        ];

        $currentStatus = $request->query('status', 'all');
        if (in_array($currentStatus, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $currentStatus);
        }

        $requests = $query->latest()->get();

        return view('requests.incoming', compact('requests', 'counts', 'currentStatus', 'activeOrg'));
    }

    public function updateStatus(
        Request $request,
        DonationRequest $donationRequest
    ) {
        $user = auth()->user();

        if (! $user->isAdmin()) {
            $organisationIds = $user->organisations()->pluck('organisations.id');
            abort_unless(
                $organisationIds->contains(
                    $donationRequest->donation->organisation_id
                ),
                403
            );
        }

        $data = $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        abort_unless(
            $donationRequest->status === 'pending',
            403
        );

        if ($data['status'] === 'approved') {
            abort_unless(
                $donationRequest->donation->status === 'available',
                403
            );

            abort_unless(
                $donationRequest->requested_quantity
                <= $donationRequest->donation->quantity,
                422
            );

            $donationRequest->donation->update([
                'status' => 'approved',
            ]);
        }

        $donationRequest->update([
            'status' => $data['status'],
        ]);

        return back()->with(
            'success',
            'Donation request '.$data['status'].' successfully.'
        );
    }
}
