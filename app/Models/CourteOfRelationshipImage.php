<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourteOfRelationshipImage extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'courteOfrelationshipsImage';
    public $fillable = ['image'];

     /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];
}
