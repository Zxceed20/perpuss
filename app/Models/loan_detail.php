<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class loan_detail extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'book_id',
        'qty'
    ];

    public function loan()
    {
        return $this->belongsTo(loan::class);
    }

    public function book()
    {
        return $this->belongsTo(book::class);
    }
}
