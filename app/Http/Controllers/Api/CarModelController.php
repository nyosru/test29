<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CarModelResource;
use App\Models\CarModel;
use Illuminate\Http\Request;


/**
 * @OA\Schema(
 *     schema="CarModel",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=10),
 *     @OA\Property(property="name", type="string", example="Camry"),
 *     @OA\Property(property="car_brand_id", type="integer", example=1),
 * )
 */
class CarModelController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/car-models",
     *     summary="Список всех моделей автомобилей",
     *     tags={"Car Models"},
     *     @OA\Response(
     *         response=200,
     *         description="Список моделей с брендами",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/CarModel")
     *         ),
     *     ),
     * )
     */
    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $models = CarModel::with('carBrand')->get();
        return CarModelResource::collection($models);
    }
}
