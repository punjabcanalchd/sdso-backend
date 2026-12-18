<?php

namespace App\Models;

use App\Traits\HasPublicId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Youtube extends Model
{
    use HasFactory, HasPublicId, LogsActivity;

    protected $table = 'youtubes';
    protected $primaryKey = 'youtube_id';

    protected $fillable = [
        'name',
        'link',
        'image',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    protected $appends = [
        'public_id',
    ];

    public function descriptions(): HasMany
    {
        return $this->hasMany(YoutubeDescription::class, 'youtube_id', 'youtube_id');
    }

    public function englishDescription(): HasOne
    {
        return $this->hasOne(YoutubeDescription::class, 'youtube_id', 'youtube_id')
            ->where('language_id', 1);
    }

    public function punjabiDescription(): HasOne
    {
        return $this->hasOne(YoutubeDescription::class, 'youtube_id', 'youtube_id')
            ->where('language_id', 2);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
