<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{

    function user()
    {
        return $this->belongsTo(User::class);
    }

    function package()
    {
        return $this->belongsTo(Package::class);
    }
}
