<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\HealthArticle;
use App\Models\HealthService;
use App\Models\HeroSlide;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_are_accessible(): void
    {
        HeroSlide::factory()->create(['title' => 'Selamat Datang Klinik Kampus']);
        $service = HealthService::factory()->create(['name' => 'Poli Umum Kampus', 'slug' => 'poli-umum-kampus']);
        $article = HealthArticle::factory()->create([
            'title' => 'Tips Hidrasi Mahasiswa',
            'slug' => 'tips-hidrasi-mahasiswa',
            'status' => HealthArticle::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);
        Facility::factory()->create(['name' => 'Ruang Pemeriksaan Utama']);
        $announcement = Announcement::factory()->create([
            'title' => 'Jadwal Skrining Gratis',
            'slug' => 'jadwal-skrining-gratis',
            'status' => Announcement::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);

        $this->get('/')->assertOk()->assertSee('Selamat Datang Klinik Kampus');
        $this->get('/profil')->assertOk()->assertSee('Visi');
        $this->get('/layanan')->assertOk()->assertSee($service->name);
        $this->get('/layanan/'.$service->slug)->assertOk()->assertSee($service->staff_name);
        $this->get('/artikel')->assertOk()->assertSee($article->title);
        $this->get('/artikel/'.$article->slug)->assertOk()->assertSee($article->excerpt);
        $this->get('/fasilitas')->assertOk()->assertSee('Ruang Pemeriksaan Utama');
        $this->get('/pengumuman')->assertOk()->assertSee($announcement->title);
        $this->get('/pengumuman/'.$announcement->slug)->assertOk()->assertSee($announcement->title);
        $this->get('/kontak')->assertOk()->assertSee('Jam Operasional Pelayanan');
    }

    public function test_draft_article_is_not_accessible_publicly(): void
    {
        $draft = HealthArticle::factory()->create([
            'title' => 'Artikel Rahasia Draft',
            'slug' => 'artikel-rahasia-draft',
            'status' => HealthArticle::STATUS_DRAFT,
            'published_at' => null,
        ]);

        $this->get('/artikel')->assertOk()->assertDontSee($draft->title);
        $this->get('/artikel/'.$draft->slug)->assertNotFound();
    }

    public function test_public_search_and_filter_work_correctly(): void
    {
        HealthService::factory()->create([
            'name' => 'Poli Gigi Kampus',
            'service_day' => 'Senin, Rabu',
            'status' => HealthService::STATUS_ACTIVE,
        ]);
        HealthService::factory()->create([
            'name' => 'Imunisasi Musiman',
            'service_day' => 'Sabtu',
            'status' => HealthService::STATUS_INACTIVE,
        ]);

        $this->get('/layanan?q=gigi&hari=Senin&status=active')
            ->assertOk()
            ->assertSee('Poli Gigi Kampus')
            ->assertDontSee('Imunisasi Musiman');

        HealthArticle::factory()->create([
            'title' => 'Panduan Gizi Seimbang',
            'category' => 'Gizi & Pola Hidup',
            'status' => HealthArticle::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);
        HealthArticle::factory()->create([
            'title' => 'Relaksasi Sebelum Ujian',
            'category' => 'Kesehatan Mental',
            'status' => HealthArticle::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);

        $this->get('/artikel?q=gizi')
            ->assertOk()
            ->assertSee('Panduan Gizi Seimbang')
            ->assertDontSee('Relaksasi Sebelum Ujian');
    }
}
