<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Support Activity Tracker — Operational Visibility &amp; Seamless Handovers</title>
        <meta
            name="description"
            content="A centralized workspace that helps application support teams track daily operations, maintain accountability, document progress and ensure seamless handovers."
        />

        <link rel="icon" href="/favicon.ico" sizes="any" />
        <link rel="icon" href="/favicon.svg" type="image/svg+xml" />
        <link rel="apple-touch-icon" href="/apple-touch-icon.png" />

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>
            document.documentElement.classList.add('sat-js');
        </script>
    </head>
    <body class="sat-landing sat-font min-h-screen bg-[#F7F5F0] text-[#242824] antialiased selection:bg-[#607D69]/20 selection:text-[#242824]">
        {{-- SECTION A: Navigation --}}
        <header class="sat-hero-nav sticky top-0 z-50 border-b border-[#EAE8E1] bg-[#F7F5F0]/95 backdrop-blur-sm">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-3 text-[#242824] transition-opacity hover:opacity-85">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#344F40] text-white shadow-xs">
                        <x-app-logo-icon class="size-5" />
                    </span>
                    <span class="sat-display text-sm font-bold tracking-tight sm:text-base">
                        Support Activity Tracker
                    </span>
                </a>

                <nav class="hidden items-center gap-8 text-sm font-medium text-[#7B817B] lg:flex" aria-label="Primary navigation">
                    <a href="#features" class="sat-nav-link hover:text-[#242824]">Features</a>
                    <a href="#how-it-works" class="sat-nav-link hover:text-[#242824]">How It Works</a>
                    <a href="#benefits" class="sat-nav-link hover:text-[#242824]">Benefits</a>
                    <a href="#about" class="sat-nav-link hover:text-[#242824]">About</a>
                </nav>

                <div class="hidden items-center gap-3 lg:flex">
                    <a
                        href="{{ route('login') }}"
                        class="sat-btn rounded-lg px-3.5 py-2 text-sm font-medium text-[#242824] hover:bg-[#EAE8E1]/60"
                    >
                        Sign In
                    </a>
                    <a
                        href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                        class="sat-btn inline-flex items-center justify-center rounded-xl bg-[#344F40] px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-[#607D69] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#344F40]"
                    >
                        Access Workspace
                    </a>
                </div>

                <button
                    type="button"
                    id="sat-mobile-toggle"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#EAE8E1] bg-white text-[#242824] transition-colors hover:bg-[#F7F5F0] lg:hidden"
                    aria-expanded="false"
                    aria-controls="sat-mobile-menu"
                    aria-label="Toggle navigation menu"
                >
                    <svg id="sat-icon-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg id="sat-icon-close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <div id="sat-mobile-menu" class="sat-mobile-menu border-t border-[#EAE8E1] bg-[#F7F5F0] lg:hidden">
                <div class="sat-mobile-menu-inner">
                    <nav class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-4 sm:px-6" aria-label="Mobile navigation">
                        <a href="#features" data-sat-nav-link class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#242824] transition-colors hover:bg-white">Features</a>
                        <a href="#how-it-works" data-sat-nav-link class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#242824] transition-colors hover:bg-white">How It Works</a>
                        <a href="#benefits" data-sat-nav-link class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#242824] transition-colors hover:bg-white">Benefits</a>
                        <a href="#about" data-sat-nav-link class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#242824] transition-colors hover:bg-white">About</a>
                        <div class="mt-3 flex flex-col gap-2.5 border-t border-[#EAE8E1] pt-3">
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex h-11 items-center justify-center rounded-xl border border-[#EAE8E1] bg-white px-4 text-sm font-semibold text-[#242824] transition-colors hover:bg-[#F7F5F0]"
                            >
                                Sign In
                            </a>
                            <a
                                href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                                class="inline-flex h-11 items-center justify-center rounded-xl bg-[#344F40] px-4 text-sm font-semibold text-white transition-colors hover:bg-[#607D69]"
                            >
                                Access Workspace
                            </a>
                        </div>
                    </nav>
                </div>
            </div>
        </header>

        <main>
            {{-- SECTION B: Hero --}}
            <section class="border-b border-[#EAE8E1] py-14 sm:py-20 lg:py-24">
                <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-12 lg:px-8">
                    <div class="lg:col-span-6">
                        <p class="sat-hero-eyebrow text-xs font-semibold tracking-[0.16em] text-[#607D69] uppercase">
                            APPLICATION SUPPORT OPERATIONS
                        </p>
                        <h1 class="sat-hero-title sat-display mt-4 text-4xl font-semibold tracking-tight text-[#242824] sm:text-5xl lg:text-[3.25rem] lg:leading-[1.08]">
                            Every task accounted for. Every handover connected.
                        </h1>
                        <p class="sat-hero-copy mt-5 max-w-xl text-base leading-relaxed text-[#7B817B] sm:text-lg">
                            Bring your application support operations into one organized workspace. Track daily
                            activities, document progress, maintain accountability and ensure important information
                            never gets lost between shifts.
                        </p>

                        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                            <a
                                href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                                class="sat-hero-cta-primary sat-btn inline-flex h-12 w-full items-center justify-center rounded-xl bg-[#344F40] px-6 text-sm font-semibold text-white shadow-sm hover:bg-[#607D69] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#344F40] sm:w-auto"
                            >
                                Access Workspace
                            </a>
                            <a
                                href="#features"
                                class="sat-hero-cta-secondary sat-btn inline-flex h-12 w-full items-center justify-center rounded-xl border border-[#EAE8E1] bg-white px-6 text-sm font-semibold text-[#242824] hover:border-[#607D69]/50 hover:bg-[#F7F5F0] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#344F40] sm:w-auto"
                            >
                                Explore Features
                            </a>
                        </div>

                        <p class="sat-hero-meta mt-6 flex items-center gap-2 text-sm text-[#7B817B]">
                            <span class="inline-block h-2 w-2 rounded-full bg-[#39845D]" aria-hidden="true"></span>
                            Built for visibility, accountability and operational continuity.
                        </p>
                    </div>

                    {{-- Right column: Realistic Workspace Showcase modeled after the mobile reference --}}
                    <div class="sat-hero-preview lg:col-span-6" aria-label="Illustrative Support Activity Tracker workspace preview">
                        <div class="sat-card-interactive rounded-3xl border border-[#EAE8E1] bg-white p-4 shadow-[0_20px_50px_-24px_rgba(36,40,36,0.18)] sm:p-6">
                            <div class="rounded-2xl border border-[#EAE8E1] bg-[#F7F5F0] p-4 sm:p-5">
                                {{-- Greeting & date header --}}
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="sat-display text-xl font-semibold tracking-tight text-[#242824]">
                                            Good morning, Ama
                                        </p>
                                        <p class="mt-0.5 text-xs text-[#7B817B]">
                                            Here is what needs attention today.
                                        </p>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#EAE8E1] bg-white px-3 py-1 text-[11px] font-medium text-[#242824]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#39845D]" aria-hidden="true"></span>
                                        Working day · Active
                                    </span>
                                </div>

                                {{-- Summary tiles (inspired by reference top tiles) --}}
                                <div class="mt-4 grid grid-cols-2 gap-3">
                                    <div class="sat-card-interactive rounded-2xl border border-[#EAE8E1] bg-white p-3.5 shadow-2xs">
                                        <p class="text-[10px] font-semibold tracking-wider text-[#7B817B] uppercase">
                                            Today's Activities
                                        </p>
                                        <p class="sat-display mt-1.5 text-2xl font-semibold text-[#242824]">12</p>
                                        <p class="mt-1 text-[11px] font-medium text-[#39845D]">
                                            8 DONE · 3 PENDING
                                        </p>
                                    </div>
                                    <div class="sat-card-interactive rounded-2xl border border-[#EAE8E1] bg-white p-3.5 shadow-2xs">
                                        <p class="text-[10px] font-semibold tracking-wider text-[#7B817B] uppercase">
                                            Needs Attention
                                        </p>
                                        <p class="sat-display mt-1.5 text-2xl font-semibold text-[#242824]">3</p>
                                        <p class="mt-1 text-[11px] font-medium text-[#D99A42]">
                                            1 HANDOVER ACTIVE
                                        </p>
                                    </div>
                                </div>

                                {{-- Filter pills --}}
                                <div class="mt-4 flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter sample updates">
                                    <button type="button" data-sat-filter="all" aria-pressed="true" class="sat-filter-pill rounded-full bg-[#607D69] px-3 py-1 text-[11px] font-semibold text-white">ALL</button>
                                    <button type="button" data-sat-filter="pending" aria-pressed="false" class="sat-filter-pill rounded-full border border-[#EAE8E1] bg-white px-3 py-1 text-[11px] font-medium text-[#7B817B]">PENDING</button>
                                    <button type="button" data-sat-filter="done" aria-pressed="false" class="sat-filter-pill rounded-full border border-[#EAE8E1] bg-white px-3 py-1 text-[11px] font-medium text-[#7B817B]">DONE</button>
                                    <button type="button" data-sat-filter="not_reported" aria-pressed="false" class="sat-filter-pill rounded-full border border-[#EAE8E1] bg-white px-3 py-1 text-[11px] font-medium text-[#7B817B]">NOT REPORTED</button>
                                </div>

                                {{-- Activity list --}}
                                <p class="mt-4 text-[10px] font-semibold tracking-[0.14em] text-[#7B817B] uppercase">
                                    RECENT UPDATES &amp; STATUS
                                </p>
                                <div id="sat-preview-list" class="mt-2 divide-y divide-[#EAE8E1] overflow-hidden rounded-2xl border border-[#EAE8E1] bg-white">
                                    <div data-sat-status="pending" class="sat-row-interactive flex items-start justify-between gap-3 p-3.5">
                                        <div class="flex min-w-0 items-start gap-3">
                                            <div class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#F7F5F0] text-xs font-semibold text-[#344F40]">
                                                AM
                                                <span class="absolute right-0 bottom-0 h-2.5 w-2.5 rounded-full border-2 border-white bg-[#D99A42]" aria-hidden="true"></span>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <p class="truncate text-xs font-semibold text-[#242824]">SMS Gateway Reconciliation</p>
                                                </div>
                                                <p class="mt-0.5 text-[11px] text-[#7B817B]">
                                                    Ama Mensah · 09:15 — "Awaiting gateway logs."
                                                </p>
                                            </div>
                                        </div>
                                        <span class="shrink-0 rounded-full bg-[#D99A42]/15 px-2.5 py-0.5 text-[11px] font-semibold text-[#9C661A]">
                                            Pending
                                        </span>
                                    </div>

                                    <div data-sat-status="done" class="sat-row-interactive flex items-start justify-between gap-3 p-3.5">
                                        <div class="flex min-w-0 items-start gap-3">
                                            <div class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#F7F5F0] text-xs font-semibold text-[#344F40]">
                                                DO
                                                <span class="absolute right-0 bottom-0 h-2.5 w-2.5 rounded-full border-2 border-white bg-[#39845D]" aria-hidden="true"></span>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="truncate text-xs font-semibold text-[#242824]">Core Settlement Batch Check</p>
                                                <p class="mt-0.5 text-[11px] text-[#7B817B]">
                                                    Daniel Owusu · 08:40 — "Verified across all nodes."
                                                </p>
                                            </div>
                                        </div>
                                        <span class="shrink-0 rounded-full bg-[#39845D]/12 px-2.5 py-0.5 text-[11px] font-semibold text-[#2A6646]">
                                            Done
                                        </span>
                                    </div>

                                    <div data-sat-status="done" class="sat-row-interactive flex items-start justify-between gap-3 p-3.5">
                                        <div class="flex min-w-0 items-start gap-3">
                                            <div class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#F7F5F0] text-xs font-semibold text-[#344F40]">
                                                KB
                                                <span class="absolute right-0 bottom-0 h-2.5 w-2.5 rounded-full border-2 border-white bg-[#39845D]" aria-hidden="true"></span>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="truncate text-xs font-semibold text-[#242824]">Overnight Queue Health</p>
                                                <p class="mt-0.5 text-[11px] text-[#7B817B]">
                                                    Kofi Boateng · 08:05 — "Zero failed webhook jobs."
                                                </p>
                                            </div>
                                        </div>
                                        <span class="shrink-0 rounded-full bg-[#39845D]/12 px-2.5 py-0.5 text-[11px] font-semibold text-[#2A6646]">
                                            Done
                                        </span>
                                    </div>

                                    <div id="sat-preview-empty" class="hidden p-4 text-center text-xs text-[#7B817B]">
                                        All scheduled shift checks have been reported for this sample window.
                                    </div>
                                </div>

                                {{-- Handover notification --}}
                                <div class="sat-card-interactive mt-3 flex items-start gap-3 rounded-2xl border border-[#607D69]/30 bg-white p-3.5">
                                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#607D69]/15 text-[#344F40]" aria-hidden="true">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M7 17L17 7M17 7H9M17 7v8" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="text-[11px] font-semibold tracking-wide text-[#344F40] uppercase">
                                                Handover Notification
                                            </p>
                                            <span class="text-[11px] text-[#7B817B]">Shift AM → PM</span>
                                        </div>
                                        <p class="mt-0.5 text-xs leading-relaxed text-[#242824]">
                                            "SMS Gateway Reconciliation carried forward with 2 prior notes attached."
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- SECTION C: Value Proposition --}}
            <section id="about" class="sat-anchor border-b border-[#EAE8E1] bg-white py-16 sm:py-24">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                        <div class="sat-reveal lg:col-span-6">
                            <p class="text-xs font-semibold tracking-[0.14em] text-[#607D69] uppercase">
                                WHY IT MATTERS
                            </p>
                            <h2 class="sat-display mt-3 text-3xl font-semibold tracking-tight text-[#242824] sm:text-4xl">
                                Support operations deserve more than scattered updates.
                            </h2>
                            <p class="mt-4 text-base leading-relaxed text-[#7B817B]">
                                When operational activities are spread across messages, spreadsheets and individual notes,
                                visibility becomes difficult and handovers become unreliable.
                            </p>
                        </div>

                        <div class="sat-photo-reveal lg:col-span-6" style="--sat-delay: 100ms;">
                            <figure class="overflow-hidden rounded-3xl border border-[#EAE8E1] bg-[#F7F5F0] p-2 shadow-xs">
                                <div class="relative aspect-[3/2] overflow-hidden rounded-2xl bg-[#EAE8E1]/50">
                                    <picture>
                                        <source
                                            type="image/webp"
                                            srcset="/images/landing/team-collaboration-640.webp 640w, /images/landing/team-collaboration-1080.webp 1080w"
                                            sizes="(min-width: 1024px) 520px, 100vw"
                                        />
                                        <img
                                            src="/images/landing/team-collaboration-1080.jpg"
                                            alt="Application support engineers collaborating around laptops at a shared workspace table"
                                            width="1080"
                                            height="720"
                                            loading="lazy"
                                            decoding="async"
                                            class="sat-photo-img h-full w-full object-cover"
                                        />
                                    </picture>
                                    <div class="pointer-events-none absolute inset-0 ring-1 ring-inset ring-[#242824]/5" aria-hidden="true"></div>
                                </div>
                                <figcaption class="px-3 pt-2.5 pb-1 text-xs text-[#7B817B]">
                                    Shared daily context keeps engineers and shift leads aligned without chasing status threads.
                                </figcaption>
                            </figure>
                        </div>
                    </div>

                    <div class="sat-stagger mt-12 grid grid-cols-1 gap-10 border-t border-[#EAE8E1] pt-10 md:grid-cols-3 md:gap-8" style="--sat-stagger-step: 85ms;">
                        <div class="sat-stagger-item flex flex-col" style="--sat-index: 0;">
                            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#EAE8E1] bg-[#F7F5F0] text-[#344F40]">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="7" height="7" rx="1.5" />
                                    <rect x="14" y="4" width="7" height="7" rx="1.5" />
                                    <rect x="8.5" y="14" width="7" height="7" rx="1.5" />
                                    <path d="M10 7.5h4M12 11v3" stroke-dasharray="2 2" />
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-[#607D69]">01</span>
                            <h3 class="sat-display mt-1 text-lg font-semibold text-[#242824]">
                                Fragmented activity tracking
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-[#7B817B]">
                                Daily checks get buried in chat threads, individual spreadsheets, and private notes,
                                leaving no single record of operational work.
                            </p>
                        </div>

                        <div class="sat-stagger-item flex flex-col" style="--sat-index: 1;">
                            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#EAE8E1] bg-[#F7F5F0] text-[#344F40]">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z" />
                                    <circle cx="12" cy="12" r="2.5" />
                                    <path d="M4 4l16 16" />
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-[#607D69]">02</span>
                            <h3 class="sat-display mt-1 text-lg font-semibold text-[#242824]">
                                Limited operational visibility
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-[#7B817B]">
                                Team leads and incoming shifts cannot tell at a glance which routine activities are
                                completed, pending follow-up, or still unreported.
                            </p>
                        </div>

                        <div class="sat-stagger-item flex flex-col" style="--sat-index: 2;">
                            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#EAE8E1] bg-[#F7F5F0] text-[#344F40]">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M7 7h10v10" />
                                    <path d="M7 17L17 7" />
                                    <path d="M4 12a8 8 0 0 1 8-8" stroke-dasharray="2.5 2.5" />
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-[#607D69]">03</span>
                            <h3 class="sat-display mt-1 text-lg font-semibold text-[#242824]">
                                Incomplete handovers
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-[#7B817B]">
                                Without structured continuity, earlier remarks disappear between shift changes and
                                engineers spend time retracing steps already taken.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- SECTION D: Core Features (4 distinct visual treatments) --}}
            <section id="features" class="sat-anchor border-b border-[#EAE8E1] py-16 sm:py-24">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div class="sat-reveal max-w-2xl">
                        <p class="text-xs font-semibold tracking-[0.14em] text-[#607D69] uppercase">
                            CORE CAPABILITIES
                        </p>
                        <h2 class="sat-display mt-3 text-3xl font-semibold tracking-tight text-[#242824] sm:text-4xl">
                            Everything your support team needs to stay aligned.
                        </h2>
                    </div>

                    <div class="mt-14 space-y-16 lg:space-y-24">
                        {{-- FEATURE 1: Daily Activity Tracking (Text left, Activity list visual right) --}}
                        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                            <div class="sat-reveal lg:col-span-5">
                                <span class="inline-flex items-center rounded-full border border-[#EAE8E1] bg-white px-3 py-1 text-xs font-semibold text-[#607D69]">
                                    Feature 01 · Daily Activity Tracking
                                </span>
                                <h3 class="sat-display mt-4 text-2xl font-semibold tracking-tight text-[#242824] sm:text-3xl">
                                    Daily Activity Tracking
                                </h3>
                                <p class="mt-3 text-base leading-relaxed text-[#7B817B]">
                                    Organize recurring operational tasks and keep track of what needs attention
                                    throughout the day.
                                </p>
                                <ul class="mt-6 space-y-2.5 text-sm text-[#242824]">
                                    <li class="flex items-center gap-2.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#39845D]" aria-hidden="true"></span>
                                        Clear Done, Pending, and Not Reported states per day
                                    </li>
                                    <li class="flex items-center gap-2.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#607D69]" aria-hidden="true"></span>
                                        Quick status filters for focused shift triage
                                    </li>
                                </ul>
                            </div>

                            <div class="sat-reveal lg:col-span-7" style="--sat-delay: 100ms;">
                                <div class="sat-card-interactive rounded-3xl border border-[#EAE8E1] bg-white p-5 shadow-xs sm:p-6">
                                    <div class="flex items-center justify-between border-b border-[#EAE8E1] pb-3.5">
                                        <div>
                                            <p class="text-[11px] font-semibold tracking-wider text-[#7B817B] uppercase">Today's Checklist</p>
                                            <p class="sat-display text-sm font-semibold text-[#242824]">Support Operations</p>
                                        </div>
                                        <span class="rounded-full bg-[#F7F5F0] px-3 py-1 text-xs font-medium text-[#7B817B]">3 shown</span>
                                    </div>

                                    <div class="sat-stagger mt-4 space-y-3" style="--sat-stagger-step: 80ms;">
                                        <div class="sat-stagger-item sat-row-interactive flex items-center justify-between gap-4 rounded-2xl border border-[#EAE8E1] bg-[#F7F5F0]/60 px-4 py-3.5" style="--sat-index: 0;">
                                            <div class="flex items-center gap-3">
                                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#39845D]/15 text-xs font-bold text-[#39845D]">✓</span>
                                                <div>
                                                    <p class="text-sm font-semibold text-[#242824]">Core Banking Health Check</p>
                                                    <p class="text-xs text-[#7B817B]">Services verified before market open</p>
                                                </div>
                                            </div>
                                            <span class="shrink-0 rounded-full bg-[#39845D]/12 px-3 py-1 text-xs font-semibold text-[#2A6646]">Done</span>
                                        </div>

                                        <div class="sat-stagger-item sat-row-interactive flex items-center justify-between gap-4 rounded-2xl border border-[#D99A42]/40 bg-white px-4 py-3.5 shadow-2xs" style="--sat-index: 1;">
                                            <div class="flex items-center gap-3">
                                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#D99A42]/15 text-xs font-bold text-[#D99A42]">!</span>
                                                <div>
                                                    <p class="text-sm font-semibold text-[#242824]">Payment Webhook Queue</p>
                                                    <p class="text-xs text-[#7B817B]">Retry queue under vendor observation</p>
                                                </div>
                                            </div>
                                            <span class="shrink-0 rounded-full bg-[#D99A42]/15 px-3 py-1 text-xs font-semibold text-[#9C661A]">Pending</span>
                                        </div>

                                        <div class="sat-stagger-item sat-row-interactive flex items-center justify-between gap-4 rounded-2xl border border-[#EAE8E1] bg-white px-4 py-3.5" style="--sat-index: 2;">
                                            <div class="flex items-center gap-3">
                                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EAE8E1] text-xs font-bold text-[#7B817B]">·</span>
                                                <div>
                                                    <p class="text-sm font-semibold text-[#242824]">End-of-Day Archive Audit</p>
                                                    <p class="text-xs text-[#7B817B]">Awaiting afternoon shift submission</p>
                                                </div>
                                            </div>
                                            <span class="shrink-0 rounded-full bg-[#F7F5F0] px-3 py-1 text-xs font-semibold text-[#7B817B]">Not Reported</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- FEATURE 2: Team Accountability (Timeline visual left, Text right) --}}
                        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                            <div class="sat-reveal order-2 lg:order-1 lg:col-span-7" style="--sat-delay: 80ms;">
                                <div class="sat-card-interactive rounded-3xl border border-[#EAE8E1] bg-white p-5 shadow-xs sm:p-6">
                                    <div class="mb-4 flex items-center justify-between">
                                        <p class="text-xs font-semibold tracking-wider text-[#7B817B] uppercase">Attributed Update Stream</p>
                                        <span class="text-xs font-medium text-[#607D69]">Actor &amp; Timestamp Locked</span>
                                    </div>

                                    <ol class="sat-stagger relative ml-3 space-y-5 border-l border-[#EAE8E1] pl-6" style="--sat-stagger-step: 95ms;">
                                        <li class="sat-stagger-item relative" style="--sat-index: 0;">
                                            <span class="absolute -left-[31px] top-1 flex h-3.5 w-3.5 items-center justify-center rounded-full border-2 border-white bg-[#D99A42] shadow-2xs"></span>
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <div class="flex items-center gap-2.5">
                                                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#F7F5F0] text-[11px] font-semibold text-[#344F40]">AM</span>
                                                    <span class="text-sm font-semibold text-[#242824]">Ama Mensah</span>
                                                </div>
                                                <span class="text-xs text-[#7B817B]">09:15 · Pending</span>
                                            </div>
                                            <p class="mt-1.5 rounded-xl bg-[#F7F5F0] px-3.5 py-2.5 text-xs leading-relaxed text-[#242824]">
                                                "Awaiting reconciliation of SMS gateway logs."
                                            </p>
                                        </li>

                                        <li class="sat-stagger-item relative" style="--sat-index: 1;">
                                            <span class="absolute -left-[31px] top-1 flex h-3.5 w-3.5 items-center justify-center rounded-full border-2 border-white bg-[#D99A42] shadow-2xs"></span>
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <div class="flex items-center gap-2.5">
                                                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#F7F5F0] text-[11px] font-semibold text-[#344F40]">DO</span>
                                                    <span class="text-sm font-semibold text-[#242824]">Daniel Owusu</span>
                                                </div>
                                                <span class="text-xs text-[#7B817B]">11:40 · Pending</span>
                                            </div>
                                            <p class="mt-1.5 rounded-xl bg-[#F7F5F0] px-3.5 py-2.5 text-xs leading-relaxed text-[#242824]">
                                                "Investigation ongoing; discrepancy identified in batch 42."
                                            </p>
                                        </li>

                                        <li class="sat-stagger-item relative" style="--sat-index: 2;">
                                            <span class="absolute -left-[31px] top-1 flex h-3.5 w-3.5 items-center justify-center rounded-full border-2 border-white bg-[#39845D] shadow-2xs"></span>
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <div class="flex items-center gap-2.5">
                                                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#39845D]/15 text-[11px] font-semibold text-[#2A6646]">KB</span>
                                                    <span class="text-sm font-semibold text-[#242824]">Kofi Boateng</span>
                                                </div>
                                                <span class="text-xs font-medium text-[#39845D]">14:20 · Done</span>
                                            </div>
                                            <p class="mt-1.5 rounded-xl bg-[#F7F5F0] px-3.5 py-2.5 text-xs leading-relaxed text-[#242824]">
                                                "Gateway confirmed delivery counts; queue closed."
                                            </p>
                                        </li>
                                    </ol>
                                </div>
                            </div>

                            <div class="sat-reveal order-1 lg:order-2 lg:col-span-5">
                                <span class="inline-flex items-center rounded-full border border-[#EAE8E1] bg-white px-3 py-1 text-xs font-semibold text-[#607D69]">
                                    Feature 02 · Team Accountability
                                </span>
                                <h3 class="sat-display mt-4 text-2xl font-semibold tracking-tight text-[#242824] sm:text-3xl">
                                    Team Accountability
                                </h3>
                                <p class="mt-3 text-base leading-relaxed text-[#7B817B]">
                                    Every update is connected to the personnel member who submitted it, including the
                                    remark and timestamp.
                                </p>
                                <p class="mt-4 text-sm leading-relaxed text-[#7B817B]">
                                    Status updates never overwrite earlier context—your team always sees who acted, what
                                    they observed, and exactly when each change occurred.
                                </p>
                            </div>
                        </div>

                        {{-- FEATURE 3: Seamless Handovers (Text left, Selective photograph + Focused handover visual right) --}}
                        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                            <div class="sat-reveal lg:col-span-5">
                                <span class="inline-flex items-center rounded-full border border-[#EAE8E1] bg-white px-3 py-1 text-xs font-semibold text-[#607D69]">
                                    Feature 03 · Seamless Handovers
                                </span>
                                <h3 class="sat-display mt-4 text-2xl font-semibold tracking-tight text-[#242824] sm:text-3xl">
                                    Seamless Handovers
                                </h3>
                                <p class="mt-3 text-base leading-relaxed text-[#7B817B]">
                                    Carry unresolved activities forward with their previous updates and context intact,
                                    so the next person knows exactly where to continue.
                                </p>
                                <ul class="mt-6 space-y-2.5 text-sm text-[#242824]">
                                    <li class="flex items-center gap-2.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#D99A42]" aria-hidden="true"></span>
                                        Pending tasks carry forward automatically across shifts
                                    </li>
                                    <li class="flex items-center gap-2.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#607D69]" aria-hidden="true"></span>
                                        Prior remarks remain visible without manual copy-paste
                                    </li>
                                </ul>
                            </div>

                            <div class="lg:col-span-7">
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-12 sm:items-stretch">
                                    <div class="sat-photo-reveal sm:col-span-5" style="--sat-delay: 60ms;">
                                        <figure class="flex h-full flex-col overflow-hidden rounded-3xl border border-[#EAE8E1] bg-white p-2 shadow-xs">
                                            <div class="relative aspect-[3/4] flex-1 overflow-hidden rounded-2xl bg-[#F7F5F0]">
                                                <picture>
                                                    <source
                                                        type="image/webp"
                                                        srcset="/images/landing/shift-review-540.webp 540w, /images/landing/shift-review-900.webp 900w"
                                                        sizes="(min-width: 1024px) 260px, (min-width: 640px) 40vw, 100vw"
                                                    />
                                                    <img
                                                        src="/images/landing/shift-review-900.jpg"
                                                        alt="Two technical specialists reviewing operational notes together on a laptop in a modern office"
                                                        width="900"
                                                        height="1200"
                                                        loading="lazy"
                                                        decoding="async"
                                                        class="sat-photo-img h-full w-full object-cover object-top"
                                                    />
                                                </picture>
                                                <div class="pointer-events-none absolute inset-0 ring-1 ring-inset ring-[#242824]/5" aria-hidden="true"></div>
                                            </div>
                                        </figure>
                                    </div>

                                    <div class="sat-reveal sm:col-span-7" style="--sat-delay: 140ms;">
                                        <div class="sat-card-interactive flex h-full flex-col justify-center rounded-3xl border border-[#EAE8E1] bg-white p-5 shadow-xs sm:p-6">
                                            <div class="rounded-2xl border border-[#D99A42]/35 bg-[#F7F5F0] p-4 sm:p-5">
                                                <div class="flex flex-wrap items-center justify-between gap-2">
                                                    <div class="flex items-center gap-2">
                                                        <span class="rounded-md bg-[#344F40] px-2 py-0.5 text-[10px] font-semibold tracking-wider text-white uppercase">
                                                            Handover Active
                                                        </span>
                                                        <span class="text-xs font-medium text-[#7B817B]">Unresolved task</span>
                                                    </div>
                                                    <span class="rounded-full bg-[#D99A42]/15 px-2.5 py-0.5 text-xs font-semibold text-[#9C661A]">
                                                        Pending
                                                    </span>
                                                </div>

                                                <h4 class="sat-display mt-3 text-lg font-semibold text-[#242824]">
                                                    Partner Settlement File Sync
                                                </h4>

                                                <div class="mt-4 space-y-2.5 rounded-xl border border-[#EAE8E1] bg-white p-3.5">
                                                    <p class="text-[11px] font-semibold tracking-wider text-[#7B817B] uppercase">
                                                        Previous Remark Preserved
                                                    </p>
                                                    <p class="text-sm leading-relaxed text-[#242824]">
                                                        "SFTP export timed out at 07:30. Re-queued batch #108; vendor support
                                                        confirming checksum before afternoon run."
                                                    </p>
                                                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-[#EAE8E1] pt-2.5 text-xs text-[#7B817B]">
                                                        <span class="flex items-center gap-2 font-medium text-[#242824]">
                                                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#607D69]/15 text-[10px] font-semibold text-[#344F40]">DO</span>
                                                            Last updated by Daniel Owusu
                                                        </span>
                                                        <span>11:40 AM · Context ready for next shift</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- FEATURE 4: Operational Reporting (Reporting metrics visual left, Text right) --}}
                        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                            <div class="sat-reveal order-2 lg:order-1 lg:col-span-7" style="--sat-delay: 80ms;">
                                <div class="sat-card-interactive rounded-3xl border border-[#EAE8E1] bg-white p-5 shadow-xs sm:p-6">
                                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EAE8E1] pb-4">
                                        <div>
                                            <p class="text-[11px] font-semibold tracking-wider text-[#7B817B] uppercase">
                                                Activity History Range
                                            </p>
                                            <p class="sat-display text-base font-semibold text-[#242824]">
                                                Nov 01 — Nov 30
                                            </p>
                                        </div>
                                        <span class="rounded-xl border border-[#EAE8E1] bg-[#F7F5F0] px-3 py-1.5 text-xs font-medium text-[#242824]">
                                            Up to 1 year searchable
                                        </span>
                                    </div>

                                    <div class="sat-stagger mt-4 grid grid-cols-3 gap-3" style="--sat-stagger-step: 75ms;">
                                        <div class="sat-stagger-item rounded-2xl bg-[#F7F5F0] p-3.5" style="--sat-index: 0;">
                                            <p class="text-[11px] font-medium text-[#7B817B]">Total Logged</p>
                                            <p class="sat-display mt-1 text-2xl font-semibold text-[#242824]">248</p>
                                        </div>
                                        <div class="sat-stagger-item rounded-2xl bg-[#F7F5F0] p-3.5" style="--sat-index: 1;">
                                            <p class="text-[11px] font-medium text-[#7B817B]">Completed</p>
                                            <p class="sat-display mt-1 text-2xl font-semibold text-[#39845D]">86%</p>
                                        </div>
                                        <div class="sat-stagger-item rounded-2xl bg-[#F7F5F0] p-3.5" style="--sat-index: 2;">
                                            <p class="text-[11px] font-medium text-[#7B817B]">Pending</p>
                                            <p class="sat-display mt-1 text-2xl font-semibold text-[#D99A42]">14%</p>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <div class="flex justify-between text-xs text-[#7B817B]">
                                            <span>Completion ratio</span>
                                            <span class="font-semibold text-[#242824]">213 Done · 35 Pending</span>
                                        </div>
                                        <div class="mt-2 flex h-2.5 w-full overflow-hidden rounded-full bg-[#EAE8E1]">
                                            <div class="h-full w-[86%] bg-[#39845D]"></div>
                                            <div class="h-full w-[14%] bg-[#D99A42]"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="sat-reveal order-1 lg:order-2 lg:col-span-5">
                                <span class="inline-flex items-center rounded-full border border-[#EAE8E1] bg-white px-3 py-1 text-xs font-semibold text-[#607D69]">
                                    Feature 04 · Operational Reporting
                                </span>
                                <h3 class="sat-display mt-4 text-2xl font-semibold tracking-tight text-[#242824] sm:text-3xl">
                                    Operational Reporting
                                </h3>
                                <p class="mt-3 text-base leading-relaxed text-[#7B817B]">
                                    Review historical activities, track progress and investigate operational performance
                                    across custom date ranges.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- SECTION E: How It Works --}}
            <section id="how-it-works" class="sat-anchor border-b border-[#EAE8E1] bg-white py-16 sm:py-24">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div class="sat-reveal max-w-2xl">
                        <p class="text-xs font-semibold tracking-[0.14em] text-[#607D69] uppercase">
                            WORKFLOW
                        </p>
                        <h2 class="sat-display mt-3 text-3xl font-semibold tracking-tight text-[#242824] sm:text-4xl">
                            A simpler way to manage daily operations.
                        </h2>
                    </div>

                    <div class="relative mt-12">
                        <div class="pointer-events-none absolute top-6 right-12 left-12 hidden h-px bg-[#EAE8E1] lg:block" aria-hidden="true"></div>

                        <ol class="sat-stagger grid grid-cols-1 gap-8 border-l border-[#EAE8E1] pl-6 lg:grid-cols-4 lg:gap-8 lg:border-l-0 lg:pl-0" style="--sat-stagger-step: 90ms;">
                            <li class="sat-stagger-item relative" style="--sat-index: 0;">
                                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl border border-[#EAE8E1] bg-[#F7F5F0] text-sm font-semibold text-[#344F40]">
                                    01
                                </span>
                                <h3 class="sat-display mt-4 text-lg font-semibold text-[#242824]">Record</h3>
                                <p class="mt-2 text-sm leading-relaxed text-[#7B817B]">
                                    Activities are organized for the operational day.
                                </p>
                            </li>

                            <li class="sat-stagger-item relative" style="--sat-index: 1;">
                                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl border border-[#EAE8E1] bg-[#F7F5F0] text-sm font-semibold text-[#344F40]">
                                    02
                                </span>
                                <h3 class="sat-display mt-4 text-lg font-semibold text-[#242824]">Update</h3>
                                <p class="mt-2 text-sm leading-relaxed text-[#7B817B]">
                                    Personnel submit Done or Pending statuses with remarks.
                                </p>
                            </li>

                            <li class="sat-stagger-item relative" style="--sat-index: 2;">
                                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl border border-[#EAE8E1] bg-[#F7F5F0] text-sm font-semibold text-[#344F40]">
                                    03
                                </span>
                                <h3 class="sat-display mt-4 text-lg font-semibold text-[#242824]">Review</h3>
                                <p class="mt-2 text-sm leading-relaxed text-[#7B817B]">
                                    The team sees the latest progress alongside the complete activity history.
                                </p>
                            </li>

                            <li class="sat-stagger-item relative" style="--sat-index: 3;">
                                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl border border-[#607D69]/35 bg-[#344F40] text-sm font-semibold text-white">
                                    04
                                </span>
                                <h3 class="sat-display mt-4 text-lg font-semibold text-[#242824]">Handover</h3>
                                <p class="mt-2 text-sm leading-relaxed text-[#7B817B]">
                                    Unresolved work moves forward with its context preserved.
                                </p>
                            </li>
                        </ol>
                    </div>
                </div>
            </section>

            {{-- SECTION F: Operational Accountability --}}
            <section class="border-b border-[#EAE8E1] py-16 sm:py-24">
                <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
                    <div class="sat-reveal lg:col-span-5">
                        <p class="text-xs font-semibold tracking-[0.14em] text-[#607D69] uppercase">
                            TRACEABILITY &amp; CONTINUITY
                        </p>
                        <h2 class="sat-display mt-3 text-3xl font-semibold tracking-tight text-[#242824] sm:text-4xl">
                            Know what happened, who handled it and when.
                        </h2>
                        <p class="mt-4 text-base leading-relaxed text-[#7B817B]">
                            Every activity update contributes to a reliable operational history. Team members and
                            authorized administrators can review the progression of work without losing previous
                            submissions.
                        </p>
                        <div class="mt-6 rounded-2xl border border-[#EAE8E1] bg-white p-4">
                            <p class="text-xs font-semibold text-[#344F40]">Append-only audit trail</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#7B817B]">
                                Status changes never erase earlier handover notes, ensuring full continuity across
                                shifts and management reviews.
                            </p>
                        </div>
                    </div>

                    <div class="sat-reveal lg:col-span-7" style="--sat-delay: 80ms;">
                        <div class="sat-card-interactive rounded-3xl border border-[#EAE8E1] bg-white p-6 shadow-xs sm:p-8">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#EAE8E1] pb-4">
                                <div>
                                    <p class="text-[11px] font-semibold tracking-wider text-[#607D69] uppercase">
                                        Illustrative Example
                                    </p>
                                    <h3 class="sat-display mt-0.5 text-lg font-semibold text-[#242824]">
                                        SMS Gateway Reconciliation Timeline
                                    </h3>
                                </div>
                                <span class="rounded-full bg-[#39845D]/12 px-3 py-1 text-xs font-semibold text-[#2A6646]">
                                    Resolved · 3 updates
                                </span>
                            </div>

                            <ol class="sat-stagger relative mt-6 ml-3 space-y-6 border-l-2 border-[#EAE8E1] pl-6" style="--sat-stagger-step: 100ms;">
                                <li class="sat-stagger-item relative" style="--sat-index: 0;">
                                    <span class="absolute -left-[33px] top-1 h-4 w-4 rounded-full border-4 border-white bg-[#D99A42] ring-1 ring-[#D99A42]/40"></span>
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="text-sm font-semibold text-[#242824]">
                                            <span class="font-mono text-xs text-[#7B817B]">09:15</span>
                                            <span class="mx-1.5 text-[#EAE8E1]">—</span>
                                            Ama Mensah
                                        </p>
                                        <span class="rounded-full bg-[#D99A42]/15 px-2.5 py-0.5 text-xs font-semibold text-[#9C661A]">
                                            Pending
                                        </span>
                                    </div>
                                    <p class="mt-2 rounded-xl border border-[#EAE8E1] bg-[#F7F5F0] px-4 py-3 text-sm text-[#242824]">
                                        "Awaiting reconciliation of SMS gateway logs."
                                    </p>
                                </li>

                                <li class="sat-stagger-item relative" style="--sat-index: 1;">
                                    <span class="absolute -left-[33px] top-1 h-4 w-4 rounded-full border-4 border-white bg-[#D99A42] ring-1 ring-[#D99A42]/40"></span>
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="text-sm font-semibold text-[#242824]">
                                            <span class="font-mono text-xs text-[#7B817B]">11:40</span>
                                            <span class="mx-1.5 text-[#EAE8E1]">—</span>
                                            Daniel Owusu
                                        </p>
                                        <span class="rounded-full bg-[#D99A42]/15 px-2.5 py-0.5 text-xs font-semibold text-[#9C661A]">
                                            Pending
                                        </span>
                                    </div>
                                    <p class="mt-2 rounded-xl border border-[#EAE8E1] bg-[#F7F5F0] px-4 py-3 text-sm text-[#242824]">
                                        "Investigation ongoing; discrepancy identified."
                                    </p>
                                </li>

                                <li class="sat-stagger-item relative" style="--sat-index: 2;">
                                    <span class="absolute -left-[33px] top-1 h-4 w-4 rounded-full border-4 border-white bg-[#39845D] ring-1 ring-[#39845D]/40"></span>
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="text-sm font-semibold text-[#242824]">
                                            <span class="font-mono text-xs text-[#7B817B]">14:20</span>
                                            <span class="mx-1.5 text-[#EAE8E1]">—</span>
                                            Ama Mensah
                                        </p>
                                        <span class="rounded-full bg-[#39845D]/12 px-2.5 py-0.5 text-xs font-semibold text-[#2A6646]">
                                            Done
                                        </span>
                                    </div>
                                    <p class="mt-2 rounded-xl border border-[#39845D]/25 bg-[#39845D]/6 px-4 py-3 text-sm text-[#242824]">
                                        "Reconciliation completed and verified."
                                    </p>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            {{-- SECTION G: Benefits --}}
            <section id="benefits" class="sat-anchor border-b border-[#EAE8E1] bg-white py-16 sm:py-24">
                <div class="mx-auto grid max-w-6xl grid-cols-1 items-start gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
                    <div class="lg:col-span-5">
                        <div class="sat-reveal">
                            <p class="text-xs font-semibold tracking-[0.14em] text-[#607D69] uppercase">
                                OPERATIONAL OUTCOMES
                            </p>
                            <h2 class="sat-display mt-3 text-3xl font-semibold tracking-tight text-[#242824] sm:text-4xl">
                                Better visibility. More accountable teams. Smoother operations.
                            </h2>
                            <p class="mt-4 text-base leading-relaxed text-[#7B817B]">
                                Replace ad-hoc status updates with a dependable daily rhythm that serves support engineers,
                                shift leads, and operations managers alike.
                            </p>
                        </div>

                        <div class="sat-photo-reveal mt-8" style="--sat-delay: 110ms;">
                            <figure class="overflow-hidden rounded-3xl border border-[#EAE8E1] bg-[#F7F5F0] p-2 shadow-xs">
                                <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-[#EAE8E1]/50">
                                    <picture>
                                        <source
                                            type="image/webp"
                                            srcset="/images/landing/operations-coordination-640.webp 640w, /images/landing/operations-coordination-960.webp 960w"
                                            sizes="(min-width: 1024px) 430px, 100vw"
                                        />
                                        <img
                                            src="/images/landing/operations-coordination-960.jpg"
                                            alt="Support operations colleagues coordinating around a laptop during a team review"
                                            width="960"
                                            height="720"
                                            loading="lazy"
                                            decoding="async"
                                            class="sat-photo-img h-full w-full object-cover object-top"
                                        />
                                    </picture>
                                    <div class="pointer-events-none absolute inset-0 ring-1 ring-inset ring-[#242824]/5" aria-hidden="true"></div>
                                </div>
                            </figure>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <ul class="sat-stagger divide-y divide-[#EAE8E1] border-t border-b border-[#EAE8E1]" style="--sat-stagger-step: 60ms;">
                            @foreach ([
                                'Less uncertainty during shift changes.',
                                'Clear responsibility for operational tasks.',
                                'Complete historical activity records.',
                                'Faster identification of outstanding work.',
                                'Easier management reporting.',
                                'A centralized source of operational information.',
                            ] as $benefit)
                                <li class="sat-stagger-item sat-benefit-row flex items-center gap-4 py-5" style="--sat-index: {{ $loop->index }};">
                                    <span class="sat-benefit-badge flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#607D69]/15 text-[#344F40]" aria-hidden="true">
                                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    <span class="text-base font-medium text-[#242824]">{{ $benefit }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </section>

            {{-- SECTION H: Final Call to Action --}}
            <section class="py-16 sm:py-24">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div class="sat-reveal rounded-3xl border border-[#607D69]/40 bg-[#344F40] px-6 py-14 text-center shadow-sm sm:px-12 sm:py-16">
                        <p class="text-xs font-semibold tracking-[0.16em] text-[#EAE8E1]/80 uppercase">
                            SUPPORT ACTIVITY TRACKER
                        </p>
                        <h2 class="sat-display mx-auto mt-3 max-w-2xl text-3xl font-semibold tracking-tight text-white sm:text-4xl">
                            Bring clarity to every support operation.
                        </h2>
                        <p class="mx-auto mt-4 max-w-xl text-base leading-relaxed text-[#F7F5F0]/85">
                            Give your team a better way to record progress, stay accountable and keep operations moving.
                        </p>
                        <div class="mt-8 flex justify-center">
                            <a
                                href="{{ route('login') }}"
                                class="sat-btn inline-flex h-12 w-full items-center justify-center rounded-xl bg-white px-7 text-sm font-semibold text-[#344F40] shadow-xs hover:bg-[#F7F5F0] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:w-auto"
                            >
                                Access Your Workspace
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        {{-- SECTION I: Footer --}}
        <footer class="border-t border-[#EAE8E1] bg-white py-12">
            <div class="mx-auto flex max-w-6xl flex-col justify-between gap-8 px-4 sm:px-6 md:flex-row md:items-center lg:px-8">
                <div class="max-w-md">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-[#242824]">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#344F40] text-white">
                            <x-app-logo-icon class="size-4" />
                        </span>
                        <span class="sat-display text-sm font-bold tracking-tight">Support Activity Tracker</span>
                    </a>
                    <p class="mt-3 text-sm leading-relaxed text-[#7B817B]">
                        A centralized workspace that helps application support teams track daily operations, maintain
                        accountability, document progress and ensure seamless handovers.
                    </p>
                </div>

                <div class="flex flex-col items-start gap-4 md:items-end">
                    <nav class="flex flex-wrap items-center gap-6 text-sm font-medium text-[#7B817B]" aria-label="Footer navigation">
                        <a href="#features" class="sat-nav-link hover:text-[#242824]">Features</a>
                        <a href="#about" class="sat-nav-link hover:text-[#242824]">About</a>
                        <a href="{{ route('login') }}" class="sat-nav-link font-semibold text-[#344F40] hover:text-[#607D69]">Sign In</a>
                    </nav>
                    <p class="text-xs text-[#7B817B]">
                        &copy; {{ date('Y') }} Support Activity Tracker. All rights reserved.
                    </p>
                </div>
            </div>
        </footer>

        <script>
            (() => {
                const toggle = document.getElementById('sat-mobile-toggle');
                const menu = document.getElementById('sat-mobile-menu');
                const openIcon = document.getElementById('sat-icon-open');
                const closeIcon = document.getElementById('sat-icon-close');

                if (toggle && menu && openIcon && closeIcon) {
                    const setOpen = (isOpen) => {
                        menu.classList.toggle('is-open', isOpen);
                        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                        openIcon.classList.toggle('hidden', isOpen);
                        closeIcon.classList.toggle('hidden', !isOpen);
                    };

                    toggle.addEventListener('click', () => {
                        setOpen(!menu.classList.contains('is-open'));
                    });

                    menu.querySelectorAll('[data-sat-nav-link]').forEach((link) => {
                        link.addEventListener('click', () => setOpen(false));
                    });

                    document.addEventListener('keydown', (event) => {
                        if (event.key === 'Escape' && menu.classList.contains('is-open')) {
                            setOpen(false);
                            toggle.focus();
                        }
                    });
                }

                const filterButtons = document.querySelectorAll('[data-sat-filter]');
                const previewRows = document.querySelectorAll('#sat-preview-list [data-sat-status]');
                const previewEmpty = document.getElementById('sat-preview-empty');

                if (filterButtons.length && previewRows.length) {
                    const activeClasses = ['bg-[#607D69]', 'font-semibold', 'text-white'];
                    const inactiveClasses = ['border', 'border-[#EAE8E1]', 'bg-white', 'font-medium', 'text-[#7B817B]'];

                    filterButtons.forEach((button) => {
                        button.addEventListener('click', () => {
                            const selected = button.dataset.satFilter;

                            filterButtons.forEach((btn) => {
                                const isActive = btn === button;
                                btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                                activeClasses.forEach((cls) => btn.classList.toggle(cls, isActive));
                                inactiveClasses.forEach((cls) => btn.classList.toggle(cls, !isActive));
                            });

                            let visibleCount = 0;
                            previewRows.forEach((row) => {
                                const matches = selected === 'all' || row.dataset.satStatus === selected;
                                row.classList.toggle('hidden', !matches);
                                if (matches) {
                                    visibleCount += 1;
                                }
                            });

                            if (previewEmpty) {
                                previewEmpty.classList.toggle('hidden', visibleCount > 0);
                            }
                        });
                    });
                }

                const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const revealTargets = document.querySelectorAll(
                    '.sat-reveal:not(.is-visible), .sat-photo-reveal:not(.is-visible), .sat-stagger:not(.is-visible)',
                );

                if (reducedMotion || !('IntersectionObserver' in window)) {
                    revealTargets.forEach((el) => el.classList.add('is-visible'));
                    return;
                }

                const observer = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                observer.unobserve(entry.target);
                            }
                        });
                    },
                    { threshold: 0.06, rootMargin: '0px 0px -24px 0px' },
                );

                revealTargets.forEach((el) => observer.observe(el));
            })();
        </script>
    </body>
</html>
