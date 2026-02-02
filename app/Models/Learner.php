<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Learner extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public function enrolments(): HasMany {
        return $this->hasMany(Enrolment::class);
    }

    protected $fillable = [
        'firstname',
        'lastname',
    ];
}
