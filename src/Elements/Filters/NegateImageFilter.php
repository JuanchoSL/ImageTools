<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Elements\Filters;

use JuanchoSL\ImageTools\Contracts\ApplicableInterface;

class NegateImageFilter extends AbstractImageFilter implements ApplicableInterface
{

    protected $filter = IMG_FILTER_NEGATE;
}