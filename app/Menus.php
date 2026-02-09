<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Menus extends Model
{ 
    public $table = 'menus';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';



    public $fillable = [
      'id_parent',
  		'id_page',
  		'menu_type',
  		'menu_level',
  		'menu_name' 
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
      'id' => 'integer',
      'id_parent'=> 'integer',
  		'id_page'=> 'integer',
  		'menu_type'=> 'string',
  		'menu_level'=> 'string',
  		'menu_name'=> 'string', 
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
