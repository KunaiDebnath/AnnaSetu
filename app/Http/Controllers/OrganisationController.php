<?php

namespace App\Http\Controllers;

use App\Models\Organisation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrganisationController extends Controller
{
    /**
     * Switch the user's active organisation.
     */
    public function switch(Request $request): RedirectResponse
    {
        $request->validate([
            'organisation_id' => 'required|exists:organisations,id',
        ]);

        $organisation = auth()->user()->organisations()
            ->where('organisations.id', $request->organisation_id)
            ->wherePivot('status', 'active')
            ->first();

        if (! $organisation) {
            abort(403, 'You do not belong to this organisation.');
        }

        session([
            'active_organisation_id' => $organisation->id,
        ]);

        return back()->with(
            'success',
            'Organisation switched successfully.'
        );
    }

    /**
     * Verify an organisation (Admin only).
     */
    public function verify(Request $request, Organisation $organisation): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $organisation->update([
            'verification_status' => 'verified',
            'verified_by' => auth()->id(),
        ]);

        return back()->with(
            'success',
            "Organisation '{$organisation->name}' verified successfully."
        );
    }
}
