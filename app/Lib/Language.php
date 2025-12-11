<?php
namespace App\Lib;
class Language
{
    private static $language = 'fa_IR';
    private static $translations = [];
    private static $initialized = false;
    private static $customTranslations = [];
    public static function init()
    {
        if (self::$initialized) {
            return;
        }
        self::$language = $_SESSION['language'] ?? $_COOKIE['language'] ?? 'fa_IR';
        self::loadTranslations(self::$language);
        self::$initialized = true;
    }
    public static function set($lang)
    {
        self::$language = $lang;
        self::loadTranslations($lang);
    }
    private static function loadTranslations($lang)
    {
        self::$translations = [];
        $mainLangFile = BASE_PATH . 'content/languages/' . $lang . '.php';
        if (file_exists($mainLangFile)) {
            self::$translations = include $mainLangFile;
        }
        // $systemLangFile = BASE_PATH . 'app/Lib/translations.php';
        // if (file_exists($systemLangFile)) {
        //     self::$translations = array_merge(self::$translations, include $systemLangFile);
        // }
        $customLangFile = BASE_PATH . 'content/languages/custom/' . $lang . '.php';
        if (file_exists($customLangFile)) {
            self::$customTranslations = include $customLangFile;
            self::$translations = array_replace_recursive(self::$translations, self::$customTranslations);
        }
    }
    public static function get($key)
    {
        return self::$translations[$key] ?? $key;
    }
    public static function translate($key, $params = [])
    {
        $text = self::get($key);
        foreach ($params as $param => $value) {
            $text = str_replace(':' . $param, $value, $text);
        }
        return $text;
    }
    public static function getTranslations()
    {
        return self::$translations;
    }
    public static function getBaseTranslations($lang)
    {
        $baseTranslations = [];
        $mainLangFile = BASE_PATH . 'content/languages/' . $lang . '.php';
        if (file_exists($mainLangFile)) {
            $baseTranslations = include $mainLangFile;
        }
        // $systemLangFile = BASE_PATH . 'app/Lib/translations.php';
        // if (file_exists($systemLangFile)) {
        //     $baseTranslations = array_merge($baseTranslations, include $systemLangFile);
        // }
        return $baseTranslations;
    }
    public static function getCustomTranslations($lang)
    {
        $customTranslations = [];
        $customLangFile = BASE_PATH . 'content/languages/custom/' . $lang . '.php';
        if (file_exists($customLangFile)) {
            $customTranslations = include $customLangFile;
        }
        return $customTranslations;
    }
    public static function saveCustomTranslations($lang, $translations)
    {
        $customLangFile = BASE_PATH . 'content/languages/custom/' . $lang . '.php';
        $filteredTranslations = array_filter($translations, function($value) {
            return !empty($value);
        });
        $content = "<?php\n\nreturn " . var_export($filteredTranslations, true) . ";\n";
        if (!is_dir(dirname($customLangFile))) {
            mkdir(dirname($customLangFile), 0755, true);
        }
        return file_put_contents($customLangFile, $content);
    }
}