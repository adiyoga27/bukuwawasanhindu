<?php

namespace App\Models;

use App\Models\Concerns\Auditable;

use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    use Auditable;

    protected $table = 'testimonies';

    protected $fillable = [
        'name',
        'role',
        'photo',
        'rating',
        'message',
    ];
}
