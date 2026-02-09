<?php

namespace App\Http\Controllers;

use App\DataTables\AppsDataTable;
use App\Http\Requests;
use Illuminate\Http\Request;
use App\Http\Requests\CreateAppsRequest;
use App\Http\Requests\UpdateAppsRequest;
use App\Repositories\AppsRepository;
// use Flash;
use Laracasts\Flash\Flash;
use App\Http\Controllers\AppBaseController;
use Response;
use DB;

class AppsController extends AppBaseController
{
    /** @var  AppsRepository */
    private $appsRepository;

    public function __construct(AppsRepository $appsRepo)
    {
        $this->appsRepository = $appsRepo;
        $this->middleware('auth');
    }

    /**
     * Display a listing of the Apps.
     *
     * @param AppsDataTable $appsDataTable
     * @return Response
     */
    public function index(AppsDataTable $appsDataTable)
    {
        return $appsDataTable->render('apps.index');
    }

    /**
     * Show the form for creating a new Apps.
     *
     * @return Response
     */
    public function create()
    {
        return view('apps.create');
    }

    /**
     * Store a newly created Apps in storage.
     *
     * @param CreateAppsRequest $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $input = $request->all();

        if($request->hasFile('new_logo')){
             $input = $request->all();
            $input['gambar'] = time().'.'.$request->new_logo->getClientOriginalExtension();
            $request->new_logo->move(public_path('uploaded_images/apps'), $input['gambar']);

            $request->merge(['logo' => $input['gambar'] ]);
        }else{
            Flash::error('Logo Needed');
            return redirect(route('apps.create'));
        }

        $apps = $this->appsRepository->create($request->all());

        Flash::success('Apps saved successfully.');

        return redirect(route('apps.index'));
    }

    /**
     * Display the specified Apps.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $apps = $this->appsRepository->findWithoutFail($id);

        if (empty($apps)) {
            Flash::error('Apps not found');

            return redirect(route('apps.index'));
        }

        return view('apps.show')->with('apps', $apps);
    }

    /**
     * Show the form for editing the specified Apps.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $apps = $this->appsRepository->findWithoutFail($id);

        if (empty($apps)) {
            Flash::error('Apps not found');

            return redirect(route('apps.index'));
        }

        return view('apps.edit')->with('apps', $apps);
    }

    /**
     * Update the specified Apps in storage.
     *
     * @param  int              $id
     * @param UpdateAppsRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateAppsRequest $request)
    {
        $apps = $this->appsRepository->findWithoutFail($id);

        if (empty($apps)) {
            Flash::error('Apps not found');

            return redirect(route('apps.index'));
        }

        if($request->hasFile('new_logo')){
            if(file_exists(public_path('uploaded_images/apps/'.$request->logo))){
                unlink(public_path('uploaded_images/apps/'.$request->logo));
            }
            $input = $request->all();
            $input['gambar'] = time().'.'.$request->new_logo->getClientOriginalExtension();
            $request->new_logo->move(public_path('uploaded_images/apps'), $input['gambar']);

            $request->merge(['logo' => $input['gambar'] ]);
        }

        $apps = $this->appsRepository->update($request->all(), $id);

        Flash::success('Apps updated successfully.');

        return redirect(route('apps.index'));
    }

    /**
     * Remove the specified Apps from storage.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $apps = $this->appsRepository->findWithoutFail($id);

        if (empty($apps)) {
            Flash::error('Apps not found');

            return redirect(route('apps.index'));
        }

        $this->appsRepository->delete($id);

        Flash::success('Apps deleted successfully.');

        return redirect(route('apps.index'));
    }
}
