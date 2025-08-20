<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CarResource;
use App\Models\Car;
use Illuminate\Http\Request;

/**
 * @OA\Schema(
 *     schema="Car",
 *     type="object",
 *     required={"car_brand_id", "car_model_id"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="car_brand_id", type="integer", example=1),
 *     @OA\Property(property="car_model_id", type="integer", example=10),
 *     @OA\Property(property="year", type="integer", example=2020),
 *     @OA\Property(property="mileage", type="integer", example=15000),
 *     @OA\Property(property="color", type="string", example="blue"),
 * )
 */

class CarController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/cars",
     *     summary="Список всех автомобилей",
     *     tags={"Cars"},
     *     @OA\Response(
     *         response=200,
     *         description="Список автомобилей",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/Car")
     *         )
     *     )
     * )
     */
    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $cars = Car::with(['brand', 'model'])->get();
        return CarResource::collection($cars);
    }

    /**
     * @OA\Post(
     *     path="/api/cars",
     *     summary="Создать автомобиль",
     *     tags={"Cars"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/Car")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Автомобиль создан",
     *         @OA\JsonContent(ref="#/components/schemas/Car")
     *     )
     * )
     */
    public function store(Request $request): CarResource
    {
        $validated = $request->validate([
            'car_brand_id' => 'required|exists:car_brands,id',
            'car_model_id' => 'required|exists:car_models,id',
            'year' => 'nullable|integer|min:1886|max:' . date('Y'),
            'mileage' => 'nullable|integer|min:0',
            'color' => 'nullable|string|max:50',
        ]);

        $car = Car::create($validated);
        return new CarResource($car);
    }

    /**
     * @OA\Get(
     *     path="/api/cars/{id}",
     *     summary="Получить автомобиль по ID",
     *     tags={"Cars"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID автомобиля",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Автомобиль",
     *         @OA\JsonContent(ref="#/components/schemas/Car")
     *     ),
     *     @OA\Response(response=404, description="Автомобиль не найден")
     * )
     */
    public function show(Car $car): CarResource
    {
        $car->load(['brand', 'model']);
        return new CarResource($car);
    }

    /**
     * @OA\Put(
     *     path="/api/cars/{id}",
     *     summary="Обновить автомобиль",
     *     tags={"Cars"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID автомобиля",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/Car")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Обновленный автомобиль",
     *         @OA\JsonContent(ref="#/components/schemas/Car")
     *     ),
     *     @OA\Response(response=404, description="Автомобиль не найден")
     * )
     */
    public function update(Request $request, Car $car): CarResource
    {
        $validated = $request->validate([
            'car_brand_id' => 'sometimes|required|exists:car_brands,id',
            'car_model_id' => 'sometimes|required|exists:car_models,id',
            'year' => 'nullable|integer|min:1886|max:' . date('Y'),
            'mileage' => 'nullable|integer|min:0',
            'color' => 'nullable|string|max:50',
        ]);

        $car->update($validated);
        return new CarResource($car);
    }

    /**
     * @OA\Delete(
     *     path="/api/cars/{id}",
     *     summary="Удалить автомобиль",
     *     tags={"Cars"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID автомобиля",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=204, description="Успешно удален"),
     *     @OA\Response(response=404, description="Автомобиль не найден")
     * )
     */
    public function destroy(Car $car): \Illuminate\Http\JsonResponse
    {
        $car->delete();
        return response()->json(null, 204);
    }
}
