@extends('master')

@section('title', 'Donor Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Header & Quick Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs uppercase tracking-wider font-bold text-gray-500">DONOR DASHBOARD</span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    <i class="fa-solid fa-store text-emerald-600 text-[10px]"></i>
                    Food Donor
                </span>
                @if($activeOrganisation && $activeOrganisation->verification_status === 'verified')
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i> Verified Donor
                    </span>
                @endif
            </div>
            <h1 class="text-3xl font-extrabold text-[#103d2e] tracking-tight">Good morning, {{ auth()->user()->name }}</h1>
            <p class="text-sm text-[#82918a] mt-1">
                Manage your food surplus, review NGO claim requests, and track your hunger relief contribution.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('donations.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-[#173b30] bg-white border border-[#dfe5df] rounded-xl hover:bg-gray-50 transition shadow-sm">
                <i class="fa-solid fa-boxes-stacked text-gray-500"></i>
                My Donations
            </a>
            <a href="{{ route('donations.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-white bg-[#216b50] hover:bg-[#103d2e] rounded-xl shadow-sm transition">
                <i class="fa-solid fa-plus"></i>
                Create Donation
            </a>
        </div>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="flex items-center p-4 text-sm text-[#216b50] bg-emerald-50 border border-emerald-200 rounded-xl">
            <i class="fa-solid fa-circle-check w-5 h-5 mr-2 shrink-0 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Active Organisation Bar --}}
    @if($activeOrganisation)
        <div class="bg-gradient-to-r from-emerald-50/70 to-white p-4 rounded-2xl border border-emerald-200/80 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-[#216b50] text-white flex items-center justify-center font-bold text-sm shrink-0">
                    {{ strtoupper(substr($activeOrganisation->name, 0, 2)) }}
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <strong class="text-base text-[#103d2e]">{{ $activeOrganisation->name }}</strong>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-white border border-[#dfe5df] text-[#173b30] font-medium">
                            {{ ucfirst($activeOrganisation->type) }}
                        </span>
                    </div>
                    <p class="text-xs text-[#82918a] mt-0.5">
                        <i class="fa-solid fa-location-dot mr-1 text-gray-400"></i>
                        {{ $activeOrganisation->city }} • {{ $activeOrganisation->address }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3 text-xs text-[#82918a]">
                <span>Status:</span>
                @if($activeOrganisation->verification_status === 'verified')
                    <span class="inline-flex items-center gap-1 font-semibold text-emerald-700 bg-emerald-100/80 px-2.5 py-1 rounded-full">
                        <i class="fa-solid fa-shield-check"></i> Verified
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 font-semibold text-amber-700 bg-amber-100/80 px-2.5 py-1 rounded-full">
                        <i class="fa-solid fa-clock"></i> Verification Pending
                    </span>
                @endif
            </div>
        </div>
    @else
        <div class="bg-amber-50 p-4 rounded-2xl border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-triangle-exclamation text-amber-600 text-xl"></i>
                <div>
                    <strong class="text-sm text-amber-900">No active donor organisation selected</strong>
                    <p class="text-xs text-amber-700 mt-0.5">Register your business (restaurant, hotel, store) to start listing surplus food.</p>
                </div>
            </div>
            <a href="{{ route('donors.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-amber-700 hover:bg-amber-800 rounded-lg transition shrink-0">
                Register Organisation
            </a>
        </div>
    @endif

    {{-- Metric Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Donations --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Total Donations</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ $totalDonations }}</div>
                <span class="text-xs text-[#216b50] font-medium block pt-1">
                    {{ number_format($totalQuantityDonated, 1) }} total units donated
                </span>
            </div>
            <div class="p-3 bg-emerald-50 text-[#216b50] rounded-xl">
                <i class="fa-solid fa-hand-holding-heart text-xl"></i>
            </div>
        </div>

        {{-- Active Listings --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Active Listings</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ sprintf('%02d', $activeDonations) }}</div>
                <span class="text-xs text-blue-600 font-medium block pt-1">
                    Available for NGOs to claim
                </span>
            </div>
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                <i class="fa-solid fa-clock text-xl"></i>
            </div>
        </div>

        {{-- Pending NGO Requests --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between {{ $pendingIncomingRequestsCount > 0 ? 'ring-2 ring-amber-400/50' : '' }}">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Incoming Requests</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ sprintf('%02d', $pendingIncomingRequestsCount) }}</div>
                @if($pendingIncomingRequestsCount > 0)
                    <span class="text-xs text-amber-700 font-semibold block pt-1">
                        <i class="fa-solid fa-bell mr-1"></i>Awaiting your response
                    </span>
                @else
                    <span class="text-xs text-[#82918a] block pt-1">No requests pending</span>
                @endif
            </div>
            <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                <i class="fa-solid fa-inbox text-xl"></i>
            </div>
        </div>

        {{-- Completed Rescues --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Completed Rescues</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ sprintf('%02d', $completedDonations) }}</div>
                <span class="text-xs text-purple-700 font-medium block pt-1">
                    Successfully distributed
                </span>
            </div>
            <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                <i class="fa-solid fa-circle-check text-xl"></i>
            </div>
        </div>
    </div>

    {{-- Incoming NGO Claim Requests --}}
    <div class="bg-white border border-[#dfe5df] rounded-2xl shadow-[0_2px_4px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-5 border-b border-[#dfe5df] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-lg font-bold text-[#173b30]">Incoming NGO Claim Requests</h2>
                    @if($pendingIncomingRequestsCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                            {{ $pendingIncomingRequestsCount }} action needed
                        </span>
                    @endif
                </div>
                <p class="text-xs text-[#82918a] mt-0.5">NGOs requesting to collect your surplus food donations.</p>
            </div>
            <a href="{{ route('requests.incoming') }}" class="text-xs font-semibold text-[#216b50] hover:underline">
                View all incoming requests →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#dfe5df] text-[11px] font-semibold tracking-wider text-[#82918a] uppercase bg-gray-50/50">
                        <th class="py-3.5 px-6">REQUESTING NGO</th>
                        <th class="py-3.5 px-6">DONATION ITEM</th>
                        <th class="py-3.5 px-6">REQUESTED QTY</th>
                        <th class="py-3.5 px-6">PURPOSE</th>
                        <th class="py-3.5 px-6">STATUS</th>
                        <th class="py-3.5 px-6 text-right">ACTION</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#dfe5df] text-sm text-[#173b30]">
                    @forelse($incomingRequests as $req)
                        @php
                            $statusClasses = match($req->status) {
                                'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'rejected' => 'bg-red-50 text-red-700 border-red-200',
                                default => 'bg-amber-50 text-amber-700 border-amber-200',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-4 px-6">
                                <div class="font-bold text-[#173b30]">{{ $req->ngo->name ?? 'NGO' }}</div>
                                <p class="text-xs text-[#82918a] mt-0.5">{{ $req->requester->email ?? '' }}</p>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-semibold text-[#173b30]">{{ $req->donation->title ?? 'Donation' }}</span>
                                <p class="text-xs text-[#82918a] mt-0.5">Available: {{ $req->donation->quantity ?? 0 }} {{ $req->donation->unit ?? '' }}</p>
                            </td>
                            <td class="py-4 px-6 font-bold text-[#173b30]">
                                {{ $req->requested_quantity }} {{ $req->donation->unit ?? '' }}
                            </td>
                            <td class="py-4 px-6 text-xs text-[#82918a] max-w-xs truncate">
                                {{ $req->purpose }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $statusClasses }}">
                                    {{ ucfirst($req->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                @if($req->status === 'pending')
                                    <div class="inline-flex items-center gap-2">
                                        <form action="{{ route('requests.updateStatus', $req) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="px-3 py-1.5 text-xs font-semibold text-white bg-[#216b50] hover:bg-[#103d2e] rounded-lg transition shadow-sm">
                                                Approve
                                            </button>
                                        </form>

                                        <form action="{{ route('requests.updateStatus', $req) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="px-3 py-1.5 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                                                Reject
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-[#82918a]">Reviewed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-[#82918a]">
                                <i class="fa-regular fa-envelope-open text-3xl text-gray-300 mb-2"></i>
                                <p class="text-sm font-semibold text-gray-700">No incoming claim requests</p>
                                <p class="text-xs text-gray-400 mt-0.5">When NGOs request to pick up your food donations, they will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Your Active & Recent Food Donations --}}
    <div class="bg-white border border-[#dfe5df] rounded-2xl shadow-[0_2px_4px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-5 border-b border-[#dfe5df] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-[#173b30]">Your Food Donations</h2>
                <p class="text-xs text-[#82918a] mt-0.5">Recent surplus food batches posted by your organisation.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('donations.index') }}" class="text-xs font-semibold text-[#216b50] hover:underline">
                    View full inventory →
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#dfe5df] text-[11px] font-semibold tracking-wider text-[#82918a] uppercase bg-gray-50/50">
                        <th class="py-3.5 px-6">DONATION</th>
                        <th class="py-3.5 px-6">CATEGORY</th>
                        <th class="py-3.5 px-6">QUANTITY</th>
                        <th class="py-3.5 px-6">EXPIRES AT</th>
                        <th class="py-3.5 px-6">STATUS</th>
                        <th class="py-3.5 px-6 text-right">ACTION</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#dfe5df] text-sm text-[#173b30]">
                    @forelse($recentDonations as $donation)
                        @php
                            $words = explode(' ', trim($donation->title));
                            $initials = strtoupper(substr($words[0] ?? 'D', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                            $status = strtolower($donation->status ?? 'pending');
                            $badgeClass = match(true) {
                                str_contains($status, 'avail') => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                str_contains($status, 'request') => 'bg-amber-50 text-amber-700 border-amber-200',
                                str_contains($status, 'approved') || str_contains($status, 'complete') => 'bg-purple-50 text-purple-700 border-purple-200',
                                default => 'bg-gray-100 text-gray-700 border-gray-200',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-[#e3eae3] text-[#173b30] font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <a href="{{ route('donations.show', $donation) }}" class="font-bold text-[#173b30] hover:text-[#216b50] transition">
                                            {{ $donation->title }}
                                        </a>
                                        <p class="text-xs text-[#82918a] mt-0.5">#AS-{{ 2100 + $donation->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-xs px-2.5 py-1 rounded-md bg-gray-100 text-gray-700 font-medium">
                                    {{ $donation->food_category }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-bold text-[#173b30]">
                                {{ $donation->quantity }} {{ $donation->unit }}
                            </td>
                            <td class="py-4 px-6 text-xs text-[#82918a]">
                                <i class="fa-regular fa-clock mr-1 text-gray-400"></i>
                                {{ \Carbon\Carbon::parse($donation->expires_at)->format('M d, H:i') }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $badgeClass }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    {{ ucfirst($donation->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('donations.show', $donation) }}" class="text-xs font-semibold text-[#216b50] hover:text-[#103d2e] hover:underline">
                                    Details →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#82918a]">
                                <i class="fa-solid fa-utensils text-4xl text-gray-300 mb-2"></i>
                                <p class="text-base font-semibold text-gray-700">No food donations created yet</p>
                                <p class="text-xs text-gray-400 mt-1">Prevent food waste by publishing surplus food for local NGOs to claim.</p>
                                <a href="{{ route('donations.create') }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 text-xs font-semibold text-white bg-[#216b50] hover:bg-[#103d2e] rounded-xl transition">
                                    <i class="fa-solid fa-plus"></i> Post Surplus Food
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
