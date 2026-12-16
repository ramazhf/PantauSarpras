<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['nama_gedung', 'lantai', 'ruangan'];

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}