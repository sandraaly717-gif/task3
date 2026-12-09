<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Post extends Model
{
    protected $fillable = ['user_id', 'category_id', 'title', 'content', 'image'];
protected $casts = ['published_at' => 'datetime',];
    public function Category():BelongsTo{
        return $this->belongsTo(Category::class);
    }
     public function User():BelongsTo{
        return $this->belongsTo(User::class);
    }
}
