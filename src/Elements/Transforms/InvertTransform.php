<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Elements\Transforms;

use GdImage;
use JuanchoSL\ImageTools\Contracts\ApplicableInterface;
use JuanchoSL\ImageTools\Contracts\InvokableInterface;

class InvertTransform implements ApplicableInterface
{

    public function apply(InvokableInterface $imager): GdImage
    {
        $image = $imager();
        imageflip($image, IMG_FLIP_VERTICAL);
        return $image;
    }
}