<?php

namespace App\Models;

// use Eloquent as Model;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Seputar
 * @package App\Models
 * @version September 16, 2018, 1:48 am UTC
 *
 * @property integer id_page
 */
class Seputar extends Model
{
    //use SoftDeletes;

    public $table = 'seputar';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


   //protected $dates = ['deleted_at'];


    public $fillable = [
        'id_page'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'id_page' => 'integer'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [

    ];

    public function page(){
        return $this->hasOne('App\Models\Pages','id','id_page');
    }


}
