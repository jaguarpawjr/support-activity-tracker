<?php

use App\Models\DailyActivity;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $fromDate = '';

    public string $toDate = '';

    public string $statusFilter = 'all';

    public string $search = '';

    #[Locked]
    public string $appliedFromDate = '';

    #[Locked]
    public string $appliedToDate = '';

    public function mount(): void
    {
        $this->fromDate = now()->subDays(6)->toDateString();
        $this->toDate = now()->toDateString();
        $this->appliedFromDate = $this->fromDate;
        $this->appliedToDate = $this->toDate;
    }

    public function applyFilters(): void
    {
        [$this->appliedFromDate, $this->appliedToDate] = $this->validatedRange();
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        abort_unless(in_array($this->statusFilter, ['all', 'pending', 'done'], true), 422);
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->search = mb_substr($this->search, 0, 100);
        $this->resetPage();
    }

    #[Computed]
    public function rows()
    {
        [$from, $to] = $this->validatedAppliedRange();

        return DailyActivity::query()
            ->with(['supportActivity', 'updates.user'])
            ->whereBetween('activity_date', [$from, $to])
            ->when($this->statusFilter !== 'all', fn ($query) => $query->where('status', $this->statusFilter))
            ->when(trim($this->search) !== '', fn ($query) => $query->whereHas('supportActivity', fn ($activity) => $activity->where('name', 'like', '%'.addcslashes(trim($this->search), '\\%_').'%')))
            ->orderByDesc('activity_date')
            ->orderByDesc('updated_at')
            ->paginate(15);
    }

    private function validatedRange(): array
    {
        $range = Validator::make(
            ['fromDate' => $this->fromDate, 'toDate' => $this->toDate],
            ['fromDate' => ['required', 'date'], 'toDate' => ['required', 'date', 'after_or_equal:fromDate', 'before_or_equal:today']],
        )->validate();

        if (Carbon::parse($range['fromDate'])->diffInDays(Carbon::parse($range['toDate'])) > 365) {
            throw ValidationException::withMessages(['fromDate' => 'Choose a date range of one year or less.']);
        }

        return [$range['fromDate'], $range['toDate']];
    }

    private function validatedAppliedRange(): array
    {
        $range = Validator::make(
            ['fromDate' => $this->appliedFromDate, 'toDate' => $this->appliedToDate],
            ['fromDate' => ['required', 'date'], 'toDate' => ['required', 'date', 'after_or_equal:fromDate', 'before_or_equal:today']],
        )->validate();

        if (Carbon::parse($range['fromDate'])->diffInDays(Carbon::parse($range['toDate'])) > 365) {
            throw ValidationException::withMessages(['fromDate' => 'Choose a date range of one year or less.']);
        }

        return [$range['fromDate'], $range['toDate']];
    }
};
?>

<div class="tracker-page">
    <header class="tracker-page-heading">
        <div>
            <p class="tracker-eyebrow">TEAM RECORDS</p>
            <h1>Activity history</h1>
            <p class="tracker-subtitle">Find a past handover and see the full story behind every update.</p>
        </div>
        <a class="tracker-button tracker-button-quiet" href="{{ route('dashboard') }}" wire:navigate>← Back to today</a>
    </header>

    <section class="tracker-history-toolbar">
        <form class="tracker-history-filters" wire:submit="applyFilters">
            <div><label for="history-from">FROM</label><input id="history-from" type="date" wire:model="fromDate" max="{{ now()->toDateString() }}" /></div>
            <span class="tracker-range-separator" aria-hidden="true">to</span>
            <div><label for="history-to">TO</label><input id="history-to" type="date" wire:model="toDate" max="{{ now()->toDateString() }}" /></div>
            <button type="submit" class="tracker-button tracker-button-primary">Apply dates</button>
        </form>
        <div class="tracker-history-search">
            <label for="history-search">SEARCH ACTIVITIES</label>
            <input id="history-search" type="search" wire:model.live.debounce.300ms="search" placeholder="Search by activity name…" />
        </div>
        @error('fromDate') <p class="tracker-error">{{ $message }}</p> @enderror
        @error('toDate') <p class="tracker-error">{{ $message }}</p> @enderror
    </section>

    <section class="tracker-history-section">
        <div class="tracker-section-heading">
            <div>
                <p class="tracker-eyebrow">{{ Carbon::parse($appliedFromDate)->format('M j, Y') }} — {{ Carbon::parse($appliedToDate)->format('M j, Y') }}</p>
                <h2>Reported activities</h2>
            </div>
            <div class="tracker-filter-row" role="group" aria-label="Filter history by status">
                @foreach (['all' => 'All', 'pending' => 'Pending', 'done' => 'Done'] as $key => $label)
                    <button type="button" class="tracker-filter {{ $statusFilter === $key ? 'is-selected' : '' }}" wire:click="$set('statusFilter', '{{ $key }}')" aria-pressed="{{ $statusFilter === $key ? 'true' : 'false' }}">{{ $label }}</button>
                @endforeach
            </div>
        </div>

        <div class="tracker-history-list">
            @forelse ($this->rows as $day)
                @php($latest = $day->updates->first())
                @php($timeline = $day->updates->reverse()->values())
                <article class="tracker-history-card">
                    <div class="tracker-history-card-top">
                        <div><span class="tracker-history-date">{{ $day->activity_date->format('D, M j') }}</span><h3>{{ $day->supportActivity->name }}</h3></div>
                        <span class="tracker-status status-{{ $day->status }}">{{ str($day->status)->title() }}</span>
                    </div>
                    @if ($latest)
                        <p class="tracker-history-latest"><strong>Latest note</strong> {{ $latest->remark }}</p>
                        <div class="tracker-history-meta"><span class="tracker-avatar">{{ str($latest->actor_name)->explode(' ')->map(fn ($part) => str($part)->substr(0, 1))->take(2)->implode('') }}</span><span>{{ $latest->actor_name }} · {{ $latest->created_at->format('M j, g:i A') }}</span><span>{{ $day->updates->count() }} {{ Str::plural('update', $day->updates->count()) }}</span></div>
                    @endif
                    <details class="tracker-timeline">
                        <summary>View update timeline</summary>
                        <ol>
                            @foreach ($timeline as $update)
                                <li class="{{ $loop->last ? 'is-latest' : '' }}"><span>{{ $update->created_at->format('M j, Y · g:i A') }} · {{ $update->actor_name }}</span><strong>{{ str($update->status)->title() }}</strong><p>{{ $update->remark }}</p></li>
                            @endforeach
                        </ol>
                    </details>
                </article>
            @empty
                <div class="tracker-empty-state">
                    <span aria-hidden="true">⌕</span>
                    <h3>No matching activity found</h3>
                    <p>Try a wider date range or a different search.</p>
                </div>
            @endforelse
        </div>
        <div class="tracker-pagination">{{ $this->rows->links() }}</div>
    </section>
</div>
