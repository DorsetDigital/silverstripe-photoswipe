<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';

if (!class_exists('Page')) {
    class Page extends \SilverStripe\CMS\Model\SiteTree {}
}
if (!class_exists('PageController')) {
    class PageController extends \SilverStripe\CMS\Controllers\ContentController {}
}

require_once dirname(__DIR__) . '/vendor/silverstripe/framework/tests/bootstrap.php';
