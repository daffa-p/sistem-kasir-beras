<?php

namespace Tests\Unit;

use App\Services\PublicImageStorageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicImageStorageServiceTest extends TestCase
{
    public function test_store_menyimpan_foto_ke_disk_public_dan_url_mengarah_ke_storage(): void
    {
        Storage::fake('public');

        $service = new PublicImageStorageService;
        $file = UploadedFile::fake()->image('profil.jpg');

        $path = $service->store($file, 'profil');

        $this->assertStringStartsWith('profil/', $path);
        Storage::disk('public')->assertExists($path);
        $this->assertSame(
            '/storage/'.$path,
            $service->url($path),
        );
    }
}
