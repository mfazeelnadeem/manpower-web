@php
    $cta = config('site.cta');
@endphp

<section id="inquiry" class="relative overflow-hidden border-t border-ivory/15 bg-brand-blue py-24 text-ivory sm:py-28 lg:py-32">
    <div class="bg-architectural-grid-dark editorial-grain pointer-events-none absolute inset-0 opacity-65" aria-hidden="true"></div>

    <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-10">
        <div class="border border-ivory/20 bg-navy-950/35 p-8 backdrop-blur-xs sm:p-12 lg:p-16">
            <div class="grid grid-cols-1 items-end gap-10 lg:grid-cols-12">
                <div class="lg:col-span-8" data-reveal>
                    <div class="inline-flex items-center gap-3 font-mono text-xs tracking-[0.18em] uppercase text-sandstone-light">
                        <span class="h-px w-6 bg-accent-orange" aria-hidden="true"></span>
                        <span>{{ $cta['eyebrow'] }}</span>
                    </div>

                    <h2 class="mt-5 text-3xl leading-[1.08] font-semibold tracking-[-0.025em] text-ivory sm:text-5xl">
                        {{ $cta['title'] }}
                    </h2>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-ivory/80 sm:text-lg">
                        {{ $cta['description'] }}
                    </p>
                </div>

                <div class="flex flex-col items-start gap-4 lg:col-span-4 lg:items-end" data-reveal data-reveal-delay="0.08">
                    <x-button href="{{ $cta['primary_action']['href'] }}" variant="accent" size="lg" :transition="false">
                        <span>{{ $cta['primary_action']['label'] }}</span>
                        <x-icon
                            name="ArrowUpRight"
                            size="sm"
                            class="transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"
                        />
                    </x-button>

                    <x-button href="{{ $cta['secondary_action']['href'] }}" variant="outline-light" size="md">
                        <span>{{ $cta['secondary_action']['label'] }}</span>
                        <x-icon name="ArrowDown" size="xs" />
                    </x-button>
                </div>
            </div>
        </div>
    </div>
</section>
