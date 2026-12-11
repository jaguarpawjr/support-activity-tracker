<?php

use App\Models\User;

test('public landing page renders the support activity tracker experience for guests', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Support Activity Tracker')
        ->assertSee('Every task accounted for. Every handover connected.')
        ->assertSee('Support operations deserve more than scattered updates.')
        ->assertSee('Everything your support team needs to stay aligned.')
        ->assertSee('A simpler way to manage daily operations.')
        ->assertSee('Know what happened, who handled it and when.')
        ->assertSee('Better visibility. More accountable teams. Smoother operations.')
        ->assertSee('Bring clarity to every support operation.')
        ->assertSee('Access Workspace')
        ->assertSee('Access Your Workspace')
        ->assertSee(route('login'), false)
        ->assertDontSee("Let's get started");
});

test('public landing page links authenticated users to their workspace dashboard', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('home'));

    $response->assertOk()
        ->assertSee('Access Workspace')
        ->assertSee(route('dashboard'), false);
});
