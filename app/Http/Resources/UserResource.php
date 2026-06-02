<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'email' => $this->email,
            // سنيور تريكة: نرجع المحفظة مع المستخدم لو موجودة
            'wallet' => [
                'id'       => intval($this->id),
                'balance'  => (float) $this->wallet?->balance ?? 0,
                'currency' => $this->wallet?->currency ?? 'USD',
            ],
            'joined_at' => $this->created_at->format('Y-m-d'),
        ];
    }
}
