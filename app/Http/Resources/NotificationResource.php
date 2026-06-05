<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'recruitment_name' => $this->recruitment_name,
            'organization' => $this->organization,
            'advertisement_number' => $this->advertisement_number,
            'vacancy_count' => $this->vacancy_count,
            'qualification' => $this->qualification,
            'age_limit' => $this->age_limit,
            'salary' => $this->salary,
            'application_fee' => $this->application_fee,
            'important_dates' => $this->important_dates,
            'selection_process' => $this->selection_process,
            'official_website' => $this->official_website,
            'apply_online_link' => $this->apply_online_link,
            'notification_pdf_link' => $this->notification_pdf_link,
            'status' => $this->status,
            'published_at' => $this->published_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
