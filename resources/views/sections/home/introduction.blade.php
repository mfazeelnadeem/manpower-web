@php
    $intro = config('site.introduction');
@endphp

<section id="introduction" class="relative border-b border-navy-950/10 bg-ivory py-24 sm:py-28 lg:py-36">
    <div class="mx-auto max-w-7xl px-6 lg:px-10">
        <div class="grid grid-cols-1 items-center gap-14 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7">
                <div data-reveal>
                    <x-section-heading
                        index="{{ $intro['index'] }}"
                        eyebrow="{{ $intro['eyebrow'] }}"
                        title="{{ $intro['title'] }}"
                    />
                </div>

                <div class="mt-8 space-y-5 text-base leading-relaxed text-ink-muted sm:text-[17px]" data-reveal data-reveal-delay="0.08">
                    @foreach ($intro['paragraphs'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div
                    class="mt-12 grid grid-cols-1 gap-6 border-t border-navy-950/12 pt-8 sm:grid-cols-3"
                    data-stagger
                >
                    @foreach ($intro['pillars'] as $pillar)
                        <div class="space-y-1.5" data-stagger-item>
                            <span class="font-mono text-xs font-medium tracking-[0.18em] text-brand-blue">
                                {{ $pillar['code'] }}
                            </span>
                            <p class="text-sm font-medium leading-snug text-navy-950">
                                {{ $pillar['label'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5">
                <figure class="relative">
                    <div
                        data-image-reveal
                        class="relative aspect-[3/4] overflow-hidden border border-navy-950/10 bg-navy-950"
                    >
                        <img
                            src="{{ asset($intro['image']['src']) }}"
                            alt="{{ $intro['image']['alt'] }}"
                            width="896"
                            height="1200"
                            loading="lazy"
                            decoding="async"
                            class="h-full w-full object-cover transition-transform duration-700 ease-out hover:scale-[1.03]"
                        >
                    </div>
                    <figcaption class="mt-4 flex items-center justify-between border-t border-navy-950/10 pt-3 font-mono text-[11px] tracking-[0.14em] uppercase text-ink-muted">
                        <span>Architectural &amp; MEP Integration</span>
                        <span class="text-brand-blue">TAQDEES</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>
