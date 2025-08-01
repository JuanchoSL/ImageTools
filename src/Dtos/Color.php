<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Dtos;

use JuanchoSL\ImageTools\Contracts\ColorInterface;
use JuanchoSL\ImageTools\ValueObjects\ColorLevel;
use JuanchoSL\ImageTools\ValueObjects\TransparencyLevel;

class Color implements ColorInterface
{
    protected ColorLevel $red;
    protected ColorLevel $green;
    protected ColorLevel $blue;
    protected ?TransparencyLevel $alpha = null;

    public function setRed(ColorLevel $level): static
    {
        $this->red = $level;
        return $this;
    }
    public function setGreen(ColorLevel $level): static
    {
        $this->green = $level;
        return $this;
    }
    public function setBlue(ColorLevel $level): static
    {
        $this->blue = $level;
        return $this;
    }
    public function setAlpha(TransparencyLevel $alpha): static
    {
        $this->alpha = $alpha;
        return $this;
    }
    public function getRed(): ColorLevel
    {
        return $this->red ?? new ColorLevel();
    }
    public function getGreen(): ColorLevel
    {
        return $this->green ?? new ColorLevel();
    }
    public function getBlue(): ColorLevel
    {
        return $this->blue ?? new ColorLevel();
    }
    public function getAlpha(): ?TransparencyLevel
    {
        return $this->alpha;// ?? new TransparencyLevel(0);
    }

    public static function createFromHexadecimal(string $hex_color): ColorInterface
    {
        $hex_color = (substr($hex_color, 0, 1) == '#') ? substr($hex_color, 1) : $hex_color;
        $split = str_split($hex_color, 2);
        $r = hexdec($split[0]);
        $g = hexdec($split[1]);
        $b = hexdec($split[2]);
        return (new Color)
            ->setRed(new ColorLevel($r))
            ->setGreen(new ColorLevel($g))
            ->setBlue(new ColorLevel($b));
    }
}