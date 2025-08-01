<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Elements\Figures;

use GdImage;
use JuanchoSL\ImageTools\Contracts\ApplicableInterface;
use JuanchoSL\ImageTools\Contracts\ColoreableInterface;
use JuanchoSL\ImageTools\Contracts\InvokableInterface;
use JuanchoSL\ImageTools\Dtos\Coordinates;
use JuanchoSL\ImageTools\Dtos\Size;
use JuanchoSL\ImageTools\Traits\ColoreableTrait;

class Square implements ApplicableInterface, ColoreableInterface
{
    use ColoreableTrait;

    protected Coordinates $start;
    protected int $size;
    protected bool $solid = false;
    public function setSolid(bool $solid): static
    {
        $this->solid = $solid;
        return $this;
    }
    public function setStartCoordinates(Coordinates $start): static
    {
        $this->start = $start;
        return $this;
    }
    public function setSize(int $size): static
    {
        $this->size = $size;
        return $this;
    }

    public function apply(InvokableInterface $image): GdImage
    {
        $rectangle = (new Rectangle)
            ->setSolid($this->solid)
            ->setColor($this->getColor())
            ->setStartCoordinates($this->start)
            ->setSize((new Size)->setWidth($this->size)->setHeight($this->size));

        return $rectangle->apply($image);
    }
}