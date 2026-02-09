<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\DataTables\MenuDataTable;
// use App\Http\Requests;
use Illuminate\Http\Request;
use App\Http\Requests\CreateMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Repositories\MenuRepository;
use App\Repositories\PagesRepository;
// use Flash;
use Laracasts\Flash\Flash;
use App\Http\Controllers\AppBaseController;
use Response;
use App\SubmenuBreadcrumbs;
use Illuminate\Support\Facades\DB;


class MenuController extends AppBaseController
{
    /** @var  MenuRepository */
    private $menuRepository;
    private $pageRepository;
    private $smbreadcrumbs;

    public function __construct(MenuRepository $menuRepo, SubmenuBreadcrumbs $smbr,PagesRepository $pageRepo)
    {
        $this->menuRepository = $menuRepo;
        $this->pageRepository = $pageRepo;
        $this->smbreadcrumbs = $smbr;
        $this->middleware('auth');
    }

    /**
     * Display a listing of the Menu.
     *
     * @param MenuDataTable $menuDataTable
     * @return Response
     */
    public function index(MenuDataTable $menuDataTable)
    {
        return $menuDataTable->id_parrent(0)->render('menus.index');
    }

     public function sub_index(MenuDataTable $menuDataTable,$id_parrent)
    {
        $breadcrumbs = $this->smbreadcrumbs->getBreadCrumbs($id_parrent);
        return $menuDataTable->id_parrent($id_parrent)->render('menus.index',['breadcrumbs'=>$breadcrumbs,'id_parrent'=>$id_parrent]);
    }

    /**
     * Show the form for creating a new Menu.
     *
     * @return Response
     */

    public function create()
    {
        return view('menus.create');
    }


    public function sub_create($id_parrent)
    {
        $parrent_name = $this->smbreadcrumbs->getParrentName($id_parrent);
        return view('menus.create',['id_parent'=>$id_parrent,'parrent_name'=>$parrent_name]);
    }

    /**
     * Store a newly created Menu in storage.
     *
     * @param CreateMenuRequest $request
     *
     * @return Response
     */
    public function store(CreateMenuRequest $request)
    {
        $input = $request->all();

        if($request->menu_type == "page"){
            $page = $this->pageRepository->create(array('page_title'=>null,'page_content'=>null));
            $request->merge([
                'id_page'=>$page->id
            ]);
        }

        if($request->id_parent == null){
            $request->merge([
                'id_parent'=>0
            ]);
        }
        $menu = $this->menuRepository->create($request->all());

        Flash::success('Menu saved successfully.');
        if($request->id_parent != null){
            return redirect(route('sub-menus.index',$request->id_parent));
        }else{
            return redirect(route('menus.index'));
        }
    }

    /**
     * Display the specified Menu.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $menu = $this->menuRepository->findWithoutFail($id);

        if (empty($menu)) {
            Flash::error('Menu not found');

            return redirect(route('menus.index'));
        }

        return view('menus.show')->with('menu', $menu);
    }

    /**
     * Show the form for editing the specified Menu.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $menu = $this->menuRepository->findWithoutFail($id);

        if (empty($menu)) {
            Flash::error('Menu not found');

            return redirect(route('menus.index'));
        }

        return view('menus.edit')->with('menu', $menu);
    }

    /**
     * Update the specified Menu in storage.
     *
     * @param  int              $id
     * @param UpdateMenuRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateMenuRequest $request)
    {
        $menu = $this->menuRepository->findWithoutFail($id);

        if (empty($menu)) {
            Flash::error('Menu not found');

            return redirect(route('menus.index'));
        }

        $menu = $this->menuRepository->update($request->all(), $id);

        Flash::success('Menu updated successfully.');

        return redirect(route('menus.index'));
    }

    /**
     * Remove the specified Menu from storage.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $menu = $this->menuRepository->findWithoutFail($id);

        if (empty($menu)) {
            Flash::error('Menu not found');

            return redirect(route('menus.index'));
        }

        $this->menuRepository->delete($id);

        Flash::success('Menu deleted successfully.');

        return redirect(route('menus.index'));
    }
}
