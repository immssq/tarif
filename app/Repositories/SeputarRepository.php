<?php

namespace App\Repositories;

use App\Models\Seputar;
use InfyOm\Generator\Common\BaseRepository;

/**
 * Class SeputarRepository
 * @package App\Repositories
 * @version September 16, 2018, 1:48 am UTC
 *
 * @method Seputar findWithoutFail($id, $columns = ['*'])
 * @method Seputar find($id, $columns = ['*'])
 * @method Seputar first($columns = ['*'])
*/
class SeputarRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'id_page'
    ];

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Seputar::class;
    }

    public function getFooterSeputar(){
        return Seputar::all();
    }
}
