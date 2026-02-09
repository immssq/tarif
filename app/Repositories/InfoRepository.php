<?php

namespace App\Repositories;

use App\Models\Info;
use InfyOm\Generator\Common\BaseRepository;

/**
 * Class InfoRepository
 * @package App\Repositories
 * @version September 16, 2018, 1:27 am UTC
 *
 * @method Info findWithoutFail($id, $columns = ['*'])
 * @method Info find($id, $columns = ['*'])
 * @method Info first($columns = ['*'])
*/
class InfoRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'info_name',
        'info_content',
        'info_href',
        'info_fa_icon'
    ];

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Info::class;
    }

    public function getFooterInfo(){
        return Info::get();
    }
}
