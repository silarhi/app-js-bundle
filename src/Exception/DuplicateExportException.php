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
 * The export of a dumped enum method is already taken by another export of the module: the module itself, its value
 * type or the export of another method. Thrown when a dump runs.
 */
final class DuplicateExportException extends LogicException implements AppJsExceptionInterface
{
}
