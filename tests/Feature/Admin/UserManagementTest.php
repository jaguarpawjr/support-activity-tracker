<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

test('only administrators can access user management and create accounts', function () {
    $member = User::factory()->create();

    $this->actingAs($member)->get(route('admin.users'))->assertForbidden();
    $this->actingAs($member)->post(route('admin.users.store'), [
        'name' => 'Blocked User',
        'email' => 'blocked@example.com',
        'password' => 'SecurePassword!123',
        'password_confirmation' => 'SecurePassword!123',
        'role' => 'administrator',
    ])->assertForbidden();

    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->get(route('admin.users'))->assertOk();
});

test('administrator can create member and administrator accounts without returning passwords', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $password = 'SecurePassword!123';

    $this->actingAs($admin)
        ->post(route('admin.users.store'), [
            'name' => 'New Member',
            'email' => 'new-member@example.com',
            'password' => $password,
            'password_confirmation' => $password,
            'role' => 'member',
        ])
        ->assertRedirect(route('admin.users'))
        ->assertDontSee($password);

    $member = User::query()->where('email', 'new-member@example.com')->firstOrFail();
    expect($member->isAdmin())->toBeFalse()
        ->and($member->email_verified_at)->not->toBeNull()
        ->and(Hash::check($password, $member->password))->toBeTrue();

    $this->actingAs($admin)
        ->post(route('admin.users.store'), [
            'name' => 'New Administrator',
            'email' => 'new-admin@example.com',
            'password' => $password,
            'password_confirmation' => $password,
            'role' => 'administrator',
        ])
        ->assertRedirect(route('admin.users'));

    expect(User::query()->where('email', 'new-admin@example.com')->firstOrFail()->isAdmin())->toBeTrue();
});

test('account creation validates required fields, password policy, uniqueness, confirmation, and role', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $existing = User::factory()->create();

    $this->actingAs($admin)
        ->from(route('admin.users'))
        ->post(route('admin.users.store'), [
            'name' => 'Invalid User',
            'email' => $existing->email,
            'password' => 'short',
            'password_confirmation' => 'different',
            'role' => 'owner',
        ])
        ->assertRedirect(route('admin.users'))
        ->assertSessionHasErrors(['email', 'password', 'role'])
        ->assertSessionHas('_old_input', fn (array $input): bool => ! array_key_exists('password', $input)
            && ! array_key_exists('password_confirmation', $input))
        ->assertDontSee('short');

    expect(User::query()->count())->toBe(2);
});

test('administrator can search and filter the paginated user list', function () {
    $admin = User::factory()->create(['name' => 'Primary Admin', 'email' => 'primary-admin@example.com']);
    $admin->forceFill(['is_admin' => true])->save();
    $member = User::factory()->create(['name' => 'Searchable Member', 'email' => 'searchable@example.com']);
    $other = User::factory()->create(['name' => 'Other Account', 'email' => 'other@example.com']);
    $other->forceFill(['is_admin' => true])->save();

    Livewire::actingAs($admin)
        ->test('pages::admin.users')
        ->assertSee('Primary Admin')
        ->assertSee('Searchable Member')
        ->assertSee('Other Account')
        ->set('search', 'searchable@example.com')
        ->assertSee('Searchable Member')
        ->assertDontSee('Other Account')
        ->set('search', '')
        ->set('roleFilter', 'administrator')
        ->assertSee('Primary Admin')
        ->assertSee('Other Account')
        ->assertDontSee('Searchable Member');

    expect($member->fresh()->isAdmin())->toBeFalse();
});

test('user management paginates results in the database', function () {
    $admin = User::factory()->create(['name' => 'Admin Account']);
    $admin->forceFill(['is_admin' => true])->save();

    foreach (range(1, 11) as $number) {
        User::factory()->create(['name' => sprintf('Member %02d', $number)]);
    }

    Livewire::actingAs($admin)
        ->test('pages::admin.users')
        ->assertSee('Member 01')
        ->assertDontSee('Member 11')
        ->call('nextPage')
        ->assertSee('Member 11');
});

test('role changes require administrator authorization and prevent self-demotion', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $member = User::factory()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.users')
        ->call('promote', $member->id)
        ->assertHasNoErrors();
    expect($member->fresh()->isAdmin())->toBeTrue();

    Livewire::actingAs($admin)
        ->test('pages::admin.users')
        ->call('revoke', $member->id)
        ->assertHasNoErrors();
    expect($member->fresh()->isAdmin())->toBeFalse();

    Livewire::actingAs($admin)
        ->test('pages::admin.users')
        ->call('revoke', $admin->id)
        ->assertHasErrors(['roleAction']);
    expect($admin->fresh()->isAdmin())->toBeTrue();
});

test('user details show account metadata without exposing credentials', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $member = User::factory()->create([
        'name' => 'Details Member',
        'email' => 'details@example.com',
        'password' => 'SecretPassword!123',
    ]);

    Livewire::actingAs($admin)
        ->test('pages::admin.users')
        ->call('showDetails', $member->id)
        ->assertSee('details@example.com')
        ->assertSee('Member')
        ->assertDontSee('SecretPassword!123')
        ->assertDontSee($member->password);
});
