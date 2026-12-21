<?php

namespace Tests\Feature\Support;

use App\Support\ImageOptimizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Tests\TestCase;

class ImageOptimizerTest extends TestCase
{
    public function test_stores_a_resized_webp_copy_on_the_public_disk(): void
    {
        Storage::fake('public');

        $path = ImageOptimizer::store(UploadedFile::fake()->image('photo.jpg', 3000, 2000), 'products');

        $this->assertStringStartsWith('products/', $path);
        $this->assertStringEndsWith('.webp', $path);
        Storage::disk('public')->assertExists($path);

        [$width, $height] = getimagesizefromstring(Storage::disk('public')->get($path));
        $this->assertSame(1400, $width);
        $this->assertSame(933, $height);
    }

    public function test_rejects_a_file_that_is_not_an_image(): void
    {
        Storage::fake('public');

        try {
            ImageOptimizer::store(UploadedFile::fake()->createWithContent('photo.jpg', '<?php echo "x";'), 'products');
            $this->fail('A non-image file was accepted.');
        } catch (InvalidArgumentException) {
            $this->assertEmpty(Storage::disk('public')->allFiles());
        }
    }
}
