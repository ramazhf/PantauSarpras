<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'kode_laporan', 'facility_id', 'location_id',
        'nama_pelapor', 'identitas_pelapor', 'judul_laporan',
        'detail_kerusakan', 'foto', 'status'
    ];

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function progressLogs()
    {
        return $this->hasMany(ProgressLog::class)->latest();
    }
}