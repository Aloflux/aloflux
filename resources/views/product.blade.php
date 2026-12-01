@extends('layouts.app')

@section('title', $product['name'] . ' | Aloflux Marketplace')
@section('meta_description', $product['live'] ? $product['tagline'] : $product['text'])
@section('og_title', $product['name'] . ' by Aloflux')
@section('og_description', $product['summary'])

@section('structured_data')
<script type="application/ld+json">
{!! json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'SoftwareApplication',
    'name' => $product['name'],
    'description' => $product['summary'],
    'applicationCategory' => 'BusinessApplication',
    'operatingSystem' => 'Web',
    'url' => url()->current(),
    'sameAs' => $product['visit'] ?? null,
    'publisher' => ['@type' => 'Organization', 'name' => 'Aloflux Ltd', 'url' => url('/')],
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endsection

@php
    $activePage = 'marketplace';
    $quoteUrl = '/quote?type=' . urlencode($product['name']);
    $others = array_slice(array_filter(
        \App\Support\ProductCatalog::all(),
        fn ($p) => $p['id'] !== $product['id'] && $p['live'],
    ), 0, 3);
@endphp

@section('content')
    <!-- Product Header -->
    <section class="py-14 md:py-20 px-4 sm:px-6 lg:px-8 bg-navy">
        <div class="max-w-7xl mx-auto">
            <nav aria-label="Breadcrumb" class="mb-8 text-sm text-gray-400">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="/marketplace" class="hover:text-teal">Marketplace</a></li>
                    <li aria-hidden="true"><i class='bx bx-chevron-right'></i></li>
                    <li class="text-gray-200" aria-current="page">{{ $product['name'] }}</li>
                </ol>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-10">
                <div class="max-w-3xl">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 bg-teal/15 rounded-xl flex items-center justify-center shrink-0">
                            <i class='bx {{ $product['icon'] }} text-4xl text-teal'></i>
                        </div>
                        @if ($product['live'])
                            <span class="px-3 py-1 bg-teal/15 text-teal text-xs font-semibold rounded-full">Live</span>
                        @else
                            <span class="px-3 py-1 bg-amber-50 text-amber-800 text-xs font-semibold rounded-full">In development</span>
                        @endif
                    </div>
                    <h1 class="text-4xl md:text-5xl font-bold text-white mb-5 leading-tight">{{ $product['name'] }}</h1>
                    <p class="text-lg md:text-xl text-gray-300 leading-relaxed">{{ $product['live'] ? $product['tagline'] : $product['text'] }}</p>
                </div>

                <div class="flex flex-col sm:flex-row lg:flex-col gap-3 shrink-0 lg:w-64">
                    <a href="{{ $quoteUrl }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-teal text-navy rounded-lg font-semibold hover:bg-teal-dark transition-colors">
                        {{ $product['live'] ? $product['cta'] : 'Register Interest' }}
                        <i class='bx bx-right-arrow-alt text-xl'></i>
                    </a>
                    @if (! empty($product['visit']))
                        <a href="{{ $product['visit'] }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 border-2 border-white/30 text-white rounded-lg font-semibold hover:border-teal hover:text-teal transition-colors">
                            Visit Platform
                            <i class='bx bx-link-external text-lg'></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if ($product['live'])
        <!-- Overview -->
        <section class="py-16 md:py-20 px-4 sm:px-6 lg:px-8 bg-white">
            <div class="max-w-7xl mx-auto grid lg:grid-cols-3 gap-12 items-start">
                <div class="lg:col-span-2">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">What It Does</h2>
                    <div class="grid sm:grid-cols-2 gap-5">
                        @foreach ($product['features'] as [$title, $text])
                            <div class="rounded-xl border border-gray-200 p-6">
                                <div class="w-10 h-10 bg-teal/15 rounded-lg flex items-center justify-center mb-4">
                                    <i class='bx bx-check text-2xl text-teal-ink'></i>
                                </div>
                                <h3 class="font-bold text-gray-900 mb-1.5">{{ $title }}</h3>
                                <p class="text-sm text-gray-600 leading-relaxed">{{ $text }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <aside class="rounded-xl border border-gray-200 bg-gray-50 p-6 md:p-8 lg:sticky lg:top-28">
                    <h2 class="text-sm font-bold uppercase tracking-widest text-teal-ink mb-5">At a Glance</h2>
                    <dl class="divide-y divide-gray-200 text-sm mb-6">
                        <div class="py-3 first:pt-0">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-600 mb-0.5">Best for</dt>
                            <dd class="font-medium text-gray-900">{{ $product['best_for'] }}</dd>
                        </div>
                        <div class="py-3">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-600 mb-0.5">Delivery</dt>
                            <dd class="font-medium text-gray-900">{{ $product['delivery'] }}</dd>
                        </div>
                        <div class="py-3 last:pb-0">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-600 mb-0.5">Ideal customers</dt>
                            <dd class="text-gray-700 leading-relaxed">{{ $product['suited'] }}</dd>
                        </div>
                    </dl>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($product['tags'] as $tag)
                            <span class="px-3 py-1 bg-white border border-gray-200 text-gray-700 text-xs font-semibold rounded-full">{{ $tag }}</span>
                        @endforeach
                    </div>
                </aside>
            </div>
        </section>

        <!-- How Adoption Works -->
        <section class="py-16 md:py-20 px-4 sm:px-6 lg:px-8 bg-gray-50">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">Getting Started With {{ $product['name'] }}</h2>
                <ol class="grid md:grid-cols-3 gap-6">
                    @foreach ([
                        ['Book a demo', 'We walk you through the platform using your own workflows and answer your questions.'],
                        ['Agree your setup', 'Tell us your number of users and locations, and we agree simple subscription terms.'],
                        ['Go live fast', 'We configure the platform and onboard your team, so you are running within days.'],
                    ] as $i => [$title, $text])
                        <li class="flex items-start gap-4 bg-white rounded-xl border border-gray-200 p-6">
                            <span class="w-9 h-9 rounded-full bg-navy text-teal font-bold flex items-center justify-center shrink-0">{{ $i + 1 }}</span>
                            <div>
                                <h3 class="font-bold text-gray-900 mb-1">{{ $title }}</h3>
                                <p class="text-gray-600 text-sm leading-relaxed">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @else
        <!-- In Development -->
        <section class="py-16 md:py-20 px-4 sm:px-6 lg:px-8 bg-white">
            <div class="max-w-3xl mx-auto text-center">
                <div class="w-14 h-14 bg-amber-50 rounded-xl flex items-center justify-center mx-auto mb-6">
                    <i class='bx bx-hard-hat text-3xl text-amber-800'></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Coming Soon</h2>
                <p class="text-lg text-gray-600 leading-relaxed mb-8">
                    {{ $product['name'] }} is in active development for {{ strtolower($product['best_for']) }}. Register your interest to hear when it launches, or to join early access and help shape it.
                </p>
                <a href="{{ $quoteUrl }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-navy text-white rounded-lg font-semibold hover:bg-navy-light transition-colors">
                    Register Interest
                    <i class='bx bx-right-arrow-alt text-xl'></i>
                </a>
            </div>
        </section>
    @endif

    <!-- Other Products -->
    <section class="py-16 md:py-20 px-4 sm:px-6 lg:px-8 {{ $product['live'] ? 'bg-white' : 'bg-gray-50' }}">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <h2 class="text-3xl font-bold text-gray-900">More From Aloflux</h2>
                <a href="/marketplace" class="inline-flex items-center gap-1 font-semibold text-navy hover:text-teal-ink">
                    View all products <i class='bx bx-right-arrow-alt text-xl'></i>
                </a>
            </div>
            <div class="grid md:grid-cols-3 gap-5">
                @foreach ($others as $other)
                    <a href="{{ route('product.show', $other['id']) }}" class="group flex flex-col bg-white border border-gray-200 rounded-xl p-6 hover:border-teal hover:shadow-md transition-all">
                        <div class="w-11 h-11 bg-navy rounded-lg flex items-center justify-center mb-4">
                            <i class='bx {{ $other['icon'] }} text-2xl text-teal'></i>
                        </div>
                        <p class="font-bold text-gray-900 mb-1">{{ $other['name'] }}</p>
                        <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ $other['summary'] }}</p>
                        <span class="mt-auto inline-flex items-center gap-1 text-sm font-semibold text-navy group-hover:text-teal-ink">
                            Learn more <i class='bx bx-right-arrow-alt text-lg'></i>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-12 px-4 sm:px-6 lg:px-8 bg-teal">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-navy mb-1">Need It Tailored?</h2>
                <p class="text-navy">We can extend {{ $product['name'] }} or build something new around how you work.</p>
            </div>
            <a href="{{ $quoteUrl }}" class="shrink-0 inline-flex items-center gap-2 px-8 py-3.5 bg-navy text-white rounded-lg font-semibold hover:bg-navy-light transition-colors">
                Talk to Us
                <i class='bx bx-right-arrow-alt text-xl'></i>
            </a>
        </div>
    </section>
@endsection
