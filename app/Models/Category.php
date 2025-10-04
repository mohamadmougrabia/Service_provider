<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model

    // علاقة التصنيف بالخدمات التابعة له
   
{
    protected $fillable = ["name", "parent_id"];

    public function parent(){
        return $this->belongsTo(Category::class, "parent_id");
    }

    public function children(){
        return $this->hasMany(Category::class, "parent_id");
    }

     public function services()
    {
        return $this->hasMany(Service::class, 'category_id');
    }
}
