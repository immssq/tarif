<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Menu
 * @package App\Models
 * @version August 24, 2018, 4:21 pm UTC
 *
 * @property integer id_parent
 * @property integer id_page
 * @property string menu_type
 * @property string menu_name
 */
class Menu extends Model
{
    //use SoftDeletes;

    public $table = 'menus';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


    //protected $dates = ['deleted_at'];


    public $fillable = [
        'id_parent',
        'id_page',
        'menu_type',
        'menu_name'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'id_parent' => 'integer',
        'id_page' => 'integer',
        'menu_type' => 'string',
        'menu_name' => 'string'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [

    ];

    public function dropdown(){
        return $this->hasMany('App\Models\Menu','id_parent');
    }
}
