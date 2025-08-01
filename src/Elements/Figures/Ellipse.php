<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Elements\Figures;

use GdImage;
use JuanchoSL\ImageTools\Contracts\ApplicableInterface;
use JuanchoSL\ImageTools\Contracts\ColoreableInterface;
use JuanchoSL\ImageTools\Contracts\InvokableInterface;
use JuanchoSL\ImageTools\Dtos\Coordinates;
use JuanchoSL\ImageTools\Dtos\Size;
use JuanchoSL\ImageTools\Traits\ColoreableTrait;
use JuanchoSL\ImageTools\Traits\PositionerTrait;

class Ellipse implements ApplicableInterface, ColoreableInterface
{

    use PositionerTrait, ColoreableTrait;

    protected Coordinates $start;
    protected Size $size;
    protected bool $solid = false;

    public function setBgColor(ColoreableInterface $color): static
    {
        $this->bg_color = $color;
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

    public function setSolid(bool $solid): static
    {
        $this->solid = $solid;
        return $this;
    }

    public function apply(InvokableInterface $image): GdImage
    {
        $imager = $image();
        $color = $this->applyColor($imager);
        if ($this->solid) {
            imagefilledellipse($imager, $this->start->getX(), $this->start->getY(), $this->size->getWidth(), $this->size->getHeight(), $color);
        } else {
            imageellipse($imager, $this->start->getX(), $this->start->getY(), $this->size->getWidth(), $this->size->getHeight(), $color);
        }
        return $imager;
    }
}