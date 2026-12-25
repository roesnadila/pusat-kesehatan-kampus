<?php

namespace Tests\Feature;

use App\Models\HealthArticle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HealthArticleCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_article_image_is_uploaded_replaced_and_deleted_from_storage(): void
    {
        Storage::fake('public');
        config()->set('filesystems.media_disk', 'public');

        $editor = User::factory()->editor()->create();

        $file1 = UploadedFile::fake()->image('artikel-satu.jpg', 800, 500);

        $this->actingAs($editor)->post(route('admin.articles.store'), [
            'title' => 'Tips Menjaga Stamina Kuliah',
            'category' => 'Pencegahan',
            'excerpt' => 'Ringkasan tips menjaga stamina mahasiswa setiap hari.',
            'content' => 'Isi lengkap tips menjaga stamina kuliah agar tetap fit.',
            'status' => HealthArticle::STATUS_PUBLISHED,
            'image' => $file1,
        ])->assertRedirect(route('admin.articles.index'));

        $article = HealthArticle::where('slug', 'tips-menjaga-stamina-kuliah')->firstOrFail();
        $this->assertNotNull($article->image);
        Storage::disk('public')->assertExists($article->image);
        $oldImage = $article->image;

        // Replace image
        $file2 = UploadedFile::fake()->image('artikel-dua.png', 800, 500);
        $this->actingAs($editor)->put(route('admin.articles.update', $article), [
            'title' => 'Tips Menjaga Stamina Kuliah',
            'slug' => $article->slug,
            'category' => 'Pencegahan',
            'excerpt' => 'Ringkasan diperbarui.',
            'content' => 'Isi diperbarui.',
            'status' => HealthArticle::STATUS_PUBLISHED,
            'image' => $file2,
        ])->assertRedirect(route('admin.articles.index'));

        $article->refresh();
        $this->assertNotSame($oldImage, $article->image);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($article->image);
        $newImage = $article->image;

        // Delete article -> deletes image too
        $this->actingAs($editor)->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'));
        Storage::disk('public')->assertMissing($newImage);
        $this->assertDatabaseMissing('health_articles', ['id' => $article->id]);
    }

    public function test_invalid_file_upload_is_rejected_on_article(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $badFile = UploadedFile::fake()->create('script.pdf', 100, 'application/pdf');

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Artikel File Salah',
            'category' => 'Pencegahan',
            'excerpt' => 'Ringkasan.',
            'content' => 'Isi artikel.',
            'status' => HealthArticle::STATUS_DRAFT,
            'image' => $badFile,
        ])->assertSessionHasErrors('image');
    }
}
