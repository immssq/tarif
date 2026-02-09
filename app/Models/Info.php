<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Info
 * @package App\Models
 * @version September 16, 2018, 1:27 am UTC
 *
 * @property string info_name
 * @property string info_content
 * @property string info_href
 * @property string info_fa_icon
 */
class Info extends Model
{
    //use SoftDeletes;

    public $table = 'info';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


    //protected $dates = ['deleted_at'];


    public $fillable = [
        'info_name',
        'info_content',
        'info_href',
        'info_fa_icon'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'info_name' => 'string',
        'info_content' => 'string',
        'info_href' => 'string',
        'info_fa_icon' => 'string'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [

    ];


}
