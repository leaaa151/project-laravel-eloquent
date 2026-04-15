@extends('layouts.main')

@section('content')
<div class="relative min-h-screen overflow-hidden">
    <div class="absolute -left-20 top-20 h-80 w-80 rounded-full bg-cyan-400/10 blur-3xl"></div>
    <div class="absolute right-0 top-32 h-72 w-72 rounded-full bg-violet-500/15 blur-3xl"></div>
    <div class="absolute inset-x-0 top-1/3 h-2/3 w-full bg-[radial-gradient(circle_at_center,_rgba(59,130,246,0.14),_transparent_38%)]"></div>

    <header class="relative z-20 mx-auto flex w-full max-w-7xl items-center justify-between px-6 py-6 lg:px-10">
        <a href="#" class="inline-flex items-center gap-3 text-lg font-semibold uppercase tracking-[0.22em] text-white/95">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-white/10 shadow-[0_0_30px_rgba(56,189,248,0.16)] backdrop-blur-xl text-cyan-200">N</span>
            Nebula Lab
        </a>
        <nav class="hidden items-center gap-8 text-sm text-slate-300 lg:flex">
            <a href="#experience" class="transition hover:text-cyan-200">Experience</a>
            <a href="#features" class="transition hover:text-violet-200">Features</a>
            <a href="#mission" class="transition hover:text-sky-200">Mission</a>
        </nav>
        <button class="glass-btn hidden rounded-full border border-white/10 bg-white/5 px-5 py-2 text-sm text-white/90 backdrop-blur-xl transition hover:border-cyan-300/50 hover:shadow-[0_0_35px_rgba(56,189,248,0.2)] lg:inline-flex">
            Launch App
        </button>
    </header>

    <main class="relative z-20 mx-auto grid max-w-7xl gap-12 px-6 pb-20 pt-10 lg:px-10 lg:gap-16 lg:py-10">
        <section class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
            <div class="space-y-8">
                <div class="inline-flex items-center gap-3 rounded-full border border-cyan-300/25 bg-white/5 px-4 py-2 text-sm text-cyan-100 shadow-[0_0_30px_rgba(56,189,248,0.12)]">
                    <span class="inline-flex h-2.5 w-2.5 rounded-full bg-cyan-300 animate-pulse"></span>
                    A modern outer space UI for elegant cosmic experiences
                </div>
                <div class="space-y-6">
                    <h1 class="max-w-3xl text-5xl font-semibold leading-[1.02] tracking-[-0.04em] text-white sm:text-6xl lg:text-7xl">A futuristic galaxy interface with neon glow, glassmorphism, and soft cosmic motion.</h1>
                    <p class="max-w-2xl text-lg leading-8 text-slate-300">Designed for modern web and app experiences with a dark cosmic palette, dreamy nebula accents, and smooth floating interactions that feel like drifting through space.</p>
                </div>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <a href="#features" class="neon-btn inline-flex items-center justify-center rounded-full px-7 py-3 text-sm font-semibold text-cyan-100 shadow-[0_0_30px_rgba(56,189,248,0.25)] transition hover:bg-cyan-400/25 hover:shadow-[0_0_40px_rgba(56,189,248,0.35)]">Start the journey</a>
                    <a href="#mission" class="glass-btn inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-7 py-3 text-sm text-slate-200 backdrop-blur-xl transition hover:border-violet-300/50 hover:text-violet-100">See the vision</a>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="glass-stat">
                        <span class="text-[11px] uppercase tracking-[0.24em] text-slate-400">Latency</span>
                        <strong class="mt-3 block text-3xl text-white">24ms</strong>
                    </div>
                    <div class="glass-stat">
                        <span class="text-[11px] uppercase tracking-[0.24em] text-slate-400">Uptime</span>
                        <strong class="mt-3 block text-3xl text-white">99.99%</strong>
                    </div>
                    <div class="glass-stat">
                        <span class="text-[11px] uppercase tracking-[0.24em] text-slate-400">Launch</span>
                        <strong class="mt-3 block text-3xl text-white">Now</strong>
                    </div>
                </div>
            </div>

            <div class="relative isolate overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-[0_40px_120px_-70px_rgba(56,189,248,0.35)] backdrop-blur-3xl">
                <div class="hero-orbit"></div>
                <div class="absolute -left-16 top-8 h-32 w-32 rounded-full bg-cyan-400/15 blur-3xl"></div>
                <div class="absolute right-8 top-24 h-24 w-24 rounded-full bg-violet-500/20 blur-3xl"></div>
                <div class="relative flex min-h-[420px] flex-col justify-between overflow-hidden rounded-[1.75rem] p-6">
                    <div class="glass-badge mb-4 bg-white/10 backdrop-blur-xl">Mission control</div>
                    <div class="relative flex grow items-center justify-center rounded-[1.5rem] border border-white/10 bg-[#081128]/80 p-6">
                        <div class="absolute inset-0 rounded-[1.5rem] bg-[radial-gradient(circle_at_30%_30%,rgba(59,130,246,0.18),transparent_28%),radial-gradient(circle_at_70%_20%,rgba(168,85,247,0.16),transparent_25%)]"></div>
                        <div class="relative flex h-full w-full items-center justify-center">
                            <div class="relative inline-flex h-72 w-72 items-center justify-center rounded-full border border-white/10 bg-white/5 shadow-[0_0_60px_rgba(56,189,248,0.16)] backdrop-blur-3xl">
                                <div class="absolute inset-0 rounded-full bg-[radial-gradient(circle,_rgba(56,189,248,0.24),transparent_55%)] blur-2xl"></div>
                                <div class="absolute left-[-8%] top-1/4 h-16 w-16 rounded-full bg-cyan-400/20 blur-3xl"></div>
                                <div class="absolute right-[-8%] top-1/3 h-20 w-20 rounded-full bg-violet-400/15 blur-3xl"></div>
                                <div class="absolute inset-0 rounded-full border border-cyan-300/20"></div>
                                <div class="relative flex h-44 w-44 items-center justify-center rounded-full bg-gradient-to-br from-cyan-400/30 via-transparent to-violet-400/10 shadow-[0_0_50px_rgba(56,189,248,0.25)] backdrop-blur-xl">
                                    <span class="h-20 w-20 rounded-full bg-gradient-to-tr from-cyan-300 to-violet-400 shadow-[0_0_50px_rgba(125,211,252,0.6)]"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="glass-stat bg-white/5 text-slate-100">
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Nebula</p>
                            <strong class="mt-2 block text-xl">Deep glow</strong>
                        </div>
                        <div class="glass-stat bg-white/5 text-slate-100">
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Flight path</p>
                            <strong class="mt-2 block text-xl">Floating motion</strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="grid gap-6 lg:grid-cols-3">
            <article class="glass-card smooth-fade" data-fly>
                <div class="flex items-center justify-between gap-4">
                    <span class="glass-badge">01</span>
                    <span class="text-xs uppercase tracking-[0.22em] text-slate-400">Galaxy View</span>
                </div>
                <h2 class="mt-6 text-2xl font-semibold text-white">Nebula-inspired glass cards</h2>
                <p class="mt-4 text-slate-300">Glassmorphism panels with subtle violet and cyan glows create depth without losing readability.</p>
            </article>
            <article class="glass-card smooth-fade" data-fly>
                <div class="flex items-center justify-between gap-4">
                    <span class="glass-badge">02</span>
                    <span class="text-xs uppercase tracking-[0.22em] text-slate-400">Astro Motion</span>
                </div>
                <h2 class="mt-6 text-2xl font-semibold text-white">Smooth floating animations</h2>
                <p class="mt-4 text-slate-300">Scroll transitions, parallax layers, and soft floating effects make the experience feel weightless.</p>
            </article>
            <article class="glass-card smooth-fade" data-fly>
                <div class="flex items-center justify-between gap-4">
                    <span class="glass-badge">03</span>
                    <span class="text-xs uppercase tracking-[0.22em] text-slate-400">Neon glow</span>
                </div>
                <h2 class="mt-6 text-2xl font-semibold text-white">Neon call-to-actions</h2>
                <p class="mt-4 text-slate-300">Buttons and accents pulse with blue, cyan, and violet highlights for a premium sci-fi aesthetic.</p>
            </article>
        </section>

        <section id="mission" class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 p-8 shadow-[0_40px_120px_-70px_rgba(168,85,247,0.18)] backdrop-blur-3xl">
            <div class="hero-orbit"></div>
            <div class="relative z-10 grid gap-6 lg:grid-cols-[1fr_0.8fr]">
                <div class="space-y-5">
                    <span class="glass-badge">Future ready</span>
                    <h2 class="text-3xl font-semibold text-white sm:text-4xl">Build cosmic user journeys that feel elegant, expansive, and highly intuitive.</h2>
                    <p class="max-w-xl text-slate-300">A modern UI system that combines dark space gradients, twinkling star movement, and glass-like surfaces for a design that’s both clean and visually striking.</p>
                </div>
                <div class="grid gap-4">
                    <div class="glass-stat border-white/10 bg-white/8 text-slate-100">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Responsive</p>
                        <strong class="mt-2 block text-2xl">All devices</strong>
                    </div>
                    <div class="glass-stat border-white/10 bg-white/8 text-slate-100">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Performance</p>
                        <strong class="mt-2 block text-2xl">Smooth 60fps</strong>
                    </div>
                    <div class="glass-stat border-white/10 bg-white/8 text-slate-100">
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Design</p>
                        <strong class="mt-2 block text-2xl">Cosmic elegance</strong>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="relative z-20 mx-auto flex max-w-7xl flex-col gap-4 px-6 pb-10 text-sm text-slate-400 lg:px-10">
        <div class="flex flex-col gap-3 border-t border-white/10 pt-6 sm:flex-row sm:items-center sm:justify-between">
            <span class="font-semibold text-white">Nebula Lab</span>
            <div class="flex flex-wrap items-center gap-4">
                <a href="#" class="transition hover:text-cyan-200">Privacy</a>
                <a href="#" class="transition hover:text-violet-200">Terms</a>
                <a href="#" class="transition hover:text-sky-200">Contact</a>
            </div>
        </div>
        <p class="text-slate-500">A futuristic UI concept inspired by galaxies, nebulae, and cosmic elegance.</p>
    </footer>
</div>
@endsection
