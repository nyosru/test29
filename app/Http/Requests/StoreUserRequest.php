<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\DTO\UserData;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Или ваша логика авторизации
    }

    public function rules(): array
    {
        return UserData::getValidationRules($this->all());
    }

    public function toDto(): UserData
    {
        return UserData::fromRequest($this);
    }
}
