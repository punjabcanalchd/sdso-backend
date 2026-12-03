<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions; 


/**
* view query submitted by users
*
* @mixin Builder
*/

class SaveQuery extends Model
{
   use HasFactory, LogsActivity;
    protected $table = 'save_queries';
    protected $primaryKey = 'id';


     protected $fillable = [
        'name',
        'email',
        'contact',
        'subject',
        'address',
        'details',
        'status' ,      
    ];


    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
