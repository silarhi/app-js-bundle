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

namespace Silarhi\AppJsBundle\Tests\Form\Shape;

use PHPUnit\Framework\TestCase;
use Silarhi\AppJsBundle\Exception\FormShapeException;
use Silarhi\AppJsBundle\Form\Shape\ShapeNode;
use Silarhi\AppJsBundle\Tests\Fixtures\Form\AddressType;
use Silarhi\AppJsBundle\Tests\Fixtures\Form\PhoneType;
use Silarhi\AppJsBundle\Tests\Fixtures\Form\UserType;

final class ShapeNodeTest extends TestCase
{
    public function testAChildMissingFromABuildBecomesOptional(): void
    {
        $merged = ShapeNode::form(['name' => ShapeNode::field(), 'siren' => ShapeNode::field()])
            ->merge(ShapeNode::form(['name' => ShapeNode::field(), 'vat' => ShapeNode::field()]));

        self::assertSame(['name', 'siren', 'vat'], array_keys($merged->children));
        self::assertFalse($merged->isOptional('name'));
        self::assertTrue($merged->isOptional('siren'));
        self::assertTrue($merged->isOptional('vat'));
    }

    public function testOptionalStaysOptional(): void
    {
        $optional = ShapeNode::form(['a' => ShapeNode::field()])->merge(ShapeNode::form([]));

        self::assertTrue($optional->merge(ShapeNode::form(['a' => ShapeNode::field()]))->isOptional('a'));
    }

    public function testMarksTheFieldAtAPathOptional(): void
    {
        $shape = ShapeNode::form([
            'name' => ShapeNode::field(),
            'address' => ShapeNode::form(['street' => ShapeNode::field(), 'country' => ShapeNode::field()]),
            'phones' => ShapeNode::collection(ShapeNode::form(['number' => ShapeNode::field(), 'fax' => ShapeNode::field()])),
        ], UserType::class);

        $marked = $shape->withOptional('name')->withOptional('address.country')->withOptional('phones.{index}.fax');

        self::assertTrue($marked->isOptional('name'));
        self::assertFalse($marked->isOptional('address'));
        self::assertSame(['street', 'country'], array_keys($marked->children['address']->children));
        self::assertTrue($marked->children['address']->isOptional('country'));
        self::assertFalse($marked->children['address']->isOptional('street'));
        self::assertTrue($marked->children['phones']->item?->isOptional('fax'));
        self::assertSame(['name', 'address', 'phones'], array_keys($marked->children));
        self::assertSame(UserType::class, $marked->formType);
        // Immutable
        self::assertFalse($shape->isOptional('name'));
    }

    public function testRefusesAPathMatchingNoField(): void
    {
        $this->expectException(FormShapeException::class);
        $this->expectExceptionMessage('In "address": No field "zip".');

        ShapeNode::form(['address' => ShapeNode::form(['street' => ShapeNode::field()])])->withOptional('address.zip');
    }

    public function testMergesCollectionItems(): void
    {
        $merged = ShapeNode::collection(null)
            ->merge(ShapeNode::collection(ShapeNode::form(['number' => ShapeNode::field()])))
            ->merge(ShapeNode::collection(ShapeNode::form(['number' => ShapeNode::field(), 'type' => ShapeNode::field()])));

        self::assertNotNull($merged->item);
        self::assertTrue($merged->item->isOptional('type'));
        self::assertFalse($merged->item->isOptional('number'));
    }

    public function testAFieldRenderedAsTwoElementsHasNone(): void
    {
        $select = ShapeNode::field('HTMLSelectElement');

        self::assertSame('HTMLSelectElement', $select->merge(ShapeNode::field('HTMLSelectElement'))->element);
        self::assertNull($select->merge(ShapeNode::field('HTMLInputElement'))->element);
        self::assertNull($select->merge(ShapeNode::field())->element);
        self::assertTrue($select->equals(ShapeNode::field('HTMLSelectElement')));
        self::assertFalse($select->equals(ShapeNode::field()));
    }

    public function testAFieldReadAsTwoValuesHasNone(): void
    {
        $tags = ShapeNode::field(value: 'string[]');

        self::assertSame('string[]', $tags->merge(ShapeNode::field(value: 'string[]'))->value);
        self::assertNull($tags->merge(ShapeNode::field(value: 'string'))->value);
        self::assertFalse($tags->equals(ShapeNode::field()));
    }

    public function testComparesFieldsInAnyOrder(): void
    {
        $shape = ShapeNode::form(['a' => ShapeNode::field(), 'b' => ShapeNode::collection(ShapeNode::form([]))], UserType::class);

        self::assertTrue($shape->equals(ShapeNode::form(['b' => ShapeNode::collection(ShapeNode::form([])), 'a' => ShapeNode::field()], PhoneType::class)));
        self::assertFalse($shape->equals(ShapeNode::form(['a' => ShapeNode::field()])));
        self::assertFalse($shape->equals(ShapeNode::form(['a' => ShapeNode::field(), 'b' => ShapeNode::collection(null)])));
        self::assertFalse($shape->equals(ShapeNode::field()));
        self::assertFalse($shape->equals($shape->merge(ShapeNode::form(['a' => ShapeNode::field()]))));
        self::assertTrue(ShapeNode::collection(null)->equals(ShapeNode::collection(null)));
    }

    public function testKeepsTheFormTypeTheBuildsAgreeOn(): void
    {
        $merged = ShapeNode::form([], AddressType::class)->merge(ShapeNode::form([], AddressType::class));

        self::assertSame(AddressType::class, $merged->formType);
        self::assertNull($merged->merge(ShapeNode::form([], PhoneType::class))->formType);
    }

    public function testRefusesNodesOfDifferentKinds(): void
    {
        $this->expectException(FormShapeException::class);
        $this->expectExceptionMessage('The node "address.city" is a field in a build and a form in another.');

        ShapeNode::form(['address' => ShapeNode::form(['city' => ShapeNode::field()])])
            ->merge(ShapeNode::form(['address' => ShapeNode::form(['city' => ShapeNode::form([])])]));
    }
}
