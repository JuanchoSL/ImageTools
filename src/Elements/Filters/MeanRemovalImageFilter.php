<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Elements\Filters;

use JuanchoSL\ImageTools\Contracts\ApplicableInterface;

class MeanRemovalImageFilter extends AbstractImageFilter implements ApplicableInterface
{

    protected $filter = IMG_FILTER_MEAN_REMOVAL;
}