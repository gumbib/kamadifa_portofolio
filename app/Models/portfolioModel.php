<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class portfolioModel extends Model
{
    use HasFactory;

    protected $table = 'portfolio';
    protected $guarded = [];

    public function category()
    {
        // Artinya: Portfolio ini 'milik' satu kategori.
        // parameter 2: 'category_id' (nama kolom di tabel portfolio)
        // parameter 3: 'id' (nama kolom di tabel portfolio_category)
        return $this->belongsTo(PortfolioCategory::class, 'category_id', 'id');
    }
}
