<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class lead extends Model
{
    use HasFactory;
    // protected $guarded = [];
    protected $table="lead";
    protected $fillable=['firstName','lastName','sex','phoneNumber','emailAddress','branch','Addedby','status'];
}
