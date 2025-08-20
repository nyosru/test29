<?php

namespace App\Http\Controllers;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="My API",
 *     version="1.0.0",
 *     description="Описание API",
 *     @OA\Contact(email="support@example.com"),
 *     @OA\License(name="Apache 2.0", url="http://www.apache.org/licenses/LICENSE-2.0.html")
 * )
 *
 * @OA\Server(
 *     url="http://localhost",
 *     description="Основной сервер API"
 * )
 * @OA\Server(
 *     url="https://test29.local",
 *     description="Основной сервер API (локальный 1)"
 * )
 */


abstract class Controller
{
    /**
     * @OA\Get(
     *     path="/indexStart",
     *     @OA\Response(response="200", description="Successful operation")
     * )
     */
    public function indexStart() {
        // реализация
    }

}
