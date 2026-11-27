
<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">

        <h2 class="text-2xl font-bold mb-6">
            Request Food Donation
        </h2>

        <div class="border rounded p-4 mb-6">
            <h3 class="font-semibold">{{ $donation->title }}</h3>
            <p>Available: {{ $donation->quantity }} {{ $donation->unit }}</p>
            <p>Donor: {{ $donation->organisation->name }}</p>
        </div>

        @if($errors->any())
            <div class="text-red-600 mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('requests.store', $donation) }}"
              method="POST" class="space-y-4">

            @csrf

            <label class="block font-medium">
                Select NGO
            </label>

            <select name="ngo_organisation_id"
                    required class="w-full border rounded p-2">
                <option value="">Select Organisation</option>

                @foreach($organisations as $organisation)
                    <option value="{{ $organisation->id }}">
                        {{ $organisation->name }}
                    </option>
                @endforeach
            </select>

            <input type="number"
                   name="requested_quantity"
                   step="0.01"
                   min="0.1"
                   max="{{ $donation->quantity }}"
                   placeholder="Requested Quantity"
                   required
                   class="w-full border rounded p-2">

            <textarea name="purpose"
                      placeholder="Purpose of food request"
                      required
                      class="w-full border rounded p-2"></textarea>

            <button type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded">
                Submit Request
            </button>
        </form>
    </div>
</x-app-layout>
