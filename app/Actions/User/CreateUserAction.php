<?php

namespace App\Actions\User;

use App\Actions\Action;
use App\DTO\UserData; // Добавляем импорт
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class CreateUserAction extends Action
{
    // Меняем тип параметра с array на UserData
    public function execute(UserData|array $data): User
    {
        try {
            return $this->transaction(function () use ($data) {
                // Создаем пользователя
                $user = User::create([
                    'name' => $data->name,
                    'email' => $data->email,
                    'password' => Hash::make($data->password),
                    'phone' => $data->phone,
                ]);

                // Можно добавить дополнительные действия
                $this->afterCreate($user);

                Log::info('User created successfully', [
                    'user_id' => $user->id,
                    'email' => $user->email
                ]);

                return $user;
            });
        } catch (\Exception $e) {
            Log::error('Create user failed', [
                'error' => $e->getMessage(),
                'data' => $data->toArray()
            ]);

            $this->handleException($e);
        }
    }

    protected function afterCreate(User $user): void
    {
        // Дополнительные действия после создания пользователя
        event(new \App\Events\UserCreated($user));
    }
}
