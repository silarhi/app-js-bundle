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

use InvalidArgumentException;

/**
 * A value without JavaScript literal: a constant or the result of an enum method holding an object other than an enum
 * case or a translatable message. Thrown when a dump runs.
 */
final class UnsupportedValueException extends InvalidArgumentException implements AppJsExceptionInterface
{
}
