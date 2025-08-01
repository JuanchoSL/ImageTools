<?php

declare(strict_types=1);

namespace JuanchoSL\ImageTools\Commands\Middlewares;

use Fig\Http\Message\RequestMethodInterface;
use JuanchoSL\HttpData\Factories\StreamFactory;
use JuanchoSL\ImageTools\Commands\Factories\TemplateRenderFactory;
use JuanchoSL\ImageTools\Formats\StringImage;
use JuanchoSL\ImageTools\ImageToolsFactory;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;

class PrepareOutputMiddleware implements MiddlewareInterface
{

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $uri = $request->getUri();
        $response = $handler->handle($request);
        $image = (string) $response->getBody();
        $mime_type = current($response->getHeader('Content-type'));
        if ($request->getMethod() == RequestMethodInterface::METHOD_POST) {
//            $entity = StringImage::read($image);
            //echo "{$mime_type}<pre>".print_r($image,true);exit;
            $entity = ImageToolsFactory::parse($image, $mime_type);
            //echo "{$mime_type}<pre>".print_r($entity,true);exit;

            $width = imagesx($entity);
            $height = imagesy($entity);
        }
        $html = TemplateRenderFactory::getInstance()->render(
            'base',
            [
                'url' => $uri->getScheme() . "://" . $uri->getAuthority(),
                'content' => TemplateRenderFactory::getInstance()->render('forms/base', ['image' => $image, 'mimetype' => $mime_type, 'entity' => $entity ?? '', 'width' => $width ?? '', 'height' => $height ?? '']),
                'mimetype' => $mime_type,
                'image' => $image,
            ]
        );

        return $response->withHeader('Content-type', 'text/html')->withBody((new StreamFactory)->createStream($html));
    }
}
