<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Elements\Figures;

use GdImage;
use JuanchoSL\ImageTools\Contracts\ApplicableInterface;
use JuanchoSL\ImageTools\Contracts\ColoreableInterface;
use JuanchoSL\ImageTools\Contracts\InvokableInterface;
use JuanchoSL\ImageTools\Dtos\Coordinates;
use JuanchoSL\ImageTools\Dtos\Degrees;
use JuanchoSL\ImageTools\Dtos\Size;
use JuanchoSL\ImageTools\Traits\ColoreableTrait;
use JuanchoSL\ImageTools\Traits\PositionerTrait;

class Arc implements ApplicableInterface, ColoreableInterface
{

    use PositionerTrait, ColoreableTrait;

    protected Coordinates $start;
    protected Size $size;
    protected Degrees $degrees;
    protected bool $solid = false;
    public function setSolid(bool $solid): static
    {
        $this->solid = $solid;
        return $this;
    }
    public function setCenter(Coordinates $start): static
    {
        $this->start = $start;
        return $this;
    }
    public function setSize(Size $size): static
    {
        $this->size = $size;
        return $this;
    }

    public function setDegrees(Degrees $degrees): static
    {
        $this->degrees = $degrees;
        return $this;
    }
    public function getDegrees(): Degrees
    {
        return $this->degrees;
    }
    public function apply(InvokableInterface $image): GdImage
    {
        $imager = $image();
        $color = $this->applyColor($imager);
        if ($this->solid) {
            imagefilledarc(
                $imager,
                $this->start->getX(),
                $this->start->getY(),
                $this->size->getWidth(),
                $this->size->getHeight(),
                $this->degrees->getStart(),
                $this->degrees->getEnd(),
                $color,
                IMG_ARC_ROUNDED
            );
        } else {
            imagearc(
                $imager,
                $this->start->getX(),
                $this->start->getY(),
                $this->size->getWidth(),
                $this->size->getHeight(),
                $this->degrees->getStart(),
                $this->degrees->getEnd(),
                $color
            );
        }
        return $imager;
    }
}