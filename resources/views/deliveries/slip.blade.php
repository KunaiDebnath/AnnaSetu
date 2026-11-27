<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gate Pass #AS-DEL-{{ 2100 + $donation->id }} | AnnaSetu</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100 p-6 font-sans text-gray-800">

    {{-- Top Action Bar (hidden when printing) --}}
    <div class="max-w-3xl mx-auto mb-4 flex items-center justify-between no-print">
        <a href="{{ route('deliveries.index') }}" class="text-sm font-semibold text-gray-600 hover:text-black">
            ← Back to Deliveries
        </a>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="px-4 py-2 bg-[#216b50] hover:bg-[#103d2e] text-white text-sm font-semibold rounded-xl shadow transition">
                🖨️ Print Gate Pass
            </button>
        </div>
    </div>

    {{-- Printable Gate Pass Card --}}
    <div class="max-w-3xl mx-auto bg-white border border-gray-300 rounded-2xl p-8 shadow-sm">
        
        {{-- Header --}}
        <div class="flex items-start justify-between border-b border-gray-200 pb-6 mb-6">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-2xl font-black text-[#103d2e]">AnnaSetu</span>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200">FOOD RESCUE</span>
                </div>
                <p class="text-xs text-gray-500 uppercase tracking-wider mt-1">Official Dispatch Manifest & Gate Pass</p>
            </div>
            <div class="text-right">
                <div class="font-mono text-lg font-bold text-gray-800">#AS-DEL-{{ 2100 + $donation->id }}</div>
                <div class="text-xs text-gray-500">Date: {{ now()->format('M d, Y • H:i') }}</div>
                <span class="inline-block mt-1 text-xs font-semibold px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200 uppercase">
                    Status: {{ ucfirst($donation->status) }}
                </span>
            </div>
        </div>

        {{-- Parties: Donor & NGO --}}
        <div class="grid grid-cols-2 gap-6 p-4 bg-gray-50 rounded-xl border border-gray-200 mb-6 text-sm">
            {{-- Donor --}}
            <div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Dispatched By (Donor):</span>
                <div class="font-bold text-base text-[#103d2e] mt-1">{{ $donation->organisation->name ?? 'Donor Business' }}</div>
                <p class="text-xs text-gray-600 mt-1">{{ $donation->pickup_address }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Contact: {{ $donation->organisation->phone ?? 'N/A' }} • {{ $donation->organisation->email ?? '' }}</p>
            </div>

            {{-- Recipient NGO --}}
            <div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Collected By (NGO Partner):</span>
                <div class="font-bold text-base text-[#103d2e] mt-1">{{ $donation->approvedRequest?->ngo->name ?? 'Verified NGO' }}</div>
                <p class="text-xs text-gray-600 mt-1">Representative: {{ $donation->approvedRequest?->requester->name ?? 'N/A' }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Phone: {{ $donation->approvedRequest?->ngo->phone ?? 'N/A' }}</p>
            </div>
        </div>

        {{-- Food Details Table --}}
        <div class="border border-gray-200 rounded-xl overflow-hidden mb-6">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-100 text-xs font-bold text-gray-600 uppercase tracking-wider border-b border-gray-200">
                    <tr>
                        <th class="py-3 px-4">Food Description</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Quantity</th>
                        <th class="py-3 px-4">Storage Condition</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr>
                        <td class="py-3.5 px-4 font-bold text-gray-800">
                            {{ $donation->title }}
                            @if(!empty($donation->pickup_instructions))
                                <p class="text-xs font-normal text-gray-500 mt-0.5">{{ $donation->pickup_instructions }}</p>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-gray-600">{{ $donation->food_category }}</td>
                        <td class="py-3.5 px-4 font-bold text-[#103d2e] text-base">{{ $donation->quantity }} {{ $donation->unit }}</td>
                        <td class="py-3.5 px-4 text-gray-600">{{ ucfirst($donation->storage_condition) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Preservation & Safety Timestamps --}}
        <div class="grid grid-cols-2 gap-4 text-xs text-gray-600 mb-6 p-4 bg-gray-50 rounded-xl border border-gray-200">
            <div>
                <span class="font-bold text-gray-700">Prepared Time:</span>
                {{ \Carbon\Carbon::parse($donation->prepared_at)->format('M d, Y • H:i') }}
            </div>
            <div>
                <span class="font-bold text-gray-700">Consume Before (Expiry):</span>
                <span class="text-red-700 font-semibold">{{ \Carbon\Carbon::parse($donation->expires_at)->format('M d, Y • H:i') }}</span>
            </div>
        </div>

        {{-- Food Safety Legal Agreement --}}
        <div class="text-[11px] text-gray-500 border border-gray-200 rounded-xl p-3 mb-8 bg-gray-50 leading-relaxed">
            <strong>Food Safety Transfer Acknowledgement:</strong>
            The donor organisation confirms this surplus food was safely prepared and stored in accordance with food preservation guidelines. Upon sign-off, custody is transferred to the designated NGO partner for immediate, hygienic transport and consumption prior to expiry.
        </div>

        {{-- Signatures --}}
        <div class="grid grid-cols-2 gap-12 pt-6 border-t border-gray-200">
            <div>
                <div class="h-16 border-b border-dashed border-gray-400"></div>
                <p class="text-xs font-bold text-gray-700 mt-2">Donor Dispatcher Signature</p>
                <p class="text-[11px] text-gray-400">Name / Date</p>
            </div>
            <div>
                <div class="h-16 border-b border-dashed border-gray-400"></div>
                <p class="text-xs font-bold text-gray-700 mt-2">NGO Collector Signature</p>
                <p class="text-[11px] text-gray-400">Driver / Vehicle No.</p>
            </div>
        </div>

    </div>

</body>
</html>
