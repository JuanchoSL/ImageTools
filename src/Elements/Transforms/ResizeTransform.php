<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Elements\Transforms;

use GdImage;
use JuanchoSL\ImageTools\Contracts\ApplicableInterface;
use JuanchoSL\ImageTools\Contracts\InvokableInterface;
use JuanchoSL\ImageTools\Dtos\Size;

class ResizeTransform implements ApplicableInterface
{
    protected Size $size;

    public function setSize(Size $size): static
    {
        $this->size = $size;
        return $this;
    }

    public function apply(InvokableInterface $imager): GdImage
    {
        $image = $imager();

        $width = $this->size->getWidth();
        $height = $this->size->getHeight();

        if ($width > $imager->getWidth()) {
            $height ??= -1;
            $modified = imagescale($image, $width, $height, IMG_BICUBIC);
        } else {
            if (!empty($width) && $width < $imager->getWidth()) {
                //return $image = imagescale($image, $width);//mala calidada
                $height = $imager->getWidth() / $width;
                $height = ceil($imager->getHeight() / $height);
                //return imageresolution($image, intval($width), intval($height));//no reescala
            }
            $width = intval($width);
            $height = intval($height);
            $modified = imagecreatetruecolor($width, $height);
            $transparencyIndex = imagecolortransparent($image);
            //            echo "<pre>".print_r($transparencyIndex, true);exit;
            if ($transparencyIndex >= 0) {
                $transparencyColor = imagecolorsforindex($image, $transparencyIndex);
                $transparencyIndex = imagecolorallocate($modified, $transparencyColor['red'], $transparencyColor['green'], $transparencyColor['blue']);
                imagefill($modified, 0, 0, $transparencyIndex);
                imagecolortransparent($modified, $transparencyIndex);
            }
            //imagecopyresized($modified, $image, 0, 0, 0, 0, $width, $height, $imager->getWidth(), $imager->getHeight());
            imagecopyresampled($modified, $image, 0, 0, 0, 0, $width, $height, $imager->getWidth(), $imager->getHeight());//mejor calidad
        }
        return $modified;
    }
}