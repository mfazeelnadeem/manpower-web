@php
    $services = config('site.services');
    $items = $services['items'] ?? [];
@endphp

<section
    id="services"
    x-data="servicesShowcase(0)"
    class="relative bg-navy-950 py-24 text-ivory sm:py-28 lg:py-36"
>
    <div class="bg-architectural-grid-dark pointer-events-none absolute inset-0 opacity-45" aria-hidden="true"></div>

    <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-10">
        <div class="grid grid-cols-1 gap-14 lg:grid-cols-12 lg:gap-14">
            {{-- Left Column: Heading + Sticky Interactive Image Frame (Desktop) --}}
            <div class="lg:col-span-5">
                <div class="lg:sticky lg:top-28">
                    <div data-reveal>
                        <x-section-heading
                            index="{{ $services['index'] }}"
                            eyebrow="{{ $services['eyebrow'] }}"
                            title="{{ $services['title'] }}"
                            lead="{{ $services['lead'] }}"
                            tone="dark"
                        />
                    </div>

                    <div class="mt-10 hidden lg:block" data-reveal data-reveal-delay="0.1">
                        <div class="relative aspect-[4/3] overflow-hidden border border-ivory/15 bg-navy-900">
                            @foreach ($items as $idx => $item)
                                <img
                                    src="{{ asset($item['image']) }}"
                                    alt="{{ $item['alt'] }}"
                                    width="1200"
                                    height="896"
                                    loading="lazy"
                                    decoding="async"
                                    x-show="isActive({{ $idx }})"
                                    x-transition:enter="transition ease-out duration-500"
                                    x-transition:enter-start="opacity-0 scale-105"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-300"
                                    x-transition:leave-start="opacity-100"
                                    x-transition:leave-end="opacity-0"
                                    class="absolute inset-0 h-full w-full object-cover"
                                    @if ($idx !== 0) x-cloak @endif
                                >
                            @endforeach
                            <div
                                class="pointer-events-none absolute inset-0"
                                style="background: linear-gradient(180deg, rgba(7,27,51,0.08) 0%, rgba(7,27,51,0.78) 100%);"
                                aria-hidden="true"
                            ></div>

                            <div class="absolute inset-x-0 bottom-0 p-6">
                                @foreach ($items as $idx => $item)
                                    <div x-show="isActive({{ $idx }})" @if ($idx !== 0) x-cloak @endif>
                                        <p class="font-mono text-[10px] tracking-[0.2em] uppercase text-sandstone">
                                            {{ $item['number'] }} // {{ $item['category'] }}
                                        </p>
                                        <p class="mt-1 text-lg font-medium text-ivory">
                                            {{ $item['title'] }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Interactive Architectural Discipline Index --}}
            <div class="lg:col-span-7">
                <div class="divide-y divide-ivory/12 border-y border-ivory/12" data-stagger>
                    @foreach ($items as $idx => $item)
                        <article
                            data-stagger-item
                            @mouseenter="select({{ $idx }})"
                            class="group relative py-7 transition-colors duration-300 sm:py-8"
                        >
                            <button
                                type="button"
                                @click="select({{ $idx }})"
                                @focus="select({{ $idx }})"
                                :aria-expanded="isActive({{ $idx }}).toString()"
                                class="flex w-full cursor-pointer items-start justify-between gap-6 text-left focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent-orange"
                            >
                                <div class="flex items-start gap-5 sm:gap-7">
                                    <span
                                        class="mt-1 font-mono text-xs tracking-[0.16em] transition-colors duration-200"
                                        :class="isActive({{ $idx }}) ? 'text-accent-orange' : 'text-sandstone/70'"
                                    >
                                        {{ $item['number'] }}
                                    </span>

                                    <div>
                                        <span class="font-mono text-[10px] tracking-[0.18em] uppercase text-ivory/50">
                                            {{ $item['category'] }}
                                        </span>
                                        <h3
                                            class="mt-1 text-xl font-medium tracking-[-0.015em] transition-colors duration-200 sm:text-2xl"
                                            :class="isActive({{ $idx }}) ? 'text-sandstone-light' : 'text-ivory group-hover:text-sandstone-light'"
                                        >
                                            {{ $item['title'] }}
                                        </h3>
                                    </div>
                                </div>

                                <span
                                    class="mt-1 inline-flex h-9 w-9 shrink-0 items-center justify-center border transition-colors duration-200"
                                    :class="isActive({{ $idx }})
                                        ? 'border-sandstone bg-sandstone text-navy-950'
                                        : 'border-ivory/20 text-ivory/70 group-hover:border-sandstone/60'"
                                >
                                    <x-icon name="{{ $item['icon'] }}" size="sm" />
                                </span>
                            </button>

                            <div
                                x-show="isActive({{ $idx }})"
                                x-transition:enter="transition ease-out duration-250"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="mt-5 pl-9 sm:pl-12"
                                @if ($idx !== 0) x-cloak @endif
                            >
                                <p class="max-w-xl text-sm leading-relaxed text-ivory/75 sm:text-base">
                                    {{ $item['description'] }}
                                </p>

                                <ul class="mt-4 flex flex-wrap gap-2.5">
                                    @foreach ($item['scope'] as $scopeItem)
                                        <li class="border border-ivory/15 bg-navy-900/70 px-3 py-1 font-mono text-[11px] tracking-[0.06em] text-sandstone-light">
                                            {{ $scopeItem }}
                                        </li>
                                    @endforeach
                                </ul>

                                {{-- Mobile inline preview image --}}
                                <div class="mt-5 aspect-[4/3] overflow-hidden border border-ivory/15 lg:hidden">
                                    <img
                                        src="{{ asset($item['image']) }}"
                                        alt="{{ $item['alt'] }}"
                                        width="1200"
                                        height="896"
                                        loading="lazy"
                                        decoding="async"
                                        class="h-full w-full object-cover"
                                    >
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
