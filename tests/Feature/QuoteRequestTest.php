<?php

use App\Models\QuoteRequest;
use App\Notifications\QuoteRequestReceived;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Notification::fake();
});

function validPayload(array $overrides = []): array
{
    return [
        'name' => 'Tendai Moyo',
        'whatsapp' => '+263771234567',
        'email' => 'tendai@example.com',
        'country' => 'Zimbabwe',
        'city' => 'Harare',
        'service' => 'kitchen-countertop',
        'project_location' => 'Borrowdale, Harare',
        'message' => 'I would like a granite kitchen top.',
        ...$overrides,
    ];
}

test('quote request form loads', function () {
    $this->get(route('quote.create'))
        ->assertInertia(fn ($page) => $page
            ->component('Quote/Create')
            ->has('serviceOptions')
            ->has('countries')
        );
});

test('a valid quote request is stored', function () {
    $this->post(route('quote.store'), validPayload())
        ->assertRedirect(route('quote.create'));

    $this->assertDatabaseHas('quote_requests', [
        'name' => 'Tendai Moyo',
        'whatsapp' => '+263771234567',
        'service' => 'kitchen-countertop',
        'status' => 'new',
    ]);
});

test('required fields are validated', function () {
    $this->post(route('quote.store'), [])
        ->assertSessionHasErrors(['name', 'whatsapp', 'country', 'service']);
});

test('invalid service values are rejected', function () {
    $this->post(route('quote.store'), validPayload(['service' => 'not-a-service']))
        ->assertSessionHasErrors('service');
});

test('invalid whatsapp numbers are rejected', function () {
    $this->post(route('quote.store'), validPayload(['whatsapp' => 'call me maybe']))
        ->assertSessionHasErrors('whatsapp');
});

test('honeypot submissions are silently accepted without storing', function () {
    $this->post(route('quote.store'), validPayload(['website' => 'spammy-bot-site']))
        ->assertRedirect();

    expect(QuoteRequest::count())->toBe(0);
});

test('service details are stored for memorial requests', function () {
    $this->post(route('quote.store'), validPayload([
        'service' => 'tombstone-memorial',
        'memorial_type' => 'double',
        'portrait_required' => '1',
        'cemetery_location' => 'Warren Hills',
    ]))->assertRedirect(route('quote.create'));

    $quote = QuoteRequest::sole();

    expect($quote->details['memorial_type'])->toBe('double')
        ->and($quote->details['cemetery_location'])->toBe('Warren Hills');
});

test('attachments are stored privately', function () {
    Storage::fake('local');

    $file = UploadedFile::fake()->image('kitchen-plan.jpg');

    $this->post(route('quote.store'), validPayload([
        'attachments' => [$file],
    ]))->assertRedirect(route('quote.create'));

    $quote = QuoteRequest::sole();

    expect($quote->attachments)->toHaveCount(1);
    Storage::disk('local')->assertExists($quote->attachments[0]['path']);
});

test('executable uploads are rejected', function () {
    Storage::fake('local');

    $file = UploadedFile::fake()->create('malware.php', 10, 'application/x-php');

    $this->post(route('quote.store'), validPayload([
        'attachments' => [$file],
    ]))->assertSessionHasErrors('attachments.0');
});

test('more than five attachments are rejected', function () {
    Storage::fake('local');

    $files = array_map(
        fn ($i) => UploadedFile::fake()->image("photo-{$i}.jpg"),
        range(1, 6),
    );

    $this->post(route('quote.store'), validPayload([
        'attachments' => $files,
    ]))->assertSessionHasErrors('attachments');
});

test('a notification is sent when a notify email is configured', function () {
    config(['site.quote_notify_email' => 'quotes@example.com']);

    $this->post(route('quote.store'), validPayload())
        ->assertRedirect(route('quote.create'));

    Notification::assertSentOnDemand(
        QuoteRequestReceived::class,
        fn ($notification, $channels, $notifiable) => $notifiable->routes['mail'] === 'quotes@example.com'
    );
});
