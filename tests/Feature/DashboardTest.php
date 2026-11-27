<?php

use App\Models\Organisation;
use App\Models\User;

test('unauthenticated users are redirected to login', function () {
    $response = $this->get('/dashboard');

    $response->assertRedirect('/login');
});

test('admin user sees the admin dashboard', function () {
    $admin = User::factory()->create([
        'role' => User::ROLE_ADMIN,
    ]);

    Organisation::create([
        'name' => 'Pending Bakery',
        'type' => 'donor',
        'email' => 'pending@bakery.com',
        'phone' => '1234567890',
        'address' => '123 Market St',
        'city' => 'Bengaluru',
        'verification_status' => 'pending',
    ]);

    $response = $this->actingAs($admin)->get('/dashboard');

    $response->assertOk();
    $response->assertViewIs('dashboards.admin');
    $response->assertSee('Platform Administration');
    $response->assertSee('Pending Verifications');
    $response->assertSee('Pending Bakery');
});

test('organization user sees the organization dashboard', function () {
    $donor = User::factory()->create([
        'role' => User::ROLE_ORGANIZATION,
    ]);

    $org = Organisation::create([
        'name' => 'Green Valley Foods',
        'type' => 'donor',
        'email' => 'contact@greenvalley.com',
        'phone' => '1234567890',
        'address' => '45 MG Road',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donor->organisations()->attach($org->id, [
        'role' => 'admin',
        'status' => 'active',
    ]);

    $response = $this->actingAs($donor)->get('/dashboard');

    $response->assertOk();
    $response->assertViewIs('dashboards.organization');
    $response->assertSee('DONOR DASHBOARD');
    $response->assertSee('Green Valley Foods');
    $response->assertSee('Create Donation');
});

test('ngo user sees the ngo dashboard', function () {
    $ngoUser = User::factory()->create([
        'role' => User::ROLE_NGO,
    ]);

    $org = Organisation::create([
        'name' => 'Care Feeding Foundation',
        'type' => 'ngo',
        'email' => 'help@carefeeding.org',
        'phone' => '9876543210',
        'address' => '12 Relief Street',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $ngoUser->organisations()->attach($org->id, [
        'role' => 'member',
        'status' => 'active',
    ]);

    $response = $this->actingAs($ngoUser)->get('/dashboard');

    $response->assertOk();
    $response->assertViewIs('dashboards.ngo');
    $response->assertSee('RELIEF HUB');
    $response->assertSee('Care Feeding Foundation');
    $response->assertSee('Browse Available Food');
});

test('sidebar dynamically changes for admin user', function () {
    $admin = User::factory()->create([
        'role' => User::ROLE_ADMIN,
    ]);

    $response = $this->actingAs($admin)->get('/dashboard');

    $response->assertOk();
    $response->assertSee('Platform Network');
    $response->assertSee('Platform Admin');
    $response->assertSee('All Donations');
    $response->assertSee('Donation Requests');
    $response->assertDontSee('Available Food');
});

test('sidebar dynamically changes for organization user', function () {
    $donor = User::factory()->create([
        'role' => User::ROLE_ORGANIZATION,
    ]);

    $response = $this->actingAs($donor)->get('/dashboard');

    $response->assertOk();
    $response->assertSee('Food Donor');
    $response->assertSee('My Donations');
    $response->assertSee('Create Donation');
    $response->assertSee('Incoming Requests');
    $response->assertDontSee('Available Food');
});

test('sidebar dynamically changes for ngo user', function () {
    $ngoUser = User::factory()->create([
        'role' => User::ROLE_NGO,
    ]);

    $response = $this->actingAs($ngoUser)->get('/dashboard');

    $response->assertOk();
    $response->assertSee('NGO Partner');
    $response->assertSee('Available Food');
    $response->assertSee('My Requests');
    $response->assertDontSee('Create Donation');
});

test('admin can verify an organisation from dashboard', function () {
    $admin = User::factory()->create([
        'role' => User::ROLE_ADMIN,
    ]);

    $org = Organisation::create([
        'name' => 'Fresh Bread NGO',
        'type' => 'ngo',
        'email' => 'fresh@bread.org',
        'phone' => '9876543210',
        'address' => '5 Street',
        'city' => 'Bengaluru',
        'verification_status' => 'pending',
    ]);

    $response = $this->actingAs($admin)->patch(route('organisations.verify', $org));

    $response->assertRedirect();
    expect($org->fresh()->verification_status)->toBe('verified');
    expect($org->fresh()->verified_by)->toBe($admin->id);
});

test('non-admin cannot verify an organisation', function () {
    $donor = User::factory()->create([
        'role' => User::ROLE_ORGANIZATION,
    ]);

    $org = Organisation::create([
        'name' => 'Fresh Bread NGO',
        'type' => 'ngo',
        'email' => 'fresh@bread.org',
        'phone' => '9876543210',
        'address' => '5 Street',
        'city' => 'Bengaluru',
        'verification_status' => 'pending',
    ]);

    $response = $this->actingAs($donor)->patch(route('organisations.verify', $org));

    $response->assertForbidden();
    expect($org->fresh()->verification_status)->toBe('pending');
});

test('donor can view create donation page with organisations dropdown', function () {
    $donor = User::factory()->create([
        'role' => User::ROLE_ORGANIZATION,
    ]);

    $org = Organisation::create([
        'name' => 'City Bakery',
        'type' => 'donor',
        'email' => 'contact@citybakery.com',
        'phone' => '1234567890',
        'address' => '45 Main Road',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donor->organisations()->attach($org->id, [
        'role' => 'admin',
        'status' => 'active',
    ]);

    $response = $this->actingAs($donor)->get(route('donations.create'));

    $response->assertOk();
    $response->assertSee('Create Food Donation');
    $response->assertSee('City Bakery');
    $response->assertViewHas('organisations');
});

test('donor can store a new food donation', function () {
    $donor = User::factory()->create([
        'role' => User::ROLE_ORGANIZATION,
    ]);

    $org = Organisation::create([
        'name' => 'Metro Supermarket',
        'type' => 'donor',
        'email' => 'metro@market.com',
        'phone' => '9876543210',
        'address' => '10 Ring Road',
        'city' => 'Bengaluru',
        'verification_status' => 'verified',
    ]);

    $donor->organisations()->attach($org->id, [
        'role' => 'admin',
        'status' => 'active',
    ]);

    $response = $this->actingAs($donor)->post(route('donations.store'), [
        'organisation_id' => $org->id,
        'title' => 'Excess Bread Rolls',
        'food_category' => 'Bakery',
        'quantity' => 25,
        'unit' => 'packs',
        'prepared_at' => now()->format('Y-m-d H:i:s'),
        'expires_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
        'pickup_address' => '10 Ring Road, Bengaluru',
        'pickup_instructions' => 'Call manager on arrival',
        'storage_condition' => 'ambient',
    ]);

    $response->assertRedirect(route('donations.index'));
    $this->assertDatabaseHas('food_donations', [
        'title' => 'Excess Bread Rolls',
        'organisation_id' => $org->id,
    ]);
});
