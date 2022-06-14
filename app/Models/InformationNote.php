<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InformationNote extends Model
{
    use HasFactory;

    protected $table = 'information_notes';
    public $fillable = [
        'text',
        'link',
        'botao',
        'date'
    ];

     /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */

}
