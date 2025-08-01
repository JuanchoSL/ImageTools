<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Formats;

class XpmImage extends AbstractImage
{

    public static function read(string $filepath)
    {
        return imagecreatefromxpm($filepath);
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
        return 'xpm';
    }
    public function getMimetype(): string
    {
        return 'image/xpm';
    }
}