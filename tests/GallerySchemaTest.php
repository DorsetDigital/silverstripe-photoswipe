<?php

declare(strict_types=1);

namespace DorsetDigital\SilverstripePhotoswipe\Tests;

use DorsetDigital\SchemaManager\Model\Schema\ImageGallerySchema;
use DorsetDigital\SilverstripePhotoswipe\Schema\GallerySchemaBuilder;
use DorsetDigital\SilverstripePhotoswipe\Elements\GalleryElement;
use SilverStripe\Dev\SapphireTest;
use SilverStripe\CMS\Model\SiteTree;

final class GallerySchemaTest extends SapphireTest
{
    protected function setUp(): void
    {
        if (!class_exists(ImageGallerySchema::class)) {
            self::markTestSkipped('Optional Schema Manager is not installed.');
        }
        parent::setUp();
    }

    public function testGalleryIdentifiersAndImageOrder(): void
    {
        $build = new \ReflectionMethod(GallerySchemaBuilder::class, 'build');
        $image = new class {
            public string $Title = 'First image';
            public function getAbsoluteURL(): string { return 'https://example.com/assets/first.jpg'; }
            public function getWidth(): int { return 800; }
            public function getHeight(): int { return 600; }
        };
        $second = new class {
            public string $Title = 'Second image';
            public function getAbsoluteURL(): string { return 'https://example.com/assets/second.jpg'; }
            public function getWidth(): int { return 400; }
            public function getHeight(): int { return 300; }
        };
        $url = 'https://example.com/gallery';
        $page = $build->invoke(null, $url, [$image, $second], 'Gallery', 'Description', 'page-42');
        $element = $build->invoke(null, $url, [$image], 'Gallery', null, 'element-42');
        $other = $build->invoke(null, $url, [$image], 'Gallery', null, 'element-43');
        self::assertStringEndsWith('#imagegallery-page-42', $page->getEntityID());
        self::assertStringEndsWith('#imagegallery-element-42', $element->getEntityID());
        self::assertNotSame($element->getEntityID(), $other->getEntityID());
        self::assertSame($page->getEntityID(), $build->invoke(null, $url, [$image], null, null, 'page-42')->getEntityID());
        $data = $page->toArray();
        self::assertSame($url, $data['url']);
        self::assertSame('Description', $data['description']);
        self::assertSame([$image->getAbsoluteURL(), $second->getAbsoluteURL()], array_column($data['hasPart'], 'contentUrl'));
        self::assertSame($image->getAbsoluteURL(), $data['thumbnailUrl']);
        self::assertSame(800, $data['hasPart'][0]['width']);
        self::assertSame(600, $data['hasPart'][0]['height']);
    }

    public function testEmptyElementReturnsNoSchema(): void
    {
        if (!class_exists(GalleryElement::class)) {
            self::markTestSkipped('Optional Elemental is not installed.');
        }
        $element = $this->createMock(GalleryElement::class);
        $element->expects(self::once())->method('hasGalleryImages')->willReturn(false);
        self::assertNull(GallerySchemaBuilder::forElement($element, $this->createMock(SiteTree::class)));
    }
}
