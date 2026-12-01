@php
    $capabilities = config('site.capabilities');
@endphp

<section id="capabilities" class="relative border-t border-navy-950/10 bg-ivory-surface py-24 sm:py-28 lg:py-36">
    <div class="mx-auto max-w-7xl px-6 lg:px-10">
        <div class="grid grid-cols-1 gap-14 lg:grid-cols-12 lg:gap-16">
            {{-- Left Column: Sticky Methodology Heading & Architectural Visual --}}
            <div class="lg:col-span-5">
                <div class="lg:sticky lg:top-28">
                    <div data-reveal>
                        <x-section-heading
                            index="{{ $capabilities['index'] }}"
                            eyebrow="{{ $capabilities['eyebrow'] }}"
                            title="{{ $capabilities['title'] }}"
                            lead="{{ $capabilities['lead'] }}"
                        />
                    </div>

                    <div class="mt-10 hidden sm:block" data-image-reveal>
                        <div class="relative aspect-[4/3] overflow-hidden border border-navy-950/12 bg-navy-950">
                            <img
                                src="{{ asset($capabilities['image']['src']) }}"
                                alt="{{ $capabilities['image']['alt'] }}"
                                width="1200"
                                height="896"
                                loading="lazy"
                                decoding="async"
                                class="h-full w-full object-cover"
                            >
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: 4-Stage Execution Sequence --}}
            <div class="lg:col-span-7">
                <ol class="relative space-y-10 border-l border-navy-950/15 pl-8 sm:pl-12" data-stagger>
                    @foreach ($capabilities['stages'] as $stage)
                        <li data-stagger-item class="relative pb-2">
                            <span
                                class="absolute top-1.5 -left-[41px] flex h-4 w-4 items-center justify-center bg-ivory-surface sm:-left-[57px]"
                                aria-hidden="true"
                            >
                                <span class="h-2 w-2 bg-accent-orange"></span>
                            </span>

                            <div class="border border-navy-950/10 bg-ivory p-7 transition-colors duration-300 hover:border-brand-blue/40 sm:p-9">
                                <div class="flex items-center justify-between gap-4">
                                    <span class="font-mono text-xs tracking-[0.18em] uppercase text-brand-blue">
                                        Stage {{ $stage['step'] }}
                                    </span>
                                    <x-icon name="Compass" size="sm" class="text-sandstone-muted" />
                                </div>

                                <h3 class="mt-4 text-xl font-semibold tracking-[-0.015em] text-navy-950 sm:text-2xl">
                                    {{ $stage['title'] }}
                                </h3>

                                <p class="mt-3 text-sm leading-relaxed text-ink-muted sm:text-base">
                                    {{ $stage['description'] }}
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</section>
