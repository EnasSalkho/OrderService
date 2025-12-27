<?php

namespace App\Models;

use App\Policies\OrderPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
#[UsePolicy(OrderPolicy::class)]

class Order extends Model
{
    protected $fillable = ['user_id','status'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
