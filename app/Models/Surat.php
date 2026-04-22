<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    
    protected $table = 'surats'; 

   protected $fillable = [
    'nomor_surat', 
    'instansi_id', 
    'perihal', 
    'tanggal_surat', 
    'file_surat', 
    'pengirim'
   ];
   
    public function instansi()
    {
        
        return $this->belongsTo(Instansi::class, 'instansi_id');
    }
}