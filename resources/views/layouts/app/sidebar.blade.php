<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-950">
        <flux:sidebar sticky collapsible class="tracker-sidebar border-e border-zinc-200 bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="hidden lg:flex" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('WORKSPACE')" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        Dashboard
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="list-bullet" :href="route('activities')" :current="request()->routeIs('activities*')" wire:navigate>
                        Activities
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="arrow-path" :href="route('handover')" :current="request()->routeIs('handover')" wire:navigate>
                        Handover
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="chart-bar" :href="route('reports')" :current="request()->routeIs('reports','activity-history')" wire:navigate>
                        Reports
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="users" :href="route('personnel')" :current="request()->routeIs('personnel')" wire:navigate>
                        Personnel
                    </flux:sidebar.item>
                    @can('create', \App\Models\SupportActivity::class)
                        <flux:sidebar.item icon="cog" :href="route('admin.activities')" :current="request()->routeIs('admin.activities')" wire:navigate>
                            Activity Management
                        </flux:sidebar.item>
                    @endcan
                    @can('viewAny', \App\Models\User::class)
                        <flux:sidebar.item icon="users" :href="route('admin.users')" :current="request()->routeIs('admin.users')" wire:navigate>
                            User Management
                        </flux:sidebar.item>
                    @endcan
                    <flux:sidebar.item icon="user-circle" :href="route('profile.edit')" :current="request()->routeIs('profile.edit','appearance.edit','security.edit')" wire:navigate>
                        Profile
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="cog" :href="route('appearance.edit')" :current="request()->routeIs('appearance.edit')" wire:navigate>
                        Settings
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                    <flux:text class="truncate">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Member' }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Profile') }}
                        </flux:menu.item>
                        <flux:menu.item :href="route('appearance.edit')" icon="adjustments-horizontal" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                        @can('create', \App\Models\SupportActivity::class)
                            <flux:menu.item :href="route('admin.activities')" icon="cog" wire:navigate>
                                {{ __('Activity Management') }}
                            </flux:menu.item>
                        @endcan
                        @can('viewAny', \App\Models\User::class)
                            <flux:menu.item :href="route('admin.users')" icon="users" wire:navigate>
                                {{ __('User Management') }}
                            </flux:menu.item>
                        @endcan
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        <nav class="tracker-mobile-nav lg:hidden" aria-label="Primary mobile navigation">
            <a href="{{ route('dashboard') }}" wire:navigate class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}" aria-label="Home">
                <span aria-hidden="true"><flux:icon.home class="size-5" /></span><small>Home</small>
            </a>
            <a href="{{ route('activities') }}" wire:navigate class="{{ request()->routeIs('activities*') ? 'is-active' : '' }}" aria-label="Activities">
                <span aria-hidden="true"><flux:icon.list-bullet class="size-5" /></span><small>Activities</small>
            </a>
            <a href="{{ route('handover') }}" wire:navigate class="{{ request()->routeIs('handover') ? 'is-active' : '' }}" aria-label="Handover">
                <span aria-hidden="true"><flux:icon.arrow-path class="size-5" /></span><small>Handover</small>
            </a>
            <a href="{{ route('reports') }}" wire:navigate class="{{ request()->routeIs('reports','activity-history') ? 'is-active' : '' }}" aria-label="Reports">
                <span aria-hidden="true"><flux:icon.chart-bar class="size-5" /></span><small>Reports</small>
            </a>
            <a href="{{ route('profile.edit') }}" wire:navigate class="{{ request()->routeIs('profile.edit','appearance.edit','security.edit') ? 'is-active' : '' }}" aria-label="Profile">
                <span aria-hidden="true"><flux:icon.user-circle class="size-5" /></span><small>Profile</small>
            </a>
        </nav>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
