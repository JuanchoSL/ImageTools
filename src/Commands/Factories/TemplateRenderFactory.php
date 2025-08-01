<?php

declare(strict_types=1);

namespace JuanchoSL\ImageTools\Commands\Factories;

use JuanchoSL\TemplateRender\TemplateRender;

class TemplateRenderFactory
{

    protected static $instance = [];

    public static function getInstance()
    {
        if (empty(static::$instance)) {
            static::$instance = static::makeInstance();
        }
        return static::$instance;
    }

    public static function makeInstance()
    {
        if (empty(static::$instance)) {
            static::$instance = new TemplateRender(dirname(__DIR__) . DIRECTORY_SEPARATOR . 'Templates');
        }
        return static::$instance;
    }
}
