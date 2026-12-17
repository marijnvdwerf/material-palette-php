<?php

namespace marijnvdwerf\palette\Tests\Unit;

use marijnvdwerf\palette\Palette;
use PHPUnit\Framework\TestCase;

class PaletteTest extends TestCase
{
    public function testEmptySwatchesProducesEmptyPalette()
    {
        $palette = new Palette([]);

        $this->assertNull($palette->getVibrantSwatch());
        $this->assertNull($palette->getLightVibrantSwatch());
        $this->assertNull($palette->getDarkVibrantSwatch());
        $this->assertNull($palette->getMutedSwatch());
        $this->assertNull($palette->getLightMutedSwatch());
        $this->assertNull($palette->getDarkMutedSwatch());
    }
}
