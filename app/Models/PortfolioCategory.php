<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioCategory extends Model
{
    use HasFactory;

    // Memberi tahu Laravel bahwa nama tabelnya 'portfolio_category'
    protected $table = 'portfolio_category';
    
    protected $guarded = [];
}