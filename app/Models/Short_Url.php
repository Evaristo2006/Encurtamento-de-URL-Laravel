<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Short_Url extends Model
{
    use HasFactory;

    protected $fillable = ['original_Url', 'short_code'];
    
}
