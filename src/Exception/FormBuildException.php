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
 * A form type marked #[FormToJs] cannot be built: it has no variant, its variants come from no
 * FormVariantProviderInterface, or the form factory fails with the options or the data of a variant. Thrown when
 * app-js:dump-forms runs.
 */
final class FormBuildException extends LogicException implements AppJsExceptionInterface
{
}
