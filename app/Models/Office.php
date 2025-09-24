<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Office extends Model
{
    use HasFactory;

    protected $fillable = [
        'office_code', 
        'office_name',  
        'office_officer',
        'abbreviation',
    ];

    public static function createNewOffice(array $attributes)
    {
        $attributes['office_name'] = ucfirst($attributes['office_name']);
        $attributes['office_officer'] = strtoupper($attributes['office_officer']);
        $attributes['abbreviation'] = ucwords($attributes['abbreviation']);
    
        $errorMessages = [];

        $duplicate = static::where('office_name', $attributes['office_name'])->first();
        if ($duplicate) {
            $errorMessages[] = 'Office name already exists';
        }
    
        $duplicate = static::where('office_code', $attributes['office_code'])->first();
        if ($duplicate) {
            $errorMessages[] = 'Office code already exists';
        }

        if (!empty($errorMessages)) {
            throw new \Exception(implode(', ', $errorMessages));
        }
    
        return static::create($attributes);
    }

    public static function updateOffice(array $attributes)
    {
        $decrypt_id=decrypt($attributes['office_id']);
        $attributes['office_name'] = ucfirst($attributes['office_name']);
        $attributes['office_officer'] = strtoupper($attributes['office_officer']);
        $attributes['abbreviation'] = ucwords($attributes['abbreviation']);

        $office = static::find($decrypt_id);

        $errorMessages = [];

        if ($office->office_name !== $attributes['office_name']) {
            $duplicate = static::where('office_name', $attributes['office_name'])->where('id', '!=', $decrypt_id)->first();
            if ($duplicate) {
                $errorMessages[] = 'Office name already exists';
            }
        }

        if ($office->office_code !== $attributes['office_code']) {
            $duplicate = static::where('office_code', $attributes['office_code'])->where('id', '!=', $decrypt_id)->first();
            if ($duplicate) {
                $errorMessages[] = 'Office code already exists';
            }
        }

        if (!empty($errorMessages)) {
            throw new \Exception(implode(', ', $errorMessages));
        }

        $office->update($attributes);
        return $office;
    }
    
}
