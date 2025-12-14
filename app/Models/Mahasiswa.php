<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;
    
    // Ini WAJIB ADA agar data dari form bisa di-insert
    protected $fillable = ['nama', 'nim', 'fakultas']; 
}