@extends('layouts.app')

@section('title', 'Marketplace | Aloflux Products and SaaS Platforms')
@section('meta_description', 'Browse Aloflux commercial products available as a service. Ready to use, continuously improved platforms you can adopt directly for a simple subscription fee.')
@section('og_title', 'Aloflux Marketplace')
@section('og_description', 'Browse Aloflux commercial products. Ready to use SaaS platforms built and maintained by Aloflux, available for direct adoption.')

@section('structured_data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "CollectionPage",
    "name": "Aloflux Marketplace",
    "description": "Commercial products and SaaS platforms built and maintained by Aloflux, available for direct adoption.",
    "url": "{{ url('/marketplace') }}",
    "publisher": {
        "@@type": "Organization",
        "name": "Aloflux Ltd",
        "url": "{{ url('/') }}"
    }
}
</script>
@endsection

@php $activePage = 'marketplace'; @endphp

@section('content')
    @php
        $products = \App\Support\ProductCatalog::live();
        $upcoming = \App\Support\ProductCatalog::upcoming();
    @endphp

    <!-- Page Header -->
    <section class="py-14 md:py-16 px-4 sm:px-6 lg:px-8 bg-navy">
        <div class="max-w-7xl mx-auto">
            <div class="inline-flex items-center gap-2 text-teal text-sm font-bold mb-4 tracking-wide uppercase">
                <i class='bx bx-store text-lg'></i>
                <span>Marketplace</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-5 max-w-3xl leading-tight">
                Ready to Use Software from Aloflux
            </h1>
            <p class="text-lg text-gray-300 max-w-2xl">
                Platforms we have designed, built, and continue to improve. Instead of commissioning a custom build, adopt one directly for a straightforward subscription and be operational within days.
            </p>
        </div>
    </section>

    <!-- Compare -->
    <section class="py-14 md:py-16 px-4 sm:px-6 lg:px-8 bg-white">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">Compare at a Glance</h2>
            <div class="overflow-x-auto rounded-xl border border-gray-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wide">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Product</th>
                            <th scope="col" class="hidden md:table-cell px-5 py-3 font-semibold">Best for</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                            <th scope="col" class="px-5 py-3 font-semibold"><span class="sr-only">Action</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($products as $product)
                            <tr>
                                <th scope="row" class="px-5 py-4 font-semibold text-gray-900">
                                    <a href="{{ route('product.show', $product['id']) }}" class="inline-flex items-center gap-2 hover:text-teal-ink">
                                        <i class='bx {{ $product['icon'] }} text-lg text-teal-ink'></i>{{ $product['name'] }}
                                    </a>
                                </th>
                                <td class="hidden md:table-cell px-5 py-4 text-gray-700">{{ $product['best_for'] }}</td>
                                <td class="px-5 py-4"><span class="px-2.5 py-1 bg-teal/15 text-teal-ink text-xs font-semibold rounded-full whitespace-nowrap">Live</span></td>
                                <td class="px-5 py-4 text-right"><a href="{{ route('product.show', $product['id']) }}" class="font-semibold text-navy hover:text-teal-ink whitespace-nowrap">View details</a></td>
                            </tr>
                        @endforeach
                        @foreach ($upcoming as $item)
                            <tr>
                                <th scope="row" class="px-5 py-4 font-semibold text-gray-900">
                                    <a href="{{ route('product.show', $item['id']) }}" class="inline-flex items-center gap-2 hover:text-teal-ink"><i class='bx {{ $item['icon'] }} text-lg text-gray-600'></i>{{ $item['name'] }}</a>
                                </th>
                                <td class="hidden md:table-cell px-5 py-4 text-gray-700">{{ $item['best_for'] }}</td>
                                <td class="px-5 py-4"><span class="px-2.5 py-1 bg-amber-50 text-amber-800 text-xs font-semibold rounded-full whitespace-nowrap">In development</span></td>
                                <td class="px-5 py-4 text-right"><a href="/quote?type={{ urlencode($item['name']) }}" class="font-semibold text-navy hover:text-teal-ink whitespace-nowrap">Register interest</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Live Products -->
    <section class="py-14 md:py-16 px-4 sm:px-6 lg:px-8 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8">Live Products</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($products as $product)
                    <article id="{{ $product['id'] }}" class="scroll-mt-28 group relative flex flex-col bg-white rounded-xl border border-gray-200 p-6 hover:border-teal hover:shadow-md transition-all">
                        <div class="flex items-start justify-between gap-3 mb-5">
                            <div class="w-12 h-12 bg-navy rounded-lg flex items-center justify-center shrink-0">
                                <i class='bx {{ $product['icon'] }} text-2xl text-teal'></i>
                            </div>
                            <span class="px-2.5 py-1 bg-teal/15 text-teal-ink text-xs font-semibold rounded-full">Live</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-1">
                            <a href="{{ route('product.show', $product['id']) }}" class="after:absolute after:inset-0">{{ $product['name'] }}</a>
                        </h3>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 mb-3">{{ $product['best_for'] }}</p>
                        <p class="text-gray-600 text-sm leading-relaxed mb-5">{{ $product['tagline'] }}</p>
                        <div class="flex flex-wrap gap-2 mb-6">
                            @foreach ($product['tags'] as $tag)
                                <span class="px-2.5 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-full">{{ $tag }}</span>
                            @endforeach
                        </div>
                        <span class="mt-auto inline-flex items-center gap-1 text-sm font-semibold text-navy group-hover:text-teal-ink">
                            View product <i class='bx bx-right-arrow-alt text-lg'></i>
                        </span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-14 md:py-16 px-4 sm:px-6 lg:px-8 bg-white">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8">How Adoption Works</h2>
            <ol class="grid md:grid-cols-3 gap-6">
                @foreach ([
                    ['Choose a product', 'Pick the platform that fits your organisation from the products above.'],
                    ['Get in touch', 'Tell us your setup and number of users, and we agree subscription terms.'],
                    ['Go live fast', 'We onboard your team and configure the platform, so you are running within days.'],
                ] as $i => [$title, $text])
                    <li class="flex items-start gap-4">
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

    <!-- Coming Soon -->
    <section class="py-14 md:py-16 px-4 sm:px-6 lg:px-8 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="max-w-2xl mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Coming Soon</h2>
                <p class="text-gray-600">These products are in active development. Register your interest and we will let you know when they launch.</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 divide-y divide-gray-200">
                @foreach ($upcoming as $item)
                    <div id="{{ $item['id'] }}" class="scroll-mt-28 flex flex-col sm:flex-row sm:items-center gap-4 p-5 md:p-6">
                        <div class="w-11 h-11 bg-gray-100 rounded-lg flex items-center justify-center shrink-0">
                            <i class='bx {{ $item['icon'] }} text-2xl text-gray-600'></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <h3 class="font-bold text-gray-900"><a href="{{ route('product.show', $item['id']) }}" class="hover:text-teal-ink">{{ $item['name'] }}</a></h3>
                                <span class="px-2 py-0.5 bg-amber-50 text-amber-800 text-xs font-semibold rounded-full">In development</span>
                            </div>
                            <p class="text-gray-600 text-sm leading-relaxed">{{ $item['text'] }}</p>
                        </div>
                        <a href="/quote?type={{ urlencode($item['name']) }}" class="shrink-0 inline-flex items-center gap-1 text-sm font-semibold text-navy hover:text-teal-ink">
                            Register interest <i class='bx bx-right-arrow-alt text-lg'></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-12 px-4 sm:px-6 lg:px-8 bg-teal">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-navy mb-1">Need Something Not Listed Here?</h2>
                <p class="text-navy">If none of our products fits, we can scope and build exactly what you need.</p>
            </div>
            <a href="/services/custom-software-development" class="shrink-0 inline-flex items-center gap-2 px-8 py-3.5 bg-navy text-white rounded-lg font-semibold hover:bg-navy-light transition-colors">
                Custom Software
                <i class='bx bx-right-arrow-alt text-xl'></i>
            </a>
        </div>
    </section>
@endsection
