<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gallerycsmj extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'gallerycsmj';
     public $fillable = [
        'cover',
        'name'
    ];
    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];


    public function images(){

        return $this->hasMany(Imagecsmj::class, 'fk_idGallery');
    }
}
