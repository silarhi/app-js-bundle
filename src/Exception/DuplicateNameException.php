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
 * Two enums, two classes of constants or two form types are dumped under the same module or interface name: give
 * one a name in its attribute. Thrown when the container builds, and by the fromDirectories() of the dumpers.
 */
final class DuplicateNameException extends InvalidArgumentException implements AppJsExceptionInterface
{
}
