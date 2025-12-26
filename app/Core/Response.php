<?php
declare(strict_types=1);

namespace App\Core;

final class Response
{
    private function __construct() {}

    public static function html(string $body, int $status = 200): array
    {
        return [
            'status' => $status,
            'headers' => ['Content-Type' => 'text/html; charset=UTF-8'],
            'body' => $body,
        ];
    }

    public static function json(array $data, int $status = 200): array
    {
        return [
            'status' => $status,
            'headers' => ['Content-Type' => 'application/json; charset=UTF-8'],
            'body' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ];
    }

    public static function redirect(string $to, int $status = 302): array
    {
        return [
            'status' => $status,
            'headers' => ['Location' => $to],
            'body' => '',
        ];
    }

    /**
     * Render a view template and return as HTML response.
     *
     * @param string $template Template path relative to views directory
     * @param array $data Data to pass to template
     * @param int $status HTTP status code
     * @param array $headers Additional headers
     * @return array Response array
     */
    public static function view(string $template, array $data = [], int $status = 200, array $headers = []): array
    {
        $body = View::render($template, $data);
        return [
            'status' => $status,
            'headers' => array_merge(['Content-Type' => 'text/html; charset=UTF-8'], $headers),
            'body' => $body,
        ];
    }

    public static function send(array $response): void
    {
        http_response_code($response['status'] ?? 200);

        foreach(($response['headers'] ?? []) as $name => $value) {
            header($name . ': '. $value);
        }

        echo $response['body'] ?? '';
    }
}