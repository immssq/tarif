<?php

namespace App\Http\Controllers;

use App\DataTables\SeputarDataTable;
use App\Http\Requests;
use App\Http\Requests\CreateSeputarRequest;
use App\Http\Requests\UpdateSeputarRequest;
use App\Repositories\SeputarRepository;
// use Flash;
use Laracasts\Flash\Flash;
use App\Http\Controllers\AppBaseController;
use Response;

class SeputarController extends AppBaseController
{
    /** @var  SeputarRepository */
    private $seputarRepository;

    public function __construct(SeputarRepository $seputarRepo)
    {
        $this->seputarRepository = $seputarRepo;
    }

    /**
     * Display a listing of the Seputar.
     *
     * @param SeputarDataTable $seputarDataTable
     * @return Response
     */
    public function index(SeputarDataTable $seputarDataTable)
    {
        return $seputarDataTable->render('seputars.index');
    }

    /**
     * Show the form for creating a new Seputar.
     *
     * @return Response
     */
    public function create()
    {
        return view('seputars.create');
    }

    /**
     * Store a newly created Seputar in storage.
     *
     * @param CreateSeputarRequest $request
     *
     * @return Response
     */
    public function store(CreateSeputarRequest $request)
    {
        $input = $request->all();

        $seputar = $this->seputarRepository->create($input);

        Flash::success('Seputar saved successfully.');

        return redirect(route('seputars.index'));
    }

    /**
     * Display the specified Seputar.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $seputar = $this->seputarRepository->findWithoutFail($id);

        if (empty($seputar)) {
            Flash::error('Seputar not found');

            return redirect(route('seputars.index'));
        }

        return view('seputars.show')->with('seputar', $seputar);
    }

    /**
     * Show the form for editing the specified Seputar.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $seputar = $this->seputarRepository->findWithoutFail($id);

        if (empty($seputar)) {
            Flash::error('Seputar not found');

            return redirect(route('seputars.index'));
        }

        return view('seputars.edit')->with('seputar', $seputar);
    }

    /**
     * Update the specified Seputar in storage.
     *
     * @param  int              $id
     * @param UpdateSeputarRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateSeputarRequest $request)
    {
        $seputar = $this->seputarRepository->findWithoutFail($id);

        if (empty($seputar)) {
            Flash::error('Seputar not found');

            return redirect(route('seputars.index'));
        }

        $seputar = $this->seputarRepository->update($request->all(), $id);

        Flash::success('Seputar updated successfully.');

        return redirect(route('seputars.index'));
    }

    /**
     * Remove the specified Seputar from storage.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $seputar = $this->seputarRepository->findWithoutFail($id);

        if (empty($seputar)) {
            Flash::error('Seputar not found');

            return redirect(route('seputars.index'));
        }

        $this->seputarRepository->delete($id);

        Flash::success('Seputar deleted successfully.');

        return redirect(route('seputars.index'));
    }
}
