<?php


namespace App\DTO;

use Spatie\LaravelData\Data;
use Illuminate\Validation\Rule;
use Spatie\LaravelData\Attributes\Validation;

class UserData extends Data
{
    public function __construct(

        #[Validation(['required', 'string', 'max:255'])]
        public string  $name,

        #[Validation(['required', 'email', 'unique:users,email'])]
        public string  $email,

        #[Validation(['required', 'string', 'min:8'])]
        public string  $password,

        #[Validation(['nullable', 'string'])]
        public ?string $phone = null,

    )
    {
    }

    public static function fromRequest(\Illuminate\Http\Request $request): self
    {
        return new self(
            name: $request->input('name'),
            email: $request->input('email'),
            password: $request->input('password'),
            phone: $request->input('phone'),
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'phone' => $this->phone,
        ];
    }
}
