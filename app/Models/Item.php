<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_type',
        'category_code',
        'sub_category',
        'code',
        'name',
        'category',
        'brand',
        'specification',
        'quantity',
        'condition',
        'status',
        'borrower_id',
    ];

    public function borrower()
    {
        return $this->belongsTo(User::class, 'borrower_id');
    }
}