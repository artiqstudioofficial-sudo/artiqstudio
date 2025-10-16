<?php

use CodeIgniter\Config\Services;

if (! function_exists('get_lang')) {
    function get_lang($key)
    {
        $session = session();

        // Get the current language from session
        $lang = $session->get('lang') ?? 'english';

        // Load the language file
        $langFile = APPPATH . 'Helpers/Languages/' . $lang . '.php';

        if (! file_exists($langFile)) {
            // Fallback to English if not found
            $langFile = APPPATH . 'Helpers/Languages/english.php';
        }

        $translations = include $langFile;

        return $translations[$key] ?? $key;
    }
}

if (! function_exists('switch_lang')) {
    function switch_lang($lang)
    {
        $supported = ['english', 'indonesia', 'zh'];

        if (in_array($lang, $supported)) {
            session()->set('lang', $lang);
        }
    }
}
