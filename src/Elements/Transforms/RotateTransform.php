<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Elements\Transforms;

use GdImage;
use JuanchoSL\ImageTools\Contracts\ApplicableInterface;
use JuanchoSL\ImageTools\Contracts\InvokableInterface;
use JuanchoSL\ImageTools\Dtos\Color;
use JuanchoSL\ImageTools\Traits\ColoreableTrait;

class RotateTransform implements ApplicableInterface
{

    use ColoreableTrait;

    protected float $angle = 0;

    public function setAngle(float $angle): static
    {
        $this->angle = $angle;
        return $this;
    }

    public function apply(InvokableInterface $imager): GdImage
    {
        $image = $imager();
        return imagerotate($image, $this->angle, $this->getTransparent($image));
    }
}