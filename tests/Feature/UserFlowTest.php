<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UserFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_flow_login_upload_checkin()
    {
        // 1. Setup User
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        // 2. Login
        $loginResponse = $this->postJson('/api/v1/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure([
                'code', 'status', 'data' => ['token', 'user']
            ]);

        $token = $loginResponse->json('data.token');
        $this->assertNotNull($token, 'Token should not be null');

        // 3. Upload (Mocking)
        Storage::fake('uploads');
        $file = UploadedFile::fake()->image('avatar.jpg');

        $uploadResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/up', [
                'file' => $file,
            ]);

        $uploadResponse->assertStatus(200)
            ->assertJsonPath('status', 'success');

        // 4. Checkin (Action)
        $checkinResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/act', [
                'cmd' => 'CHECKIN',
                'data' => [
                    'location' => '10.762622, 106.660172',
                    'wifi_mac' => '00:00:00:00:00:00'
                ]
            ]);

        $checkinResponse->assertStatus(200)
            ->assertJsonPath('status', 'success');
        
        // Verify Trace ID is present in all responses
        $this->assertNotEmpty($loginResponse->headers->get('X-Trace-ID'));
        $this->assertNotEmpty($uploadResponse->headers->get('X-Trace-ID'));
        $this->assertNotEmpty($checkinResponse->headers->get('X-Trace-ID'));

        // 5. Request Leave (Action Strategy)
        $leaveResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/act', [
                'cmd' => 'REQUEST_LEAVE',
                'data' => ['days' => 1, 'reason' => 'Sick']
            ]);
        $leaveResponse->assertStatus(200)->assertJsonPath('status', 'success');

        // 6. List Users (List Strategy)
        $listResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/list/USERS');
        $listResponse->assertStatus(200)->assertJsonPath('status', 'success');

        // 7. Notification
        $notiResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/noti');
        $notiResponse->assertStatus(200)->assertJsonPath('status', 'success');

        // 8. Report
        $reportResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/report', ['target' => '1', 'reason' => 'spam']);
        $reportResponse->assertStatus(200)->assertJsonPath('status', 'success');

        // 9. Delete Me
        $deleteResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/v1/me');
        $deleteResponse->assertStatus(200)->assertJsonPath('status', 'success');
    }
}
