<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientSubData extends Model
{
    use HasFactory;
    protected $fillable = ['form_module', 'form_id', 'patient_id', 'document'];
    protected $casts = [
        'document' => 'array',
    ];
}
