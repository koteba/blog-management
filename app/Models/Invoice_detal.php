<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice_detal extends Model
{
    use HasFactory;
    protected $fillable = [
        'invoice_id', 
        'material_id', 
        'unit_price', 
        'quantity', 
        'total',
    ];

    // العلاقة مع الفاتورة
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    // العلاقة مع المادة
    public function material()
    {
        return $this->belongsTo(Material::class);
    }
    
}
