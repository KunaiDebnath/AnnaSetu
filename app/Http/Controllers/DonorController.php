<?php

namespace App\Http\Controllers;

use App\Models\Organisation;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    public function create()
    {
        return view('donors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:organisations,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
        ]);

        $organisation = Organisation::create([
            ...$data,
            'type' => 'donor',
            'verification_status' => 'pending',
        ]);

        auth()->user()->organisations()->attach(
            $organisation->id,
            [
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        return redirect()->route('donations.index')
            ->with('success', 'Donor organisation registered successfully.');
    }
}
