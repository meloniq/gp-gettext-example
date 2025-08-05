<?php

use Gettext\Loader\PoLoader;

// See:  https://packagist.org/packages/gettext/gettext
function transtations_init()
{
    global $translations;

    if (!class_exists('Gettext\Loader\PoLoader')) {
        throw new Exception('Gettext library is not installed. Please run "composer install".');
    }

    $locale = 'en_US';
    if (! empty($_GET['locale']) && preg_match('/^[a-z]{2}_[A-Z]{2}$/', $_GET['locale'])) {
        $locale = $_GET['locale'];
    }

    $lang_file = dirname(__DIR__) . '/languages/' . $locale . '.po';
    if (file_exists($lang_file)) {
        $loader       = new PoLoader();
        $translations = $loader->loadFile($lang_file);
    }
}


// Translate text.
function translate($text)
{
    global $translations;
    if (! isset($translations)) {
        return $text;
    }

    $translation = $translations->find(null, $text);
    if ($translation) {
        return $translation->getTranslation();
    }

    return $text;
}


// Define WordPress-like functions.
function __($text)
{
    return translate($text);
}

function _e($text)
{
    echo __($text);
}
