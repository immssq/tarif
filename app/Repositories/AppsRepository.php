<?php

namespace App\Repositories;

use App\Apps;
use InfyOm\Generator\Common\BaseRepository;

/**
 * Class AppsRepository
 * @package App\Repositories
 * @version August 3, 2018, 3:01 am UTC
 *
 * @method Apps findWithoutFail($id, $columns = ['*'])
 * @method Apps find($id, $columns = ['*'])
 * @method Apps first($columns = ['*'])
*/
class AppsRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'app_desc',
        'logo',
        'url'
    ];

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Apps::class;
    }

    public function getHomeApps(){
        return Apps::get();
    }
}
