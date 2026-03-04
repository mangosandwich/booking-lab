<?php

namespace App\Models\Configuration;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DynamicForm extends Model
{
    use HasFactory;
    protected $fillable = ['module', 'title', 'form_definition'];
    protected $casts = [
        'form_definition' => 'array',
    ];
}
