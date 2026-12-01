@php
    $projects = config('site.projects');
    $items = $projects['items'] ?? [];
@endphp

<section id="projects" class="relative border-t border-navy-950/10 bg-ivory py-24 sm:py-28 lg:py-36">
    <div class="mx-auto max-w-7xl px-6 lg:px-10">
        <div class="flex flex-col justify-between gap-8 border-b border-navy-950/12 pb-12 lg:flex-row lg:items-end">
            <div data-reveal>
                <x-section-heading
                    index="{{ $projects['index'] }}"
                    eyebrow="{{ $projects['eyebrow'] }}"
                    title="{{ $projects['title'] }}"
                    lead="{{ $projects['lead'] }}"
                />
            </div>

            <div data-reveal class="inline-flex items-center gap-2.5 self-start border border-navy-950/15 bg-ivory-surface px-4 py-2 font-mono text-[11px] tracking-[0.14em] uppercase text-navy-950 lg:self-end">
                <span class="h-1.5 w-1.5 bg-accent-orange" aria-hidden="true"></span>
                <span>Demonstration Case Profiles</span>
            </div>
        </div>

        <div class="mt-16 space-y-20 lg:mt-20 lg:space-y-28">
            @foreach ($items as $item)
                @php
                    $isReversed = $loop->even;
                @endphp
                <article class="group grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-14">
                    <div class="lg:col-span-7 {{ $isReversed ? 'lg:order-2' : 'lg:order-1' }}">
                        <div
                            data-image-reveal
                            class="relative aspect-[16/10] overflow-hidden border border-navy-950/10 bg-navy-950"
                        >
                            <img
                                src="{{ asset($item['image']) }}"
                                alt="{{ $item['alt'] }}"
                                width="1376"
                                height="768"
                                loading="lazy"
                                decoding="async"
                                class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]"
                            >
                            <div
                                class="pointer-events-none absolute top-4 left-4 border border-ivory/25 bg-navy-950/85 px-3 py-1 font-mono text-[10px] tracking-[0.18em] uppercase text-sandstone backdrop-blur-sm"
                            >
                                {{ $item['code'] }}
                            </div>
                        </div>
                    </div>

                    <div
                        data-reveal
                        class="space-y-5 lg:col-span-5 {{ $isReversed ? 'lg:order-1' : 'lg:order-2' }}"
                    >
                        <div class="flex items-center gap-3 font-mono text-xs tracking-[0.16em] uppercase text-brand-blue">
                            <span class="h-px w-5 bg-accent-orange" aria-hidden="true"></span>
                            <span>{{ $item['sector'] }}</span>
                        </div>

                        <h3 class="text-2xl leading-tight font-semibold tracking-[-0.02em] text-navy-950 sm:text-3xl">
                            {{ $item['title'] }}
                        </h3>

                        <p class="font-mono text-xs tracking-[0.06em] uppercase text-sandstone-muted">
                            {{ $item['scope'] }}
                        </p>

                        <p class="text-sm leading-relaxed text-ink-muted sm:text-base">
                            {{ $item['summary'] }}
                        </p>

                        <ul class="flex flex-wrap gap-2 border-t border-navy-950/10 pt-5">
                            @foreach ($item['deliverables'] as $deliverable)
                                <li class="border border-navy-950/12 bg-ivory-surface px-3 py-1 font-mono text-[11px] text-navy-950">
                                    {{ $deliverable }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
