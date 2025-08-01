<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class visaTypes extends Model
{
    use HasFactory;
    protected $table = "visatypes";
    protected $fillable = ['type','class','ImmigrationFee','serviceFee','checklist'];
}
