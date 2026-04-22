<?php

namespace App\Http\Controllers;

use App\Http\Requests\addPortfolioRequest;
use App\Http\Requests\portfolioCategoryRequest;
use App\Http\Requests\updatePortfolioRequest;
use App\Models\portfolioModel;
use App\MyHelpers;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class portfolioController extends Controller
{

    /**
     * @param portfolioCategoryRequest $request
     * @return Response
     */
    public function portfolioCategoryCreate(portfolioCategoryRequest $request){
        $data = $request->validated();

        DB::table('portfolio_category')->insert([
            'category_name' => $data['category_name'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response(['msg' => 'Created.'], 200);
    }

    /**
     * Update a portfolio category name.
     */
    public function portfolioCategoryUpdate(Request $request){
        $request->validate([
            'id'            => 'required|integer|exists:portfolio_category,id',
            'category_name' => 'required|string|max:150|unique:portfolio_category,category_name,' . $request->get('id'),
        ]);

        DB::table('portfolio_category')->where('id', $request->get('id'))->update([
            'category_name' => $request->get('category_name'),
            'updated_at'    => now(),
        ]);

        return response(['msg' => 'Category updated successfully.'], 200);
    }

    /**
     * Remove a portfolio category (only if no portfolios use it).
     */
    public function portfolioCategoryRemove(Request $request){
        $id = $request->get('id');
        $usedCount = portfolioModel::where('category_id', $id)->count();

        if ($usedCount > 0) {
            return response(['msg' => "Cannot delete: $usedCount portfolio project(s) use this category."], 422);
        }

        DB::table('portfolio_category')->where('id', $id)->delete();
        return response(['msg' => 'Category deleted successfully.'], 200);
    }

    /**
     * @param addPortfolioRequest $request
     * @return  Response
     */
    public function portfolioCreate(addPortfolioRequest $request){
        $data = $request->validated();
        $imgName = MyHelpers::uploadImage($request->file('image'), 'uploads/images/portfolio');
        $data['image'] = $imgName;

        // add to db
        $portfolio = portfolioModel::create([
            'title' => $data['title'],
            'category_id' => $data['category'],
            'image' => $data['image'],
            'description' => $data['project_description'],
        ]);

        if ($portfolio){
            return response(['msg' => 'Added Successfully.']);
        }

        toastr()->error('Failed to add this project, try again.');
        return redirect()->route('portfolio-add');
    }


    /**
     * @param string $image
     * @return void
     */
    private function deleteImageFromStorage(string $image){
        // delete image from the uploaded images file
        $image = public_path('uploads/images/portfolio/') . $image;
        try {
            unlink($image);
        }catch (Exception $exception){
            // log that exception
        }
    }

    /**
     * @param Request $request
     * @return  Response
     */
    public function portfolioRemove(Request $request){
        try {
            $portfolio = portfolioModel::findOrFail($request->get('id'));
            if ($portfolio->delete())
                $this->deleteImageFromStorage($portfolio->image);
            return response(['msg' => 'Project is Removed Successfully'], 200);
        }catch (ModelNotFoundException $exception){
            return redirect()->route('portfolio-show');
        }
    }


    /**
     * @param $id
     * @return RedirectResponse
     */
    public function portfolioEdit($id){
        try {
            $data = portfolioModel::findOrFail($id);
            $categories = DB::table('portfolio_category')->select('id', 'category_name')->get();
            return view('admin.portfolio.portfolio_edit', ['categories'=>$categories, 'data'=>$data]);
        }catch (ModelNotFoundException $exception){
            return redirect()->route('portfolio-show');
        }
    }


    /**
     * @param addPortfolioRequest $request
     * @return  Response
     */
    public function portfolioUpdate(addPortfolioRequest $request){
        $data = $request->validated();
        $requestHasImage = $request->file('image');
        if ($requestHasImage){
            $imgName = MyHelpers::uploadImage($request->file('image'), 'uploads/images/portfolio');
            $data['image'] = $imgName;
        }

        $requestHasImage ?
        $dataToBeUpdated = [
            'title' => $data['title'],
            'category_id' => $data['category'],
            'description' => $data['project_description'],
            'image' => $data['image']
        ]
        :
        $dataToBeUpdated = [
            'title' => $data['title'],
            'category_id' => $data['category'],
            'description' => $data['project_description']
        ];

        // update in db
        $portfolio = portfolioModel::findOrFail($request->get('id'))->update($dataToBeUpdated);

        if ($portfolio){
            return response(['msg' => 'Updated Successfully.']);
        }

        toastr()->error('Failed to update this project, try again.');
        return redirect()->route('portfolio-edit', $data['id']);
    }

    /**
     * @param $id
     * @return \Illuminate\View\View
     */
    public function portfolioDetails($id)
    {
        // 1. Cari data berdasarkan ID, kalau ga ketemu otomatis 404
        $portfolio = portfolioModel::findOrFail($id);

        // 2. Oper data ke View Frontend
        // Sesuaikan path view ini dengan folder kamu: resources/views/frontend/pages/portfolio/portfolio_details.blade.php
        return view('frontend.pages.portfolio.portfolio_details', compact('portfolio'));
    }

    public function latestProject()
    {
        // Ambil 1 project yang paling baru dibuat
        $portfolio = portfolioModel::latest()->first();

        // Jika database masih kosong (belum ada project), kembalikan ke halaman list
        if (!$portfolio) {
            return redirect()->route('portfolio-full-page');
        }

        // Jika ada, tampilkan halaman detail project tersebut
        return view('frontend.pages.portfolio.portfolio_details', compact('portfolio'));
    }
}
