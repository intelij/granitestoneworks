<?php

use App\Models\PortfolioProject;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('guests cannot access admin pages', function (string $path) {
    $this->get($path)->assertRedirect(route('login'));
})->with([
    '/admin/quote-requests',
    '/admin/portfolio-projects',
    '/admin/stones',
    '/admin/posts',
    '/admin/testimonials',
]);

test('authenticated users can view admin quote inbox', function () {
    QuoteRequest::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get('/admin/quote-requests')
        ->assertOk();
});

test('authenticated users can update quote status', function () {
    $quote = QuoteRequest::factory()->create(['status' => 'new']);

    $this->actingAs(User::factory()->create())
        ->patch("/admin/quote-requests/{$quote->id}", ['status' => 'contacted'])
        ->assertRedirect();

    expect($quote->fresh()->status)->toBe('contacted');
});

test('quote attachments require authentication', function () {
    Storage::fake('local');
    Storage::disk('local')->put('quote-attachments/test.pdf', 'content');

    $quote = QuoteRequest::factory()->create([
        'attachments' => [['path' => 'quote-attachments/test.pdf', 'name' => 'test.pdf', 'mime' => 'application/pdf']],
    ]);

    $this->get("/admin/quote-requests/{$quote->id}/attachments/0")
        ->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())
        ->get("/admin/quote-requests/{$quote->id}/attachments/0")
        ->assertOk();
});

test('authenticated users can create a portfolio project', function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create())
        ->post('/admin/portfolio-projects', [
            'title' => 'Test Kitchen Island',
            'category' => 'kitchen',
            'is_published' => '1',
            'sort_order' => 0,
            'image' => UploadedFile::fake()->image('project.jpg'),
        ])->assertRedirect();

    $this->assertDatabaseHas('portfolio_projects', ['title' => 'Test Kitchen Island']);
});

test('authenticated users can create and publish a stone', function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create())
        ->post('/admin/stones', [
            'name' => 'Absolute Black',
            'colour' => 'Black',
            'is_published' => '1',
            'applications' => ['Kitchen tops'],
            'sort_order' => 0,
            'image' => UploadedFile::fake()->image('stone.jpg'),
        ])->assertRedirect();

    $this->assertDatabaseHas('stones', ['name' => 'Absolute Black']);
});

test('authenticated users can create a testimonial', function () {
    $this->actingAs(User::factory()->create())
        ->post('/admin/testimonials', [
            'name' => 'R. Chikafu',
            'quote' => 'Excellent workmanship.',
            'is_published' => '1',
            'sort_order' => 0,
        ])->assertRedirect();

    $this->assertDatabaseHas('testimonials', ['name' => 'R. Chikafu']);
});

test('portfolio project image upload rejects non-images', function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create())
        ->post('/admin/portfolio-projects', [
            'title' => 'Bad Upload',
            'category' => 'kitchen',
            'image' => UploadedFile::fake()->create('evil.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('image');
});

test('project gallery images can be added and removed', function () {
    Storage::fake('public');
    Storage::disk('public')->put('uploads/portfolio/old-1.jpg', 'a');
    Storage::disk('public')->put('uploads/portfolio/old-2.jpg', 'b');

    $project = PortfolioProject::factory()->create([
        'gallery' => ['uploads/portfolio/old-1.jpg', 'uploads/portfolio/old-2.jpg'],
    ]);

    $this->actingAs(User::factory()->create())
        ->post("/admin/portfolio-projects/{$project->slug}", [
            '_method' => 'put',
            'title' => $project->title,
            'category' => $project->category,
            'existing_gallery' => ['uploads/portfolio/old-1.jpg'],
            'gallery' => [UploadedFile::fake()->image('new-shot.jpg')],
        ])->assertRedirect();

    $project->refresh();

    expect($project->gallery)->toHaveCount(2)
        ->toContain('uploads/portfolio/old-1.jpg');

    // Removed image deleted, kept image + new upload remain.
    Storage::disk('public')->assertExists('uploads/portfolio/old-1.jpg');
    Storage::disk('public')->assertMissing('uploads/portfolio/old-2.jpg');
    Storage::disk('public')->assertExists($project->gallery[1]);
});

test('existing_gallery cannot inject foreign paths', function () {
    Storage::fake('public');

    $project = PortfolioProject::factory()->create(['gallery' => []]);

    $this->actingAs(User::factory()->create())
        ->post("/admin/portfolio-projects/{$project->slug}", [
            '_method' => 'put',
            'title' => $project->title,
            'category' => $project->category,
            'existing_gallery' => ['../../secret/file.jpg'],
        ])->assertRedirect();

    expect($project->fresh()->gallery)->toBeNull();
});

test('deleting a project removes its image files', function () {
    Storage::fake('public');
    Storage::disk('public')->put('uploads/portfolio/main.jpg', 'a');
    Storage::disk('public')->put('uploads/portfolio/g1.jpg', 'b');

    $project = PortfolioProject::factory()->create([
        'image' => 'uploads/portfolio/main.jpg',
        'gallery' => ['uploads/portfolio/g1.jpg'],
    ]);

    $this->actingAs(User::factory()->create())
        ->delete("/admin/portfolio-projects/{$project->slug}")
        ->assertRedirect();

    Storage::disk('public')->assertMissing('uploads/portfolio/main.jpg');
    Storage::disk('public')->assertMissing('uploads/portfolio/g1.jpg');
    $this->assertDatabaseMissing('portfolio_projects', ['id' => $project->id]);
});

test('replacing the main image removes the old file', function () {
    Storage::fake('public');
    Storage::disk('public')->put('uploads/portfolio/original.jpg', 'a');

    $project = PortfolioProject::factory()->create([
        'image' => 'uploads/portfolio/original.jpg',
    ]);

    $this->actingAs(User::factory()->create())
        ->post("/admin/portfolio-projects/{$project->slug}", [
            '_method' => 'put',
            'title' => $project->title,
            'category' => $project->category,
            'image' => UploadedFile::fake()->image('replacement.jpg'),
        ])->assertRedirect();

    $project->refresh();

    Storage::disk('public')->assertMissing('uploads/portfolio/original.jpg');
    Storage::disk('public')->assertExists($project->image);
});
