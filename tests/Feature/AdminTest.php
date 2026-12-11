<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Course;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        foreach (glob(public_path('assets/images/upload-*')) ?: [] as $file) {
            unlink($file);
        }

        parent::tearDown();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/courses')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_password_and_validates_input(): void
    {
        $user = User::factory()->create();

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->post('/admin/login', [])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_password_is_stored_hashed(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        $this->assertNotSame('rahasia123', $user->fresh()->password);
    }

    public function test_dashboard_shows_summary_counts(): void
    {
        Course::factory()->count(2)->create();
        Article::factory()->create();
        Gallery::factory()->count(3)->create();

        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Total Kursus')
            ->assertViewHas('totalCourses', 2)
            ->assertViewHas('totalArticles', 1)
            ->assertViewHas('totalGalleries', 3);
    }

    public function test_course_crud_with_image_upload(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/courses', [
            'title' => 'Kursus Baru Hebat',
            'instructor' => 'Budi',
            'duration' => '10 Jam',
            'category' => 'Web Development',
            'price' => 100000,
            'image' => UploadedFile::fake()->image('foto.jpg'),
        ])->assertRedirect(route('admin.courses.index'));

        $course = Course::firstOrFail();
        $this->assertSame('kursus-baru-hebat', $course->slug);
        $this->assertFileExists(public_path('assets/images/'.$course->image));

        $this->put("/admin/courses/{$course->id}", [
            'title' => 'Kursus Diubah',
            'instructor' => 'Budi',
            'duration' => '10 Jam',
            'category' => 'Web Development',
            'price' => 0,
        ])->assertRedirect(route('admin.courses.index'));
        $this->assertSame('Kursus Diubah', $course->fresh()->title);

        $image = $course->image;
        $this->delete("/admin/courses/{$course->id}")->assertRedirect(route('admin.courses.index'));
        $this->assertDatabaseCount('courses', 0);
        $this->assertFileDoesNotExist(public_path('assets/images/'.$image));
    }

    public function test_course_form_validation_rejects_invalid_input(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/courses', ['category' => 'Kategori Tidak Valid', 'price' => -5, 'image' => UploadedFile::fake()->create('a.pdf', 10)])
            ->assertSessionHasErrors(['title', 'instructor', 'duration', 'category', 'price', 'image']);
    }

    public function test_course_create_form_renders_category_dropdown(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/courses/create')
            ->assertOk()
            ->assertSee('<select name="category"', false)
            ->assertSee('Web Development')
            ->assertSee('Data Science');
    }

    public function test_article_crud(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/articles', [
            'title' => 'Berita Pertama',
            'author' => 'Admin',
            'content' => 'Isi berita',
            'status' => 'Terbit',
            'image' => UploadedFile::fake()->image('b.png'),
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::firstOrFail();
        $this->put("/admin/articles/{$article->id}", [
            'title' => 'Berita Diubah', 'author' => 'Admin', 'content' => 'x', 'status' => 'Draft',
        ])->assertRedirect(route('admin.articles.index'));
        $this->assertSame('Draft', $article->fresh()->status);

        $this->delete("/admin/articles/{$article->id}");
        $this->assertDatabaseCount('articles', 0);
    }

    public function test_gallery_requires_image_and_can_be_created_and_deleted(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/galleries', ['title' => 'Foto'])->assertSessionHasErrors('image');

        $this->post('/admin/galleries', [
            'title' => 'Foto', 'image' => UploadedFile::fake()->image('g.jpg'),
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::firstOrFail();
        $this->delete("/admin/galleries/{$gallery->id}");
        $this->assertDatabaseCount('galleries', 0);
    }

    public function test_company_profile_can_be_updated(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/profile')->assertOk();
        $this->put('/admin/profile', ['name' => 'PT Maju', 'about' => 'Tentang kami'])
            ->assertRedirect(route('admin.profile.edit'));

        $this->assertDatabaseHas('company_profiles', ['name' => 'PT Maju']);
        $this->get('/tentang')->assertOk()->assertSee('PT Maju');
    }

    public function test_course_pdf_report_is_generated(): void
    {
        Course::factory()->count(2)->create();

        $response = $this->actingAs(User::factory()->create())->get('/admin/courses/pdf');

        $response->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_public_pages_only_show_published_articles(): void
    {
        Article::factory()->create(['title' => 'Artikel Terbit Publik']);
        Article::factory()->draft()->create(['title' => 'Artikel Rahasia Draft']);
        Gallery::factory()->create(['title' => 'Foto Publik']);

        $this->get('/artikel')->assertOk()->assertSee('Artikel Terbit Publik')->assertDontSee('Artikel Rahasia Draft');
        $this->get('/galeri')->assertOk()->assertSee('Foto Publik');
    }
}
