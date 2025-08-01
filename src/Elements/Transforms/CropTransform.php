<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Elements\Transforms;

use GdImage;
use JuanchoSL\ImageTools\Contracts\ApplicableInterface;
use JuanchoSL\ImageTools\Contracts\InvokableInterface;
use JuanchoSL\ImageTools\Dtos\Coordinates;
use JuanchoSL\ImageTools\Dtos\Size;
use JuanchoSL\ImageTools\Traits\PositionerTrait;

class CropTransform implements ApplicableInterface
{
    use PositionerTrait;
    protected Size $size;
    protected ?Coordinates $start=null;

    public function setSize(Size $size): static
    {
        $this->size = $size;
        return $this;
    }
    public function setStartCoordinates(Coordinates $start): static
    {
        $this->start = $start;
        return $this;
    }

    public function apply(InvokableInterface $imager): GdImage
    {
        $image = $imager();

        $x = $this?->start?->getX() ?? intval($imager->getWidth() / 2);
        $y = $this?->start?->getY() ?? intval($imager->getHeight() / 2);
        $width = min($this->size->getWidth(), $imager->getWidth() - $x);
        $height = min($this->size->getHeight(), $imager->getHeight() - $y);
        return imagecrop($image, [
            'x' => $this->calculateStartPosition($imager->getWidth(), $width, $x),
            'y' => $this->calculateStartPosition($imager->getHeight(), $height, $y),
            'width' => $width,
            'height' => $height
        ]);
    }
}