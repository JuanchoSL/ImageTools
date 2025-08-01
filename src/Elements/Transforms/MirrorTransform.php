<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Elements\Transforms;

use GdImage;
use JuanchoSL\ImageTools\Contracts\ApplicableInterface;
use JuanchoSL\ImageTools\Contracts\InvokableInterface;

class MirrorTransform implements ApplicableInterface
{

    public function apply(InvokableInterface $imager): GdImage
    {
        $image = $imager();
        imageflip($image, IMG_FLIP_HORIZONTAL);
        return $image;
    }
}