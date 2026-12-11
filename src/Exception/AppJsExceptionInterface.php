<?php

declare(strict_types=1);

/*
 * This file is part of the App JS Bundle package.
 *
 * (c) SILARHI <dev@silarhi.fr>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Silarhi\AppJsBundle\Exception;

use Throwable;

/**
 * Implemented by every exception the bundle throws: catch it to catch them all.
 */
interface AppJsExceptionInterface extends Throwable
{
}
