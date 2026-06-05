<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'processed_notification_id' => $this->processed_notification_id,
            'endpoint_url' => $this->endpoint_url,
            'method' => $this->method,
            'status' => $this->status,
            'response_code' => $this->response_code,
            'attempts' => $this->attempts,
            'delivered_at' => $this->delivered_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
