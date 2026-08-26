<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Document;
use App\Models\Role;
use App\Models\User;
use App\Support\PrivateFiles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Confidential uploads must never be readable straight off the web server.
 * The only route to one is a controller action that authorises the caller.
 */
class ConfidentialUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    protected function user(string $role): User
    {
        return User::create([
            'name' => "Test {$role}",
            'email' => $role . uniqid() . '@example.test',
            'password' => 'secret1234',
            'role_id' => Role::where('name', $role)->value('id'),
            'is_active' => true,
        ]);
    }

    protected function clientFor(User $user): Client
    {
        return Client::create([
            'user_id' => $user->id,
            'name' => 'Acme Ltd',
            'email' => $user->email,
        ]);
    }

    public function test_client_uploads_land_on_the_private_disk_not_the_public_one(): void
    {
        $user = $this->user('client');
        $client = $this->clientFor($user);

        $this->actingAs($user)
            ->post('/client/documents', [
                'title' => 'My contract',
                'file' => UploadedFile::fake()->create('contract.pdf', 40, 'application/pdf'),
            ])
            ->assertRedirect();

        $document = Document::where('client_id', $client->id)->firstOrFail();

        $this->assertTrue(
            Storage::disk('private')->exists($document->file_path),
            'Upload should be stored on the private disk.'
        );
        $this->assertFalse(
            Storage::disk('public')->exists($document->file_path),
            'Upload must NOT be written anywhere under the public web root.'
        );
    }

    public function test_client_can_download_their_own_document(): void
    {
        $user = $this->user('client');
        $client = $this->clientFor($user);

        $path = PrivateFiles::store(UploadedFile::fake()->create('deed.pdf', 10, 'application/pdf'), 'uploads/client-documents');
        $document = Document::create([
            'client_id' => $client->id,
            'title' => 'Deed',
            'file_path' => $path,
            'client_visible' => true,
        ]);

        $this->actingAs($user)
            ->get("/client/documents/{$document->id}/download")
            ->assertOk()
            ->assertDownload('Deed');
    }

    public function test_client_cannot_download_another_clients_document(): void
    {
        $owner = $this->user('client');
        $ownerClient = $this->clientFor($owner);
        $intruder = $this->user('client');
        $this->clientFor($intruder);

        $path = PrivateFiles::store(UploadedFile::fake()->create('private.pdf', 10, 'application/pdf'), 'uploads/client-documents');
        $document = Document::create([
            'client_id' => $ownerClient->id,
            'title' => 'Privileged',
            'file_path' => $path,
            'client_visible' => true,
        ]);

        $this->actingAs($intruder)
            ->get("/client/documents/{$document->id}/download")
            ->assertForbidden();
    }

    public function test_client_cannot_attach_an_upload_to_another_clients_matter(): void
    {
        $other = $this->user('client');
        $otherClient = $this->clientFor($other);
        $otherMatter = \App\Models\Matter::create([
            'client_id' => $otherClient->id,
            'title' => 'Their case',
            'reference' => 'REF-OTHER-1',
            'status' => 'open',
        ]);

        $intruder = $this->user('client');
        $this->clientFor($intruder);

        $this->actingAs($intruder)
            ->post('/client/documents', [
                'title' => 'Injected',
                'matter_id' => $otherMatter->id,
                'file' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf'),
            ])
            ->assertSessionHasErrors('matter_id');

        $this->assertSame(0, Document::where('matter_id', $otherMatter->id)->count());
    }

    public function test_executable_uploads_are_rejected_by_the_document_repository(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)
            ->post('/admin/documents', [
                'title' => 'Payload',
                'type' => 'general',
                'file' => UploadedFile::fake()->create('shell.php', 5, 'application/x-httpd-php'),
            ])
            ->assertSessionHasErrors('file');

        $this->assertSame(0, Document::count());
    }

    public function test_staff_can_download_a_repository_document(): void
    {
        $admin = $this->user('admin');

        $path = PrivateFiles::store(UploadedFile::fake()->create('precedent.pdf', 10, 'application/pdf'), 'uploads/repository');
        $document = Document::create([
            'title' => 'Precedent',
            'file_path' => $path,
            'is_private' => true,
        ]);

        $this->actingAs($admin)
            ->get("/admin/documents/{$document->id}/download")
            ->assertOk();
    }
}
