<?php

use App\Models\DonationRequest;
use App\Models\FoodDonation;
use App\Models\Organisation;
use App\Models\User;

test('donor can view incoming requests list with summary counts', function () {
    $donorUser = User::factory()->create([
        'role' => User::ROLE_ORGANIZATION,
    ]);

    $donorOrg = Organisation::create([
        'name' => 'Sunrise Bakery',
        'type' => 'donor',
        'email' => 'contact@sunrise.com',
        'phone' => '1234567890',
        'address' => '10 Sunrise Ave',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donorUser->organisations()->attach($donorOrg->id, [
        'role' => 'admin',
        'status' => 'active',
    ]);

    $ngoUser = User::factory()->create([
        'role' => User::ROLE_NGO,
    ]);

    $ngoOrg = Organisation::create([
        'name' => 'City Shelter NGO',
        'type' => 'ngo',
        'email' => 'shelter@ngo.org',
        'phone' => '9876543210',
        'address' => '20 Relief Road',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donation = FoodDonation::create([
        'organisation_id' => $donorOrg->id,
        'created_by' => $donorUser->id,
        'title' => 'Fresh Bread Loaves',
        'food_category' => 'Bakery',
        'quantity' => 40,
        'unit' => 'loaves',
        'prepared_at' => now(),
        'expires_at' => now()->addDays(2),
        'pickup_address' => '10 Sunrise Ave',
        'storage_condition' => 'ambient',
        'status' => 'available',
    ]);

    $request = DonationRequest::create([
        'food_donation_id' => $donation->id,
        'ngo_organisation_id' => $ngoOrg->id,
        'requested_by' => $ngoUser->id,
        'requested_quantity' => 20,
        'purpose' => 'Feeding 40 individuals tonight',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($donorUser)->get(route('requests.incoming'));

    $response->assertOk();
    $response->assertViewIs('requests.incoming');
    $response->assertSee('Incoming Food Requests');
    $response->assertSee('City Shelter NGO');
    $response->assertSee('Fresh Bread Loaves');
    $response->assertSee('Feeding 40 individuals tonight');
    $response->assertSee('Awaiting Review');
});

test('donor can filter incoming requests by status', function () {
    $donorUser = User::factory()->create([
        'role' => User::ROLE_ORGANIZATION,
    ]);

    $donorOrg = Organisation::create([
        'name' => 'Metro Supermarket',
        'type' => 'donor',
        'email' => 'metro@market.com',
        'phone' => '1234567890',
        'address' => '5 Market Road',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donorUser->organisations()->attach($donorOrg->id, [
        'role' => 'admin',
        'status' => 'active',
    ]);

    $ngoOrg = Organisation::create([
        'name' => 'Hope Food Bank',
        'type' => 'ngo',
        'email' => 'hope@foodbank.org',
        'phone' => '9876543210',
        'address' => '15 Charity Lane',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donation = FoodDonation::create([
        'organisation_id' => $donorOrg->id,
        'created_by' => $donorUser->id,
        'title' => 'Apples & Oranges',
        'food_category' => 'Produce',
        'quantity' => 50,
        'unit' => 'kg',
        'prepared_at' => now(),
        'expires_at' => now()->addDays(3),
        'pickup_address' => '5 Market Road',
        'storage_condition' => 'ambient',
        'status' => 'available',
    ]);

    $req = DonationRequest::create([
        'food_donation_id' => $donation->id,
        'ngo_organisation_id' => $ngoOrg->id,
        'requested_by' => $donorUser->id,
        'requested_quantity' => 25,
        'purpose' => 'Community fruit distribution',
        'status' => 'pending',
    ]);

    // Query status=approved should not see pending claim
    $response = $this->actingAs($donorUser)->get(route('requests.incoming', ['status' => 'approved']));
    $response->assertOk();
    $response->assertSee('No requests found');

    // Query status=pending should see pending claim
    $responsePending = $this->actingAs($donorUser)->get(route('requests.incoming', ['status' => 'pending']));
    $responsePending->assertOk();
    $responsePending->assertSee('Apples & Oranges');
});

test('donor can approve a pending donation request', function () {
    $donorUser = User::factory()->create([
        'role' => User::ROLE_ORGANIZATION,
    ]);

    $donorOrg = Organisation::create([
        'name' => 'Daily Bakery',
        'type' => 'donor',
        'email' => 'daily@bakery.com',
        'phone' => '1234567890',
        'address' => '12 High St',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donorUser->organisations()->attach($donorOrg->id, [
        'role' => 'admin',
        'status' => 'active',
    ]);

    $ngoOrg = Organisation::create([
        'name' => 'Aid Society',
        'type' => 'ngo',
        'email' => 'aid@society.org',
        'phone' => '9876543210',
        'address' => '8 Aid Way',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donation = FoodDonation::create([
        'organisation_id' => $donorOrg->id,
        'created_by' => $donorUser->id,
        'title' => 'Sandwiches & Wraps',
        'food_category' => 'Cooked Food',
        'quantity' => 30,
        'unit' => 'packs',
        'prepared_at' => now(),
        'expires_at' => now()->addHours(8),
        'pickup_address' => '12 High St',
        'storage_condition' => 'chilled',
        'status' => 'available',
    ]);

    $donationRequest = DonationRequest::create([
        'food_donation_id' => $donation->id,
        'ngo_organisation_id' => $ngoOrg->id,
        'requested_by' => $donorUser->id,
        'requested_quantity' => 20,
        'purpose' => 'Immediate evening meal distribution',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($donorUser)->patch(
        route('requests.updateStatus', $donationRequest),
        ['status' => 'approved']
    );

    $response->assertRedirect();
    expect($donationRequest->fresh()->status)->toBe('approved');
    expect($donation->fresh()->status)->toBe('approved');
});

test('donor can reject a pending donation request', function () {
    $donorUser = User::factory()->create([
        'role' => User::ROLE_ORGANIZATION,
    ]);

    $donorOrg = Organisation::create([
        'name' => 'Daily Bakery 2',
        'type' => 'donor',
        'email' => 'daily2@bakery.com',
        'phone' => '1234567890',
        'address' => '12 High St',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donorUser->organisations()->attach($donorOrg->id, [
        'role' => 'admin',
        'status' => 'active',
    ]);

    $ngoOrg = Organisation::create([
        'name' => 'Aid Society 2',
        'type' => 'ngo',
        'email' => 'aid2@society.org',
        'phone' => '9876543210',
        'address' => '8 Aid Way',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donation = FoodDonation::create([
        'organisation_id' => $donorOrg->id,
        'created_by' => $donorUser->id,
        'title' => 'Pastries',
        'food_category' => 'Bakery',
        'quantity' => 15,
        'unit' => 'boxes',
        'prepared_at' => now(),
        'expires_at' => now()->addHours(6),
        'pickup_address' => '12 High St',
        'storage_condition' => 'ambient',
        'status' => 'available',
    ]);

    $donationRequest = DonationRequest::create([
        'food_donation_id' => $donation->id,
        'ngo_organisation_id' => $ngoOrg->id,
        'requested_by' => $donorUser->id,
        'requested_quantity' => 10,
        'purpose' => 'Snacks for children',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($donorUser)->patch(
        route('requests.updateStatus', $donationRequest),
        ['status' => 'rejected']
    );

    $response->assertRedirect();
    expect($donationRequest->fresh()->status)->toBe('rejected');
    expect($donation->fresh()->status)->toBe('available');
});

test('unauthorized donor cannot approve another organisation request', function () {
    $donor1 = User::factory()->create(['role' => User::ROLE_ORGANIZATION]);
    $donor2 = User::factory()->create(['role' => User::ROLE_ORGANIZATION]);

    $org1 = Organisation::create([
        'name' => 'Donor Org 1',
        'type' => 'donor',
        'email' => 'org1@donor.com',
        'phone' => '1111111111',
        'address' => '1 Street',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $org2 = Organisation::create([
        'name' => 'Donor Org 2',
        'type' => 'donor',
        'email' => 'org2@donor.com',
        'phone' => '2222222222',
        'address' => '2 Street',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donor1->organisations()->attach($org1->id, ['role' => 'admin', 'status' => 'active']);
    $donor2->organisations()->attach($org2->id, ['role' => 'admin', 'status' => 'active']);

    $ngoOrg = Organisation::create([
        'name' => 'Target NGO',
        'type' => 'ngo',
        'email' => 'target@ngo.org',
        'phone' => '3333333333',
        'address' => '3 Street',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donation = FoodDonation::create([
        'organisation_id' => $org1->id,
        'created_by' => $donor1->id,
        'title' => 'Rice & Dal Meals',
        'food_category' => 'Cooked Food',
        'quantity' => 100,
        'unit' => 'meals',
        'prepared_at' => now(),
        'expires_at' => now()->addHours(12),
        'pickup_address' => '1 Street',
        'storage_condition' => 'hot',
        'status' => 'available',
    ]);

    $donationRequest = DonationRequest::create([
        'food_donation_id' => $donation->id,
        'ngo_organisation_id' => $ngoOrg->id,
        'requested_by' => $donor1->id,
        'requested_quantity' => 50,
        'purpose' => 'Shelter food',
        'status' => 'pending',
    ]);

    // Donor 2 tries to approve Donor 1's request -> 403 Forbidden
    $response = $this->actingAs($donor2)->patch(
        route('requests.updateStatus', $donationRequest),
        ['status' => 'approved']
    );

    $response->assertForbidden();
    expect($donationRequest->fresh()->status)->toBe('pending');
});
