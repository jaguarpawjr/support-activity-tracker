<?php

use App\Models\SupportActivity;
use App\Models\DailyActivity;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public string $selectedDate = '';
    public string $statusFilter = 'all';
    public string $responsibleFilter = 'all';
    public string $sort = 'name';

    public function mount(): void
    {
        $this->selectedDate = now()->toDateString();
    }

    public function updatedSearch(): void
    {
        $this->search = mb_substr($this->search, 0, 100);
        $this->resetPage();
    }

    public function updatedSelectedDate(): void
    {
        $this->validate(['selectedDate' => ['required', 'date_format:Y-m-d', 'before_or_equal:today']]);
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        abort_unless(in_array($this->statusFilter, ['all', 'pending', 'done', 'not_reported'], true), 422);
        $this->resetPage();
    }

    public function updatedResponsibleFilter(): void
    {
        abort_unless($this->responsibleFilter === 'all' || $this->responsibleFilter === 'unassigned' || ctype_digit($this->responsibleFilter), 422);
        $this->resetPage();
    }

    public function updatedSort(): void
    {
        abort_unless(in_array($this->sort, ['name', 'status'], true), 422);
        $this->resetPage();
    }

    public function safeDate(): string
    {
        $validator = Validator::make(['date' => $this->selectedDate], ['date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today']]);

        return $validator->passes() ? $this->selectedDate : now()->toDateString();
    }

    #[Computed]
    public function rows()
    {
        $date = $this->safeDate();

        $query = SupportActivity::query()
            ->where('is_active', true)
            ->whereHas('availabilityPeriods', fn ($periods) => $periods
                ->whereDate('available_from', '<=', $date)
                ->where(fn ($query) => $query->whereNull('available_until')->orWhereDate('available_until', '>=', $date)))
            ->with(['responsibleUser', 'dailyActivities' => fn ($query) => $query->whereDate('activity_date', $date)->with('updates')])
            ->when(trim($this->search) !== '', fn ($query) => $query->where(fn ($query) => $query->where('name', 'like', '%'.addcslashes(trim($this->search), '\\%_').'%')->orWhere('description', 'like', '%'.addcslashes(trim($this->search), '\\%_').'%')))
            ->when($this->responsibleFilter === 'unassigned', fn ($query) => $query->whereNull('responsible_user_id'))
            ->when(ctype_digit($this->responsibleFilter), fn ($query) => $query->where('responsible_user_id', (int) $this->responsibleFilter))
            ->when(
                in_array($this->statusFilter, ['pending', 'done'], true),
                fn ($query) => $query->whereHas('dailyActivities', fn ($days) => $days
                    ->whereDate('activity_date', $date)
                    ->where('status', $this->statusFilter)),
            )
            ->when(
                $this->statusFilter === 'not_reported',
                fn ($query) => $query->whereDoesntHave('dailyActivities', fn ($days) => $days->whereDate('activity_date', $date)->whereHas('updates')),
            );

        if ($this->sort === 'status') {
            $query->addSelect([
                'daily_status' => DailyActivity::query()
                    ->select('status')
                    ->whereColumn('support_activity_id', 'support_activities.id')
                    ->whereDate('activity_date', $date)
                    ->limit(1),
            ])->orderBy('daily_status');
        }

        return $query->orderBy('name')->paginate(15);
    }

    #[Computed]
    public function users()
    {
        return User::query()->orderBy('name')->get(['id', 'name']);
    }
};
?>

<div class="tracker-page">
    <header class="tracker-page-heading">
        <div><p class="tracker-eyebrow">SUPPORT WORKSPACE</p><h1>Activities</h1><p class="tracker-subtitle">Search, filter and open a complete daily activity record.</p></div>
    </header>
    <section class="tracker-history-toolbar" aria-label="Activity filters">
        <div class="tracker-history-filters">
            <div><label for="activities-date">DATE</label><input id="activities-date" type="date" wire:model.live="selectedDate" max="{{ now()->toDateString() }}" /></div>
            <div><label for="activities-status">STATUS</label><select id="activities-status" wire:model.live="statusFilter"><option value="all">All statuses</option><option value="pending">Pending</option><option value="done">Done</option><option value="not_reported">Not reported</option></select></div>
            <div><label for="activities-responsible">RESPONSIBLE</label><select id="activities-responsible" wire:model.live="responsibleFilter"><option value="all">Everyone</option><option value="unassigned">Unassigned</option>@foreach ($this->users as $user)<option value="{{ $user->id }}">{{ $user->name }}</option>@endforeach</select></div>
        </div>
        <div class="tracker-history-search"><label for="activities-search">SEARCH</label><input id="activities-search" type="search" wire:model.live.debounce.300ms="search" placeholder="Activity name or description" /></div>
    </section>
    <section class="tracker-history-section">
        <div class="tracker-section-heading"><div><p class="tracker-eyebrow">{{ \Illuminate\Support\Carbon::parse($this->safeDate())->format('l, F j, Y') }}</p><h2>Activity workspace</h2></div><select wire:model.live="sort" aria-label="Sort activities"><option value="name">Sort: name</option><option value="status">Sort: status</option></select></div>
        <div class="tracker-activity-list">
            @forelse ($this->rows as $activity)
                @php($day = $activity->dailyActivities->first())
                @php($latest = $day?->updates->first())
                @php($status = $latest ? $day->status : 'not_reported')
                <article class="tracker-activity-card">
                    <div class="tracker-activity-main"><div class="tracker-activity-title"><span class="tracker-activity-marker {{ $status === 'done' ? 'marker-done' : ($status === 'pending' ? 'marker-pending' : '') }}">{{ $status === 'done' ? '✓' : ($status === 'pending' ? '!' : '·') }}</span><div><h3><a href="{{ route('activities.detail', [$activity->id, $this->safeDate()]) }}" wire:navigate>{{ $activity->name }}</a></h3>@if($activity->description)<p class="tracker-activity-description">{{ $activity->description }}</p>@endif</div></div><span class="tracker-status status-{{ $status }}">{{ str($status)->replace('_',' ')->title() }}</span></div>
                    <div class="tracker-latest-update"><span class="tracker-avatar">{{ $activity->responsibleUser ? str($activity->responsibleUser->name)->explode(' ')->map(fn($part)=>str($part)->substr(0,1))->take(2)->implode('') : '—' }}</span><p><strong>{{ $activity->responsibleUser?->name ?: 'Unassigned' }}</strong><br>{{ $latest ? 'Latest: '.$latest->remark.' · '.$latest->created_at->format('M j, Y · g:i A') : 'No update for this date' }}</p></div>
                    <div class="tracker-activity-footer"><span>{{ $day ? $day->updates->count().' '.Str::plural('update', $day->updates->count()) : '0 updates' }}</span><a class="tracker-button tracker-button-outline" href="{{ route('activities.detail', [$activity->id, $this->safeDate()]) }}" wire:navigate>Open detail</a></div>
                </article>
            @empty
                <div class="tracker-empty-state"><span aria-hidden="true">⌕</span><h3>No activities match</h3><p>Change the date or clear a filter.</p></div>
            @endforelse
        </div>
        <div class="tracker-pagination">{{ $this->rows->links() }}</div>
    </section>
</div>
