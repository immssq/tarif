<?php

namespace App\Models;

use Eloquent as Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Apps
 * @package App\Models
 * @version August 3, 2018, 3:01 am UTC
 *
 * @property string app_desc
 * @property string logo
 * @property string url
 */
class Apps extends Model
{
    //use SoftDeletes;

    public $table = 'apps';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


    //protected $dates = ['deleted_at'];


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
        'id_app' => 'integer',
        'app_name'=>'string',
        'app_desc' => 'string',
        'logo' => 'string',
        'url' => 'string'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'logo'=>'required',
        'app_name'=>'required',
        'app_desc' => 'required',
        'url' => 'required'
    ];

    
}
