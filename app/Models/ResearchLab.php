<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchLab extends Model
{
    
    protected $table = 'research_labs';
    protected $fillable = ['name', 'description'];
}
