<?php

namespace App\Http\Controllers;

use App\Models\FoodDonation;
use App\Models\Organisation;
use Illuminate\Http\Request;

class FoodDonationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $organisation = request()->attributes->get('activeOrganisation');

        if ($user->isAdmin()) {
            $donations = FoodDonation::with('organisation')->latest()->get();
        } elseif ($organisation) {
            $donations = FoodDonation::where(
                'organisation_id',
                $organisation->id
            )->latest()->get();
        } else {
            $userOrgIds = $user->organisations()->pluck('organisations.id');
            $donations = FoodDonation::whereIn('organisation_id', $userOrgIds)->latest()->get();
        }

        return view('donations.index', compact('donations'));
    }

    public function create()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $organisations = Organisation::where('type', 'donor')->get();
        } else {
            $organisations = $user->organisations()
                ->where('organisations.type', 'donor')
                ->wherePivot('status', 'active')
                ->get();
        }

        if ($organisations->isEmpty()) {
            abort(403, 'Only donor organisations can create donations. Please register or join a donor organisation.');
        }

        $activeOrganisation = request()->attributes->get('activeOrganisation');

        return view('donations.create', compact('organisations', 'activeOrganisation'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'organisation_id' => 'required|exists:organisations,id',
            'title' => 'required|string|max:255',
            'food_category' => 'required|string|max:100',
            'quantity' => 'required|numeric|min:0.1',
            'unit' => 'required|string|max:50',
            'prepared_at' => 'required|date',
            'expires_at' => 'required|date|after:prepared_at',
            'pickup_address' => 'required|string',
            'pickup_instructions' => 'nullable|string',
            'storage_condition' => 'required|string',
        ]);

        if (! $user->isAdmin()) {
            $isMember = $user->organisations()
                ->where('organisations.id', $data['organisation_id'])
                ->where('organisations.type', 'donor')
                ->wherePivot('status', 'active')
                ->exists();

            abort_unless($isMember, 403, 'You do not belong to this donor organisation.');
        }

        $data['created_by'] = $user->id;

        FoodDonation::create($data);

        return redirect()->route('donations.index')
            ->with('success', 'Food donation created successfully.');
    }

    public function show(FoodDonation $donation)
    {
        $user = auth()->user();
        $organisation = request()->attributes->get('activeOrganisation');

        if (! $user->isAdmin()) {
            $userOrgIds = $user->organisations()->pluck('organisations.id');
            abort_unless(
                $userOrgIds->contains($donation->organisation_id),
                403
            );
        }

        $donation->load('organisation', 'creator');

        return view('donations.show', compact('donation'));
    }
}
