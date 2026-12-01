@props([
    'transparent' => false,
])

@php
    $navigationItems = config('site.navigation', []);
@endphp

<div x-data="siteHeader({{ $transparent ? 'true' : 'false' }})" @keydown.escape.window="closeMenu()">
    <header
        class="{{ $transparent ? 'fixed' : 'sticky' }} inset-x-0 top-0 z-40 transition-all duration-300"
        :class="isSolidSurface
            ? 'bg-ivory/95 backdrop-blur-md border-b border-navy-950/10 text-navy-950 shadow-[0_1px_0_0_rgba(7,27,51,0.06)]'
            : 'bg-navy-950/20 backdrop-blur-[2px] border-b border-ivory/10 text-ivory'"
    >
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6 lg:px-10">
            <a
                href="{{ route('home') }}"
                class="inline-flex items-center focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent-orange"
                aria-label="{{ config('site.brand.legal_name') }} — Home"
            >
                <span x-show="!isSolidSurface" @if (! $transparent) x-cloak @endif>
                    <x-brand-logo variant="light" size="md" />
                </span>
                <span x-show="isSolidSurface" @if ($transparent) x-cloak @endif>
                    <x-brand-logo variant="dark" size="md" />
                </span>
            </a>

            <nav aria-label="Primary navigation" class="hidden items-center gap-7 md:flex lg:gap-9">
                <ul class="flex items-center gap-6 lg:gap-8">
                    @foreach ($navigationItems as $item)
                        @php
                            $href = route($item['route']) . ($item['anchor'] ?? '');
                        @endphp
                        <li>
                            <a
                                href="{{ $href }}"
                                class="relative py-1.5 text-xs font-medium tracking-[0.14em] uppercase transition-colors duration-200 after:absolute after:bottom-0 after:left-0 after:h-px after:w-0 after:bg-accent-orange after:transition-all after:duration-200 hover:after:w-full"
                                :class="isSolidSurface
                                    ? 'text-navy-950/75 hover:text-navy-950'
                                    : 'text-ivory/85 hover:text-ivory'"
                            >
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <a
                    href="#inquiry"
                    class="group inline-flex items-center gap-2.5 border px-4 py-2 text-xs font-medium tracking-[0.14em] uppercase transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-orange"
                    :class="isSolidSurface
                        ? 'border-navy-950 bg-navy-950 text-ivory hover:border-brand-blue hover:bg-brand-blue'
                        : 'border-sandstone/70 bg-navy-950/40 text-ivory hover:border-accent-orange hover:bg-accent-orange hover:text-navy-950'"
                >
                    <span>Inquire</span>
                    <x-icon
                        name="ArrowUpRight"
                        size="xs"
                        class="transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"
                    />
                </a>
            </nav>

            <button
                type="button"
                @click="toggleMenu()"
                :aria-expanded="mobileMenuOpen.toString()"
                aria-controls="mobile-navigation"
                aria-label="Toggle navigation menu"
                class="inline-flex h-10 w-10 items-center justify-center border transition-colors md:hidden"
                :class="isSolidSurface
                    ? 'border-navy-950/20 text-navy-950 hover:border-navy-950'
                    : 'border-ivory/25 text-ivory hover:border-sandstone'"
            >
                <span x-show="!mobileMenuOpen">
                    <x-icon name="Menu" size="md" />
                </span>
                <span x-show="mobileMenuOpen" x-cloak>
                    <x-icon name="X" size="md" />
                </span>
            </button>
        </div>
    </header>

    {{-- Kept outside <header> so backdrop-blur never creates a containing block that clips fixed positioning --}}
    <div
        id="mobile-navigation"
        x-show="mobileMenuOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="fixed inset-x-0 top-20 bottom-0 z-30 flex flex-col justify-between overflow-y-auto bg-navy-950 px-6 py-8 text-ivory md:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Mobile navigation"
    >
        <nav aria-label="Mobile navigation links">
            <ul class="flex flex-col divide-y divide-ivory/10 border-y border-ivory/10">
                @foreach ($navigationItems as $item)
                    @php
                        $href = route($item['route']) . ($item['anchor'] ?? '');
                    @endphp
                    <li>
                        <a
                            href="{{ $href }}"
                            @click="closeMenu()"
                            class="flex items-center justify-between py-4 text-lg font-medium tracking-wide text-ivory transition-colors hover:text-sandstone"
                        >
                            <span>{{ $item['label'] }}</span>
                            <x-icon name="ArrowRight" size="sm" class="text-sandstone/75" />
                        </a>
                    </li>
                @endforeach
                <li>
                    <a
                        href="#inquiry"
                        @click="closeMenu()"
                        class="flex items-center justify-between py-4 text-lg font-medium tracking-wide text-sandstone transition-colors hover:text-accent-orange"
                    >
                        <span>Project Inquiry</span>
                        <x-icon name="ArrowUpRight" size="sm" class="text-accent-orange" />
                    </a>
                </li>
            </ul>
        </nav>

        <div class="space-y-3 border-t border-ivory/10 pt-6">
            <p class="font-mono text-[11px] tracking-[0.16em] uppercase text-sandstone">
                {{ config('site.brand.legal_name') }}
            </p>
            <div class="space-y-1 text-sm text-ivory/75">
                <p>{{ config('site.contact.email') }}</p>
                <p>{{ config('site.contact.phone') }}</p>
                <p class="text-xs text-ivory/55">{{ config('site.contact.location') }}</p>
            </div>
        </div>
    </div>
</div>
