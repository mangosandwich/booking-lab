<?php

namespace App\Models;

use App\Models\Settings\Schedule;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $guarded= ['id'];

    
    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class,'schedule_id');
    }
}
