<?php

use App\Models\User;
use App\Services\AvailabilityPeriodService;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public string $search = '';

    public function toggleAvailability(int $userId): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $person = User::query()->findOrFail($userId);
        $isAvailable = $person->availabilityPeriods()->whereNull('available_until')->exists();

        if ($isAvailable) {
            app(AvailabilityPeriodService::class)->endPersonnel($person);
        } else {
            app(AvailabilityPeriodService::class)->startPersonnel($person);
        }

        unset($this->people);
    }

    #[Computed]
    public function people()
    {
        return User::query()
            ->withCount('activityUpdates')
            ->with(['availabilityPeriods' => fn ($query) => $query->whereNull('available_until')])
            ->when(trim($this->search) !== '', fn ($query) => $query->where(fn ($query) => $query->where('name', 'like', '%'.addcslashes(trim($this->search), '\\%_').'%')->orWhere('email', 'like', '%'.addcslashes(trim($this->search), '\\%_').'%')))
            ->orderBy('name')
            ->get();
    }
};
?>

<div class="tracker-page">
    <header class="tracker-page-heading"><div><p class="tracker-eyebrow">TEAM DIRECTORY</p><h1>Personnel</h1><p class="tracker-subtitle">Actual operators, roles and recorded activity.</p></div></header>
    <section class="tracker-history-toolbar"><div class="tracker-history-search"><label for="personnel-search">SEARCH PERSONNEL</label><input id="personnel-search" type="search" wire:model.live.debounce.300ms="search" placeholder="Name or email" /></div></section>
    <section class="tracker-history-section"><div class="tracker-section-heading"><div><p class="tracker-eyebrow">OPERATORS</p><h2>{{ $this->people->count() }} team {{ Str::plural('member', $this->people->count()) }}</h2></div></div><div class="tracker-history-list">
        @forelse ($this->people as $person)
            <article class="tracker-history-card">
                <div class="tracker-history-card-top">
                    <div class="tracker-activity-title"><span class="tracker-avatar">{{ $person->initials() }}</span><div><h3>{{ $person->name }}</h3><p class="tracker-subtitle">{{ $person->email }}</p></div></div>
                    <div class="tracker-filter-row">
                        <span class="tracker-status {{ $person->isAdmin() ? 'status-done' : 'status-not_reported' }}">{{ $person->isAdmin() ? 'Administrator' : 'Operator' }}</span>
                        <span class="tracker-status {{ $person->availabilityPeriods->isNotEmpty() ? 'status-done' : 'status-not_reported' }}">{{ $person->availabilityPeriods->isNotEmpty() ? 'Available' : 'Unavailable' }}</span>
                    </div>
                </div>
                <div class="tracker-history-meta">
                    <span>{{ $person->activity_updates_count }} recorded {{ Str::plural('update', $person->activity_updates_count) }}</span>
                    @if (auth()->user()->isAdmin())
                        <button type="button" class="tracker-text-button" wire:click="toggleAvailability({{ $person->id }})">{{ $person->availabilityPeriods->isNotEmpty() ? 'Mark unavailable' : 'Mark available' }}</button>
                    @endif
                </div>
            </article>
        @empty
            <div class="tracker-empty-state"><span aria-hidden="true">○</span><h3>No personnel match</h3><p>Try another name or email search.</p></div>
        @endforelse
    </div></section>
</div>
