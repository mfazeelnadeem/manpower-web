@php
    $columns = config('site.footer.columns', []);
    $contact = config('site.contact', []);
@endphp

<footer id="contact" class="border-t border-sandstone/30 bg-navy-950 text-ivory">
    <div class="mx-auto max-w-7xl px-6 py-16 lg:px-10 lg:py-20">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-10">
            <div class="space-y-6 lg:col-span-5">
                <a href="{{ route('home') }}" class="inline-flex" aria-label="{{ config('site.brand.legal_name') }}">
                    <x-brand-logo variant="light" size="md" />
                </a>

                <p class="max-w-md text-sm leading-relaxed text-ivory/70">
                    {{ config('site.footer.summary') }}
                </p>

                <dl class="space-y-3 border-t border-ivory/10 pt-6 text-sm text-ivory/80">
                    <div class="flex items-start gap-3">
                        <dt class="sr-only">Office Location</dt>
                        <x-icon name="MapPin" size="sm" class="mt-0.5 text-sandstone" />
                        <dd>{{ $contact['location'] ?? '' }}</dd>
                    </div>
                    <div class="flex items-center gap-3">
                        <dt class="sr-only">Email</dt>
                        <x-icon name="Mail" size="sm" class="text-sandstone" />
                        <dd>
                            <a href="mailto:{{ $contact['email'] ?? '' }}" class="transition-colors hover:text-sandstone">
                                {{ $contact['email'] ?? '' }}
                            </a>
                        </dd>
                    </div>
                    <div class="flex items-center gap-3">
                        <dt class="sr-only">Phone</dt>
                        <x-icon name="Phone" size="sm" class="text-sandstone" />
                        <dd>{{ $contact['phone'] ?? '' }}</dd>
                    </div>
                    <div class="flex items-center gap-3">
                        <dt class="sr-only">Office Hours</dt>
                        <x-icon name="Clock" size="sm" class="text-sandstone" />
                        <dd class="text-ivory/65">{{ $contact['hours'] ?? '' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:col-span-7 lg:pl-12">
                @foreach ($columns as $column)
                    <div>
                        <h2 class="font-mono text-xs tracking-[0.18em] uppercase text-sandstone">
                            {{ $column['heading'] }}
                        </h2>
                        <ul class="mt-5 space-y-3">
                            @foreach ($column['links'] as $link)
                                <li>
                                    <a
                                        href="{{ $link['href'] }}"
                                        class="inline-flex items-center gap-2.5 text-sm text-ivory/75 transition-colors duration-200 hover:text-ivory"
                                    >
                                        <span class="h-px w-2 bg-accent-orange/70" aria-hidden="true"></span>
                                        <span>{{ $link['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-4 border-t border-ivory/10 pt-8 text-xs text-ivory/55 sm:flex-row sm:items-center sm:justify-between">
            <p>
                &copy; {{ date('Y') }} {{ config('site.brand.legal_name') }}. Demonstration corporate website.
            </p>
            <div class="flex items-center gap-6 font-mono uppercase tracking-[0.14em]">
                <span>Technical Services &amp; Engineering</span>
                <a href="#hero" class="text-sandstone transition-colors hover:text-ivory">
                    Back to top
                </a>
            </div>
        </div>
    </div>
</footer>
