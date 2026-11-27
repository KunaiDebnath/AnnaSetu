@extends('master')

@section('title', 'Incoming Requests')

@section('content')
<div class="space-y-6">

    {{-- Top Heading & Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs uppercase tracking-wider font-semibold text-[#82918a]">DONOR WORKSPACE</span>
                @if($activeOrg)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <i class="fa-solid fa-store text-emerald-600 text-[10px]"></i>
                        {{ $activeOrg->name }}
                    </span>
                @endif
            </div>
            <h1 class="text-3xl font-extrabold text-[#103d2e] tracking-tight">Incoming Food Requests</h1>
            <p class="text-sm text-[#82918a] mt-1">Review claim requests from verified NGOs, reserve food packages, and coordinate pickup logistics.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('donations.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-[#173b30] bg-white border border-[#dfe5df] rounded-xl hover:bg-gray-50 transition shadow-sm">
                <i class="fa-solid fa-boxes-stacked text-gray-500"></i>
                My Donations
            </a>
            <a href="{{ route('donations.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-white bg-[#216b50] hover:bg-[#103d2e] rounded-xl shadow-sm transition">
                <i class="fa-solid fa-plus"></i>
                New Donation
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
        {{-- Total Requests --}}
        <a href="{{ route('requests.incoming', ['status' => 'all']) }}" class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between hover:border-[#216b50] transition">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Total Requests</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ $counts['all'] }}</div>
                <span class="text-xs text-[#82918a] block pt-1">All incoming claims</span>
            </div>
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                <i class="fa-solid fa-clipboard-list text-xl"></i>
            </div>
        </a>

        {{-- Pending Requests --}}
        <a href="{{ route('requests.incoming', ['status' => 'pending']) }}" class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between hover:border-amber-400 transition {{ $counts['pending'] > 0 ? 'ring-2 ring-amber-400/50' : '' }}">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Awaiting Review</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ sprintf('%02d', $counts['pending']) }}</div>
                @if($counts['pending'] > 0)
                    <span class="text-xs text-amber-700 font-semibold block pt-1">
                        <i class="fa-solid fa-bell mr-1"></i>Action needed
                    </span>
                @else
                    <span class="text-xs text-[#82918a] block pt-1">Inbox cleared</span>
                @endif
            </div>
            <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                <i class="fa-solid fa-hourglass-half text-xl"></i>
            </div>
        </a>

        {{-- Approved Requests --}}
        <a href="{{ route('requests.incoming', ['status' => 'approved']) }}" class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between hover:border-[#216b50] transition">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Approved for Pickup</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ sprintf('%02d', $counts['approved']) }}</div>
                <span class="text-xs text-emerald-700 font-medium block pt-1">Ready for handover</span>
            </div>
            <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                <i class="fa-solid fa-truck-ramp-box text-xl"></i>
            </div>
        </a>

        {{-- Rejected Requests --}}
        <a href="{{ route('requests.incoming', ['status' => 'rejected']) }}" class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between hover:border-gray-400 transition">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Declined</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ sprintf('%02d', $counts['rejected']) }}</div>
                <span class="text-xs text-[#82918a] block pt-1">Unavailable / Rejected</span>
            </div>
            <div class="p-3 bg-gray-100 text-gray-600 rounded-xl">
                <i class="fa-solid fa-ban text-xl"></i>
            </div>
        </a>
    </div>

    {{-- Main Table Card --}}
    <div class="bg-white border border-[#dfe5df] rounded-2xl shadow-[0_2px_4px_rgba(0,0,0,0.02)] overflow-hidden">

        {{-- Filter Tabs Toolbar --}}
        <div class="p-4 border-b border-[#dfe5df] flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-1.5 overflow-x-auto text-sm">
                <a href="{{ route('requests.incoming', ['status' => 'all']) }}"
                   class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $currentStatus === 'all' ? 'bg-[#216b50] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                    <span>All Claims</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentStatus === 'all' ? 'bg-white/20 text-white' : 'bg-gray-200 text-gray-700' }}">{{ $counts['all'] }}</span>
                </a>

                <a href="{{ route('requests.incoming', ['status' => 'pending']) }}"
                   class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $currentStatus === 'pending' ? 'bg-amber-500 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                    <span>Pending</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentStatus === 'pending' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">{{ $counts['pending'] }}</span>
                </a>

                <a href="{{ route('requests.incoming', ['status' => 'approved']) }}"
                   class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $currentStatus === 'approved' ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                    <span>Approved</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentStatus === 'approved' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">{{ $counts['approved'] }}</span>
                </a>

                <a href="{{ route('requests.incoming', ['status' => 'rejected']) }}"
                   class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $currentStatus === 'rejected' ? 'bg-gray-700 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                    <span>Declined</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentStatus === 'rejected' ? 'bg-white/20 text-white' : 'bg-gray-200 text-gray-700' }}">{{ $counts['rejected'] }}</span>
                </a>
            </div>

            <div class="text-xs text-[#82918a]">
                Showing <strong>{{ $requests->count() }}</strong> request(s)
            </div>
        </div>

        {{-- Table Content --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#dfe5df] text-[11px] font-semibold tracking-wider text-[#82918a] uppercase bg-gray-50/50">
                        <th class="py-3.5 px-6">REQUESTING NGO</th>
                        <th class="py-3.5 px-6">FOOD DONATION</th>
                        <th class="py-3.5 px-6">REQUESTED QTY</th>
                        <th class="py-3.5 px-6">PURPOSE / PLAN</th>
                        <th class="py-3.5 px-6">TIMING</th>
                        <th class="py-3.5 px-6">STATUS</th>
                        <th class="py-3.5 px-6 text-right">ACTION</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#dfe5df] text-sm text-[#173b30]">
                    @forelse($requests as $req)
                        @php
                            $words = explode(' ', trim($req->ngo->name ?? 'N G O'));
                            $initials = strtoupper(substr($words[0] ?? 'N', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                            $status = strtolower($req->status ?? 'pending');
                            $badgeClass = match($status) {
                                'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'rejected' => 'bg-red-50 text-red-700 border-red-200',
                                default => 'bg-amber-50 text-amber-700 border-amber-200',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            {{-- NGO info --}}
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#216b50] font-bold text-xs flex items-center justify-center shrink-0 border border-emerald-200">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-[#173b30]">{{ $req->ngo->name ?? 'NGO' }}</div>
                                        <p class="text-xs text-[#82918a] mt-0.5">{{ $req->requester->email ?? '' }}</p>
                                        @if(!empty($req->ngo->phone))
                                            <p class="text-[11px] text-gray-500"><i class="fa-solid fa-phone text-gray-400 mr-1"></i>{{ $req->ngo->phone }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Donation Item --}}
                            <td class="py-4 px-6">
                                <div>
                                    <span class="font-bold text-[#173b30]">{{ $req->donation->title ?? 'Food Donation' }}</span>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-[11px] px-2 py-0.5 rounded bg-gray-100 text-gray-700 font-medium">
                                            {{ $req->donation->food_category ?? 'General' }}
                                        </span>
                                        <span class="text-xs text-[#82918a]">Total: {{ $req->donation->quantity ?? 0 }} {{ $req->donation->unit ?? '' }}</span>
                                    </div>
                                </div>
                            </td>

                            {{-- Requested Quantity --}}
                            <td class="py-4 px-6 font-bold text-[#173b30]">
                                <span class="text-base text-[#103d2e]">{{ $req->requested_quantity }}</span>
                                <span class="text-xs font-normal text-gray-500">{{ $req->donation->unit ?? '' }}</span>
                            </td>

                            {{-- Purpose --}}
                            <td class="py-4 px-6 text-xs text-[#82918a] max-w-xs">
                                <p class="line-clamp-2 text-gray-700" title="{{ $req->purpose }}">{{ $req->purpose }}</p>
                            </td>

                            {{-- Timing --}}
                            <td class="py-4 px-6 text-xs text-[#82918a] whitespace-nowrap">
                                <div>{{ $req->created_at ? $req->created_at->diffForHumans() : 'N/A' }}</div>
                                <div class="text-[11px] text-gray-400 mt-0.5">{{ $req->created_at ? $req->created_at->format('M d, H:i') : '' }}</div>
                            </td>

                            {{-- Status Badge --}}
                            <td class="py-4 px-6 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border {{ $badgeClass }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    {{ ucfirst($req->status) }}
                                </span>
                            </td>

                            {{-- Action Buttons --}}
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                @if($req->status === 'pending')
                                    <div class="inline-flex items-center gap-2">
                                        {{-- Approve Form --}}
                                        <form action="{{ route('requests.updateStatus', $req) }}" method="POST" class="inline" onsubmit="return confirm('Approve this request and reserve the food for pickup?');">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-[#216b50] hover:bg-[#103d2e] rounded-lg transition shadow-sm">
                                                <i class="fa-solid fa-check"></i>
                                                Approve
                                            </button>
                                        </form>

                                        {{-- Reject Form --}}
                                        <form action="{{ route('requests.updateStatus', $req) }}" method="POST" class="inline" onsubmit="return confirm('Decline this request?');">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 rounded-lg transition border border-red-200">
                                                <i class="fa-solid fa-xmark"></i>
                                                Decline
                                            </button>
                                        </form>
                                    </div>
                                @elseif($req->status === 'approved')
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200">
                                        <i class="fa-solid fa-truck"></i> Ready for Pickup
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">Declined</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-[#82918a]">
                                <div class="w-12 h-12 mx-auto rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mb-3">
                                    <i class="fa-regular fa-envelope-open text-2xl"></i>
                                </div>
                                <p class="text-base font-semibold text-gray-700">No requests found</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    @if($currentStatus !== 'all')
                                        There are no {{ $currentStatus }} requests at the moment.
                                    @else
                                        When partner NGOs submit claim requests for your donations, they will appear here.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
