<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\PendaftaranMagang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_any_uploaded_file()
    {
        // Setup fake storage
        Storage::fake('public');
        
        // Create admin user
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@test.com'
        ]);

        // Create pendaftaran with file
        $file = UploadedFile::fake()->create('test.pdf', 100);
        Storage::disk('public')->put('dokumen/surat_pengantar_kp/test.pdf', $file->getContent());
        
        $pendaftaran = PendaftaranMagang::factory()->create([
            'surat_pengantar_kp' => 'dokumen/surat_pengantar_kp/test.pdf'
        ]);

        // Test admin can access file
        $response = $this->actingAs($admin)
            ->get(route('files.serve', ['type' => 'surat_pengantar_kp', 'filename' => 'test.pdf']));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_user_can_only_access_own_files()
    {
        Storage::fake('public');
        
        // Create two users
        $user1 = User::factory()->create(['role' => 'user', 'email' => 'user1@test.com']);
        $user2 = User::factory()->create(['role' => 'user', 'email' => 'user2@test.com']);

        // Create file for user1
        $file = UploadedFile::fake()->create('user1_cv.pdf', 100);
        Storage::disk('public')->put('dokumen/cv/user1_cv.pdf', $file->getContent());
        
        $pendaftaran1 = PendaftaranMagang::factory()->create([
            'email' => 'user1@test.com',
            'cv' => 'dokumen/cv/user1_cv.pdf'
        ]);

        // User1 should be able to access their own file
        $response = $this->actingAs($user1)
            ->get(route('files.serve', ['type' => 'cv', 'filename' => 'user1_cv.pdf']));
        $response->assertStatus(200);

        // User2 should NOT be able to access user1's file
        $response = $this->actingAs($user2)
            ->get(route('files.serve', ['type' => 'cv', 'filename' => 'user1_cv.pdf']));
        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_files()
    {
        Storage::fake('public');
        
        $file = UploadedFile::fake()->create('test.pdf', 100);
        Storage::disk('public')->put('dokumen/surat_pengantar_kp/test.pdf', $file->getContent());

        // Guest user should get 403
        $response = $this->get(route('files.serve', ['type' => 'surat_pengantar_kp', 'filename' => 'test.pdf']));
        $response->assertStatus(403);
    }
}