<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class todo extends Model
{
    //
    protected $fillable = ['nimi','desc','status','date','urgency'];
}
