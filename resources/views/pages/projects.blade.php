@extends('layouts.app')

@section('content')
<style>
    .parallax-section {
        position: relative;
        overflow: hidden;
        isolation: isolate;
        background: #0b0d0e;
    }

    .parallax-background {
        position: absolute;
        inset: -15% 0;
        z-index: -2;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        transform: translate3d(0, 0, 0);
        pointer-events: none;
    }

    .parallax-section::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        background: linear-gradient(
            180deg,
            rgba(11, 13, 14, 0.96) 0%,
            rgba(11, 13, 14, 0.82) 40%,
            rgba(11, 13, 14, 0.88) 75%,
            rgba(11, 13, 14, 0.98) 100%
        );
        pointer-events: none;
    }

    .parallax-content {
        position: relative;
        z-index: 1;
    }

    @media (prefers-reduced-motion: reduce) {
        .parallax-background {
            transform: none !important;
        }
    }

    .project-card{
        background-color:#000;
    }
</style>
    <section class="page-hero">
        <div class="container-x">
            <p class="eyebrow reveal">Our Portfolio</p>
            <h1 class="page-hero__title reveal reveal-delay-1">Projects built to last.</h1>
            <p class="mt-4 max-w-2xl text-ink-300 reveal reveal-delay-2">Explore a selection of residential, commercial and industrial work delivered with precision.</p>
        </div>
    </section>

    <section class="parallax-section" data-scroll-parallax>

        <div
            class="parallax-background"
            style="background-image: url('{{ asset('slide6.jpeg') }}');"
            aria-hidden="true">
        </div>

        <div class="section container-x parallax-content">
            @if($categories->isNotEmpty())
                <div class="mb-10 flex flex-wrap gap-2">
                    <a href="{{ route('projects') }}" class="rounded-full border px-4 py-2 text-sm transition-colors {{ !$category ? 'border-brand-400 bg-brand-500/10 text-brand-300' : 'border-white/10 text-ink-300 hover:border-white/30' }}">All</a>
                    @foreach($categories as $cat)
                        <a href="{{ route('projects', ['category' => $cat]) }}" class="rounded-full border px-4 py-2 text-sm transition-colors {{ $category === $cat ? 'border-brand-400 bg-brand-500/10 text-brand-300' : 'border-white/10 text-ink-300 hover:border-white/30' }}">{{ $cat }}</a>
                    @endforeach
                </div>
            @endif

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($projects as $project)
                    <a href="{{ url('/projects/'.$project->slug) }}" class="project-card group reveal">
                        <div class="overflow-hidden">
                            <img src="{{ $project->cover_image ? storage_url($project->cover_image) : asset('slide1.jpg') }}" alt="{{ $project->title }}" class="project-card__img">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-xs font-semibold uppercase tracking-wider text-brand-400">{{ $project->category }}</span>
                                <span class="rounded-full bg-white/5 px-3 py-1 text-xs text-ink-300">{{ ucfirst($project->status) }}</span>
                            </div>
                            <h3 class="mt-3 text-xl font-semibold text-white">{{ $project->title }}</h3>
                            <p class="mt-1 text-sm text-ink-300">{{ $project->location }}</p>
                        </div>
                    </a>
                @empty
                    <p class="text-ink-300">No projects found in this category yet.</p>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $projects->links() }}
            </div>
        </div>
    </section>
<script>
    (() => {
        const sections = document.querySelectorAll(
            '[data-scroll-parallax]'
        );

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );

        let ticking = false;

        function updateParallax() {
            if (!reducedMotion.matches) {
                sections.forEach(section => {
                    const rect = section.getBoundingClientRect();

                    if (
                        rect.bottom < 0 ||
                        rect.top > window.innerHeight
                    ) {
                        return;
                    }

                    const background = section.querySelector(
                        '.parallax-background'
                    );

                    const offset = (
                        window.innerHeight / 2 -
                        (rect.top + rect.height / 2)
                    ) * 0.12;

                    const maxOffset = rect.height * 0.15;

                    const movement = Math.max(
                        -maxOffset,
                        Math.min(offset, maxOffset)
                    );

                    background.style.transform =
                        `translate3d(0, ${movement}px, 0)`;
                });
            }

            ticking = false;
        }

        function requestUpdate() {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(updateParallax);
            }
        }

        window.addEventListener('scroll', requestUpdate, {
            passive: true
        });

        window.addEventListener('resize', requestUpdate);

        requestUpdate();
    })();
</script>
@endsection
