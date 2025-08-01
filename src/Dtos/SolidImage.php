<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Dtos;

use JuanchoSL\ImageTools\Contracts\ColorInterface;
use JuanchoSL\ImageTools\Dtos\Color;
use JuanchoSL\ImageTools\ValueObjects\ColorLevel;
use JuanchoSL\ImageTools\ValueObjects\TransparencyLevel;

class SolidImage
{
    protected $image;
    protected int $width;
    protected int $height;
    protected ?ColorInterface $bg_color = null;
    protected Size $size;

    public function setSize(Size $size): static
    {
        $this->size = $size;
        return $this;
    }

    public function setBgColor(ColorInterface $color): static
    {
        $this->bg_color = $color;
        return $this;
    }
    /*
        public function setWidth(int $width): static
        {
            $this->width = $width;
            return $this;
        }
        public function setHeight(int $height): static
        {
            $this->height = $height;
            return $this;
        }
            */
    public function getBgColor(): Color
    {
        return $this->bg_color ?? (new Color)->setRed(new ColorLevel(255))->setGreen(new ColorLevel(255))->setBlue(new ColorLevel(255))->setAlpha(new TransparencyLevel(0));
    }
    /*
        public function getWidth(): int
        {
            return $this->width;
        }
        public function getHeight(): int
        {
            return $this->height;
        }
    */
    public function __invoke()
    {
        $this->image = imagecreatetruecolor($this->size->getWidth(), $this->size->getHeight());
        if (function_exists("imageantialias")) {
            imageantialias($this->image, true);
        }
        $color = imagecolorallocate(
            $this->image,
            intval((string) $this->getBgColor()->getRed()),
            intval((string) $this->getBgColor()->getGreen()),
            intval((string) $this->getBgColor()->getBlue())
        );
        imagefill($this->image, 0, 0, $color);

        return $this->image;
    }

    public function __destruct()
    {
        imagedestroy($this->image);
    }
}