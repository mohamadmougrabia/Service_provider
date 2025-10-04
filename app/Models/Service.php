<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    // الحقول القابلة للتعبئة الجماعية
    protected $fillable = [
        'name',
        'description',
        'price',
        'provider_id',
        'category_id',
        'status',
    ];

    // علاقة الخدمة بالمزود (User)
    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    // علاقة الخدمة بالتصنيف (Category)
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // التحويلات المناسبة للحقول
    protected $casts = [
    
            'price' => 'integer',
            'status' => 'string',
        ];
}
