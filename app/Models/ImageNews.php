<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ImageNews extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'image_news';
     public $fillable = [
        'path',
        'fk_idnews'
    ];
    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];
        public function news(){
            return $this->belongsTo(News::class,'fk_idnews');
}
}
