<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
     protected $fillable = [
        'invoice_number',
        'notes',
        'currency',
    ];

    // العلاقة مع تفاصيل الفاتورة
    public function details()
    {
        return $this->hasMany(Invoice_detal::class);
    }
}
