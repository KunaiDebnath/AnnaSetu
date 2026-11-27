@extends('master')

@section('title', 'NGO Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Header & Quick Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs uppercase tracking-wider font-bold text-gray-500">RELIEF HUB</span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    <i class="fa-solid fa-hands-holding-child text-emerald-600 text-[10px]"></i>
                    NGO Partner
                </span>
                @if($activeOrganisation && $activeOrganisation->verification_status === 'verified')
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i> Verified NGO
                    </span>
                @endif
            </div>
            <h1 class="text-3xl font-extrabold text-[#103d2e] tracking-tight">Good morning, {{ auth()->user()->name }}</h1>
            <p class="text-sm text-[#82918a] mt-1">
                Discover available food donations, submit claim requests, and coordinate hunger relief logistics.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('requests.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-white bg-[#216b50] hover:bg-[#103d2e] rounded-xl shadow-sm transition">
                <i class="fa-solid fa-magnifying-glass"></i>
                Browse Available Food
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
                        <i class="fa-solid fa-shield-check"></i> Verified Partner
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 font-semibold text-amber-700 bg-amber-100/80 px-2.5 py-1 rounded-full">
                        <i class="fa-solid fa-clock"></i> Verification Pending
                    </span>
                @endif
            </div>
        </div>
    @else
        <div class="bg-blue-50 p-4 rounded-2xl border border-blue-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-info text-blue-600 text-xl"></i>
                <div>
                    <strong class="text-sm text-blue-900">No active NGO organisation selected</strong>
                    <p class="text-xs text-blue-700 mt-0.5">Select your NGO from the sidebar or register your charity organisation.</p>
                </div>
            </div>
            <a href="{{ route('donors.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg transition shrink-0">
                Register Organisation
            </a>
        </div>
    @endif

    {{-- Metric Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Available Food Listings --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Live Food Surplus</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ sprintf('%02d', $availableDonationsCount) }}</div>
                <span class="text-xs text-[#216b50] font-medium block pt-1">
                    Ready to request nearby
                </span>
            </div>
            <div class="p-3 bg-emerald-50 text-[#216b50] rounded-xl">
                <i class="fa-solid fa-bowl-food text-xl"></i>
            </div>
        </div>

        {{-- My Total Claims --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Total Claims</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ $myRequestsCount }}</div>
                <span class="text-xs text-[#82918a] block pt-1">
                    All-time food requests
                </span>
            </div>
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                <i class="fa-solid fa-clipboard-list text-xl"></i>
            </div>
        </div>

        {{-- Pending Approval --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Pending Review</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ sprintf('%02d', $pendingRequestsCount) }}</div>
                <span class="text-xs text-amber-700 font-medium block pt-1">
                    Awaiting donor response
                </span>
            </div>
            <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                <i class="fa-solid fa-hourglass-half text-xl"></i>
            </div>
        </div>

        {{-- Approved for Pickup --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Approved for Pickup</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ sprintf('%02d', $approvedRequestsCount) }}</div>
                <span class="text-xs text-purple-700 font-semibold block pt-1">
                    Ready to collect!
                </span>
            </div>
            <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                <i class="fa-solid fa-truck-ramp-box text-xl"></i>
            </div>
        </div>
    </div>

    {{-- Available Food Listings Ready to Rescue --}}
    <div class="bg-white border border-[#dfe5df] rounded-2xl shadow-[0_2px_4px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-5 border-b border-[#dfe5df] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-lg font-bold text-[#173b30]">Surplus Food Available For Rescue</h2>
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                        {{ $availableDonationsCount }} available
                    </span>
                </div>
                <p class="text-xs text-[#82918a] mt-0.5">Claim available food donations before they expire to distribute to families in need.</p>
            </div>
            <a href="{{ route('requests.index') }}" class="text-xs font-semibold text-[#216b50] hover:underline">
                Explore all food listings →
            </a>
        </div>

        <div class="divide-y divide-[#dfe5df]">
            @forelse($availableDonations as $donation)
                @php
                    $expiresAt = \Carbon\Carbon::parse($donation->expires_at);
                    $isExpiringSoon = $expiresAt->diffInHours(now()) <= 6;
                @endphp
                <div class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-gray-50/60 transition">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="font-bold text-base text-[#173b30]">
                                {{ $donation->title }}
                            </h3>
                            <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-medium">
                                {{ $donation->food_category }}
                            </span>
                            @if($isExpiringSoon)
                                <span class="text-xs px-2 py-0.5 rounded-full bg-red-50 text-red-700 border border-red-200 font-semibold animate-pulse">
                                    <i class="fa-solid fa-clock mr-1"></i>Expiring soon!
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 mt-2 text-xs text-[#82918a]">
                            <div>
                                <span class="font-semibold text-gray-500">Donor:</span>
                                <strong class="text-[#173b30]">{{ $donation->organisation->name ?? 'Organisation' }}</strong>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-500">Quantity:</span>
                                <strong class="text-[#173b30]">{{ $donation->quantity }} {{ $donation->unit }}</strong>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-500">Expires:</span>
                                <span class="text-amber-700 font-medium">{{ $expiresAt->diffForHumans() }} ({{ $expiresAt->format('M d, H:i') }})</span>
                            </div>
                        </div>

                        <p class="text-xs text-[#82918a] mt-2 flex items-center gap-1.5">
                            <i class="fa-solid fa-location-dot text-gray-400"></i>
                            <span>{{ $donation->pickup_address }}</span>
                        </p>
                    </div>

                    <div class="shrink-0 flex items-center gap-3">
                        <a href="{{ route('requests.create', $donation) }}" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-[#216b50] hover:bg-[#103d2e] rounded-xl shadow-sm transition">
                            <i class="fa-solid fa-hand-holding-heart"></i>
                            Request Food
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-[#82918a]">
                    <i class="fa-solid fa-leaf text-4xl text-gray-300 mb-2"></i>
                    <p class="text-base font-semibold text-gray-700">No surplus food available right now</p>
                    <p class="text-xs text-gray-400 mt-1">Check back soon! Food donor businesses list new surplus food throughout the day.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- My Recent Requests Status Tracker --}}
    <div class="bg-white border border-[#dfe5df] rounded-2xl shadow-[0_2px_4px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-5 border-b border-[#dfe5df] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-[#173b30]">Your Food Requests History</h2>
                <p class="text-xs text-[#82918a] mt-0.5">Track the approval and fulfillment status of food requested by your organisation.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#dfe5df] text-[11px] font-semibold tracking-wider text-[#82918a] uppercase bg-gray-50/50">
                        <th class="py-3.5 px-6">DONATION ITEM</th>
                        <th class="py-3.5 px-6">DONOR ORGANISATION</th>
                        <th class="py-3.5 px-6">REQUESTED QTY</th>
                        <th class="py-3.5 px-6">PURPOSE</th>
                        <th class="py-3.5 px-6">DATE REQUESTED</th>
                        <th class="py-3.5 px-6 text-right">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#dfe5df] text-sm text-[#173b30]">
                    @forelse($recentRequests as $req)
                        @php
                            $statusClasses = match($req->status) {
                                'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'rejected' => 'bg-red-50 text-red-700 border-red-200',
                                default => 'bg-amber-50 text-amber-700 border-amber-200',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-4 px-6 font-bold text-[#173b30]">
                                {{ $req->donation->title ?? 'Donation' }}
                            </td>
                            <td class="py-4 px-6 text-sm text-[#173b30]">
                                {{ $req->donation->organisation->name ?? 'Donor' }}
                            </td>
                            <td class="py-4 px-6 font-semibold">
                                {{ $req->requested_quantity }} {{ $req->donation->unit ?? '' }}
                            </td>
                            <td class="py-4 px-6 text-xs text-[#82918a] max-w-xs truncate">
                                {{ $req->purpose }}
                            </td>
                            <td class="py-4 px-6 text-xs text-[#82918a]">
                                {{ $req->created_at ? $req->created_at->format('M d, Y') : '' }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusClasses }}">
                                    @if($req->status === 'approved')
                                        <i class="fa-solid fa-circle-check"></i>
                                    @elseif($req->status === 'pending')
                                        <i class="fa-solid fa-clock"></i>
                                    @else
                                        <i class="fa-solid fa-circle-xmark"></i>
                                    @endif
                                    {{ ucfirst($req->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-[#82918a]">
                                <i class="fa-solid fa-clipboard-check text-3xl text-gray-300 mb-2"></i>
                                <p class="text-sm font-semibold text-gray-700">No requests submitted yet</p>
                                <p class="text-xs text-gray-400 mt-0.5">Browse available food donations above and submit a request to get started.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
