<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RealEstateFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_property_pages(): void
    {
        $this->get('/properties')->assertRedirect('/login');
    }

    public function test_user_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/properties');
        $this->assertAuthenticated();

        $user = User::where('email', 'test@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_duplicate_email_is_rejected(): void
    {
        User::factory()->create(['email' => 'used@example.com']);

        $response = $this->from('/register')->post('/register', [
            'name' => 'Another User',
            'email' => 'used@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('email');
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => 'login@example.com',
            'password' => 'password123',
        ])->assertRedirect('/properties');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_create_a_property(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/properties', [
            'title' => 'Modern House',
            'property_image' => UploadedFile::fake()->createWithContent(
                'house.jpg',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
            ),
            'description' => 'A spacious family house.',
            'location' => 'Colombo',
            'price' => 15000000,
            'contact_number' => '0771234567',
            'listing_date' => '2026-12-06',
        ]);

        $response->assertRedirect('/my-properties');
        $property = Property::firstOrFail();
        $this->assertSame($user->id, $property->user_id);
        $this->assertSame('Modern House', $property->title);
        Storage::disk('public')->assertExists($property->property_image);
    }

    public function test_user_cannot_edit_another_users_property(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($otherUser)
            ->get('/properties/'.$property->id.'/edit')
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->delete('/properties/'.$property->id)
            ->assertForbidden();
    }

    public function test_my_listings_contains_only_owned_properties(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        Property::factory()->create(['user_id' => $user->id, 'title' => 'My House']);
        Property::factory()->create(['user_id' => $otherUser->id, 'title' => 'Other House']);

        $response = $this->actingAs($user)->get('/my-properties');

        $response->assertOk();
        $response->assertSee('My House');
        $response->assertDontSee('Other House');
    }
}
