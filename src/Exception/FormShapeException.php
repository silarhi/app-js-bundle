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
 * The builds of a form type give no single shape: two variants render a node as different kinds (a field in one, a
 * form in another), or an optional path matches no field of any build. Thrown when app-js:dump-forms runs.
 */
final class FormShapeException extends LogicException implements AppJsExceptionInterface
{
}
