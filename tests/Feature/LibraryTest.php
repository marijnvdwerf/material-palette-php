<?php

namespace marijnvdwerf\palette\Tests\Feature;

use Intervention\Image\ImageManager;
use marijnvdwerf\palette\Palette;
use marijnvdwerf\palette\Swatch;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Finder\Finder;

class LibraryTest extends TestCase
{
    private $manager;

    protected function setUp(): void
    {
        $driver = getenv('IMAGE_DRIVER');
        if (!$driver) {
            $driver = 'gd';
        }

        $this->manager = new ImageManager(['driver' => $driver]);
    }

    /**
     * @dataProvider filesProvider
     */
    public function testConvertsFile(\SplFileInfo $file)
    {
        $image = $this->manager->make($file);
        $palette = Palette::generate($image);

        $this->assertInstanceOf(Palette::class, $palette);

        $funcs = [
            'vibrant' => 'getVibrantSwatch',
            'light_vibrant' => 'getLightVibrantSwatch',
            'dark_vibrant' => 'getDarkVibrantSwatch',
            'muted' => 'getMutedSwatch',
            'light_muted' => 'getLightMutedSwatch',
            'dark_muted' => 'getDarkMutedSwatch',
        ];

        foreach ($funcs as $func) {
            $swatch = $palette->$func();
            if ($swatch !== null) {
                $this->assertInstanceOf(Swatch::class, $swatch);
            }
        }
    }

    public function testGeneratesEmptyPaletteWhenAllQuantizedColorsAreIgnored()
    {
        // Create an image with >16 distinct near-white colors so quantization runs
        // and ColorCutQuantizer::shouldIgnoreSwatch() filters out every resulting swatch.
        $image = $this->manager->canvas(20, 1);
        for ($i = 0; $i < 20; $i++) {
            $r = 250 + ($i % 5);
            $g = 250 + intdiv($i, 5);
            $b = 255;
            $image->pixel([$r, $g, $b], $i, 0);
        }

        $palette = Palette::generate($image);

        $this->assertInstanceOf(Palette::class, $palette);
        $this->assertNull($palette->getVibrantSwatch());
        $this->assertNull($palette->getLightVibrantSwatch());
        $this->assertNull($palette->getDarkVibrantSwatch());
        $this->assertNull($palette->getMutedSwatch());
        $this->assertNull($palette->getLightMutedSwatch());
        $this->assertNull($palette->getDarkMutedSwatch());
    }

    public static function filesProvider()
    {
        foreach (Finder::create()->files()->in(__DIR__.'/../../specs') as $file) {
            yield $file->getRelativePathname() => [$file];
        }
    }
}
