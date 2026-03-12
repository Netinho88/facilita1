<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
        'is_active',
        'entrega_disponivel',
        'taxa_entrega_base',
    ];

    protected $casts = [
        'entrega_disponivel' => 'boolean',
        'taxa_entrega_base' => 'decimal:2',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function reviews()
    {
        return $this->hasMany(CompanyProductReview::class, 'company_product_id');
    }

    public function reactions()
    {
        return $this->hasMany(CompanyProductReaction::class, 'company_product_id');
    }
}
