<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NitnemMark extends Model
{
    protected $table = 'nitnem_marks';

    protected $fillable = ['bani_label', 'kept_on', 'bani_name', 'finished', 'place_name', 'minutes', 'note'];

    protected $casts = ['kept_on' => 'date', 'finished' => 'boolean'];
}
