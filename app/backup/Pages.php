<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pages extends Model
{
	public $table = 'apps';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';



    public $fillable = [
		'page_title',
		'page_content',
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
       	'id_page'=>'integer',
		'page_title'=>'string',
		'page_content'=>'string',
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
