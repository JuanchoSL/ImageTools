<?php declare(strict_types=1);

namespace JuanchoSL\ImageTools\Commands;

use Fig\Http\Message\RequestMethodInterface;
use JuanchoSL\ImageTools\Commands\Factories\TemplateRenderFactory;
use JuanchoSL\HttpData\Factories\StreamFactory;
use JuanchoSL\ImageTools\Dtos\Color;
use JuanchoSL\ImageTools\Dtos\Coordinates;
use JuanchoSL\ImageTools\Dtos\Size;
use JuanchoSL\ImageTools\Elements\Filters\AbstractImageFilter;
use JuanchoSL\ImageTools\Elements\Text;
use JuanchoSL\ImageTools\Elements\Transforms\CropTransform;
use JuanchoSL\ImageTools\Elements\Transforms\InvertTransform;
use JuanchoSL\ImageTools\Elements\Transforms\MirrorTransform;
use JuanchoSL\ImageTools\Elements\Transforms\ResizeTransform;
use JuanchoSL\ImageTools\Elements\Transforms\RotateTransform;
use JuanchoSL\ImageTools\Formats\StringImage;
use JuanchoSL\ImageTools\ImageToolsFactory;
use JuanchoSL\ImageTools\ValueObjects\ColorLevel;
use JuanchoSL\ImageTools\ValueObjects\TransparencyLevel;
use JuanchoSL\RequestListener\UseCases;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class ViewCommand extends UseCases
{
    public function configure(): void
    {
    }

    public function __invoke(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        session_start();
        $image = '';
        if ($request->getMethod() == RequestMethodInterface::METHOD_POST) {
            if (!empty($image = $request->getAttribute('image'))) {
                if (str_starts_with($image, 'data:')) {
                    list($data, $image) = explode(';', $image);
                    list(, $mediatype) = explode(':', $data);
                }
                if (str_starts_with($image, 'base64,')) {
                    list(, $image) = explode(',', $image);
                    $image = base64_decode($image);
                }
            } else {
                $file = $request->getUploadedFiles()['myfile'];
                $mediatype = $file->getClientMediaType();
                $image = (string) $file->getStream();
            }
            $factory = new ImageToolsFactory;
            if (!empty($request->getAttribute('format'))) {
                $destiny = $factory->createByMediaType($request->getAttribute('format'));
            } else {
                $destiny = $factory->createByMediaType($mediatype);
            }
            $_SESSION['previous'] = serialize($image);
            $image = ImageToolsFactory::parse($image, $mediatype);
            $image = new $destiny($image);
            //$image = new $destiny(StringImage::read($image));

            //Grey scale convert
            if (!empty($size = $request->getAttribute('greyscale'))) {
                $image->grey();
            }

            //Apply transparency
            if (!empty($size = $request->getAttribute('remove_color'))) {
                $bg = Color::createFromHexadecimal($request->getAttribute('bgcolor'))->setAlpha(new TransparencyLevel(127));
                $image->removeColor($bg, (int) $request->getAttribute('bgtolerance', 15));
            }

            //Change color
            if (!empty($size = $request->getAttribute('color_change'))) {
                $org = Color::createFromHexadecimal($request->getAttribute('color'))->setAlpha(new TransparencyLevel(0));
                $new = Color::createFromHexadecimal($request->getAttribute('tocolor'))->setAlpha(new TransparencyLevel(0));
                //echo "<pre>".print_r($new, true);exit;
                $image->changeColor($org, $new, (int) $request->getAttribute('tolerance', 15));
            }

            //Apply filter
            if (!empty($request->getAttribute('filter'))) {
                $filter = (new AbstractImageFilter)->setFilter(constant($request->getAttribute('filter')));
                $image->add($filter);
            }

            //Apply noise
            if (!empty($request->getAttribute('noise'))) {
                $image->noise(20, 'x');
                $image->noise(15, 'y');
            }

            //Transform image
            if (!empty($transform = $request->getAttribute('transform'))) {
                switch ($transform) {
                    case 'rotate_left':
                        $effect = (new RotateTransform)->setAngle(90.00);
                        //$image->rotate(90.00);
                        break;
                    case 'rotate_rigth':
                        $effect = (new RotateTransform)->setAngle(-90.00);
                        //$image->rotate(-90.00);
                        break;
                    case 'mirror':
                        $effect = new MirrorTransform;
                        //$image->mirror();
                        break;
                    case 'invert':
                        $effect = new InvertTransform;
                        //$image->invert();
                        break;
                }
                $image->add($effect);
            }
            //Reduce size of image
            if (!empty($size = $request->getAttribute('size'))) {
                $size = (new Size)->setWidth(intval($size));
                if (!empty($height = $request->getAttribute('height'))) {
                    $size = $size->setHeight(intval($height));
                    //$image->resize((int) $size, (int) $height);
                    //} else {
                    //$image->resize((int) $size);
                }
                $image->add((new ResizeTransform)->setSize($size));
            }

            //Crop image
            if (!empty($request->getAttribute('crop')) && !empty($cropx = $request->getAttribute('cropx')) && !empty($cropy = $request->getAttribute('cropy'))) {
                if (!empty($request->getAttribute('cropping'))) {
                    list($y, $x) = explode('_', $request->getAttribute('cropping'));
                    switch ($x) {
                        case 'LEFT':
                            $x = 0;
                            break;
                        case 'CENTER':
                            $x = intval($image->getWidth() / 2);
                            break;
                        case 'RIGTH':
                            $x = -1;
                            break;
                    }
                    switch ($y) {
                        case 'TOP':
                            $y = 0;
                            break;
                        case 'MIDDLE':
                            $y = intval($image->getHeight() / 2);
                            break;
                        case 'BOTTOM':
                            $y = -1;
                            break;
                    }
                }
                // $image->crop((new Size)->setWidth(min((int) $cropx, $image->getWidth() - intval($x)))->setHeight(min((int) $cropy, $image->getHeight() - intval($y))), (int) $x, (int) $y);

                $crop = (new CropTransform)->setSize((new Size)->setWidth(intval($cropx))->setHeight(intval($cropy)))->setStartCoordinates((new Coordinates)->setX(intval($x))->setY(intval($y)));
                $image->add($crop);
            }

            //Apply watermark
            if (!empty($request->getAttribute('mark'))) {
                if (!empty($request->getAttribute('position'))) {
                    list($y, $x) = explode('_', $request->getAttribute('position'));
                    switch ($x) {
                        case 'LEFT':
                            $x = 0;
                            break;
                        case 'CENTER':
                            $x = intval($image->getWidth() / 2);
                            break;
                        case 'RIGTH':
                            $x = -1;
                            break;
                    }
                    switch ($y) {
                        case 'TOP':
                            $y = 0;
                            break;
                        case 'MIDDLE':
                            $y = intval($image->getHeight() / 2);
                            break;
                        case 'BOTTOM':
                            $y = -1;
                            break;
                    }
                    $position = new Coordinates();
                    if (!is_null($x)) {
                        $position->setX($x);
                    }
                    if (!is_null($y)) {
                        $position->setY($y);
                    }
                }
                $label = (new Text)
                    ->setColor(Color::createFromHexadecimal($request->getAttribute('colortext'))->setAlpha(new TransparencyLevel(intval($request->getAttribute('alpha', 63)))))
                    ->setText($request->getAttribute('mark'))
                    ->setFont(implode(DIRECTORY_SEPARATOR, [dirname(__FILE__, 3), 'assets', 'fonts', 'ididthis.ttf']))
                    ->setSize(18)
                    ->setAngle(intval($request->getAttribute('rotation', 0)));
                if (isset($position)) {
                    $label->setStartCoordinates($position);
                }
                $image->add($label);
            }


            $response = $response->withHeader('Content-type', $image->getMimetype())->withBody((new StreamFactory)->createStream((string) $image));
        } elseif ($request->getAttribute('prev') == '1') {
            $image = unserialize($_SESSION['previous']);
            $response = $response->withBody((new StreamFactory)->createStream((string) $image));
        }
        return $response;
    }
}