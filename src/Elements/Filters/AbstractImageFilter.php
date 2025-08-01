<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Elements\Filters;

use GdImage;
use JuanchoSL\ImageTools\Contracts\ApplicableInterface;
use JuanchoSL\ImageTools\Contracts\InvokableInterface;

class AbstractImageFilter implements ApplicableInterface
{

    protected $filter;

    public function setFilter($filter): static
    {
        $this->filter = $filter;
        return $this;
    }
    
    public function apply(InvokableInterface $image): GdImage
    {
        $image = $image();
        imagefilter($image, $this->filter);
        return $image;
    }
}