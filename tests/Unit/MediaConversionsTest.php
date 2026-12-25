<?php

namespace Tests\Unit;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use Tests\TestCase;

/**
 * Image conversions must not run the image optimizer chain: it launches
 * external tools through Symfony Process, which needs proc_open, and the
 * live host disables proc_open — every image upload then failed with
 * "The Process class relies on proc_open".
 */
class MediaConversionsTest extends TestCase
{
    /**
     * @dataProvider modelsWithConversions
     */
    public function test_conversions_skip_the_optimizer_chain(string $model)
    {
        $record = new $model();
        $record->registerMediaConversions();

        $this->assertNotEmpty($record->mediaConversions);

        foreach ($record->mediaConversions as $conversion) {
            $this->assertFalse(
                $conversion->getManipulations()->hasManipulation('optimize'),
                "{$model} conversion '{$conversion->getName()}' would run the optimizer (needs proc_open)."
            );
        }
    }

    public function modelsWithConversions(): array
    {
        return [
            'product' => [Product::class],
            'category' => [Category::class],
            'blog' => [Blog::class],
        ];
    }
}
