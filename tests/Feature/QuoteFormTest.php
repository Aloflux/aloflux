<?php

use App\Mail\QuoteRequestMail;
use Illuminate\Support\Facades\Mail;

function quoteRequest(array $overrides = []): array
{
    $payload = [
        'name' => 'Jane Smith',
        'email' => 'jane@example.com',
        'project_type' => 'Custom Software Development',
        'proposed_budget' => '$8,000 to $25,000',
        'project_description' => 'We need an internal tool for tracking client projects and invoices.',
        'leave_blank' => '',
        'form_loaded_at' => encrypt((string) now()->subSeconds(30)->timestamp),
    ];

    return array_replace($payload, $overrides);
}

test('a relevant quote request is emailed', function () {
    Mail::fake();

    $response = $this->post(route('quote.send'), quoteRequest([
        'project_description' => 'We need an internal tool. Our current site is https://northwind.example.',
    ]));

    $response->assertRedirect(route('quote').'#quote-form');
    $response->assertSessionHas('success');

    Mail::assertSent(QuoteRequestMail::class, function (QuoteRequestMail $mail) {
        return $mail->data['email'] === 'jane@example.com'
            && $mail->data['project_type'] === 'Custom Software Development'
            && ! array_key_exists('leave_blank', $mail->data)
            && ! array_key_exists('form_loaded_at', $mail->data);
    });
});

test('budget and project type are optional', function () {
    Mail::fake();

    $payload = quoteRequest(['proposed_budget' => '']);
    unset($payload['project_type']);

    $this->post(route('quote.send'), $payload)->assertSessionHas('success');

    Mail::assertSent(QuoteRequestMail::class, function (QuoteRequestMail $mail) {
        return $mail->data['project_type'] === 'General enquiry'
            && $mail->render() !== '';
    });
});

test('a honeypot quote submission is not emailed', function () {
    Mail::fake();

    $response = $this->post(route('quote.send'), quoteRequest([
        'leave_blank' => 'https://spam.example',
    ]));

    $response->assertRedirect(route('quote').'#quote-form');
    $response->assertSessionHas('success');
    Mail::assertNothingSent();
});

test('a quote that arrives too quickly is not emailed', function () {
    Mail::fake();

    $this->post(route('quote.send'), quoteRequest([
        'form_loaded_at' => encrypt((string) now()->timestamp),
    ]))->assertSessionHas('success');

    Mail::assertNothingSent();
});

test('a quote without a form time is not emailed', function () {
    Mail::fake();

    $payload = quoteRequest();
    unset($payload['form_loaded_at']);

    $this->post(route('quote.send'), $payload)->assertSessionHas('success');

    Mail::assertNothingSent();
});

test('spam quote content is not emailed', function () {
    Mail::fake();

    $this->post(route('quote.send'), quoteRequest([
        'project_description' => 'Guest post opportunity with dofollow backlinks for your site.',
    ]))->assertSessionHas('success');

    Mail::assertNothingSent();
});

test('a quote with several links is not emailed', function () {
    Mail::fake();

    $this->post(route('quote.send'), quoteRequest([
        'project_description' => 'See https://one.example and https://two.example and https://three.example',
    ]))->assertSessionHas('success');

    Mail::assertNothingSent();
});

test('an unknown project type is rejected', function () {
    Mail::fake();

    $this->post(route('quote.send'), quoteRequest([
        'project_type' => 'Free SEO blast',
    ]))->assertSessionHasErrors('project_type');

    Mail::assertNothingSent();
});

test('an unknown budget is rejected', function () {
    Mail::fake();

    $this->post(route('quote.send'), quoteRequest([
        'proposed_budget' => 'A million dollars',
    ]))->assertSessionHasErrors('proposed_budget');

    Mail::assertNothingSent();
});

test('the quote route slows repeated submissions', function () {
    Mail::fake();

    foreach (range(1, 5) as $attempt) {
        $this->post(route('quote.send'), quoteRequest([
            'email' => "person{$attempt}@example.com",
        ]))->assertSessionHas('success');
    }

    $this->post(route('quote.send'), quoteRequest())
        ->assertRedirect(route('quote').'#quote-form')
        ->assertSessionHas('error', 'Please wait a moment before sending another request.');

    Mail::assertSentCount(5);
});

test('the quote page renders the form with its spam traps', function () {
    $this->withoutVite();

    $response = $this->get(route('quote'));

    $response->assertOk();
    $response->assertSee('name="leave_blank"', false);
    $response->assertSee('name="form_loaded_at"', false);
    $response->assertSee('name="proposed_budget"', false);
    $response->assertSee('<input type="hidden" name="project_type" value="General enquiry">', false);
    $response->assertDontSee('name="company"', false);
    $response->assertDontSee('name="timeline"', false);
});

test('a service or product link carries its project type', function (string $type) {
    $this->withoutVite();

    $this->get(route('quote', ['type' => $type]))
        ->assertOk()
        ->assertSee('<input type="hidden" name="project_type" value="'.$type.'">', false)
        ->assertSee('Enquiring about', false);
})->with(['Enterprise Automation', 'Tunzuri']);

test('an unknown type in the link is ignored', function () {
    $this->withoutVite();

    $this->get(route('quote', ['type' => 'Something else']))
        ->assertOk()
        ->assertSee('<input type="hidden" name="project_type" value="General enquiry">', false)
        ->assertDontSee('Something else', false)
        ->assertDontSee('Enquiring about', false);
});

test('the quote form is the only form on the site', function () {
    $this->withoutVite();

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('href="/quote"', false)
        ->assertDontSee('<form', false);

    $this->post('/contact', quoteRequest())->assertNotFound();
});
