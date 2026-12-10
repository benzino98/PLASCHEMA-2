<?php

namespace Tests\Feature;

use App\Models\Leader;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminLeadershipTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_guests_cannot_access_leadership_admin(): void
    {
        $this->get(route('admin.leadership.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_director_with_photo_and_social_links(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->adminUser())->post(route('admin.leadership.store'), [
            'name' => 'Dr. Amina Yusuf',
            'position' => 'Director of Operations',
            'department' => 'Operations',
            'bio' => 'Leads statewide operations and provider accreditation.',
            'photo' => UploadedFile::fake()->image('amina.jpg', 400, 400),
            'social_links' => [
                'linkedin' => 'https://linkedin.com/in/amina-yusuf',
                'twitter' => 'https://x.com/aminayusuf',
                'email' => 'amina@plaschema.gov.ng',
            ],
            'sort_order' => 2,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.leadership.index'));

        $leader = Leader::firstOrFail();
        $this->assertSame('Dr. Amina Yusuf', $leader->name);
        $this->assertSame('Operations', $leader->department);
        $this->assertSame('https://linkedin.com/in/amina-yusuf', $leader->social_links['linkedin']);
        $this->assertNotNull($leader->photo);
        Storage::disk('public')->assertExists($leader->photo);
    }

    public function test_admin_can_update_director_department_social_links_and_replace_photo(): void
    {
        Storage::fake('public');

        $oldPhoto = UploadedFile::fake()->image('old.jpg')->store('leadership', 'public');

        $leader = Leader::create([
            'name' => 'Mr. John Danladi',
            'position' => 'Director of ICT',
            'department' => 'ICT & Data',
            'bio' => 'Initial biography.',
            'photo' => $oldPhoto,
            'social_links' => ['linkedin' => 'https://linkedin.com/in/john-old'],
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $response = $this->actingAs($this->adminUser())->put(route('admin.leadership.update', $leader), [
            'name' => 'Mr. John Danladi',
            'position' => 'Director of Finance',
            'department' => 'Finance & Admin',
            'bio' => 'Transferred to oversee Finance & Administration.',
            'photo' => UploadedFile::fake()->image('new.png', 400, 400),
            'social_links' => [
                'linkedin' => 'https://linkedin.com/in/john-new',
                'facebook' => 'https://facebook.com/johndanladi',
            ],
            'sort_order' => 2,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.leadership.index'));

        $leader->refresh();
        $this->assertSame('Director of Finance', $leader->position);
        $this->assertSame('Finance & Admin', $leader->department);
        $this->assertSame('https://linkedin.com/in/john-new', $leader->social_links['linkedin']);
        $this->assertSame('https://facebook.com/johndanladi', $leader->social_links['facebook']);
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertExists($leader->photo);
    }

    public function test_admin_can_delete_director_and_photo(): void
    {
        Storage::fake('public');

        $photo = UploadedFile::fake()->image('director.jpg')->store('leadership', 'public');
        $leader = Leader::create([
            'name' => 'Dr. Grace Bitrus',
            'position' => 'Director of M&E',
            'bio' => 'Monitoring and evaluation lead.',
            'photo' => $photo,
            'is_active' => true,
        ]);

        $this->actingAs($this->adminUser())
            ->delete(route('admin.leadership.destroy', $leader))
            ->assertRedirect(route('admin.leadership.index'));

        $this->assertDatabaseMissing('leaders', ['id' => $leader->id]);
        Storage::disk('public')->assertMissing($photo);
    }

    public function test_public_storage_fallback_route_serves_uploaded_photo(): void
    {
        Storage::fake('public');

        $photo = UploadedFile::fake()->image('director.jpg', 200, 200)->store('leadership', 'public');

        $this->get('/storage/'.$photo)
            ->assertOk();

        $this->get('/storage/leadership/missing-file.jpg')
            ->assertNotFound();
    }
}
