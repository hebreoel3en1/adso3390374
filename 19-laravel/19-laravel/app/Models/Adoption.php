<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Psy\Readline\Userland;

#[Fillable(['user_id', 'pet_id'])]

class Adoption extends Model
{
    # Realtionship: One Adoption belongs to User 
    public function user() {
        return $this->belongsTo(Userland::class);
    }
    public function pet() {
        return $this->belongsTo(Pet::class);
    }
}
