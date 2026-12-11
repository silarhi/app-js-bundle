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

use LogicException;

/**
 * A call needs what the application does not give it: load_page() a translator for a translatable param (install
 * symfony/translation), app-js:dump its console application.
 */
final class MissingDependencyException extends LogicException implements AppJsExceptionInterface
{
}
