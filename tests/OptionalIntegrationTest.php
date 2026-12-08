<?php

declare(strict_types=1);

namespace DorsetDigital\SilverstripePhotoswipe\Tests;

use DorsetDigital\SilverstripePhotoswipe\Schema\GallerySchemaBuilder;
use DorsetDigital\SilverstripePhotoswipe\Elements\GalleryElement;
use DNADesign\Elemental\Models\BaseElement;
use DorsetDigital\SchemaManager\Model\Schema\ImageGallerySchema;
use PHPUnit\Framework\TestCase;
use SilverStripe\CMS\Model\SiteTree;

final class OptionalIntegrationTest extends TestCase
{
    public function testGallerySchemaIsOptional(): void
    {
        self::assertFalse(class_exists(ImageGallerySchema::class));
        $page = $this->createMock(SiteTree::class);
        self::assertNull(GallerySchemaBuilder::forPageGallery($page));
    }

    public function testElementalClassIsOptional(): void
    {
        self::assertSame(class_exists(BaseElement::class), class_exists(GalleryElement::class));
        if (class_exists(BaseElement::class)) {
            self::assertTrue(is_subclass_of(GalleryElement::class, BaseElement::class));
            $element = $this->createMock(GalleryElement::class);
            $page = $this->createMock(SiteTree::class);
            self::assertNull(GallerySchemaBuilder::forElement($element, $page));
        }
    }
}
