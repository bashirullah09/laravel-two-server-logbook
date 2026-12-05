<?php

namespace App\Models;

use Illuminate\Databaseloquent\Model;

class Incident extends Model
{
    protected $fillable = ['title', 'severity', 'environment', 'notes'];
}
