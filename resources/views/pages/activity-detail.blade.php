<?php

use App\Models\DailyActivity;
use App\Models\SupportActivity;
use App\Services\ActivityUpdateService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public SupportActivity $activity;

    #[Locked]
    public string $date = '';

    public string $status = 'pending';
    public string $remark = '';

    #[Locked]
    public string $submissionKey = '';

    public function mount(SupportActivity $activity, string $date): void
    {
        abort_unless($activity->is_active, 404);
        abort_unless(Validator::make(['date' => $date], ['date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today']])->passes(), 404);
        $this->activity = $activity;
        $this->date = $date;
        $this->submissionKey = (string) Str::uuid();
        $this->status = $this->day()?->status ?? 'pending';
    }

    public function saveUpdate(): void
    {
        $validated = $this->validate([
            'status' => ['required', 'in:pending,done'],
            'remark' => ['required', 'string', 'max:2000', 'regex:/\S/u'],
        ]);
        app(ActivityUpdateService::class)->submit(
            $this->activity,
            $this->date,
            auth()->user(),
            $validated['status'],
            $validated['remark'],
            $this->submissionKey,
        );
        $this->remark = '';
        $this->submissionKey = (string) Str::uuid();
        session()->flash('success', 'Update saved at '.now()->format('M j, Y · g:i:s A'));
    }

    #[Computed]
    public function day(): ?DailyActivity
    {
        return $this->activity->dailyActivities()
            ->whereDate('activity_date', $this->date)
            ->with(['responsibleUser', 'updates.user'])
            ->first();
    }
};
?>

<div class="tracker-page">
    <header class="tracker-page-heading">
        <div><p class="tracker-eyebrow">DAILY DETAIL · {{ \Illuminate\Support\Carbon::parse($date)->format('l, F j, Y') }}</p><h1>{{ $activity->name }}</h1><p class="tracker-subtitle">{{ $activity->description ?: 'Complete status and handover information.' }}</p></div>
        <a class="tracker-button tracker-button-quiet" href="{{ route('activities') }}" wire:navigate>← Activities</a>
    </header>
    @if (session('success'))<div class="tracker-notice" role="status">{{ session('success') }}</div>@endif
    @php($day = $this->day)
    @php($latest = $day?->updates->first())
    <section class="tracker-overview"><div class="tracker-overview-copy"><span class="tracker-overview-icon" aria-hidden="true">✓</span><div><p class="tracker-eyebrow">CURRENT STATUS</p><h2>{{ str($day?->status ?? 'not_reported')->replace('_',' ')->title() }}</h2><p>{{ $day?->responsibleUser?->name ? 'Responsible: '.$day->responsibleUser->name : 'Responsible person not assigned' }}</p></div></div><span class="tracker-status status-{{ $day?->status ?? 'not_reported' }}">{{ str($day?->status ?? 'not_reported')->replace('_',' ')->title() }}</span></section>
    @php($timeline = ($day?->updates ?? collect())->reverse()->values())
    <section class="tracker-admin-layout">
        <div class="tracker-admin-form-panel"><p class="tracker-eyebrow">APPEND UPDATE</p><h2>Record progress</h2><form wire:submit="saveUpdate" class="tracker-admin-form">
            <label class="tracker-field-label" for="detail-status">Status</label><select id="detail-status" wire:model="status"><option value="pending">Pending</option><option value="done">Done</option></select>@error('status')<p class="tracker-error">{{ $message }}</p>@enderror
            <label class="tracker-field-label" for="detail-remark">Remark</label><textarea id="detail-remark" wire:model="remark" rows="5" maxlength="2000" placeholder="Explain the current position and next action." required></textarea>@error('remark')<p class="tracker-error">{{ $message }}</p>@enderror
            <div class="tracker-admin-form-actions"><button type="submit" class="tracker-button tracker-button-primary" wire:loading.attr="disabled" wire:target="saveUpdate"><span wire:loading.remove wire:target="saveUpdate">Save update</span><span wire:loading wire:target="saveUpdate">Saving…</span></button></div>
        </form></div>
        <div class="tracker-admin-list-panel"><div class="tracker-section-heading"><div><p class="tracker-eyebrow">IMMUTABLE HISTORY</p><h2>Update timeline <span class="tracker-count">{{ $day?->updates->count() ?? 0 }}</span></h2></div></div>
            <ol class="tracker-detail-timeline">
                @forelse ($timeline as $update)
                    <li class="{{ $loop->last ? 'is-latest' : '' }}"><span class="tracker-avatar" aria-hidden="true">{{ $update->user?->initials() ?: str($update->actor_name)->explode(' ')->map(fn($part)=>str($part)->substr(0,1))->take(2)->implode('') }}</span><div><p><strong>{{ $update->actor_name }}</strong><span class="tracker-status status-{{ $update->status }}">{{ str($update->status)->title() }}</span></p><time datetime="{{ $update->created_at->toIso8601String() }}">{{ $update->created_at->format('M j, Y · g:i:s A') }}</time><p class="tracker-detail-remark">{{ $update->remark }}</p></div></li>
                @empty
                    <li class="tracker-empty-hint">No updates have been recorded for this day.</li>
                @endforelse
            </ol>
        </div>
    </section>
</div>
