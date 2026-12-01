@php
    $philosophy = config('site.philosophy');
@endphp

<section id="philosophy" class="relative bg-ivory py-24 sm:py-28 lg:py-36">
    <div class="mx-auto max-w-7xl px-6 lg:px-10">
        <div
            data-image-reveal
            class="relative flex min-h-[28rem] items-end overflow-hidden border border-navy-950/15 bg-navy-950 sm:min-h-[34rem] lg:min-h-[40rem]"
        >
            <img
                data-parallax="7"
                src="{{ asset($philosophy['image']['src']) }}"
                alt="{{ $philosophy['image']['alt'] }}"
                width="1376"
                height="768"
                loading="lazy"
                decoding="async"
                class="pointer-events-none absolute -top-[7%] left-0 h-[114%] w-full object-cover object-center"
            >
            <div
                class="pointer-events-none absolute inset-0"
                style="background: linear-gradient(180deg, rgba(7,27,51,0.28) 0%, rgba(7,27,51,0.58) 45%, rgba(7,27,51,0.92) 100%);"
                aria-hidden="true"
            ></div>

            <div class="relative z-10 w-full p-8 sm:p-12 lg:p-16">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-3 font-mono text-xs tracking-[0.18em] uppercase text-sandstone" data-reveal>
                        <span class="h-px w-6 bg-accent-orange" aria-hidden="true"></span>
                        <span>{{ $philosophy['index'] }} // {{ $philosophy['eyebrow'] }}</span>
                    </div>

                    <h2
                        data-reveal
                        data-reveal-delay="0.06"
                        class="mt-5 text-3xl leading-[1.08] font-semibold tracking-[-0.025em] text-ivory sm:text-5xl lg:text-6xl"
                    >
                        {{ $philosophy['statement'] }}
                    </h2>

                    <p
                        data-reveal
                        data-reveal-delay="0.12"
                        class="mt-5 max-w-2xl text-base leading-relaxed text-ivory/80 sm:text-lg"
                    >
                        {{ $philosophy['narrative'] }}
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-14 grid grid-cols-1 gap-10 md:grid-cols-3 lg:mt-16" data-stagger>
            @foreach ($philosophy['principles'] as $principle)
                <article data-stagger-item class="pt-6">
                    <div data-line-reveal class="mb-6 h-px w-full bg-navy-950/20"></div>
                    <h3 class="text-lg font-semibold tracking-[-0.01em] text-navy-950">
                        {{ $principle['title'] }}
                    </h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-ink-muted sm:text-base">
                        {{ $principle['detail'] }}
                    </p>
                </article>
            @endforeach
        </div>
    </div>
</section>
