<?php
namespace App\Core;

use Jenssegers\Blade\Blade;

class View
{
    private static Blade $blade;

    public static function init(): void
    {
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';

        
        if (!is_dir($cache)) {
            mkdir($cache, 0755, true);
        }

        self::$blade = new Blade($views, $cache);
    }

    public static function render(string $view, array $data = []): void
    {
        echo self::$blade->render($view, $data);
    }

    public static function getBlade(): Blade
    {
        return self::$blade;
    }
}