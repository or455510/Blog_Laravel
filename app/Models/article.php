<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'image',
        'status',
        'user_id',
    ];
public function comments()
{
    return $this->hasMany(Comment::class)
                ->whereNull('parent_id')
                ->with('user','replies');
}


}
