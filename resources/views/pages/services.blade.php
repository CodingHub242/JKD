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
            <p class="eyebrow reveal">Our Services</p>
            <h1 class="page-hero__title reveal reveal-delay-1">What we do, end to end.</h1>
            <p class="mt-4 max-w-2xl text-ink-300 reveal reveal-delay-2">From the first sketch to final handover, {{ $site['company_name'] ?? 'JKD PINNacle' }} delivers construction and design solutions with uncompromising quality.</p>
        </div>
    </section>

    <section class="parallax-section" data-scroll-parallax>

        <div
            class="parallax-background"
            style="background-image: url('{{ asset('slide5.jpeg') }}');"
            aria-hidden="true">
        </div>

        <div class="section container-x parallax-content">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse($services as $service)
                    <div class="service-card reveal">
                        <div class="grid h-12 w-12 place-items-center rounded-xl bg-brand-500/15 text-brand-400">
                            {!! $service->icon ?: '<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/></svg>' !!}
                        </div>
                        <h3 class="mt-5 text-xl font-semibold">{{ $service->title }}</h3>
                        <p class="mt-2 text-sm text-ink-300">{{ $service->short_description }}</p>
                        @if($service->description)
                            <p class="mt-3 text-sm text-ink-400">{{ $service->description }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-ink-300">Our services are being updated. Please check back soon.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section container-x">
        <div class="surface reveal relative overflow-hidden rounded-3xl px-8 py-16 text-center sm:px-16">
            <h2 class="text-3xl font-bold sm:text-4xl">Have a project in mind?</h2>
            <p class="mx-auto mt-4 max-w-xl text-ink-300">Tell us what you're building and we'll craft a plan that fits your vision and budget.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ url('/quote') }}" class="btn-primary btn">Request a Quote</a>
                <a href="{{ url('/contact') }}" class="btn-outline btn">Talk to Us</a>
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
