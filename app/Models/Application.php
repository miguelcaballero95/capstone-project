<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['stand_id', 'user_id', 'message'])]
class Application extends Model
{
    //
}
