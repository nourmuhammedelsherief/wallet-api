<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'amount' => (float) $this->amount,
            'fee' => (float) $this->fee,
            'balance_after' => (float) $this->balance_after,
            'status' => $this->status,
            'date' => $this->created_at->format('Y-m-d H:i:s'),
            'meta' => $this->meta,
        ];
    }
}
