<?php

namespace App;

use Eloquent as Model;

class Pages extends Model
{
    //
	public $table = 'pages';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    public $fillable = [
		'page_title',
		'page_content'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
       	'id'=>'integer',
		'page_title'=>'string',
		'page_content'=>'string'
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
}
