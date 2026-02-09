<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    public $table = 'news';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';



    public $fillable = [
		'news_title',
		'news_img',
		'news_img_alt',
		'news_content',
		'news_string_date',
		'news_tags'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
		'id' => 'integer',
		'news_title'  => 'string',
		'news_img'=> 'string',
		'news_img_alt'=> 'string',
		'news_content'=> 'string',
		'news_string_date'=> 'string',
		'news_tags'=> 'string'
	];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        
    ];

  //  public function profiledata_data(){
  //      return $this->hasMany('\App\ProfileData', 'id_user');   
  //  }
}
