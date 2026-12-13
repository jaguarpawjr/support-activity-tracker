<?php

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';

    public string $roleFilter = 'all';

    #[Locked]
    public ?int $viewingUserId = null;

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
    }

    public function updatedSearch(): void
    {
        $this->search = mb_substr($this->search, 0, 100);
        $this->resetPage();
    }

    public function updatedRoleFilter(): void
    {
        abort_unless(in_array($this->roleFilter, ['all', 'administrator', 'member'], true), 422);
        $this->resetPage();
    }

    public function showDetails(int $id): void
    {
        $user = User::query()->findOrFail($id);
        $this->authorize('view', $user);

        $this->viewingUserId = $user->id;
    }

    public function closeDetails(): void
    {
        $this->viewingUserId = null;
    }

    public function promote(int $id): void
    {
        $user = User::query()->findOrFail($id);
        $this->authorize('changeRole', $user);
        $this->resetErrorBag('roleAction');

        if ($user->isAdmin()) {
            $this->addError('roleAction', 'This user is already an administrator.');

            return;
        }

        $user->forceFill(['is_admin' => true])->save();

        session()->flash('success', "{$user->name} is now an administrator.");
        $this->resetPage();
        unset($this->users);
    }

    public function revoke(int $id): void
    {
        $user = User::query()->findOrFail($id);
        $this->authorize('changeRole', $user);
        $this->resetErrorBag('roleAction');

        if ($user->id === auth()->id()) {
            $this->addError('roleAction', 'You cannot remove your own administrator privileges.');

            return;
        }

        if (! $user->isAdmin()) {
            $this->addError('roleAction', 'This user is already a member.');

            return;
        }

        $user->forceFill(['is_admin' => false])->save();

        session()->flash('success', "Administrator privileges were removed from {$user->name}.");
        $this->resetPage();
        unset($this->users);
    }

    #[Computed]
    public function users()
    {
        $search = trim($this->search);

        return User::query()
            ->select(['id', 'name', 'email', 'is_admin', 'email_verified_at', 'created_at'])
            ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $query) => $query
                ->where('name', 'like', '%'.addcslashes($search, '\\%_').'%')
                ->orWhere('email', 'like', '%'.addcslashes($search, '\\%_').'%')))
            ->when($this->roleFilter === 'administrator', fn (Builder $query) => $query->where('is_admin', true))
            ->when($this->roleFilter === 'member', fn (Builder $query) => $query->where('is_admin', false))
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(10);
    }

    #[Computed]
    public function selectedUser(): ?User
    {
        if ($this->viewingUserId === null) {
            return null;
        }

        $user = User::query()
            ->select(['id', 'name', 'email', 'is_admin', 'email_verified_at', 'created_at'])
            ->findOrFail($this->viewingUserId);
        $this->authorize('view', $user);

        return $user;
    }
};
?>

<div class="tracker-page">
    <header class="tracker-page-heading">
        <div>
            <p class="tracker-eyebrow">ADMINISTRATION</p>
            <h1>User management</h1>
            <p class="tracker-subtitle">Create accounts, review access, and manage administrator privileges.</p>
        </div>
    </header>

    @if (session('success'))
        <div class="tracker-notice" role="status">{{ session('success') }}</div>
    @endif
    @error('roleAction')
        <div class="tracker-error" role="alert">{{ $message }}</div>
    @enderror

    <section class="tracker-admin-layout">
        <div class="tracker-admin-form-panel">
            <p class="tracker-eyebrow">NEW ACCOUNT</p>
            <h2>Create a user</h2>
            <p class="tracker-subtitle">Passwords must be at least 12 characters. New accounts are marked as verified, consistent with administrator provisioning.</p>

            <form method="POST" action="{{ route('admin.users.store') }}" class="tracker-admin-form">
                @csrf
                <label class="tracker-field-label" for="user-name">Full name</label>
                <input id="user-name" name="name" type="text" value="{{ old('name') }}" maxlength="255" autocomplete="name" required />
                @error('name') <p class="tracker-error">{{ $message }}</p> @enderror

                <label class="tracker-field-label" for="user-email">Email address</label>
                <input id="user-email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required />
                @error('email') <p class="tracker-error">{{ $message }}</p> @enderror

                <label class="tracker-field-label" for="user-password">Password</label>
                <input id="user-password" name="password" type="password" minlength="12" autocomplete="new-password" required />
                @error('password') <p class="tracker-error">{{ $message }}</p> @enderror

                <label class="tracker-field-label" for="user-password-confirmation">Confirm password</label>
                <input id="user-password-confirmation" name="password_confirmation" type="password" minlength="12" autocomplete="new-password" required />

                <label class="tracker-field-label" for="user-role">Role</label>
                <select id="user-role" name="role" class="tracker-admin-select" required>
                    <option value="member" @selected(old('role', 'member') === 'member')>Member</option>
                    <option value="administrator" @selected(old('role') === 'administrator')>Administrator</option>
                </select>
                @error('role') <p class="tracker-error">{{ $message }}</p> @enderror

                <div class="tracker-admin-form-actions">
                    <button type="submit" class="tracker-button tracker-button-primary">Create account</button>
                </div>
            </form>
        </div>

        <div class="tracker-admin-list-panel">
            <div class="tracker-section-heading">
                <div>
                    <p class="tracker-eyebrow">ACCOUNTS</p>
                    <h2>Registered users <span class="tracker-count">{{ $this->users->total() }}</span></h2>
                </div>
            </div>

            <section class="tracker-history-toolbar" aria-label="User filters">
                <div class="tracker-history-search">
                    <label for="users-search">SEARCH BY NAME OR EMAIL</label>
                    <input id="users-search" type="search" wire:model.live.debounce.300ms="search" maxlength="100" placeholder="Name or email" />
                </div>
                <div class="tracker-history-search">
                    <label for="users-role">ROLE</label>
                    <select id="users-role" wire:model.live="roleFilter" class="tracker-admin-select">
                        <option value="all">All roles</option>
                        <option value="administrator">Administrators</option>
                        <option value="member">Members</option>
                    </select>
                </div>
            </section>

            @forelse ($this->users as $user)
                <article class="tracker-admin-row">
                    <div class="tracker-admin-row-copy">
                        <span class="tracker-avatar" aria-hidden="true">{{ $user->initials() }}</span>
                        <div>
                            <h3>{{ $user->name }}</h3>
                            <p>{{ $user->email }}</p>
                            <span>Created {{ $user->created_at?->format('M j, Y') ?? 'Unknown' }}</span>
                        </div>
                    </div>
                    <div class="tracker-admin-row-actions">
                        <span class="tracker-status {{ $user->isAdmin() ? 'status-done' : 'status-not_reported' }}">{{ $user->isAdmin() ? 'Administrator' : 'Member' }}</span>
                        <button type="button" class="tracker-text-button" wire:click="showDetails({{ $user->id }})">Details</button>
                        @if ($user->isAdmin())
                            @if ($user->is(auth()->user()))
                                <span class="tracker-field-help">You cannot revoke your own role</span>
                            @else
                                <button
                                    type="button"
                                    class="tracker-text-button is-destructive"
                                    wire:click="revoke({{ $user->id }})"
                                    wire:confirm="Revoke administrator privileges? This user will lose access to administrator-only functionality."
                                >Revoke admin</button>
                            @endif
                        @else
                            <button
                                type="button"
                                class="tracker-text-button"
                                wire:click="promote({{ $user->id }})"
                                wire:confirm="Promote this member to administrator? Administrator privileges grant access to sensitive application-management functionality."
                            >Make admin</button>
                        @endif
                    </div>
                </article>
            @empty
                <div class="tracker-empty-state">
                    <span aria-hidden="true">○</span>
                    <h3>No users match</h3>
                    <p>Try a different name, email, or role filter.</p>
                </div>
            @endforelse

            @if ($this->users->hasPages())
                <div class="tracker-pagination">{{ $this->users->links() }}</div>
            @endif
        </div>
    </section>

    @if ($this->selectedUser)
        <div class="tracker-modal-backdrop" role="presentation" wire:click.self="closeDetails">
            <section class="tracker-modal" role="dialog" aria-modal="true" aria-labelledby="user-details-heading">
                <div class="tracker-modal-heading">
                    <div>
                        <p class="tracker-eyebrow">USER DETAILS</p>
                        <h2 id="user-details-heading">{{ $this->selectedUser->name }}</h2>
                    </div>
                    <button type="button" class="tracker-modal-close" wire:click="closeDetails" aria-label="Close user details">×</button>
                </div>
                <dl class="tracker-user-details">
                    <div><dt>Email address</dt><dd>{{ $this->selectedUser->email }}</dd></div>
                    <div><dt>Role</dt><dd>{{ $this->selectedUser->isAdmin() ? 'Administrator' : 'Member' }}</dd></div>
                    <div><dt>Account created</dt><dd>{{ $this->selectedUser->created_at?->format('F j, Y \a\t g:i A') ?? 'Unknown' }}</dd></div>
                    <div><dt>Email status</dt><dd>{{ $this->selectedUser->email_verified_at ? 'Verified' : 'Not verified' }}</dd></div>
                </dl>
            </section>
        </div>
    @endif
</div>
