<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;

final class HomeController
{
    public function index(array $params = []): array
    {
        return Response::view('home', [
            'app' => 'WarrantyPulse',
        ]);
    }
}