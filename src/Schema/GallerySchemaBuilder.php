<?php

namespace DorsetDigital\SilverstripePhotoswipe\Schema;

use DorsetDigital\SchemaManager\Control\SchemaIDs;
use DorsetDigital\SchemaManager\Model\Schema\ImageGallerySchema;
use DorsetDigital\SilverstripePhotoswipe\Elements\GalleryElement;
use DorsetDigital\SilverstripePhotoswipe\Pages\GalleryPage;
use SilverStripe\CMS\Model\SiteTree;

class GallerySchemaBuilder
{
    public static function forPageGallery(SiteTree $page): ?ImageGallerySchema
    {
        if (!class_exists(ImageGallerySchema::class)
            || !$page->hasMethod('hasGalleryImages')
            || !$page->hasGalleryImages()
        ) {
            return null;
        }

        $schema = self::build(
            SchemaIDs::pageURL($page),
            $page->getSortedGalleryImages(),
            $page->Title,
            $page->MetaDescription ?: null,
            'page-' . $page->ID
        );

        if ($page instanceof GalleryPage) {
            $schema->setMainEntityOfPage(SchemaIDs::pageURL($page));
        } else {
            $schema->setIsPartOfPage(SchemaIDs::pageURL($page));
        }

        return $schema;
    }

    public static function forElement(GalleryElement $element, SiteTree $page): ?ImageGallerySchema
    {
        if (!class_exists(ImageGallerySchema::class) || !$element->hasGalleryImages()) {
            return null;
        }

        return self::build(
            SchemaIDs::pageURL($page),
            $element->getSortedGalleryImages(),
            $element->Title ?: null,
            null,
            'element-' . $element->ID
        )->setIsPartOfPage(SchemaIDs::pageURL($page));
    }

    private static function build(
        string $pageURL,
        iterable $images,
        ?string $name,
        ?string $description,
        string $identifier
    ): ImageGallerySchema {
        $schema = ImageGallerySchema::create($identifier, $name, $description)
            ->setURL($pageURL);
        $firstImage = null;

        foreach ($images as $image) {
            $firstImage ??= $image;

            $schema->addImage(
                SchemaIDs::publicURL($image->getAbsoluteURL()),
                $image->Title ?: null,
                null,
                $image->getWidth(),
                $image->getHeight()
            );
        }

        if ($firstImage) {
            $schema->setThumbnail(SchemaIDs::publicURL($firstImage->getAbsoluteURL()));
        }

        return $schema;
    }
}
