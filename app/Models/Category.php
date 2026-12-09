<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use Illuminate\Database\Eloquent\Model;


class Category extends Model
{
  protected $fillable = ['name'];
    public function Category(): BelongsToMany {
        return $this->belongsToMany(Category::class);
    }
 
}
