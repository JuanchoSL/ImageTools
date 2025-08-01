<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Elements\Filters;

use JuanchoSL\ImageTools\Contracts\ApplicableInterface;

class BlurImageFilter extends AbstractImageFilter implements ApplicableInterface
{

    protected $filter = IMG_FILTER_GAUSSIAN_BLUR;
}