<?php

namespace App\Models\Referencies;

use App\Models\Settings\Schedule;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Laboratory extends Model
{
    use HasFactory,SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'lab_id');
    }

    protected static function booted()
    {
        static::deleting(function ($lab) {
            if ($lab->isForceDeleting()) {
                $lab->schedules()->forceDelete();
            } else {
                $lab->schedules->each(function ($schedule) {
                    $schedule->delete();
                });
            }
        });
    }
}
