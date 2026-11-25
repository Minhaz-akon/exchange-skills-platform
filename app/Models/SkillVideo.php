
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkillVideo extends Model
{
    protected $fillable = [
        'skill_id',
        'title',
        'video_type',
        'video_path',
        'youtube_url',
    ];

    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class);
    }
}
