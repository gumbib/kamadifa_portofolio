<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AwardModel extends Model
{
    use HasFactory;
    protected $table = 'awards';
    protected $guarded = [];
}
