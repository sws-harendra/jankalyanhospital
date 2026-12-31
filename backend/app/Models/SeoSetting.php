<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Model;

class SeoSetting extends Model
{
    use HasMediaUrl;

    protected $guarded = ['id'];

    public function getOgImageUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->og_image);
    }
}
