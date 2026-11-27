@extends('master')

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Header & Platform Status --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs uppercase tracking-wider font-bold text-gray-500">SYSTEM CONTROL</span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                    <i class="fa-solid fa-shield-halved text-amber-600 text-[10px]"></i>
                    Admin Mode
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Network Operational
                </span>
            </div>
            <h1 class="text-3xl font-extrabold text-[#103d2e] tracking-tight">Platform Administration</h1>
            <p class="text-sm text-[#82918a] mt-1">Real-time overview of the AnnaSetu food rescue network, verification queue, and platform operations.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="#pending-verifications" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-[#173b30] bg-white border border-[#dfe5df] rounded-xl hover:bg-gray-50 transition shadow-sm">
                <i class="fa-solid fa-list-check text-gray-500"></i>
                Review Queue ({{ $pendingOrganisationsCount }})
            </a>
            <a href="{{ route('donations.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-white bg-[#216b50] hover:bg-[#103d2e] rounded-xl shadow-sm transition">
                <i class="fa-solid fa-hand-holding-heart"></i>
                All Donations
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

    {{-- Top Metric Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Organisations --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Total Organisations</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ $totalOrganisations }}</div>
                <span class="text-xs text-[#82918a] block pt-1">
                    {{ $donorsCount }} Donors • {{ $ngosCount }} NGOs • {{ $volunteersCount }} Volunteers
                </span>
            </div>
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                <i class="fa-solid fa-building text-xl"></i>
            </div>
        </div>

        {{-- Pending Verifications --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between {{ $pendingOrganisationsCount > 0 ? 'ring-2 ring-amber-400/50' : '' }}">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Pending Verifications</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ sprintf('%02d', $pendingOrganisationsCount) }}</div>
                @if($pendingOrganisationsCount > 0)
                    <span class="text-xs text-amber-700 font-semibold block pt-1">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i>Action required
                    </span>
                @else
                    <span class="text-xs text-emerald-600 font-medium block pt-1">
                        <i class="fa-solid fa-check mr-1"></i>All verified
                    </span>
                @endif
            </div>
            <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                <i class="fa-solid fa-certificate text-xl"></i>
            </div>
        </div>

        {{-- Network Food Donations --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Network Donations</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ $totalDonationsCount }}</div>
                <span class="text-xs text-[#216b50] font-medium block pt-1">
                    {{ $availableDonationsCount }} available now • {{ $completedDonationsCount }} fulfilled
                </span>
            </div>
            <div class="p-3 bg-emerald-50 text-[#216b50] rounded-xl">
                <i class="fa-solid fa-hand-holding-heart text-xl"></i>
            </div>
        </div>

        {{-- Registered Users & Activity --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Platform Users</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ $totalUsersCount }}</div>
                <span class="text-xs text-[#82918a] block pt-1">
                    {{ $totalRequestsCount }} total requests handled
                </span>
            </div>
            <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                <i class="fa-solid fa-users text-xl"></i>
            </div>
        </div>
    </div>

    {{-- Pending Organisations Verification Table --}}
    <div id="pending-verifications" class="bg-white border border-[#dfe5df] rounded-2xl shadow-[0_2px_4px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-5 border-b border-[#dfe5df] flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gradient-to-r from-amber-50/40 to-transparent">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-lg font-bold text-[#173b30]">Organisations Awaiting Verification</h2>
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                        {{ $pendingOrganisationsCount }} pending
                    </span>
                </div>
                <p class="text-xs text-[#82918a] mt-0.5">Approve newly registered donors and NGOs to enable food donations and claims.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#dfe5df] text-[11px] font-semibold tracking-wider text-[#82918a] uppercase bg-gray-50/50">
                        <th class="py-3.5 px-6">ORGANISATION</th>
                        <th class="py-3.5 px-6">TYPE</th>
                        <th class="py-3.5 px-6">LOCATION</th>
                        <th class="py-3.5 px-6">CONTACT</th>
                        <th class="py-3.5 px-6">REGISTERED</th>
                        <th class="py-3.5 px-6 text-right">ACTION</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#dfe5df] text-sm text-[#173b30]">
                    @forelse($pendingOrganisations as $org)
                        @php
                            $words = explode(' ', trim($org->name));
                            $initials = strtoupper(substr($words[0] ?? 'O', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                            $typeClass = match($org->type) {
                                'donor' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'ngo' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                default => 'bg-purple-50 text-purple-700 border-purple-200',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-[#e3eae3] text-[#173b30] font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-[#173b30]">{{ $org->name }}</span>
                                        <p class="text-xs text-[#82918a] mt-0.5">ID: #ORG-{{ $org->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $typeClass }}">
                                    {{ ucfirst($org->type) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-xs text-[#82918a]">
                                <span class="text-[#173b30] font-medium">{{ $org->city }}</span>
                                <p class="truncate max-w-xs">{{ $org->address }}</p>
                            </td>
                            <td class="py-4 px-6 text-xs text-[#82918a]">
                                <p class="text-[#173b30]">{{ $org->email }}</p>
                                <p>{{ $org->phone }}</p>
                            </td>
                            <td class="py-4 px-6 text-xs text-[#82918a]">
                                {{ $org->created_at ? $org->created_at->diffForHumans() : 'N/A' }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <form action="{{ route('organisations.verify', $org) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-[#216b50] hover:bg-[#103d2e] rounded-lg transition shadow-sm">
                                        <i class="fa-solid fa-check"></i>
                                        Verify & Approve
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-[#82918a]">
                                <div class="w-12 h-12 mx-auto rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-2">
                                    <i class="fa-solid fa-circle-check text-xl"></i>
                                </div>
                                <p class="text-sm font-semibold text-gray-700">Verification Queue Clear</p>
                                <p class="text-xs text-gray-400 mt-0.5">All registered organisations have been reviewed and verified.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Two Column: Recent Donations & Recent Requests --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Recent Network Donations --}}
        <div class="bg-white border border-[#dfe5df] rounded-2xl shadow-[0_2px_4px_rgba(0,0,0,0.02)] overflow-hidden">
            <div class="p-5 border-b border-[#dfe5df] flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-[#173b30]">Latest Network Donations</h2>
                    <p class="text-xs text-[#82918a] mt-0.5">Active food surplus posted across all donor businesses.</p>
                </div>
                <a href="{{ route('donations.index') }}" class="text-xs font-semibold text-[#216b50] hover:underline">
                    View all
                </a>
            </div>

            <div class="divide-y divide-[#dfe5df]">
                @forelse($recentDonations as $donation)
                    <div class="p-4 flex items-center justify-between gap-3 hover:bg-gray-50/60 transition">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('donations.show', $donation) }}" class="font-bold text-sm text-[#173b30] hover:text-[#216b50] truncate">
                                    {{ $donation->title }}
                                </a>
                                <span class="text-xs px-2 py-0.5 rounded bg-gray-100 text-gray-700 shrink-0">
                                    {{ $donation->food_category }}
                                </span>
                            </div>
                            <p class="text-xs text-[#82918a] mt-1">
                                By <strong class="text-[#173b30]">{{ $donation->organisation->name ?? 'Organisation' }}</strong> • {{ $donation->quantity }} {{ $donation->unit }}
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                {{ ucfirst($donation->status) }}
                            </span>
                            <span class="block text-[11px] text-[#82918a] mt-1">
                                {{ $donation->created_at ? $donation->created_at->diffForHumans() : '' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-[#82918a] text-xs">
                        No food donations recorded on the platform yet.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Donation Requests --}}
        <div class="bg-white border border-[#dfe5df] rounded-2xl shadow-[0_2px_4px_rgba(0,0,0,0.02)] overflow-hidden">
            <div class="p-5 border-b border-[#dfe5df] flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-[#173b30]">Latest Food Claims & Requests</h2>
                    <p class="text-xs text-[#82918a] mt-0.5">Demands submitted by NGOs to rescue available food.</p>
                </div>
                <a href="{{ route('requests.incoming') }}" class="text-xs font-semibold text-[#216b50] hover:underline">
                    View all
                </a>
            </div>

            <div class="divide-y divide-[#dfe5df]">
                @forelse($recentRequests as $req)
                    <div class="p-4 flex items-center justify-between gap-3 hover:bg-gray-50/60 transition">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-sm text-[#173b30] truncate">
                                    {{ $req->donation->title ?? 'Donation' }}
                                </span>
                                <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100 shrink-0">
                                    {{ $req->requested_quantity }} qty
                                </span>
                            </div>
                            <p class="text-xs text-[#82918a] mt-1">
                                Requested by <strong class="text-[#173b30]">{{ $req->ngo->name ?? 'NGO' }}</strong>
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            @php
                                $statusBadge = match($req->status) {
                                    'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'rejected' => 'bg-red-50 text-red-700 border-red-200',
                                    default => 'bg-amber-50 text-amber-700 border-amber-200',
                                };
                            @endphp
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium border {{ $statusBadge }}">
                                {{ ucfirst($req->status) }}
                            </span>
                            <span class="block text-[11px] text-[#82918a] mt-1">
                                {{ $req->created_at ? $req->created_at->diffForHumans() : '' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-[#82918a] text-xs">
                        No food requests submitted yet.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Platform Ecosystem Summary --}}
    <div class="bg-white p-6 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)]">
        <h3 class="text-sm font-bold text-[#173b30] uppercase tracking-wider mb-4">AnnaSetu Network Distribution</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 bg-gray-50 rounded-xl border border-[#dfe5df]">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-[#82918a]">Donors & Businesses</span>
                    <span class="text-sm font-bold text-[#173b30]">{{ $donorsCount }}</span>
                </div>
                <div class="w-full bg-gray-200 h-2 rounded-full overflow-hidden">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $totalOrganisations > 0 ? ($donorsCount / $totalOrganisations) * 100 : 0 }}%"></div>
                </div>
            </div>

            <div class="p-4 bg-gray-50 rounded-xl border border-[#dfe5df]">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-[#82918a]">NGOs & Food Banks</span>
                    <span class="text-sm font-bold text-[#173b30]">{{ $ngosCount }}</span>
                </div>
                <div class="w-full bg-gray-200 h-2 rounded-full overflow-hidden">
                    <div class="bg-emerald-600 h-2 rounded-full" style="width: {{ $totalOrganisations > 0 ? ($ngosCount / $totalOrganisations) * 100 : 0 }}%"></div>
                </div>
            </div>

            <div class="p-4 bg-gray-50 rounded-xl border border-[#dfe5df]">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-[#82918a]">Volunteer Groups</span>
                    <span class="text-sm font-bold text-[#173b30]">{{ $volunteersCount }}</span>
                </div>
                <div class="w-full bg-gray-200 h-2 rounded-full overflow-hidden">
                    <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $totalOrganisations > 0 ? ($volunteersCount / $totalOrganisations) * 100 : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
