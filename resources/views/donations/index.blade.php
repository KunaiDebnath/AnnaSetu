@extends('master') {{-- Update to your master layout file path if different (e.g. 'layouts.master') --}}

@section('title', 'My donations')

@section('content')
<div class="space-y-6">

    {{-- Top Heading & Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-wider font-semibold text-gray-500 mb-1">DONATION MANAGEMENT</p>
            <h1 class="text-3xl font-extrabold text-[#103d2e] tracking-tight">My donations</h1>
            <p class="text-sm text-[#82918a] mt-1">Create, manage and track every donation from pickup to delivery.</p>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-[#173b30] bg-white border border-[#dfe5df] rounded-xl hover:bg-gray-50 transition shadow-sm">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                Export
            </button>
            <a href="{{ route('donations.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-white bg-[#216b50] hover:bg-[#103d2e] rounded-xl shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create donation
            </a>
        </div>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="flex items-center p-4 text-sm text-[#216b50] bg-emerald-50 border border-emerald-200 rounded-xl">
            <svg class="w-5 h-5 mr-2 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Metric Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Donations --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Total donations</span>
                <div class="text-3xl font-bold text-[#173b30]">{{ $donations->count() }}</div>
                <span class="text-xs text-[#82918a] block pt-1">All time</span>
            </div>
            <div class="p-3 bg-emerald-50 text-[#216b50] rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                </svg>
            </div>
        </div>

        {{-- Active now --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Active now</span>
                <div class="text-3xl font-bold text-[#173b30]">
                    {{ sprintf('%02d', $donations->where('status', '!=', 'Completed')->count()) }}
                </div>
                <span class="text-xs text-[#216b50] font-medium block pt-1">+2 this week</span>
            </div>
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- Pending requests --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Pending requests</span>
                <div class="text-3xl font-bold text-[#173b30]">
                    {{ sprintf('%02d', $donations->where('status', 'Pending')->count()) }}
                </div>
                <span class="text-xs text-amber-700 font-medium block pt-1">Review needed</span>
            </div>
            <div class="p-3 bg-orange-50 text-orange-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
        </div>

        {{-- Completed --}}
        <div class="bg-white p-5 rounded-2xl border border-[#dfe5df] shadow-[0_2px_4px_rgba(0,0,0,0.02)] flex items-start justify-between">
            <div class="space-y-1">
                <span class="text-xs font-medium text-[#82918a]">Completed</span>
                <div class="text-3xl font-bold text-[#173b30]">
                    {{ sprintf('%02d', $donations->where('status', 'Completed')->count()) }}
                </div>
                <span class="text-xs text-[#82918a] block pt-1">Rescued successfully</span>
            </div>
            <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Main Table Card --}}
    <div class="bg-white border border-[#dfe5df] rounded-2xl shadow-[0_2px_4px_rgba(0,0,0,0.02)] overflow-hidden">
        
        {{-- Filters & Search Toolbar --}}
        <div class="p-4 border-b border-[#dfe5df] flex flex-col md:flex-row md:items-center justify-between gap-4">
            {{-- Status Tabs --}}
            <div class="flex items-center gap-1 overflow-x-auto text-sm">
                <button class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 text-[#103d2e] font-semibold">
                    <span>All</span>
                    <span class="px-1.5 py-0.2 bg-emerald-100 text-xs rounded-full">{{ $donations->count() }}</span>
                </button>
                <button class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[#82918a] hover:bg-gray-100 font-medium">
                    <span>Active</span>
                </button>
                <button class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[#82918a] hover:bg-gray-100 font-medium">
                    <span>Requested</span>
                </button>
                <button class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[#82918a] hover:bg-gray-100 font-medium">
                    <span>Completed</span>
                </button>
            </div>

            {{-- Search & Controls --}}
            <div class="flex items-center gap-3">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input type="text" placeholder="Search donations" class="pl-9 pr-3 py-1.5 text-xs sm:text-sm border border-[#dfe5df] rounded-xl focus:outline-none focus:ring-1 focus:ring-[#216b50] w-48 lg:w-60">
                </div>

                <div class="relative">
                    <button class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs sm:text-sm border border-[#dfe5df] rounded-xl text-[#173b30] hover:bg-gray-50">
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        <span>All categories</span>
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>

                <button class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs sm:text-sm border border-[#dfe5df] rounded-xl text-[#173b30] hover:bg-gray-50">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
                    </svg>
                    <span>Newest first</span>
                </button>
            </div>
        </div>

        {{-- Table Content --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#dfe5df] text-[11px] font-semibold tracking-wider text-[#82918a] uppercase bg-gray-50/50">
                        <th class="py-3.5 px-6">DONATION</th>
                        <th class="py-3.5 px-6">QUANTITY</th>
                        <th class="py-3.5 px-6">PICKUP LOCATION</th>
                        <th class="py-3.5 px-6">ORGANISATION</th>
                        <th class="py-3.5 px-6">STATUS</th>
                        <th class="py-3.5 px-6 text-right">ACTION</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#dfe5df] text-sm text-[#173b30]">
                    @forelse($donations as $donation)
                        @php
                            // Derive avatar initials from title
                            $words = explode(' ', trim($donation->title));
                            $initials = strtoupper(substr($words[0] ?? 'D', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                            
                            // Color mapping for status badges
                            $status = strtolower($donation->status ?? 'pending');
                            $statusClasses = match(true) {
                                str_contains($status, 'avail') || str_contains($status, 'active') => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                str_contains($status, 'request') => 'bg-orange-50 text-orange-700 border-orange-200',
                                str_contains($status, 'transit') => 'bg-blue-50 text-blue-700 border-blue-200',
                                str_contains($status, 'complete') => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                default => 'bg-gray-100 text-gray-700 border-gray-200'
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            {{-- Donation Title & Code --}}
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

                            {{-- Quantity --}}
                            <td class="py-4 px-6 font-bold">
                                {{ $donation->quantity }} {{ $donation->unit }}
                            </td>

                            {{-- Pickup Location / Timeline Placeholder --}}
                            <td class="py-4 px-6 text-[#82918a] text-xs">
                                <span class="flex items-center gap-1.5 text-gray-600">
                                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $donation->pickup_location ?? 'Bengaluru' }}
                                </span>
                            </td>

                            {{-- Organisation --}}
                            <td class="py-4 px-6 text-sm text-[#173b30]">
                                {{ $donation->organisation->name ?? 'N/A' }}
                            </td>

                            {{-- Status Badge --}}
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border {{ $statusClasses }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    {{ ucfirst($donation->status) }}
                                </span>
                            </td>

                            {{-- Action Links --}}
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('donations.show', $donation) }}" class="text-xs font-semibold text-[#216b50] hover:text-[#103d2e] hover:underline">
                                        View
                                    </a>
                                    <span class="text-gray-300">•</span>
                                    <button type="button" class="text-gray-400 hover:text-gray-600 p-1">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#82918a]">
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                <p class="text-base font-semibold text-gray-600">No donations found</p>
                                <p class="text-xs text-gray-400 mt-1">Get started by creating your first donation record.</p>
                                <a href="{{ route('donations.create') }}" class="inline-block mt-4 px-4 py-2 text-xs font-semibold text-white bg-[#216b50] rounded-lg">
                                    + Create donation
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