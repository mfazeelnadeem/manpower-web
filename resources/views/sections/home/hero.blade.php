@php
    $hero = config('site.hero');
@endphp

<section
    id="hero"
    class="relative flex min-h-dvh items-end overflow-hidden bg-navy-950 pt-24 text-ivory"
>
    {{-- Full-bleed architectural media with subtle parallax --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <img
            data-hero-media
            data-parallax="6"
            src="{{ asset($hero['image']['src']) }}"
            alt="{{ $hero['image']['alt'] }}"
            width="1376"
            height="768"
            loading="eager"
            fetchpriority="high"
            decoding="async"
            class="absolute -top-[6%] left-0 h-[112%] w-full object-cover object-center"
        >
        {{-- Directional midnight-navy scrims guarantee text contrast across mobile & desktop --}}
        <div
            class="absolute inset-0"
            style="background: linear-gradient(100deg, rgba(7, 27, 51, 0.94) 0%, rgba(7, 27, 51, 0.78) 46%, rgba(7, 27, 51, 0.34) 100%);"
            aria-hidden="true"
        ></div>
        <div
            class="absolute inset-0"
            style="background: linear-gradient(180deg, rgba(7, 27, 51, 0.52) 0%, rgba(7, 27, 51, 0.08) 38%, rgba(7, 27, 51, 0.88) 100%);"
            aria-hidden="true"
        ></div>
        <div class="bg-architectural-grid-dark editorial-grain absolute inset-0 opacity-60" aria-hidden="true"></div>
    </div>

    <div class="relative z-10 mx-auto w-full max-w-7xl px-6 pb-14 pt-16 sm:pb-20 lg:px-10 lg:pb-24">
        <div class="grid grid-cols-1 items-end gap-12 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div
                    data-hero-item
                    class="inline-flex items-center gap-3 font-mono text-[11px] tracking-[0.2em] uppercase text-sandstone sm:text-xs"
                >
                    <span class="h-1.5 w-1.5 bg-accent-orange" aria-hidden="true"></span>
                    <span>{{ $hero['eyebrow'] }}</span>
                </div>

                <h1
                    data-hero-item
                    class="mt-6 max-w-4xl text-4xl leading-[1.03] font-semibold tracking-[-0.03em] text-ivory sm:text-6xl lg:text-[4.35rem]"
                >
                    {{ $hero['headline_prefix'] }}
                    <span class="block font-serif text-[1.12em] font-medium italic text-sandstone-light">
                        {{ $hero['headline_emphasis'] }}
                    </span>
                </h1>

                <p
                    data-hero-item
                    class="mt-7 max-w-xl text-base leading-relaxed text-ivory/80 sm:text-lg"
                >
                    {{ $hero['summary'] }}
                </p>

                <div data-hero-item class="mt-10 flex flex-wrap items-center gap-4">
                    <x-button href="{{ $hero['primary_cta']['href'] }}" variant="accent" size="lg">
                        <span>{{ $hero['primary_cta']['label'] }}</span>
                        <x-icon
                            name="ArrowRight"
                            size="sm"
                            class="transition-transform duration-200 group-hover:translate-x-1"
                        />
                    </x-button>

                    <x-button href="{{ $hero['secondary_cta']['href'] }}" variant="outline-light" size="lg">
                        <span>{{ $hero['secondary_cta']['label'] }}</span>
                        <x-icon
                            name="ArrowUpRight"
                            size="sm"
                            class="transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"
                        />
                    </x-button>
                </div>
            </div>

            <div
                data-hero-item
                class="flex flex-col items-start justify-end gap-5 border-t border-ivory/15 pt-6 lg:col-span-4 lg:items-end lg:border-t-0 lg:pt-0"
            >
                <div class="w-full max-w-xs space-y-2 border-l border-sandstone/40 pl-4 lg:text-left">
                    <p class="font-mono text-[10px] tracking-[0.2em] uppercase text-sandstone">
                        Disciplines Covered
                    </p>
                    <p class="text-xs leading-relaxed text-ivory/75">
                        MEP Systems &middot; Architectural Fit-Out &middot; Facilities Care &middot; Industrial Works
                    </p>
                </div>

                <a
                    href="#introduction"
                    class="group inline-flex items-center gap-3 font-mono text-[11px] tracking-[0.18em] uppercase text-ivory/75 transition-colors hover:text-sandstone"
                >
                    <span>Scroll to explore</span>
                    <span class="inline-flex h-8 w-8 items-center justify-center border border-ivory/20 transition-colors group-hover:border-sandstone">
                        <x-icon name="ArrowDown" size="xs" class="transition-transform duration-300 group-hover:translate-y-0.5" />
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>
