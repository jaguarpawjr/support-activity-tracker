<?php

use App\Models\DailyActivity;
use App\Models\SupportActivity;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use App\Services\ActivityUpdateService;
use Illuminate\Support\Str;

new class extends Component
{
    #[Url]
    public string $selectedDate = '';

    public string $filter = 'all';

    public ?int $editingActivityId = null;

    public string $status = 'pending';

    public string $remark = '';

    #[Locked]
    public string $submissionKey = '';

    public function mount(): void
    {
        $this->selectedDate = now()->toDateString();
        $this->submissionKey = (string) Str::uuid();
    }

    public function updatedSelectedDate(): void
    {
        $this->validate(['selectedDate' => ['required', 'date', 'before_or_equal:today']]);
    }

    public function setFilter(string $filter): void
    {
        abort_unless(in_array($filter, ['all', 'pending', 'done', 'not_reported'], true), 422);
        $this->filter = $filter;
    }

    public function openUpdate(int $activityId): void
    {
        $activity = SupportActivity::query()->where('is_active', true)->findOrFail($activityId);
        $day = $activity->dailyActivities()->whereDate('activity_date', $this->safeSelectedDate())->first();

        $this->editingActivityId = $activity->id;
        $this->status = $day?->status ?? 'pending';
        $this->remark = '';
        $this->submissionKey = (string) Str::uuid();
        $this->resetValidation();
    }

    public function saveUpdate(): void
    {
        $validated = $this->validate([
            'selectedDate' => ['required', 'date', 'before_or_equal:today'],
            'editingActivityId' => ['required', 'integer', 'exists:support_activities,id'],
            'status' => ['required', 'in:pending,done'],
            'remark' => ['required', 'string', 'max:2000', 'regex:/\S/u'],
        ]);

        $activity = SupportActivity::query()->where('is_active', true)->findOrFail($validated['editingActivityId']);
        app(ActivityUpdateService::class)->submit(
            $activity,
            $validated['selectedDate'],
            auth()->user(),
            $validated['status'],
            $validated['remark'],
            $this->submissionKey,
        );

        $this->editingActivityId = null;
        $this->remark = '';
        $this->submissionKey = (string) Str::uuid();
        session()->flash('success', 'Your update has been added to the activity history.');
    }

    public function closeUpdate(): void
    {
        $this->editingActivityId = null;
        $this->resetValidation();
    }

    public function allActivities(): Collection
    {
        return SupportActivity::query()
            ->where('is_active', true)
            ->whereHas('availabilityPeriods', fn ($periods) => $periods
                ->whereDate('available_from', '<=', $this->safeSelectedDate())
                ->where(fn ($query) => $query->whereNull('available_until')->orWhereDate('available_until', '>=', $this->safeSelectedDate())))
            ->with(['responsibleUser'])
            ->with(['dailyActivities' => fn ($query) => $query
                ->whereDate('activity_date', $this->safeSelectedDate())
                ->with(['updates.user'])])
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function activities(): Collection
    {
        return $this->allActivities()->filter(function (SupportActivity $activity): bool {
            $day = $activity->dailyActivities->first();

            return match ($this->filter) {
                'pending', 'done' => $day?->status === $this->filter,
                'not_reported' => $day?->updates->isEmpty() ?? true,
                default => true,
            };
        });
    }

    #[Computed]
    public function metrics(): array
    {
        $activities = $this->allActivities();

        return [
            'total' => $activities->count(),
            'pending' => $activities->filter(fn (SupportActivity $activity) => $activity->dailyActivities->first()?->status === 'pending')->count(),
            'handover' => $activities->filter(fn (SupportActivity $activity) => $activity->dailyActivities->first()?->status === 'pending')->count(),
            'done' => $activities->filter(fn (SupportActivity $activity) => $activity->dailyActivities->first()?->status === 'done')->count(),
            'not_reported' => $activities->filter(fn (SupportActivity $activity) => $activity->dailyActivities->first()?->updates->isEmpty() ?? true)->count(),
        ];
    }

    public function initials(string $name): string
    {
        return str($name)->explode(' ')->filter()->map(fn ($part) => str($part)->substr(0, 1))->take(2)->implode('');
    }

    public function safeSelectedDate(): string
    {
        return Validator::make(
            ['selectedDate' => $this->selectedDate],
            ['selectedDate' => ['required', 'date', 'before_or_equal:today']],
        )->passes() ? $this->selectedDate : now()->toDateString();
    }
};
?>

<div class="tracker-page">
    @php($metrics = $this->metrics())
    <header class="tracker-page-heading">
        <div>
            <p class="tracker-eyebrow">APPLICATIONS SUPPORT · DAILY OPERATIONS</p>
            <h1>Good {{ now()->format('A') === 'AM' ? 'morning' : 'afternoon' }}, {{ str(auth()->user()->name)->before(' ') }}.</h1>
            <p class="tracker-subtitle">A clear view of today’s work, with every handover kept in context.</p>
        </div>
        <div class="tracker-filter-row">
            <a class="tracker-button tracker-button-quiet" href="{{ route('activities') }}" wire:navigate>Activities</a>
            <a class="tracker-button tracker-button-quiet" href="{{ route('handover') }}" wire:navigate>Handover</a>
            <a class="tracker-button tracker-button-primary" href="{{ route('reports') }}" wire:navigate>Reports</a>
        </div>
    </header>

    @if (session('success'))
        <div class="tracker-notice" role="status">{{ session('success') }}</div>
    @endif

    <section class="tracker-overview" aria-label="Daily workload overview">
        <div class="tracker-overview-copy">
            <span class="tracker-overview-icon" aria-hidden="true">✳</span>
            <div>
                <p class="tracker-eyebrow">YOUR TEAM’S PULSE</p>
                <h2>{{ $metrics['pending'] }} {{ Str::plural('item', $metrics['pending']) }} need{{ $metrics['pending'] === 1 ? 's' : '' }} attention</h2>
                <p>{{ $metrics['done'] }} done <span aria-hidden="true">·</span> {{ $metrics['not_reported'] }} not reported</p>
            </div>
        </div>
        <div class="tracker-date-control">
            <label for="selected-date">WORKING DAY</label>
            <input id="selected-date" type="date" wire:model.live="selectedDate" max="{{ now()->toDateString() }}" />
        </div>
    </section>

    <section class="tracker-metrics" aria-label="Activity totals">
        <div class="tracker-metric"><span class="tracker-metric-dot tracker-dot-all"></span><span>Activities</span><strong>{{ $metrics['total'] }}</strong></div>
        <div class="tracker-metric"><span class="tracker-metric-dot tracker-dot-pending"></span><span>Pending</span><strong>{{ $metrics['pending'] }}</strong></div>
        <div class="tracker-metric"><span class="tracker-metric-dot tracker-dot-done"></span><span>Done</span><strong>{{ $metrics['done'] }}</strong></div>
        <div class="tracker-metric"><span class="tracker-metric-dot tracker-dot-unreported"></span><span>Not reported</span><strong>{{ $metrics['not_reported'] }}</strong></div>
    </section>

    @php($recentUpdates = \App\Models\ActivityUpdate::query()->with('dailyActivity.supportActivity')->latest('created_at')->limit(5)->get())
    @php($personnelSummary = \App\Models\User::query()->withCount('activityUpdates')->orderByDesc('activity_updates_count')->limit(4)->get())
    <section class="tracker-admin-layout" aria-label="Recent updates and personnel summary">
        <div class="tracker-admin-list-panel">
            <div class="tracker-section-heading"><div><p class="tracker-eyebrow">LIVE RECORD</p><h2>Recent updates</h2></div></div>
            <div class="tracker-admin-list">
                @forelse ($recentUpdates as $update)
                    <article class="tracker-admin-row"><div class="tracker-admin-row-copy"><span class="tracker-avatar">{{ str($update->actor_name)->explode(' ')->map(fn($part)=>str($part)->substr(0,1))->take(2)->implode('') }}</span><div><h3>{{ $update->dailyActivity->supportActivity->name }}</h3><p>{{ $update->remark }}</p><span>{{ $update->actor_name }} · {{ $update->created_at->format('M j, Y · g:i A') }}</span></div></div><span class="tracker-status status-{{ $update->status }}">{{ str($update->status)->title() }}</span></article>
                @empty
                    <div class="tracker-empty-state"><h3>No updates yet</h3><p>New team updates will appear here.</p></div>
                @endforelse
            </div>
        </div>
        <div class="tracker-admin-form-panel">
            <p class="tracker-eyebrow">PERSONNEL</p><h2>Activity leaders</h2>
            <div class="tracker-admin-list">
                @forelse ($personnelSummary as $person)
                    <article class="tracker-admin-row"><div class="tracker-admin-row-copy"><span class="tracker-avatar">{{ $person->initials() }}</span><div><h3>{{ $person->name }}</h3><span>{{ $person->activity_updates_count }} recorded {{ Str::plural('update', $person->activity_updates_count) }}</span></div></div></article>
                @empty
                    <p class="tracker-subtitle">No personnel records yet.</p>
                @endforelse
            </div>
            <a class="tracker-button tracker-button-outline" href="{{ route('personnel') }}" wire:navigate>View personnel</a>
        </div>
    </section>

    <section class="tracker-activities">
        <div class="tracker-section-heading">
            <div>
                <p class="tracker-eyebrow">{{ \Illuminate\Support\Carbon::parse($this->safeSelectedDate())->format('l, F j, Y') }}</p>
                <h2>Support activities</h2>
            </div>
            <div class="tracker-filter-row" role="group" aria-label="Filter activities">
                @foreach (['all' => 'All', 'pending' => 'Pending', 'done' => 'Done', 'not_reported' => 'Not reported'] as $key => $label)
                    <button type="button" class="tracker-filter {{ $filter === $key ? 'is-selected' : '' }}" wire:click="setFilter('{{ $key }}')" aria-pressed="{{ $filter === $key ? 'true' : 'false' }}">{{ $label }}</button>
                @endforeach
            </div>
        </div>

        <div class="tracker-activity-list">
            @forelse ($this->activities as $activity)
                @php($day = $activity->dailyActivities->first())
                @php($latest = $day?->updates->first())
                @php($state = $day?->status ?? 'not_reported')
                <article class="tracker-activity-card {{ $state === 'pending' ? 'is-pending' : '' }}">
                    <div class="tracker-activity-main">
                        <div class="tracker-activity-title">
                            <span class="tracker-activity-marker {{ $state === 'done' ? 'marker-done' : ($state === 'pending' ? 'marker-pending' : '') }}" aria-hidden="true">{{ $state === 'done' ? '✓' : ($state === 'pending' ? '!' : '·') }}</span>
                            <div>
                                <h3>{{ $activity->name }}</h3>
                                @if ($activity->description)
                                    <p class="tracker-activity-description">{{ $activity->description }}</p>
                                @endif
                                <p class="tracker-activity-description">Responsible: {{ $activity->responsibleUser?->name ?: 'Unassigned' }}</p>
                            </div>
                        </div>
                        <span class="tracker-status status-{{ $latest ? $state : 'not_reported' }}">{{ $latest ? str($state)->replace('_', ' ')->title() : 'Not reported' }}</span>
                    </div>

                    @if ($latest)
                        <div class="tracker-latest-update">
                            <span class="tracker-avatar" aria-hidden="true">{{ $this->initials($latest->actor_name) }}</span>
                            <p><strong>{{ $latest->actor_name }}</strong><span> · {{ $latest->created_at->format('g:i A') }}</span><br>{{ $latest->remark }}</p>
                        </div>
                        @if ($state === 'pending' && $day->updates->count() > 1)
                            <details class="tracker-timeline">
                                <summary>View handover history ({{ $day->updates->count() }} updates)</summary>
                                <ol>
                                    @foreach ($day->updates->reverse()->values() as $update)
                                        <li class="{{ $loop->last ? 'is-latest' : '' }}"><span>{{ $update->created_at->format('M j, g:i A') }} · {{ $update->actor_name }}</span><strong>{{ str($update->status)->title() }}</strong><p>{{ $update->remark }}</p></li>
                                    @endforeach
                                </ol>
                            </details>
                        @endif
                    @else
                        <p class="tracker-empty-hint">No update yet for this day. Add a note to keep the team in sync.</p>
                    @endif

                    <div class="tracker-activity-footer">
                        @if ($latest)
                            <span>Last updated {{ $latest->created_at->diffForHumans() }}</span>
                        @else
                            <span>Awaiting first update</span>
                        @endif
                        <a class="tracker-button tracker-button-quiet" href="{{ route('activities.detail', [$activity->id, $this->safeSelectedDate()]) }}" wire:navigate>View detail</a>
                        <button type="button" class="tracker-button {{ $state === 'pending' ? 'tracker-button-primary' : 'tracker-button-outline' }}" wire:click="openUpdate({{ $activity->id }})">
                            {{ $latest ? 'Update activity' : 'Add update' }}
                        </button>
                    </div>
                </article>
            @empty
                <div class="tracker-empty-state">
                    <span aria-hidden="true">✳</span>
                    <h3>{{ $filter === 'all' ? 'No activities set up yet' : 'Nothing in this view' }}</h3>
                    <p>{{ $filter === 'all' ? 'Once an administrator adds activities, your daily work will appear here.' : 'Try another status filter to see more of the day.' }}</p>
                    @can('create', App\Models\SupportActivity::class)
                        @if ($filter === 'all')
                            <a class="tracker-button tracker-button-primary" href="{{ route('admin.activities') }}" wire:navigate>Set up activities</a>
                        @endif
                    @endcan
                </div>
            @endforelse
        </div>
    </section>

    @if ($editingActivityId)
        @php($editingActivity = \App\Models\SupportActivity::find($editingActivityId))
        <div class="tracker-modal-backdrop" wire:click.self="closeUpdate">
            <section class="tracker-modal" role="dialog" aria-modal="true" aria-labelledby="update-heading">
                <div class="tracker-modal-heading">
                    <div><p class="tracker-eyebrow">DAILY ACTIVITY</p><h2 id="update-heading">{{ $editingActivity?->name }}</h2></div>
                    <button type="button" class="tracker-modal-close" wire:click="closeUpdate" aria-label="Close">×</button>
                </div>
                <form wire:submit="saveUpdate">
                    <label class="tracker-field-label" for="activity-status">Current status</label>
                    <select id="activity-status" wire:model="status">
                        <option value="pending">Pending</option>
                        <option value="done">Done</option>
                    </select>
                    @error('status') <p class="tracker-error">{{ $message }}</p> @enderror

                    <label class="tracker-field-label" for="activity-remark">Handover note</label>
                    <textarea id="activity-remark" wire:model="remark" rows="4" maxlength="2000" placeholder="What changed? What should the next person know?" required></textarea>
                    <p class="tracker-field-help">Your name, status and timestamp are recorded with every note.</p>
                    @error('remark') <p class="tracker-error">{{ $message }}</p> @enderror
                    @error('selectedDate') <p class="tracker-error">{{ $message }}</p> @enderror

                    <div class="tracker-modal-actions">
                        <button type="button" class="tracker-button tracker-button-quiet" wire:click="closeUpdate">Cancel</button>
                        <button type="submit" class="tracker-button tracker-button-primary" wire:loading.attr="disabled" wire:target="saveUpdate">
                            <span wire:loading.remove wire:target="saveUpdate">Save update</span>
                            <span wire:loading wire:target="saveUpdate">Saving…</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    @endif
</div>
