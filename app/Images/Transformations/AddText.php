<?php

namespace App\Images\Transformations;

use Illuminate\Contracts\Image\Transformation;
use Intervention\Image\Alignment;

class AddText implements Transformation
{
    public function __construct(
        public readonly string $value,
        public Alignment $horizontal = Alignment::LEFT,
        public Alignment $vertical = Alignment::CENTER,
        public readonly int $size = 32,
        public readonly string $color = '#000000',
        public int $margin = 20,
    ) {
        //
    }
}
