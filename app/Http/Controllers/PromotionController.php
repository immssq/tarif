<?php

namespace App\Http\Controllers;

use App\DataTables\PromotionDataTable;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Requests\CreatePromotionRequest;
use App\Http\Requests\UpdatePromotionRequest;
use App\Repositories\PromotionRepository;
use Flash;
use App\Http\Controllers\AppBaseController;
use Response;

class PromotionController extends AppBaseController
{
    /** @var  PromotionRepository */
    private $promotionRepository;

    public function __construct(PromotionRepository $promotionRepo)
    {
        $this->promotionRepository = $promotionRepo;
        $this->middleware('auth');
    }

    /**
     * Display a listing of the Promotion.
     *
     * @param PromotionDataTable $promotionDataTable
     * @return Response
     */
    public function index(PromotionDataTable $promotionDataTable)
    {
        return $promotionDataTable->render('promotions.index');
    }

    /**
     * Show the form for creating a new Promotion.
     *
     * @return Response
     */
    public function create()
    {
        return view('promotions.create');
    }

    /**
     * Store a newly created Promotion in storage.
     *
     * @param CreatePromotionRequest $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $input = $request->all();
        //check if there's a pic and upload and merge it to hidden input
        if($request->file('new_promo_img')){
            $input = $request->all();
            $input['gambar'] = time().'.'.$request->new_promo_img->getClientOriginalExtension();
            $request->new_promo_img->move(public_path('uploaded_images/promotions'), $input['gambar']);
            $request->merge(['promo_img' => $input['gambar']]);
        }else{
            //if theres no pic throw and error
            Flash::error('Promotion Pic Needed'); 
            return redirect(route('promotions.create'));
        }

        $promotion = $this->promotionRepository->create($request->all());

        Flash::success('Promotion saved successfully.');

        return redirect(route('promotions.index'));
    }

    /**
     * Display the specified Promotion.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $promotion = $this->promotionRepository->findWithoutFail($id);

        if (empty($promotion)) {
            Flash::error('Promotion not found');

            return redirect(route('promotions.index'));
        }

        return view('promotions.show')->with('promotion', $promotion);
    }

    /**
     * Show the form for editing the specified Promotion.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $promotion = $this->promotionRepository->findWithoutFail($id);

        if (empty($promotion)) {
            Flash::error('Promotion not found');

            return redirect(route('promotions.index'));
        }

        return view('promotions.edit')->with('promotion', $promotion);
    }

    /**
     * Update the specified Promotion in storage.
     *
     * @param  int              $id
     * @param UpdatePromotionRequest $request
     *
     * @return Response
     */
    public function update($id, Request $request)
    {
        $promotion = $this->promotionRepository->findWithoutFail($id);

        if (empty($promotion)) {
            Flash::error('Promotion not found');

            return redirect(route('promotions.index'));
        }
        //if new pic in input, uplooad, merge and delete the old pic
        if($request->file('new_promo_img')){
            $input = $request->all();
            $input['gambar'] = time().'.'.$request->new_promo_img->getClientOriginalExtension();
            $request->new_promo_img->move(public_path('uploaded_images/promotions'), $input['gambar']);
            if(file_exists('uploaded_images/promotions/'.$request->new_promo_img))
                unlink('uploaded_images/promotions/'.$request->new_promo_img);
            $request->merge(['promo_img' => $input['gambar']]);
        }

        $promotion = $this->promotionRepository->update($request->all(), $id);

        Flash::success('Promotion updated successfully.');

        return redirect(route('promotions.index'));
    }

    /**
     * Remove the specified Promotion from storage.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $promotion = $this->promotionRepository->findWithoutFail($id);

        if (empty($promotion)) {
            Flash::error('Promotion not found');

            return redirect(route('promotions.index'));
        }

        $this->promotionRepository->delete($id);

        Flash::success('Promotion deleted successfully.');

        return redirect(route('promotions.index'));
    }
}
