<?php

use App\Support\ProductCatalog;

test('every product has its own page', function (string $slug) {
    $this->withoutVite();

    $product = ProductCatalog::find($slug);

    $this->get(route('product.show', $slug))
        ->assertOk()
        ->assertSee($product['name'])
        ->assertSee('/quote?type='.urlencode($product['name']), false);
})->with(array_keys(ProductCatalog::all()));

test('a live product page lists its features', function () {
    $this->withoutVite();

    $this->get(route('product.show', 'tunzuri'))
        ->assertOk()
        ->assertSee('What It Does')
        ->assertSee('Billing and Insurance');
});

test('a product in development invites interest', function () {
    $this->withoutVite();

    $this->get(route('product.show', 'ledgercircle'))
        ->assertOk()
        ->assertSee('In development')
        ->assertSee('Register Interest');
});

test('an unknown product returns not found', function () {
    $this->get('/products/not-a-product')->assertNotFound();
});

test('the marketplace and sitemap link to product pages', function () {
    $this->withoutVite();

    $this->get(route('marketplace'))
        ->assertOk()
        ->assertSee(route('product.show', 'sheafkin'), false);

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertSee(url('/products/aloflux-hrms'), false);
});

test('products are not listed on the landing page', function () {
    $this->withoutVite();

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('/products/', false)
        ->assertDontSee('#projects', false);
});
