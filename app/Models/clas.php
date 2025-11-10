<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clas extends Model
{
    use HasFactory;

    protected $fillable = ['class_code', 'class_name', 'major_id'];

    // Relasi ke tabel major (Many to One)
    public function major()
    {
        return $this->belongsTo(Major::class, 'major_id');
    }
}
