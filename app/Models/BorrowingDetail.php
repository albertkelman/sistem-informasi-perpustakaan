<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowingDetail extends Model
{
    /** @use HasFactory<\Database\Factories\BorrowingDetailFactory> */
    use HasFactory;

    protected $fillable = ['borrowing_id', 'book_id', 'jumlah']; 
    
    public function borrowing() { 
        return $this->belongsTo(Borrowing::class); 
    } 

    public function book() { 
        return $this->belongsTo(Book::class); 
    }
}

