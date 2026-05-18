<?php

namespace App\Observers;

use App\Models\Slider;

class StoreObserver
{
    public function creating(Slider $slider): void
    {
        $user = get_user_data();
        $slider->company_id = $slider->company_id ?? $user?->company_id;
        $slider->created_by = $user?->id;
    }

    public function updating(Slider $slider): void
    {
        $slider->updated_by = get_user_data()?->id;
    }
}