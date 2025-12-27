<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessRule extends Model
{
    protected $fillable = ['model','action','conditions','effect','priority'];
}
