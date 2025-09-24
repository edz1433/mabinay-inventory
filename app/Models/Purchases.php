<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchases extends Model
{
    protected $fillable = [
        'office_id',
        'item_id',
        'serial_number',
        'item_cost',
        'property_id',
    ];
    
}
