@extends('master')

@section('title', 'Deliveries & Handovers')

@section('content')
<div class="space-y-6">

    {{-- Top Heading & Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs uppercase tracking-wider font-semibold text-[#82918a]">DISPATCH & LOGISTICS</span>
                @if($activeOrg)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <i class="fa-solid fa-store text-emerald-600 text-[10px]"></i>
                        {{ $activeOrg->name }}
                    </span>
                @endif
            </div>
            <h1 class="text-3xl font-extrabold text-[#103d2e] tracking-tight">Food Deliveries & Handovers</h1>
            <p class="text-sm text-[#82918a] mt-1">Coordinate collection with partner NGOs, verify pickup security, and track food packages to final delivery.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('requests.incoming') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-[#173b30] bg-white border border-[#dfe5df] rounded-xl hover:bg-gray-50 transition shadow-sm">
                <i class="fa-solid fa-clipboard-list text-gray-500"></i>
                Review Requests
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
        {{-- Scheduled Pickups --}}
        <a href="{{ route('deliveries.index', ['status' => 'scheduled']) }}" class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between hover:border-amber-400 transition {{ $counts['scheduled'] > 0 ? 'ring-2 ring-amber-400/50' : '' }}">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Awaiting Pickup</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ sprintf('%02d', $counts['scheduled']) }}</div>
                @if($counts['scheduled'] > 0)
                    <span class="text-xs text-amber-700 font-semibold block pt-1">
                        <i class="fa-solid fa-clock mr-1"></i>Ready for collection
                    </span>
                @else
                    <span class="text-xs text-[#82918a] block pt-1">No pickups waiting</span>
                @endif
            </div>
            <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                <i class="fa-solid fa-boxes-packing text-xl"></i>
            </div>
        </a>

        {{-- In Transit --}}
        <a href="{{ route('deliveries.index', ['status' => 'in_transit']) }}" class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between hover:border-blue-400 transition">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">In Transit</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ sprintf('%02d', $counts['in_transit']) }}</div>
                <span class="text-xs text-blue-700 font-medium block pt-1">
                    En route to shelters
                </span>
            </div>
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                <i class="fa-solid fa-truck-fast text-xl"></i>
            </div>
        </a>

        {{-- Completed Rescues --}}
        <a href="{{ route('deliveries.index', ['status' => 'completed']) }}" class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between hover:border-[#216b50] transition">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Completed Rescues</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ sprintf('%02d', $counts['completed']) }}</div>
                <span class="text-xs text-emerald-700 font-medium block pt-1">
                    Delivered successfully
                </span>
            </div>
            <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                <i class="fa-solid fa-circle-check text-xl"></i>
            </div>
        </a>

        {{-- Total Food Rescued --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Food Rescued</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ number_format($counts['total_quantity'], 1) }}</div>
                <span class="text-xs text-purple-700 font-medium block pt-1">
                    Total units fulfilled
                </span>
            </div>
            <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                <i class="fa-solid fa-hand-holding-heart text-xl"></i>
            </div>
        </div>
    </div>

    {{-- Main Deliveries Card --}}
    <div class="bg-white border border-[#dfe5df] rounded-2xl shadow-[0_2px_4px_rgba(0,0,0,0.02)] overflow-hidden">

        {{-- Filter Tabs Toolbar --}}
        <div class="p-4 border-b border-[#dfe5df] flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-1.5 overflow-x-auto text-sm">
                <a href="{{ route('deliveries.index', ['status' => 'all']) }}"
                   class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $currentStatus === 'all' ? 'bg-[#216b50] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                    <span>All Deliveries</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentStatus === 'all' ? 'bg-white/20 text-white' : 'bg-gray-200 text-gray-700' }}">{{ $counts['all'] }}</span>
                </a>

                <a href="{{ route('deliveries.index', ['status' => 'scheduled']) }}"
                   class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $currentStatus === 'scheduled' ? 'bg-amber-500 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                    <span>Awaiting Pickup</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentStatus === 'scheduled' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">{{ $counts['scheduled'] }}</span>
                </a>

                <a href="{{ route('deliveries.index', ['status' => 'in_transit']) }}"
                   class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $currentStatus === 'in_transit' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                    <span>In Transit</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentStatus === 'in_transit' ? 'bg-white/20 text-white' : 'bg-blue-100 text-blue-800' }}">{{ $counts['in_transit'] }}</span>
                </a>

                <a href="{{ route('deliveries.index', ['status' => 'completed']) }}"
                   class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $currentStatus === 'completed' ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                    <span>Completed</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentStatus === 'completed' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">{{ $counts['completed'] }}</span>
                </a>
            </div>

            <div class="text-xs text-[#82918a]">
                Showing <strong>{{ $deliveries->count() }}</strong> delivery package(s)
            </div>
        </div>

        {{-- Delivery Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#dfe5df] text-[11px] font-semibold tracking-wider text-[#82918a] uppercase bg-gray-50/50">
                        <th class="py-3.5 px-6">FOOD DONATION</th>
                        <th class="py-3.5 px-6">COLLECTING NGO</th>
                        <th class="py-3.5 px-6">PICKUP LOCATION</th>
                        <th class="py-3.5 px-6">STORAGE & SAFETY</th>
                        <th class="py-3.5 px-6">STATUS</th>
                        <th class="py-3.5 px-6 text-right">HANDOVER ACTION</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#dfe5df] text-sm text-[#173b30]">
                    @forelse($deliveries as $item)
                        @php
                            $approvedReq = $item->approvedRequest;
                            $ngo = $approvedReq?->ngo;
                            $ngoInitials = strtoupper(substr($ngo->name ?? 'N', 0, 2));

                            $status = strtolower($item->status);
                            $badgeClass = match($status) {
                                'approved' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'picked_up' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'completed', 'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                default => 'bg-gray-100 text-gray-700 border-gray-200',
                            };
                            $statusLabel = match($status) {
                                'approved' => 'Awaiting Pickup',
                                'picked_up' => 'In Transit',
                                'delivered', 'completed' => 'Delivered',
                                default => ucfirst($status),
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            {{-- Donation Details --}}
                            <td class="py-4 px-6">
                                <div>
                                    <span class="font-bold text-[#173b30]">{{ $item->title }}</span>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-[11px] px-2 py-0.5 rounded bg-gray-100 text-gray-700 font-medium">
                                            {{ $item->food_category }}
                                        </span>
                                        <span class="text-xs font-semibold text-[#103d2e]">
                                            {{ $item->quantity }} {{ $item->unit }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-[#82918a] mt-1 font-mono">#AS-DEL-{{ 2100 + $item->id }}</p>
                                </div>
                            </td>

                            {{-- NGO Details --}}
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#216b50] font-bold text-xs flex items-center justify-center shrink-0 border border-emerald-200">
                                        {{ $ngoInitials }}
                                    </div>
                                    <div>
                                        <strong class="text-sm text-[#173b30]">{{ $ngo->name ?? 'Partner NGO' }}</strong>
                                        <p class="text-xs text-[#82918a] mt-0.5">{{ $approvedReq?->requester->email ?? '' }}</p>
                                        @if(!empty($ngo?->phone))
                                            <a href="tel:{{ $ngo->phone }}" class="text-[11px] text-[#216b50] hover:underline flex items-center gap-1 mt-0.5">
                                                <i class="fa-solid fa-phone text-xs"></i>
                                                {{ $ngo->phone }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Pickup Location --}}
                            <td class="py-4 px-6 text-xs text-[#82918a] max-w-xs">
                                <div class="flex items-start gap-1.5 text-gray-700">
                                    <i class="fa-solid fa-location-dot text-gray-400 mt-0.5 shrink-0"></i>
                                    <span class="truncate">{{ $item->pickup_address }}</span>
                                </div>
                                @if(!empty($item->pickup_instructions))
                                    <p class="text-[11px] text-gray-500 mt-1 italic">Note: {{ $item->pickup_instructions }}</p>
                                @endif
                            </td>

                            {{-- Storage & Safety --}}
                            <td class="py-4 px-6 text-xs">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md font-medium text-gray-700 bg-gray-100 border border-gray-200">
                                    <i class="fa-solid fa-snowflake text-[10px] text-blue-500"></i>
                                    {{ ucfirst($item->storage_condition ?? 'ambient') }}
                                </span>
                                <div class="text-[11px] text-[#82918a] mt-1">
                                    Expires: {{ \Carbon\Carbon::parse($item->expires_at)->format('M d, H:i') }}
                                </div>
                            </td>

                            {{-- Status Badge --}}
                            <td class="py-4 px-6 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                    @if($status === 'approved')
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    @elseif($status === 'picked_up')
                                        <i class="fa-solid fa-truck-fast text-[11px]"></i>
                                    @else
                                        <i class="fa-solid fa-circle-check text-[11px]"></i>
                                    @endif
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            {{-- Action Buttons --}}
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    {{-- Gate Pass Slip --}}
                                    <a href="{{ route('deliveries.slip', $item) }}" target="_blank"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-gray-700 bg-gray-50 border border-[#dfe5df] rounded-lg hover:bg-gray-100 transition shadow-sm"
                                       title="Print Gate Pass">
                                        <i class="fa-solid fa-receipt text-gray-500"></i>
                                        <span>Gate Pass</span>
                                    </a>

                                    @if($status === 'approved')
                                        {{-- Confirm Handover Form --}}
                                        <form action="{{ route('deliveries.handover', $item) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Confirm that the NGO driver has arrived and received this food batch?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-[#216b50] hover:bg-[#103d2e] rounded-lg transition shadow-sm">
                                                <i class="fa-solid fa-check-double"></i>
                                                Confirm Handover
                                            </button>
                                        </form>
                                    @elseif($status === 'picked_up')
                                        {{-- Mark Completed Form --}}
                                        <form action="{{ route('deliveries.complete', $item) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Mark this delivery as successfully completed?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition shadow-sm">
                                                <i class="fa-solid fa-circle-check"></i>
                                                Mark Completed
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-emerald-700 font-semibold px-2 py-1 bg-emerald-50 rounded-lg">
                                            <i class="fa-solid fa-check"></i> Fulfilled
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#82918a]">
                                <div class="w-12 h-12 mx-auto rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mb-3">
                                    <i class="fa-solid fa-truck text-2xl"></i>
                                </div>
                                <p class="text-base font-semibold text-gray-700">No deliveries in this section</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    @if($currentStatus !== 'all')
                                        There are currently no deliveries with status "{{ $currentStatus }}".
                                    @else
                                        When you approve claim requests from NGOs, they will appear here ready for collection and dispatch.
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
