<?php

use App\Models\DailyActivity;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public string $selectedDate = '';

    public function mount(): void
    {
        $this->selectedDate = now()->toDateString();
    }

    public function safeDate(): string
    {
        $validator = Validator::make(['date' => $this->selectedDate], ['date' => ['required', 'date', 'before_or_equal:today']]);

        return $validator->passes() ? $this->selectedDate : now()->toDateString();
    }

    #[Computed]
    public function pending()
    {
        return DailyActivity::query()
            ->with(['supportActivity.responsibleUser', 'responsibleUser', 'updates.user'])
            ->whereDate('activity_date', $this->safeDate())
            ->where('status', 'pending')
            ->orderBy('updated_at')
            ->get();
    }
};
?>

<div class="tracker-page">
    <header class="tracker-page-heading"><div><p class="tracker-eyebrow">SHIFT CONTEXT</p><h1>Handover</h1><p class="tracker-subtitle">Pending work and the complete record behind it.</p></div><div class="tracker-date-control"><label for="handover-date">HANDOVER DAY</label><input id="handover-date" type="date" wire:model.live="selectedDate" max="{{ now()->toDateString() }}" /></div></header>
    <section class="tracker-history-section">
        <div class="tracker-section-heading"><div><p class="tracker-eyebrow">{{ \Illuminate\Support\Carbon::parse($this->safeDate())->format('l, F j, Y') }}</p><h2>{{ $this->pending->count() }} pending {{ Str::plural('activity', $this->pending->count()) }}</h2></div></div>
        <div class="tracker-history-list">
            @forelse ($this->pending as $day)
                @php($latest = $day->updates->first())
                @php($timeline = $day->updates->reverse()->values())
                <article class="tracker-history-card">
                    <div class="tracker-history-card-top"><div><h3>{{ $day->supportActivity->name }}</h3><p class="tracker-subtitle">{{ $day->responsibleUser?->name ? 'Responsible: '.$day->responsibleUser->name : 'Responsible: unassigned' }}</p></div><span class="tracker-status status-pending">Pending</span></div>
                    @if($latest)<p class="tracker-history-latest"><strong>Latest remark</strong> {{ $latest->remark }}<br><span class="tracker-subtitle">{{ $latest->actor_name }} · {{ $latest->created_at->format('M j, Y · g:i:s A') }}</span></p>@endif
                    <details class="tracker-timeline" open><summary>Complete prior timeline ({{ $day->updates->count() }} updates)</summary><ol>@foreach($timeline as $update)<li class="{{ $loop->last ? 'is-latest' : '' }}"><span>{{ $update->created_at->format('M j, Y · g:i:s A') }} · {{ $update->actor_name }}</span><strong>{{ str($update->status)->title() }}</strong><p>{{ $update->remark }}</p></li>@endforeach</ol></details>
                </article>
            @empty
                <div class="tracker-empty-state"><span aria-hidden="true">✓</span><h3>No pending handovers</h3><p>There are no pending activities for the selected day.</p></div>
            @endforelse
        </div>
    </section>
</div>
