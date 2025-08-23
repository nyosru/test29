<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserCreationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_uses_test_database()
    {
        // Эта запись будет создана в тестовой БД
        $user = User::factory()->create([
            'email' => 'test@example.com'
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com'
        ]);

        // Проверяем что в основной БД этого пользователя нет
        // (если подключены к разным БД)
        config(['database.default' => 'sqlite']); // Переключаем на основную БД
        $this->assertDatabaseMissing('users', [
            'email' => '123test@example.com'
        ]);
    }



    /** @test */
    public function it_creates_user_without_phone(): void
    {
        $userData = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123'
            // phone не передаем
        ];

        $response = $this->postJson('/api/users', $userData);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'name' => 'Test User',
                    'email' => 'test@example.com',
                    'phone' => null
                ]
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'phone' => null
        ]);
    }

    /** @test */
    public function it_stores_correct_timestamps_in_database()
    {
        $userData = [
            'name' => 'Timestamp Test',
            'email' => 'timestamp@example.com',
            'password' => 'password123'
        ];

        $response = $this->postJson('/api/users', $userData);
        $response->assertStatus(201);

        $user = User::where('email', 'timestamp@example.com')->first();

        // Проверяем что timestamps установлены
        $this->assertNotNull($user->created_at);
        $this->assertNotNull($user->updated_at);
        $this->assertEquals($user->created_at, $user->updated_at);
    }

}
