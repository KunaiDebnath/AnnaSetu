@extends('master')

@section('title', $donation->title . ' - Donation Details')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Breadcrumb & Action Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-wider font-semibold text-[#82918a] mb-1">DONATION DETAILS</p>
            <h1 class="text-3xl font-extrabold text-[#103d2e] tracking-tight">{{ $donation->title }}</h1>
            <p class="text-sm text-[#82918a] mt-1">Reference: #AS-{{ 2100 + $donation->id }}</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('donations.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-[#173b30] bg-white border border-[#dfe5df] rounded-xl hover:bg-gray-50 transition shadow-sm">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Donations
            </a>
            @if(strtolower($donation->status) === 'available')
                <a href="{{ route('requests.create', $donation) }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-[#216b50] hover:bg-[#103d2e] rounded-xl shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Request Food
                </a>
            @endif
        </div>
    </div>

    @php
        $words = explode(' ', trim($donation->title));
        $initials = strtoupper(substr($words[0] ?? 'D', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));

        $status = strtolower($donation->status ?? 'pending');
        $statusClasses = match(true) {
            str_contains($status, 'avail') || str_contains($status, 'active') => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            str_contains($status, 'request') => 'bg-orange-50 text-orange-700 border-orange-200',
            str_contains($status, 'transit') => 'bg-blue-50 text-blue-700 border-blue-200',
            str_contains($status, 'complete') => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            default => 'bg-gray-100 text-gray-700 border-gray-200'
        };
    @endphp

    {{-- Main Overview Card --}}
    <div class="bg-white border border-[#dfe5df] rounded-2xl p-6 sm:p-8 shadow-[0_2px_4px_rgba(0,0,0,0.02)] space-y-8">
        
        {{-- Card Top Banner --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-[#dfe5df] gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-[#e3eae3] text-[#173b30] font-bold text-base flex items-center justify-center shrink-0 shadow-inner">
                    {{ $initials }}
                </div>
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#82918a]">Listed Organisation</span>
                    <h2 class="text-xl font-bold text-[#173b30]">{{ $donation->organisation->name ?? 'N/A' }}</h2>
                </div>
            </div>

            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold border {{ $statusClasses }}">
                    <span class="w-2 h-2 rounded-full bg-current"></span>
                    {{ ucfirst($donation->status) }}
                </span>
            </div>
        </div>

        {{-- Section: Food & Allocation Details --}}
        <div>
            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#82918a] mb-4">Item Specifications</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="p-4 rounded-xl bg-gray-50/70 border border-[#dfe5df]">
                    <span class="text-xs text-[#82918a] block">Food Category</span>
                    <span class="text-base font-bold text-[#173b30] mt-1 block">{{ $donation->food_category }}</span>
                </div>
                <div class="p-4 rounded-xl bg-gray-50/70 border border-[#dfe5df]">
                    <span class="text-xs text-[#82918a] block">Quantity Available</span>
                    <span class="text-base font-bold text-[#173b30] mt-1 block">{{ $donation->quantity }} {{ $donation->unit }}</span>
                </div>
                <div class="p-4 rounded-xl bg-gray-50/70 border border-[#dfe5df]">
                    <span class="text-xs text-[#82918a] block">Storage Condition</span>
                    <span class="text-base font-bold text-[#173b30] mt-1 block capitalize">{{ $donation->storage_condition }}</span>
                </div>
            </div>
        </div>

        {{-- Section: Timing & Expiry --}}
        <div>
            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#82918a] mb-4">Timeline & Freshness</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="flex items-start gap-3 p-4 rounded-xl border border-[#dfe5df]">
                    <div class="p-2.5 bg-blue-50 text-blue-600 rounded-xl shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xs text-[#82918a] block">Prepared At</span>
                        <span class="text-sm font-semibold text-[#173b30] mt-0.5 block">
                            {{ $donation->prepared_at ? \Carbon\Carbon::parse($donation->prepared_at)->format('d M Y, h:i A') : 'N/A' }}
                        </span>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-4 rounded-xl border border-[#dfe5df]">
                    <div class="p-2.5 bg-amber-50 text-amber-600 rounded-xl shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xs text-[#82918a] block">Expires At</span>
                        <span class="text-sm font-semibold text-[#173b30] mt-0.5 block">
                            {{ $donation->expires_at ? \Carbon\Carbon::parse($donation->expires_at)->format('d M Y, h:i A') : 'N/A' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section: Pickup Address & Instructions --}}
        <div>
            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#82918a] mb-4">Pickup Logistics</h3>
            <div class="p-4 rounded-xl border border-[#dfe5df] bg-gray-50/40 space-y-3">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-gray-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <div>
                        <span class="text-xs font-semibold text-[#82918a] uppercase block">Pickup Address</span>
                        <p class="text-sm text-[#173b30] font-medium mt-0.5 leading-relaxed">
                            {{ $donation->pickup_address }}
                        </p>
                    </div>
                </div>

                @if(!empty($donation->pickup_instructions))
                    <div class="pt-3 border-t border-[#dfe5df] flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <span class="text-xs font-semibold text-[#82918a] uppercase block">Special Instructions</span>
                            <p class="text-sm text-gray-600 mt-0.5 leading-relaxed">
                                {{ $donation->pickup_instructions }}
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>

</div>
@endsection