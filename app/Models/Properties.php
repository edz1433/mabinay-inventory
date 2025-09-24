<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Properties extends Model
{
    protected $fillable = [
        'property_id',
        'category_id',      
        'account_number',  
        'code',
        'account_title',
        'description',
    ];

    public static function createNewProperty(array $attributes)
    {
        $attributes['account_title'] = ucfirst($attributes['account_title']);
        $attributes['description'] = ucfirst($attributes['description']);
    
        $errorMessages = [];

        $duplicate = static::where('account_number', $attributes['account_number'])->first();
        if ($duplicate) {
            $errorMessages[] = 'Account number already exists';
        }

        if (!empty($errorMessages)) {
            throw new \Exception(implode(', ', $errorMessages));
        }
    
        return static::create($attributes);
    }

    public static function updateProperties(array $attributes)
    {
        $id = $attributes['property_id'];
        $attributes['account_title'] = ucfirst($attributes['account_title']);
        $attributes['description'] = ucfirst($attributes['description']);

        unset($attributes['property_id']);
    
        $properties = static::find($id);

        $errorMessages = [];
    
        $duplicate = static::where('account_number', $attributes['account_number'])->where('id', '!=', $id)->first();
        if ($duplicate) {
            $errorMessages[] = 'Account number already exists';
        }
    
        if (!empty($errorMessages)) {
            throw new \Exception(implode(', ', $errorMessages));
        }
    
        $properties->update($attributes);
        return $properties;
    }
    

}
