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
 * An #[EnumToJs], #[ConstantsToJs] or #[FormToJs] attribute the dump cannot follow: on the wrong kind of class, a
 * method the dump cannot call, invalid options, matrix, variants or optional paths. Thrown when the container builds,
 * and by the fromDirectories() of the dumpers.
 */
final class InvalidAttributeException extends InvalidArgumentException implements AppJsExceptionInterface
{
}
