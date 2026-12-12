<?php

use App\Models\DailyActivity;
use App\Models\SupportActivity;
use App\Models\User;
use App\Services\ActivityUpdateService;
use App\Services\SupportActivityCarryForwardService;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

test('only administrators can manage activity definitions', function () {
    $member = User::factory()->create();

    $this->actingAs($member)->get(route('admin.activities'))->assertForbidden();

    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    Livewire::actingAs($admin)
        ->test('pages::admin.activities')
        ->set('name', 'Review overnight alerts')
        ->set('description', 'Check the overnight queue.')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('support_activities', [
        'name' => 'Review overnight alerts',
        'created_by' => $admin->id,
        'is_active' => true,
    ]);

    $ordinaryUser = User::factory()->create();
    $ordinaryUser->fill(['is_admin' => true])->save();
    expect($ordinaryUser->fresh()->isAdmin())->toBeFalse();
});

test('operators can provision and revoke administrator access from the console', function () {
    $user = User::factory()->create();

    $this->artisan('support:make-admin', ['email' => $user->email])->assertExitCode(0);
    expect($user->fresh()->isAdmin())->toBeTrue();

    $this->artisan('support:make-admin', ['email' => $user->email, '--revoke' => true])->assertExitCode(0);
    expect($user->fresh()->isAdmin())->toBeFalse();
});

test('the secure create-user command provisions an operator without password arguments', function () {
    $this->artisan('support:create-user')
        ->expectsQuestion('Full name', 'Provisioned Operator')
        ->expectsQuestion('Email address', 'provisioned@example.com')
        ->expectsQuestion('Password (minimum 12 characters)', 'SecurePass!123')
        ->expectsConfirmation('Should this operator be an administrator?', 'no')
        ->assertExitCode(0);

    $this->assertDatabaseHas('users', [
        'name' => 'Provisioned Operator',
        'email' => 'provisioned@example.com',
        'is_admin' => false,
    ]);
});

test('daily updates record the authenticated actor and server timestamp as immutable history', function () {
    $actor = User::factory()->create(['name' => 'Jordan Lee']);
    $activity = SupportActivity::create(['name' => 'Review priority queue', 'is_active' => true]);
    $when = Carbon::parse('2026-12-11 09:42:00');
    Carbon::setTestNow($when);

    Livewire::actingAs($actor)
        ->test('pages::dashboard')
        ->set('selectedDate', '2026-12-11')
        ->call('openUpdate', $activity->id)
        ->set('status', 'pending')
        ->set('remark', '   ')
        ->call('saveUpdate')
        ->assertHasErrors(['remark'])
        ->set('remark', 'Waiting on the vendor; next check at noon.')
        ->call('saveUpdate')
        ->assertHasNoErrors();

    $day = DailyActivity::query()->whereDate('activity_date', '2026-12-11')->firstOrFail();
    $update = $day->updates()->firstOrFail();
    expect($day->status)->toBe('pending')
        ->and($update->user_id)->toBe($actor->id)
        ->and($update->actor_name)->toBe('Jordan Lee')
        ->and($update->created_at->toDateTimeString())->toBe('2026-12-11 09:42:00')
        ->and($update->remark)->toBe('Waiting on the vendor; next check at noon.');

    expect(fn () => $update->update(['remark' => 'Edited history']))->toThrow(LogicException::class);
    Carbon::setTestNow();
});

test('daily dashboard displays reported and not reported activities for the selected date', function () {
    Carbon::setTestNow('2026-12-10 09:00:00');
    $member = User::factory()->create();
    $reported = SupportActivity::create(['name' => 'Check overnight alerts', 'is_active' => true]);
    SupportActivity::create(['name' => 'Prepare release notes', 'is_active' => true]);
    $day = DailyActivity::create([
        'support_activity_id' => $reported->id,
        'activity_date' => '2026-12-10',
        'status' => 'done',
    ]);
    $day->updates()->create([
        'user_id' => $member->id,
        'actor_name' => $member->name,
        'status' => 'done',
        'remark' => 'Alerts reviewed; all clear.',
    ]);

    Livewire::actingAs($member)
        ->test('pages::dashboard')
        ->set('selectedDate', '2026-12-10')
        ->assertSee('Check overnight alerts')
        ->assertSee('Done')
        ->assertSee('Alerts reviewed; all clear.')
        ->assertSee('Prepare release notes')
        ->assertSee('Not reported');
    Carbon::setTestNow();
});

test('history filters reject reversed, future, or overlong ranges', function () {
    $member = User::factory()->create();

    Livewire::actingAs($member)
        ->test('pages::activity-history')
        ->set('fromDate', '2026-12-12')
        ->set('toDate', '2026-12-11')
        ->call('applyFilters')
        ->assertHasErrors(['toDate']);

    Livewire::actingAs($member)
        ->test('pages::activity-history')
        ->set('fromDate', '2024-12-01')
        ->set('toDate', '2026-12-11')
        ->call('applyFilters')
        ->assertHasErrors(['fromDate']);
});

test('historical activity view shows the update timeline in a custom range', function () {
    $member = User::factory()->create();
    $activity = SupportActivity::create(['name' => 'Audit access requests', 'is_active' => true]);
    $day = DailyActivity::create([
        'support_activity_id' => $activity->id,
        'activity_date' => '2026-12-09',
        'status' => 'pending',
    ]);
    $day->updates()->create([
        'user_id' => $member->id,
        'actor_name' => $member->name,
        'status' => 'pending',
        'remark' => 'Escalated to the access team.',
    ]);

    Livewire::actingAs($member)
        ->test('pages::activity-history')
        ->set('fromDate', '2026-12-08')
        ->set('toDate', '2026-12-10')
        ->call('applyFilters')
        ->assertSee('Audit access requests')
        ->assertSee('Escalated to the access team.')
        ->assertSee('View update timeline');
});

test('new routes are authenticated and handover and personnel are available', function () {
    $this->get(route('activities'))->assertRedirect('/login');
    $this->get(route('handover'))->assertRedirect('/login');
    $this->get(route('reports'))->assertRedirect('/login');
    $this->get(route('personnel'))->assertRedirect('/login');

    $member = User::factory()->create();
    $this->actingAs($member);
    $this->get(route('activities'))->assertOk();
    $this->get(route('handover'))->assertOk();
    $this->get(route('reports'))->assertOk();
    $this->get(route('personnel'))->assertOk();
});

test('assignment snapshots on the first daily record and remains stable', function () {
    $first = User::factory()->create(['name' => 'First Operator']);
    $second = User::factory()->create(['name' => 'Second Operator']);
    $activity = SupportActivity::create([
        'name' => 'Assigned queue',
        'is_active' => true,
        'responsible_user_id' => $first->id,
    ]);

    Livewire::actingAs($first)
        ->test('pages::dashboard')
        ->set('selectedDate', '2026-12-11')
        ->call('openUpdate', $activity->id)
        ->set('remark', 'Initial assignment check.')
        ->set('status', 'pending')
        ->call('saveUpdate');

    $activity->update(['responsible_user_id' => $second->id]);
    $day = DailyActivity::where('support_activity_id', $activity->id)->whereDate('activity_date', '2026-12-11')->firstOrFail();

    expect($day->responsible_user_id)->toBe($first->id);
});

test('repeating a submission key does not append duplicate timeline entries', function () {
    $actor = User::factory()->create();
    $activity = SupportActivity::create(['name' => 'Idempotent queue', 'is_active' => true]);

    $component = Livewire::actingAs($actor)
        ->test('pages::dashboard')
        ->set('selectedDate', '2026-12-11')
        ->call('openUpdate', $activity->id)
        ->set('remark', 'Same retry payload.')
        ->set('status', 'done');

    $key = $component->get('submissionKey');
    app(ActivityUpdateService::class)->submit($activity, '2026-12-11', $actor, 'done', 'Same retry payload.', $key);
    app(ActivityUpdateService::class)->submit($activity, '2026-12-11', $actor, 'done', 'Same retry payload.', $key);

    $day = DailyActivity::where('support_activity_id', $activity->id)->whereDate('activity_date', '2026-12-11')->firstOrFail();
    expect($day->updates()->count())->toBe(1);
});

test('activities workspace filters by date, current status, and responsible person in the database', function () {
    $member = User::factory()->create();
    $otherMember = User::factory()->create();
    $today = now()->toDateString();
    $pending = SupportActivity::create([
        'name' => 'Assigned pending queue',
        'is_active' => true,
        'responsible_user_id' => $member->id,
    ]);
    $done = SupportActivity::create([
        'name' => 'Assigned completed queue',
        'is_active' => true,
        'responsible_user_id' => $member->id,
    ]);
    SupportActivity::create([
        'name' => 'Other operator queue',
        'is_active' => true,
        'responsible_user_id' => $otherMember->id,
    ]);
    DailyActivity::create([
        'support_activity_id' => $pending->id,
        'activity_date' => $today,
        'status' => 'pending',
        'responsible_user_id' => $member->id,
    ]);
    DailyActivity::create([
        'support_activity_id' => $done->id,
        'activity_date' => $today,
        'status' => 'done',
        'responsible_user_id' => $member->id,
    ]);

    Livewire::actingAs($member)
        ->test('pages::activities')
        ->set('selectedDate', $today)
        ->set('responsibleFilter', (string) $member->id)
        ->set('statusFilter', 'pending')
        ->assertSee('Assigned pending queue')
        ->assertDontSee('Assigned completed queue')
        ->assertDontSee('Other operator queue');
});

test('activity detail renders a chronological timeline and refuses inactive definitions', function () {
    $member = User::factory()->create(['name' => 'History Operator']);
    $activity = SupportActivity::create(['name' => 'Timeline activity', 'is_active' => true]);
    $day = DailyActivity::create([
        'support_activity_id' => $activity->id,
        'activity_date' => '2026-12-11',
        'status' => 'done',
    ]);

    Carbon::setTestNow('2026-12-11 08:00:00');
    $day->updates()->create([
        'user_id' => $member->id,
        'actor_name' => $member->name,
        'status' => 'pending',
        'remark' => 'Earlier handover note.',
    ]);
    Carbon::setTestNow('2026-12-11 09:00:00');
    $day->updates()->create([
        'user_id' => $member->id,
        'actor_name' => $member->name,
        'status' => 'done',
        'remark' => 'Latest completion note.',
    ]);
    Carbon::setTestNow();

    $this->actingAs($member)
        ->get(route('activities.detail', [$activity->id, '2026-12-11']))
        ->assertOk()
        ->assertSeeInOrder(['Earlier handover note.', 'Latest completion note.'])
        ->assertSee('2026-12-11T09:00:00');

    $inactive = SupportActivity::create(['name' => 'Inactive timeline', 'is_active' => false]);
    $this->get(route('activities.detail', [$inactive->id, '2026-12-11']))->assertNotFound();
});

test('carry-forward copies only pending activities and is idempotent', function () {
    Carbon::setTestNow('2026-12-10 09:00:00');
    $assignee = User::factory()->create();
    $pending = SupportActivity::create([
        'name' => 'Pending carry-forward',
        'is_active' => true,
        'responsible_user_id' => $assignee->id,
    ]);
    $done = SupportActivity::create(['name' => 'Completed activity', 'is_active' => true]);
    $inactive = SupportActivity::create(['name' => 'Inactive pending activity', 'is_active' => false]);
    DailyActivity::create([
        'support_activity_id' => $pending->id,
        'activity_date' => '2026-12-11',
        'status' => 'pending',
        'responsible_user_id' => $assignee->id,
    ]);
    DailyActivity::create([
        'support_activity_id' => $done->id,
        'activity_date' => '2026-12-11',
        'status' => 'done',
    ]);
    DailyActivity::create([
        'support_activity_id' => $inactive->id,
        'activity_date' => '2026-12-11',
        'status' => 'pending',
    ]);

    Carbon::setTestNow('2026-12-12 00:05:00');
    $service = app(SupportActivityCarryForwardService::class);

    expect($service->run('2026-12-12'))->toBe(1)
        ->and($service->run('2026-12-12'))->toBe(0);

    $carried = DailyActivity::query()
        ->where('support_activity_id', $pending->id)
        ->whereDate('activity_date', '2026-12-12')
        ->firstOrFail();

    expect($carried->status)->toBe('pending')
        ->and($carried->responsible_user_id)->toBe($assignee->id)
        ->and($carried->updates()->count())->toBe(0);
    $this->assertDatabaseMissing('daily_activities', [
        'support_activity_id' => $done->id,
        'activity_date' => '2026-12-12',
    ]);
    $this->assertDatabaseMissing('daily_activities', [
        'support_activity_id' => $inactive->id,
        'activity_date' => '2026-12-12',
    ]);
    Carbon::setTestNow();
});

test('only administrators can manually invoke carry-forward', function () {
    $member = User::factory()->create();

    expect(fn () => app(SupportActivityCarryForwardService::class)->run(today()->toDateString(), $member))
        ->toThrow(\Symfony\Component\HttpKernel\Exception\HttpException::class);
});

test('not-reported totals count every available calendar day without a submitted update', function () {
    Carbon::setTestNow('2026-12-10 09:00:00');
    $author = User::factory()->create();
    $activity = SupportActivity::create(['name' => 'Daily availability', 'is_active' => true]);
    $reported = DailyActivity::create([
        'support_activity_id' => $activity->id,
        'activity_date' => '2026-12-10',
        'status' => 'done',
    ]);
    $reported->updates()->create([
        'user_id' => $author->id,
        'actor_name' => $author->name,
        'status' => 'done',
        'remark' => 'Submitted for the first day.',
    ]);
    DailyActivity::create([
        'support_activity_id' => $activity->id,
        'activity_date' => '2026-12-11',
        'status' => 'pending',
    ]);

    Carbon::setTestNow('2026-12-12 09:00:00');
    app(SupportActivityCarryForwardService::class)->run('2026-12-12');

    Livewire::actingAs($author)
        ->test('pages::activity-history')
        ->set('fromDate', '2026-12-10')
        ->set('toDate', '2026-12-12')
        ->call('applyFilters')
        ->assertSee('not-reported activity-days within recorded activity-availability periods');

    Carbon::setTestNow();
});

test('a carried-forward dashboard record stays not reported until an update is submitted', function () {
    Carbon::setTestNow('2026-12-10 09:00:00');
    $member = User::factory()->create();
    $activity = SupportActivity::create(['name' => 'Awaiting daily update', 'is_active' => true]);
    DailyActivity::create([
        'support_activity_id' => $activity->id,
        'activity_date' => '2026-12-11',
        'status' => 'pending',
    ]);

    Carbon::setTestNow('2026-12-12 09:00:00');
    app(SupportActivityCarryForwardService::class)->run('2026-12-12');

    Livewire::actingAs($member)
        ->test('pages::dashboard')
        ->set('selectedDate', '2026-12-12')
        ->set('filter', 'not_reported')
        ->assertSee('Awaiting daily update')
        ->assertSee('Not reported')
        ->assertSee('Add update')
        ->assertDontSee('Update activity');

    Carbon::setTestNow();
});

test('reports filter update authors separately from responsible assignees', function () {
    Carbon::setTestNow('2026-12-12 09:00:00');
    $author = User::factory()->create(['name' => 'Update Author']);
    $assignee = User::factory()->create(['name' => 'Responsible Assignee']);
    $activity = SupportActivity::create(['name' => 'Separate report dimensions', 'is_active' => true]);
    $day = DailyActivity::create([
        'support_activity_id' => $activity->id,
        'activity_date' => '2026-12-11',
        'status' => 'done',
        'responsible_user_id' => $assignee->id,
    ]);
    $day->updates()->create([
        'user_id' => $author->id,
        'actor_name' => $author->name,
        'status' => 'done',
        'remark' => 'Submitted by the author, assigned to another person.',
    ]);

    expect(DailyActivity::query()->whereDate('activity_date', '2026-12-11')->count())->toBe(1)
        ->and($day->updates()->where('user_id', $author->id)->count())->toBe(1);

    Livewire::actingAs($author)
        ->test('pages::activity-history')
        ->set('fromDate', '2026-12-11')
        ->set('toDate', '2026-12-11')
        ->call('applyFilters')
        ->set('authorFilter', (string) $author->id)
        ->assertSee('Separate report dimensions')
        ->set('authorFilter', 'all')
        ->set('assigneeFilter', (string) $assignee->id)
        ->assertSee('Separate report dimensions')
        ->set('assigneeFilter', (string) $author->id)
        ->assertDontSee('Separate report dimensions');

    Carbon::setTestNow();
});
