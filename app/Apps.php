<?php

namespace App;

use Eloquent as Model;

class Apps extends Model
{
    //
	public $table = 'apps';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';



    public $fillable = [
		'app_name',
		'app_desc',
		'logo',
		'url' 
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
       	'id' =>'integer',
		'app_name' =>'string',
		'app_desc' =>'string',
		'logo' =>'string',
		'url' =>'string' 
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
