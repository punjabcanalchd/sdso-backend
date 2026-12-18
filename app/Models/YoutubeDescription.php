<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class YoutubeDescription extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'youtube_descriptions';
    public $timestamps = false;

    protected $fillable = [
        'youtube_id',
        'language_id',
        'message',
    ];

    public function youtube(): BelongsTo
    {
        return $this->belongsTo(Youtube::class, 'youtube_id', 'youtube_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
