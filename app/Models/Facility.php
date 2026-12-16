<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $fillable = ['nama_kategori', 'icon', 'deskripsi'];

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}