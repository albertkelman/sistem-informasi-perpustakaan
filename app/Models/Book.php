<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['title', 'author', 'category_id', 'stok'];

    public function category() 
    { 
        return $this->belongsTo(Category::class); 
    }

    public function borrowingDetails()
    {
        return $this->hasMany(BorrowingDetail::class);
    }

}

