
<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6">
            Available Food Donations
        </h2>

        @if(session('success'))
            <p class="text-green-600 mb-4">
                {{ session('success') }}
            </p>
        @endif

        <div class="space-y-4">
            @forelse($donations as $donation)
                <div class="border rounded-lg p-5">
                    <h3 class="text-xl font-semibold">
                        {{ $donation->title }}
                    </h3>

                    <p>Donor: {{ $donation->organisation->name }}</p>
                    <p>Category: {{ $donation->food_category }}</p>
                    <p>Quantity: {{ $donation->quantity }} {{ $donation->unit }}</p>
                    <p>Expires: {{ $donation->expires_at }}</p>
                    <p>Location: {{ $donation->pickup_address }}</p>

                    <a href="{{ route('requests.create', $donation) }}"
                       class="inline-block mt-3 bg-green-600 text-white px-4 py-2 rounded">
                        Request Food
                    </a>
                </div>
            @empty
                <p>No available donations found.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
