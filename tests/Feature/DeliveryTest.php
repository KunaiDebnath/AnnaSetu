<?php

use App\Models\DonationRequest;
use App\Models\FoodDonation;
use App\Models\Organisation;
use App\Models\User;

test('donor can view deliveries page with summary stats', function () {
    $donorUser = User::factory()->create([
        'role' => User::ROLE_ORGANIZATION,
    ]);

    $donorOrg = Organisation::create([
        'name' => 'Royal Caterers',
        'type' => 'donor',
        'email' => 'royal@caterers.com',
        'phone' => '1234567890',
        'address' => '50 Banquet Road',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donorUser->organisations()->attach($donorOrg->id, [
        'role' => 'admin',
        'status' => 'active',
    ]);

    $ngoOrg = Organisation::create([
        'name' => 'Feed The Hungry',
        'type' => 'ngo',
        'email' => 'feed@hungry.org',
        'phone' => '9876543210',
        'address' => '10 Care St',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donation = FoodDonation::create([
        'organisation_id' => $donorOrg->id,
        'created_by' => $donorUser->id,
        'title' => 'Rice & Biryani Trays',
        'food_category' => 'Cooked Food',
        'quantity' => 60,
        'unit' => 'kg',
        'prepared_at' => now(),
        'expires_at' => now()->addHours(6),
        'pickup_address' => '50 Banquet Road',
        'storage_condition' => 'hot',
        'status' => 'approved',
    ]);

    DonationRequest::create([
        'food_donation_id' => $donation->id,
        'ngo_organisation_id' => $ngoOrg->id,
        'requested_by' => $donorUser->id,
        'requested_quantity' => 60,
        'purpose' => 'Feeding 150 community members',
        'status' => 'approved',
    ]);

    $response = $this->actingAs($donorUser)->get(route('deliveries.index'));

    $response->assertOk();
    $response->assertViewIs('deliveries.index');
    $response->assertSee('Food Deliveries & Handovers', false);
    $response->assertSee('Biryani Trays');
    $response->assertSee('Feed The Hungry');
    $response->assertSee('Confirm Handover');
    $response->assertSee('Gate Pass');
});

test('donor can filter deliveries by status', function () {
    $donorUser = User::factory()->create([
        'role' => User::ROLE_ORGANIZATION,
    ]);

    $donorOrg = Organisation::create([
        'name' => 'Grand Hotel',
        'type' => 'donor',
        'email' => 'grand@hotel.com',
        'phone' => '1234567890',
        'address' => '1 Palace Road',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donorUser->organisations()->attach($donorOrg->id, [
        'role' => 'admin',
        'status' => 'active',
    ]);

    $ngoOrg = Organisation::create([
        'name' => 'Kindness Kitchen',
        'type' => 'ngo',
        'email' => 'kindness@kitchen.org',
        'phone' => '9876543210',
        'address' => '22 Hope Lane',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donation = FoodDonation::create([
        'organisation_id' => $donorOrg->id,
        'created_by' => $donorUser->id,
        'title' => 'Fresh Bread & Buns',
        'food_category' => 'Bakery',
        'quantity' => 30,
        'unit' => 'packs',
        'prepared_at' => now(),
        'expires_at' => now()->addDays(2),
        'pickup_address' => '1 Palace Road',
        'storage_condition' => 'ambient',
        'status' => 'approved',
    ]);

    DonationRequest::create([
        'food_donation_id' => $donation->id,
        'ngo_organisation_id' => $ngoOrg->id,
        'requested_by' => $donorUser->id,
        'requested_quantity' => 30,
        'purpose' => 'Breakfast packs',
        'status' => 'approved',
    ]);

    // Query status=completed should not see approved donation
    $response = $this->actingAs($donorUser)->get(route('deliveries.index', ['status' => 'completed']));
    $response->assertOk();
    $response->assertSee('No deliveries in this section');

    // Query status=scheduled should see approved donation
    $responseScheduled = $this->actingAs($donorUser)->get(route('deliveries.index', ['status' => 'scheduled']));
    $responseScheduled->assertOk();
    $responseScheduled->assertSee('Fresh Bread & Buns');
});

test('donor can confirm handover of approved donation', function () {
    $donorUser = User::factory()->create([
        'role' => User::ROLE_ORGANIZATION,
    ]);

    $donorOrg = Organisation::create([
        'name' => 'City Cafe',
        'type' => 'donor',
        'email' => 'city@cafe.com',
        'phone' => '1234567890',
        'address' => '15 Cafe Street',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donorUser->organisations()->attach($donorOrg->id, [
        'role' => 'admin',
        'status' => 'active',
    ]);

    $donation = FoodDonation::create([
        'organisation_id' => $donorOrg->id,
        'created_by' => $donorUser->id,
        'title' => 'Packaged Sandwiches',
        'food_category' => 'Cooked Food',
        'quantity' => 20,
        'unit' => 'boxes',
        'prepared_at' => now(),
        'expires_at' => now()->addHours(8),
        'pickup_address' => '15 Cafe Street',
        'storage_condition' => 'chilled',
        'status' => 'approved',
    ]);

    $response = $this->actingAs($donorUser)->patch(route('deliveries.handover', $donation));

    $response->assertRedirect();
    expect($donation->fresh()->status)->toBe('picked_up');
});

test('donor can mark in-transit delivery as completed', function () {
    $donorUser = User::factory()->create([
        'role' => User::ROLE_ORGANIZATION,
    ]);

    $donorOrg = Organisation::create([
        'name' => 'City Cafe 2',
        'type' => 'donor',
        'email' => 'city2@cafe.com',
        'phone' => '1234567890',
        'address' => '15 Cafe Street',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donorUser->organisations()->attach($donorOrg->id, [
        'role' => 'admin',
        'status' => 'active',
    ]);

    $donation = FoodDonation::create([
        'organisation_id' => $donorOrg->id,
        'created_by' => $donorUser->id,
        'title' => 'Pasta Trays',
        'food_category' => 'Cooked Food',
        'quantity' => 15,
        'unit' => 'kg',
        'prepared_at' => now(),
        'expires_at' => now()->addHours(5),
        'pickup_address' => '15 Cafe Street',
        'storage_condition' => 'hot',
        'status' => 'picked_up',
    ]);

    $response = $this->actingAs($donorUser)->patch(route('deliveries.complete', $donation));

    $response->assertRedirect();
    expect($donation->fresh()->status)->toBe('completed');
});

test('donor can view gate pass slip', function () {
    $donorUser = User::factory()->create([
        'role' => User::ROLE_ORGANIZATION,
    ]);

    $donorOrg = Organisation::create([
        'name' => 'Prime Supermarket',
        'type' => 'donor',
        'email' => 'prime@market.com',
        'phone' => '1234567890',
        'address' => '33 Retail Hub',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donorUser->organisations()->attach($donorOrg->id, [
        'role' => 'admin',
        'status' => 'active',
    ]);

    $donation = FoodDonation::create([
        'organisation_id' => $donorOrg->id,
        'created_by' => $donorUser->id,
        'title' => 'Vegetable Crates',
        'food_category' => 'Produce',
        'quantity' => 100,
        'unit' => 'kg',
        'prepared_at' => now(),
        'expires_at' => now()->addDays(2),
        'pickup_address' => '33 Retail Hub',
        'storage_condition' => 'ambient',
        'status' => 'approved',
    ]);

    $response = $this->actingAs($donorUser)->get(route('deliveries.slip', $donation));

    $response->assertOk();
    $response->assertSee('Official Dispatch Manifest & Gate Pass', false);
    $response->assertSee('Vegetable Crates');
    $response->assertSee('Prime Supermarket');
});

test('unauthorized user cannot manage another organisation delivery', function () {
    $donor1 = User::factory()->create(['role' => User::ROLE_ORGANIZATION]);
    $donor2 = User::factory()->create(['role' => User::ROLE_ORGANIZATION]);

    $org1 = Organisation::create([
        'name' => 'Org 1',
        'type' => 'donor',
        'email' => 'org1@mail.com',
        'phone' => '1111111111',
        'address' => '1 Way',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $org2 = Organisation::create([
        'name' => 'Org 2',
        'type' => 'donor',
        'email' => 'org2@mail.com',
        'phone' => '2222222222',
        'address' => '2 Way',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donor1->organisations()->attach($org1->id, ['role' => 'admin', 'status' => 'active']);
    $donor2->organisations()->attach($org2->id, ['role' => 'admin', 'status' => 'active']);

    $donation = FoodDonation::create([
        'organisation_id' => $org1->id,
        'created_by' => $donor1->id,
        'title' => 'Food Item',
        'food_category' => 'Produce',
        'quantity' => 10,
        'unit' => 'kg',
        'prepared_at' => now(),
        'expires_at' => now()->addDays(1),
        'pickup_address' => '1 Way',
        'storage_condition' => 'ambient',
        'status' => 'approved',
    ]);

    $response = $this->actingAs($donor2)->patch(route('deliveries.handover', $donation));

    $response->assertForbidden();
    expect($donation->fresh()->status)->toBe('approved');
});
