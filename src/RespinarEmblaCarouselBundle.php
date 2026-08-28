<?php

declare(strict_types=1);

/*
 * This file is part of Contao Embla Carousel Bundle.
 *
 * (c) Hamid Peywasti
 *
 * @license MIT
 */

namespace Respinar\EmblaCarouselBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class RespinarEmblaCarouselBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
