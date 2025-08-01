<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Formats;

use JuanchoSL\ImageTools\Contracts\WriteableInterface;

class TgaImage extends AbstractImage implements WriteableInterface
{

    public static function read(string $filepath)
    {
        return imagecreatefromtga($filepath);
    }

    public function save(string &$filepath): bool
    {
        if (pathinfo($filepath, PATHINFO_EXTENSION) !== $this->getExtension()) {
            $filepath .= '.' . $this->getExtension();
        }
        return imagejpeg($this->modified, $filepath, 100);//return false;//imagetga($this->modified, $filepath, 100);
    }
    public function getExtension(): string
    {
        return 'tga';
    }
    public function getMimetype(): string
    {
        return 'image/x-tga';
    }
}