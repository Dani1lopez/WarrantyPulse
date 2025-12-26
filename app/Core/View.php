<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    private const VIEWS_PATH = BASE_PATH . '/resources/views/';

    /**
     * Render a view template with provided data.
     *
     * @param string $template Template path relative to views directory (e.g., 'contact/show')
     * @param array $data Data to extract into template scope
     * @return string Rendered HTML
     */
    public static function render(string $template, array $data = []): string
    {
        $file = self::VIEWS_PATH . $template . '.php';

        if (!file_exists($file)) {
            throw new \RuntimeException("View not found: {$template}");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $file;
        return (string) ob_get_clean();
    }

    /**
     * Escape string for safe HTML output (XSS prevention).
     *
     * @param mixed $value Value to escape
     * @return string Escaped string
     */
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
