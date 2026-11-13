<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    /** @use HasFactory<\Database\Factories\BorrowingFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id' , 
        'member_id' , 
        'tanggal_peminjaman' , 
        'due_date' ,
        'tanggal_pengembalian' ,
        'status' ,
    ];

    protected $casts = [
        'tanggal_peminjaman' => 'date',        
        'due_date' => 'date',        
        'tanggal_pengembalian' => 'date',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function member(){
        return $this->belongsTo(Member::class);
    }

    public function details(){
        return $this->hasMany(BorrowingDetail::class);
    }
}
