<?php

namespace App\Models;

use App\Models\Concerns\Auditable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryArticle extends Model
{
    use Auditable;

     use HasFactory;

    protected $fillable = ['name', 'slug', 'is_active'];

    public function articles()
    {
        return $this->hasMany(Article::class, 'category_id');
    }
}
