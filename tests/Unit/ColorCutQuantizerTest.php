<?php

namespace marijnvdwerf\palette\Tests\Unit;

use marijnvdwerf\palette\Color\RGBColor;
use marijnvdwerf\palette\ColorCutQuantizer;
use marijnvdwerf\palette\Swatch;
use PHPUnit\Framework\TestCase;

class ColorCutQuantizerTest extends TestCase
{
    public function testQuantizeHandlesDuplicateRgbColorsWithDifferentAlphas()
    {
        $swatches = [new Swatch(new RGBColor(1, 1, 1, 0), 100)];
        for ($i = 1; $i <= 20; $i++) {
            $swatches[] = new Swatch(new RGBColor(0, 0, 0, $i / 20), $i);
        }

        $quantizer = new ColorCutQuantizer();
        $result = $quantizer->quantize($swatches, 16);

        $this->assertSame([], $result);
    }

    public function testQuantizePreservesSwatchWhenAllSwatchesShareOneRgbColor()
    {
        $swatches = [];
        for ($i = 1; $i <= 20; $i++) {
            $swatches[] = new Swatch(new RGBColor(233 / 255, 30 / 255, 99 / 255, $i / 20), 10);
        }

        $quantizer = new ColorCutQuantizer();
        $result = $quantizer->quantize($swatches, 16);

        $this->assertCount(1, $result);
        $this->assertSame('#E91E63', $result[0]->getColor()->asRGBColor()->asHex());
        $this->assertSame(200, $result[0]->getPopulation());
    }

    public function testQuantizePreservesAllDistinctColorsWhenFewerThanMaxColors()
    {
        $swatches = [new Swatch(new RGBColor(33 / 255, 150 / 255, 243 / 255, 1), 50)];
        for ($i = 1; $i <= 20; $i++) {
            $swatches[] = new Swatch(new RGBColor(233 / 255, 30 / 255, 99 / 255, $i / 20), 10);
        }

        $quantizer = new ColorCutQuantizer();
        $result = $quantizer->quantize($swatches, 16);

        $hexes = array_map(function (Swatch $swatch) {
            return $swatch->getColor()->asRGBColor()->asHex();
        }, $result);
        sort($hexes);

        $this->assertSame(['#2196F3', '#E91E63'], $hexes);
    }
}
