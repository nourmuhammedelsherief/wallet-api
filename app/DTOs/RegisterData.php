<?php
namespace App\DTOs;

readonly class RegisterData {
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
    ) {}

    public static function fromRequest(array $validated): self {
        return new self($validated['name'], $validated['email'], $validated['password']);
    }
}
