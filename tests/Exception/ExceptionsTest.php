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

namespace Silarhi\AppJsBundle\Tests\Exception;

use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Silarhi\AppJsBundle\Exception\AppJsExceptionInterface;
use Silarhi\AppJsBundle\Exception\DuplicateExportException;
use Silarhi\AppJsBundle\Exception\DuplicateNameException;
use Silarhi\AppJsBundle\Exception\FormBuildException;
use Silarhi\AppJsBundle\Exception\FormShapeException;
use Silarhi\AppJsBundle\Exception\InvalidAttributeException;
use Silarhi\AppJsBundle\Exception\MissingDependencyException;
use Silarhi\AppJsBundle\Exception\UnsupportedValueException;
use Symfony\Component\Finder\Finder;
use Throwable;

final class ExceptionsTest extends TestCase
{
    /**
     * Each exception implements the interface of the bundle, and extends the SPL exception thrown in its place before
     * 1.1, so the catch blocks written for it still catch it.
     *
     * @param class-string<AppJsExceptionInterface> $exception
     * @param class-string<Throwable>               $parent
     */
    #[DataProvider('exceptionProvider')]
    public function testImplementsTheInterfaceAndExtendsTheSplException(string $exception, string $parent): void
    {
        $instance = new $exception('An error.');

        self::assertInstanceOf(AppJsExceptionInterface::class, $instance);
        self::assertInstanceOf($parent, $instance);
        self::assertSame($parent, get_parent_class($instance));
        self::assertTrue((new ReflectionClass($exception))->isFinal());
    }

    /**
     * @return iterable<string, array{class-string<AppJsExceptionInterface>, class-string<Throwable>}>
     */
    public static function exceptionProvider(): iterable
    {
        yield 'duplicate name' => [DuplicateNameException::class, InvalidArgumentException::class];
        yield 'invalid attribute' => [InvalidAttributeException::class, InvalidArgumentException::class];
        yield 'unsupported value' => [UnsupportedValueException::class, InvalidArgumentException::class];
        yield 'duplicate export' => [DuplicateExportException::class, LogicException::class];
        yield 'form build' => [FormBuildException::class, LogicException::class];
        yield 'form shape' => [FormShapeException::class, LogicException::class];
        yield 'missing dependency' => [MissingDependencyException::class, LogicException::class];
    }

    public function testListsEveryException(): void
    {
        $classes = [];
        foreach ((new Finder())->files()->in(__DIR__ . '/../../src/Exception')->name('*Exception.php') as $file) {
            $classes[] = 'Silarhi\\AppJsBundle\\Exception\\' . $file->getBasename('.php');
        }

        sort($classes);

        $listed = array_column(iterator_to_array(self::exceptionProvider(), false), 0);
        sort($listed);

        self::assertSame($classes, $listed);
    }
}
