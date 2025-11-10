<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    use HasFactory;
    protected $fillable = [
        'nis',
        'name',
        'class_id',
        'address',
        'gender',
    ];

    public function class()
    {
        return $this->belongsTo(Clas::class, 'class_id');
    }
}
