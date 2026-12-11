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

namespace Silarhi\AppJsBundle\Tests\Command;

use PHPUnit\Framework\TestCase;
use Silarhi\AppJsBundle\Command\DumpCommand;
use Silarhi\AppJsBundle\Exception\MissingDependencyException;
use Symfony\Component\Console\Tester\CommandTester;

final class DumpCommandTest extends TestCase
{
    public function testNeedsItsConsoleApplication(): void
    {
        $this->expectException(MissingDependencyException::class);
        $this->expectExceptionMessage('The app-js:dump command needs its console application.');

        (new CommandTester(new DumpCommand()))->execute([]);
    }
}
