<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProjectCategory;

class Blog extends Model
{
    protected $guarded = ['id'];

    protected $fillable = ['category_id', 'title', 'blog_content', 'image'];

    public function category()
    {
        return $this->belongsTo(ProjectCategory::class, 'category_id');
    }
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }


}
