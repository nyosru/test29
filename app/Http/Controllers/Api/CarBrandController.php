<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CarBrandResource;
use App\Models\CarBrand;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;


/**
 * @OA\Schema(
 *     schema="CarBrand",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Toyota"),
 * )
 */

class CarBrandController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/car-brands",
     *     summary="Список всех марок автомобилей",
     *     tags={"Car Brands"},
     *     @OA\Response(
     *         response=200,
     *         description="Список марок",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/CarBrand")
     *         ),
     *     ),
     * )
     */
    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $brands = CarBrand::all();
        return CarBrandResource::collection($brands);
    }
}
