<?php

use App\Models\SupportActivity;
use App\Services\AvailabilityPeriodService;
use App\Services\SupportActivityCarryForwardService;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;
use App\Models\User;

new class extends Component
{
    public ?int $editingId = null;

    public string $name = '';

    public string $description = '';

    public ?int $responsibleUserId = null;

    public function mount(): void
    {
        $this->authorize('create', SupportActivity::class);
    }

    public function startEditing(int $id): void
    {
        $activity = SupportActivity::findOrFail($id);
        $this->authorize('update', $activity);

        $this->editingId = $activity->id;
        $this->name = $activity->name;
        $this->description = $activity->description ?? '';
        $this->responsibleUserId = $activity->responsible_user_id;
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->authorize($this->editingId ? 'update' : 'create', $this->editingId ? SupportActivity::findOrFail($this->editingId) : SupportActivity::class);

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('support_activities', 'name')->ignore($this->editingId)],
            'description' => ['nullable', 'string', 'max:1000'],
            'responsibleUserId' => ['nullable', 'integer', 'exists:users,id'],
        ]);
        $validated['responsible_user_id'] = $validated['responsibleUserId'];
        unset($validated['responsibleUserId']);

        if ($this->editingId) {
            SupportActivity::findOrFail($this->editingId)->update($validated);
            session()->flash('success', 'Activity definition updated.');
        } else {
            SupportActivity::create([
                ...$validated,
                'created_by' => auth()->id(),
                'is_active' => true,
            ]);
            session()->flash('success', 'Activity definition created.');
        }

        $this->reset('editingId', 'name', 'description', 'responsibleUserId');
        unset($this->activities);
    }

    public function toggleActive(int $id): void
    {
        $activity = SupportActivity::findOrFail($id);
        $this->authorize('update', $activity);
        app(AvailabilityPeriodService::class)->setActivityAvailable($activity, ! $activity->is_active);
        unset($this->activities);
    }

    public function carryForward(): void
    {
        $count = app(SupportActivityCarryForwardService::class)->run(today()->toDateString(), auth()->user());
        session()->flash('success', "Carried forward {$count} pending activities from yesterday.");
    }

    public function cancel(): void
    {
        $this->reset('editingId', 'name', 'description', 'responsibleUserId');
        $this->resetValidation();
    }

    #[Computed]
    public function activities()
    {
        return SupportActivity::query()->with(['responsibleUser'])->withCount('dailyActivities')->orderByDesc('is_active')->orderBy('name')->get();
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
        <div>
            <p class="tracker-eyebrow">ADMINISTRATION</p>
            <h1>Activity definitions</h1>
            <p class="tracker-subtitle">Keep the team’s daily checklist focused, reusable and up to date.</p>
        </div>
        <div class="tracker-filter-row">
            <button type="button" class="tracker-button tracker-button-outline" wire:click="carryForward" wire:loading.attr="disabled" wire:target="carryForward">Carry forward pending</button>
            <a class="tracker-button tracker-button-quiet" href="{{ route('dashboard') }}" wire:navigate>← Back to dashboard</a>
        </div>
    </header>

    @if (session('success')) <div class="tracker-notice" role="status">{{ session('success') }}</div> @endif

    <section class="tracker-admin-layout">
        <div class="tracker-admin-form-panel">
            <p class="tracker-eyebrow">{{ $editingId ? 'EDIT DEFINITION' : 'NEW DEFINITION' }}</p>
            <h2>{{ $editingId ? 'Refine an activity' : 'Add an activity' }}</h2>
            <p class="tracker-subtitle">Definitions are reused each day. Past updates stay attached when you deactivate one.</p>
            <form wire:submit="save" class="tracker-admin-form">
                <label class="tracker-field-label" for="activity-name">Activity name</label>
                <input id="activity-name" type="text" wire:model="name" maxlength="120" placeholder="e.g. Review overnight alerts" required />
                @error('name') <p class="tracker-error">{{ $message }}</p> @enderror
                <label class="tracker-field-label" for="activity-description">Description <span>(optional)</span></label>
                <textarea id="activity-description" wire:model="description" rows="4" maxlength="1000" placeholder="A short cue for whoever is picking up the task."></textarea>
                @error('description') <p class="tracker-error">{{ $message }}</p> @enderror
                <label class="tracker-field-label" for="activity-responsible">Responsible person <span>(optional)</span></label>
                <select id="activity-responsible" wire:model="responsibleUserId" class="tracker-admin-select">
                    <option value="">Unassigned</option>
                    @foreach ($this->users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('responsibleUserId') <p class="tracker-error">{{ $message }}</p> @enderror
                <div class="tracker-admin-form-actions">
                    @if ($editingId) <button type="button" class="tracker-button tracker-button-quiet" wire:click="cancel">Cancel</button> @endif
                    <button type="submit" class="tracker-button tracker-button-primary" wire:loading.attr="disabled" wire:target="save">
                        <span wire:loading.remove wire:target="save">{{ $editingId ? 'Save changes' : 'Create activity' }}</span>
                        <span wire:loading wire:target="save">Saving…</span>
                    </button>
                </div>
            </form>
        </div>

        <div class="tracker-admin-list-panel">
            <div class="tracker-section-heading">
                <div><p class="tracker-eyebrow">LIBRARY</p><h2>Team activities <span class="tracker-count">{{ $this->activities->count() }}</span></h2></div>
            </div>
            <div class="tracker-admin-list">
                @forelse ($this->activities as $activity)
                    <article class="tracker-admin-row">
                        <div class="tracker-admin-row-copy">
                            <span class="tracker-activity-marker {{ $activity->is_active ? 'marker-done' : '' }}" aria-hidden="true">{{ $activity->is_active ? '✓' : '—' }}</span>
                            <div><h3>{{ $activity->name }}</h3><p>{{ $activity->description ?: 'No description' }}</p><span>{{ $activity->responsibleUser?->name ?: 'Unassigned' }} · {{ $activity->daily_activities_count }} {{ Str::plural('day record', $activity->daily_activities_count) }}</span></div>
                        </div>
                        <div class="tracker-admin-row-actions">
                            <span class="tracker-status {{ $activity->is_active ? 'status-done' : 'status-not_reported' }}">{{ $activity->is_active ? 'Active' : 'Inactive' }}</span>
                            <button type="button" class="tracker-text-button" wire:click="startEditing({{ $activity->id }})">Edit</button>
                            <button type="button" class="tracker-text-button {{ $activity->is_active ? 'is-destructive' : '' }}" wire:click="toggleActive({{ $activity->id }})">{{ $activity->is_active ? 'Deactivate' : 'Reactivate' }}</button>
                        </div>
                    </article>
                @empty
                    <div class="tracker-empty-state"><span aria-hidden="true">✳</span><h3>Your activity library is empty</h3><p>Add the first reusable activity from the form.</p></div>
                @endforelse
            </div>
        </div>
    </section>
</div>
