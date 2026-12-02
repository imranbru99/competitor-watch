<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RivalNote extends Model
{
    protected $table = 'rival_notes';

    protected $fillable = ['rival', 'changed', 'on_date', 'matters'];

    protected $casts = ['on_date' => 'date', 'matters' => 'boolean'];
}
