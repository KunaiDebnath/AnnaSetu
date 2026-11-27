@extends('master')

@section('title', 'Create Food Donation')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <p class="text-xs uppercase tracking-wider font-semibold text-[#82918a] mb-1">DONATION MANAGEMENT</p>
            <h1 class="text-3xl font-extrabold text-[#103d2e] tracking-tight">Create Food Donation</h1>
            <p class="text-sm text-[#82918a] mt-1">List surplus food to connect with partner rescue organizations.</p>
        </div>
        <a href="{{ route('donations.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-[#173b30] bg-white border border-[#dfe5df] rounded-xl hover:bg-gray-50 transition shadow-sm">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to list
        </a>
    </div>

    {{-- Error Alert --}}
    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 rounded-2xl text-red-700 text-sm">
            <div class="font-bold mb-1">Please fix the following issues:</div>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Card --}}
    <div class="bg-white border border-[#dfe5df] rounded-2xl p-6 sm:p-8 shadow-[0_2px_4px_rgba(0,0,0,0.02)]">
        <form action="{{ route('donations.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Basic Information --}}
            <div>
                <h2 class="text-sm font-semibold text-[#103d2e] uppercase tracking-wider mb-4 pb-2 border-b border-[#dfe5df]">
                    Basic Details
                </h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Organisation --}}
                    <div class="sm:col-span-2">
                        <label for="organisation_id" class="block text-xs font-semibold text-[#173b30] uppercase tracking-wider mb-1.5">
                            Organisation <span class="text-red-500">*</span>
                        </label>
                        <select name="organisation_id" id="organisation_id" required
                                class="w-full border border-[#dfe5df] rounded-xl px-3.5 py-2.5 text-sm text-[#173b30] bg-white focus:outline-none focus:ring-1 focus:ring-[#216b50]">
                            <option value="">Select Organisation</option>
                            @foreach($organisations as $organisation)
                                <option value="{{ $organisation->id }}" {{ old('organisation_id', $activeOrganisation?->id ?? '') == $organisation->id ? 'selected' : '' }}>
                                    {{ $organisation->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Donation Title --}}
                    <div>
                        <label for="title" class="block text-xs font-semibold text-[#173b30] uppercase tracking-wider mb-1.5">
                            Donation Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" id="title" placeholder="e.g., Fresh vegetable meals"
                               value="{{ old('title') }}" required
                                class="w-full border border-[#dfe5df] rounded-xl px-3.5 py-2.5 text-sm text-[#173b30] focus:outline-none focus:ring-1 focus:ring-[#216b50]">
                    </div>

                    {{-- Food Category --}}
                    <div>
                        <label for="food_category" class="block text-xs font-semibold text-[#173b30] uppercase tracking-wider mb-1.5">
                            Food Category <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="food_category" id="food_category" placeholder="e.g., Cooked Food, Bakery, Packaged"
                               value="{{ old('food_category') }}" required
                               class="w-full border border-[#dfe5df] rounded-xl px-3.5 py-2.5 text-sm text-[#173b30] focus:outline-none focus:ring-1 focus:ring-[#216b50]">
                    </div>

                    {{-- Quantity --}}
                    <div>
                        <label for="quantity" class="block text-xs font-semibold text-[#173b30] uppercase tracking-wider mb-1.5">
                            Quantity <span class="text-red-500">*</span>
                        </label>
                        <input type="number" step="0.01" name="quantity" id="quantity" placeholder="e.g., 50"
                               value="{{ old('quantity') }}" required
                               class="w-full border border-[#dfe5df] rounded-xl px-3.5 py-2.5 text-sm text-[#173b30] focus:outline-none focus:ring-1 focus:ring-[#216b50]">
                    </div>

                    {{-- Unit --}}
                    <div>
                        <label for="unit" class="block text-xs font-semibold text-[#173b30] uppercase tracking-wider mb-1.5">
                            Unit <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="unit" id="unit" placeholder="e.g., kg, portions, boxes"
                               value="{{ old('unit') }}" required
                               class="w-full border border-[#dfe5df] rounded-xl px-3.5 py-2.5 text-sm text-[#173b30] focus:outline-none focus:ring-1 focus:ring-[#216b50]">
                    </div>
                </div>
            </div>

            {{-- Timing & Storage --}}
            <div>
                <h2 class="text-sm font-semibold text-[#103d2e] uppercase tracking-wider mb-4 pb-2 border-b border-[#dfe5df]">
                    Timing & Preservation
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    {{-- Prepared At --}}
                    <div>
                        <label for="prepared_at" class="block text-xs font-semibold text-[#173b30] uppercase tracking-wider mb-1.5">
                            Prepared At <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local" name="prepared_at" id="prepared_at"
                               value="{{ old('prepared_at') }}" required
                               class="w-full border border-[#dfe5df] rounded-xl px-3.5 py-2.5 text-sm text-[#173b30] bg-white focus:outline-none focus:ring-1 focus:ring-[#216b50]">
                    </div>

                    {{-- Expires At --}}
                    <div>
                        <label for="expires_at" class="block text-xs font-semibold text-[#173b30] uppercase tracking-wider mb-1.5">
                            Expires At <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local" name="expires_at" id="expires_at"
                               value="{{ old('expires_at') }}" required
                               class="w-full border border-[#dfe5df] rounded-xl px-3.5 py-2.5 text-sm text-[#173b30] bg-white focus:outline-none focus:ring-1 focus:ring-[#216b50]">
                    </div>

                    {{-- Storage Condition --}}
                    <div>
                        <label for="storage_condition" class="block text-xs font-semibold text-[#173b30] uppercase tracking-wider mb-1.5">
                            Storage Condition <span class="text-red-500">*</span>
                        </label>
                        <select name="storage_condition" id="storage_condition" required
                                class="w-full border border-[#dfe5df] rounded-xl px-3.5 py-2.5 text-sm text-[#173b30] bg-white focus:outline-none focus:ring-1 focus:ring-[#216b50]">
                            <option value="ambient" {{ old('storage_condition') == 'ambient' ? 'selected' : '' }}>Ambient</option>
                            <option value="refrigerated" {{ old('storage_condition') == 'refrigerated' ? 'selected' : '' }}>Refrigerated</option>
                            <option value="frozen" {{ old('storage_condition') == 'frozen' ? 'selected' : '' }}>Frozen</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Pickup Logistics --}}
            <div>
                <h2 class="text-sm font-semibold text-[#103d2e] uppercase tracking-wider mb-4 pb-2 border-b border-[#dfe5df]">
                    Pickup Logistics
                </h2>

                <div class="space-y-4">
                    {{-- Pickup Address --}}
                    <div>
                        <label for="pickup_address" class="block text-xs font-semibold text-[#173b30] uppercase tracking-wider mb-1.5">
                            Pickup Address <span class="text-red-500">*</span>
                        </label>
                        <textarea name="pickup_address" id="pickup_address" rows="3"
                                  placeholder="Full pickup street address, landmark, building, city"
                                  required
                                  class="w-full border border-[#dfe5df] rounded-xl px-3.5 py-2.5 text-sm text-[#173b30] focus:outline-none focus:ring-1 focus:ring-[#216b50]">{{ old('pickup_address') }}</textarea>
                    </div>

                    {{-- Pickup Instructions --}}
                    <div>
                        <label for="pickup_instructions" class="block text-xs font-semibold text-[#173b30] uppercase tracking-wider mb-1.5">
                            Pickup Instructions <span class="text-gray-400 font-normal">(Optional)</span>
                        </label>
                        <textarea name="pickup_instructions" id="pickup_instructions" rows="2"
                                  placeholder="e.g., Ring service bell at loading dock gate #2"
                                  class="w-full border border-[#dfe5df] rounded-xl px-3.5 py-2.5 text-sm text-[#173b30] focus:outline-none focus:ring-1 focus:ring-[#216b50]">{{ old('pickup_instructions') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Form Submission Actions --}}
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#dfe5df]">
                <a href="{{ route('donations.index') }}" class="px-5 py-2.5 text-sm font-semibold text-[#173b30] bg-white border border-[#dfe5df] rounded-xl hover:bg-gray-50 transition shadow-sm">
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-[#216b50] hover:bg-[#103d2e] rounded-xl shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Submit Donation
                </button>
            </div>

        </form>
    </div>

</div>
@endsection