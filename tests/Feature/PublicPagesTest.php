<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Retreat;
use App\Models\TeacherTrainingProgram;
use App\Models\User;
use App\Models\Video;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Ananda Yoga');
    }

    public function test_about_page_loads(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
    }

    public function test_schedule_page_loads(): void
    {
        $response = $this->get('/schedule');
        $response->assertStatus(200);
    }

    public function test_pricing_page_loads(): void
    {
        $response = $this->get('/pricing');
        $response->assertStatus(200);
    }

    public function test_instructors_index_loads(): void
    {
        $response = $this->get('/instructors');
        $response->assertStatus(200);
    }

    public function test_blog_index_loads(): void
    {
        $response = $this->get('/blog');
        $response->assertStatus(200);
    }

    public function test_retreats_index_loads(): void
    {
        $response = $this->get('/retreats');
        $response->assertStatus(200);
    }

    public function test_workshops_index_loads(): void
    {
        $response = $this->get('/workshops');
        $response->assertStatus(200);
    }

    public function test_teacher_training_index_loads(): void
    {
        $response = $this->get('/teacher-training');
        $response->assertStatus(200);
    }

    public function test_videos_index_loads(): void
    {
        $response = $this->get('/videos');
        $response->assertStatus(200);
    }

    public function test_contact_page_loads(): void
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);
    }

    public function test_new_students_page_loads(): void
    {
        $response = $this->get('/new-students');
        $response->assertStatus(200);
    }

    public function test_faq_page_loads(): void
    {
        $response = $this->get('/faq');
        $response->assertStatus(200);
    }

    public function test_testimonials_page_loads(): void
    {
        $response = $this->get('/testimonials');
        $response->assertStatus(200);
    }

    public function test_blog_search_works(): void
    {
        $response = $this->get('/blog?search=yoga');
        $response->assertStatus(200);
    }

    public function test_blog_category_filter_works(): void
    {
        $response = $this->get('/blog?category=beginner-guides');
        $response->assertStatus(200);
    }

    public function test_nonexistent_blog_post_returns_404(): void
    {
        $response = $this->get('/blog/this-post-does-not-exist-12345');
        $response->assertStatus(404);
    }

    public function test_nonexistent_instructor_returns_404(): void
    {
        $response = $this->get('/instructors/nobody-here-12345');
        $response->assertStatus(404);
    }

    public function test_contact_form_submission(): void
    {
        $response = $this->post('/contact', [
            'name'    => 'Test User',
            'email'   => 'test@example.com',
            'phone'   => '+91-9876543210',
            'subject' => 'general',
            'message' => 'This is a test message with at least 10 characters.',
        ]);

        $response->assertRedirect('/contact');
        $response->assertSessionHas('success');
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $response = $this->post('/contact', []);

        $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_dashboard_requires_authentication(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_admin_requires_authentication(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');
    }
}
