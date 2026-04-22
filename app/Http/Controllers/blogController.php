<?php

namespace App\Http\Controllers;

use App\Http\Requests\addPortfolioRequest;
use App\Http\Requests\blogCategoryRequest;
use App\Http\Requests\blogRequest;
use App\Models\blogModel;
use App\Models\portfolioModel;
use App\Models\User;
use App\MyHelpers;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class blogController extends Controller
{
    /**
     * @param blogCategoryRequest $request
     * @return Response
     */
    public function blogCategoryCreate(blogCategoryRequest $request){
        $data = $request->validated();

        DB::table('blog_category')->insert([
            'name' => $data['category_name'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response(['msg' => 'Created.'], 200);
    }

    /**
     * Update a blog category name.
     */
    public function blogCategoryUpdate(Request $request){
        $request->validate([
            'id'   => 'required|integer|exists:blog_category,id',
            'name' => 'required|string|max:150|unique:blog_category,name,' . $request->get('id'),
        ]);

        DB::table('blog_category')->where('id', $request->get('id'))->update([
            'name'       => $request->get('name'),
            'updated_at' => now(),
        ]);

        return response(['msg' => 'Category updated successfully.'], 200);
    }

    /**
     * Remove a blog category (only if no blogs use it).
     */
    public function blogCategoryRemove(Request $request){
        $id = $request->get('id');
        $usedCount = blogModel::where('category_id', $id)->count();

        if ($usedCount > 0) {
            return response(['msg' => "Cannot delete: $usedCount blog post(s) use this category."], 422);
        }

        DB::table('blog_category')->where('id', $id)->delete();
        return response(['msg' => 'Category deleted successfully.'], 200);
    }

    /**
     * @param blogRequest $request
     * @return Response
     */
    public function blogCreate(blogRequest $request){
        $data = $request->validated();

        $requestHasImage = $request->file('image');
        if ($requestHasImage) {
            $imgName = MyHelpers::uploadImage($request->file('image'), 'uploads/images/blog');
            $data['image'] = $imgName;
        }

        $dataToBeInserted = $requestHasImage ?
            [
                'title' => $data['post_title'],
                'category_id' => $data['category'],
                'user_id' => Auth::id(),
                'image' => $data['image'],
                'post_description' => $data['post_description']
            ]:
            [
                'title' => $data['post_title'],
                'category_id' => $data['category'],
                'user_id' => Auth::id(),
                'post_description' => $data['post_description']
            ];

        // add to db
        $blog = blogModel::create($dataToBeInserted);

        if ($blog){
            return response(['msg' => 'Added Successfully.']);
        }

        toastr()->error('Failed to add this post, try again.');
        return redirect()->route('blog-add');
    }

    /**
     * @param Request $request
     * @return Response
     */
    public function blogRemove(Request $request){
        try {
            $blog = blogModel::findOrFail($request->get('id'));
            if ($blog->delete())
                $this->deleteImageFromStorage($blog->image);
            return response(['msg' => 'Post is Removed Successfully'], 200);
        }catch (ModelNotFoundException $exception){
            return redirect()->route('blog-show');
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function blogEdit($id){
        try {
            $data = blogModel::findOrFail($id);
            $categories = DB::table('blog_category')->select('id', 'name')->get();
            return view('admin.blog.blog_edit', ['categories'=>$categories, 'data'=>$data]);
        }catch (ModelNotFoundException $exception){
            return redirect()->route('blog-show');
        }
    }

    /**
     * @param blogRequest $request
     * @return Response
     */
    public function blogUpdate(blogRequest $request){
        $data = $request->validated();
        $requestHasImage = $request->file('image');
        if ($requestHasImage){
            $imgName = MyHelpers::uploadImage($request->file('image'), 'uploads/images/blog');
            $data['image'] = $imgName;
        }

        $dataToBeUpdated = $requestHasImage ?
            [
                'title' => $data['post_title'],
                'category_id' => $data['category'],
                'image' => $data['image'],
                'post_description' => $data['post_description']
            ]:
            [
                'title' => $data['post_title'],
                'category_id' => $data['category'],
                'post_description' => $data['post_description']
            ];

        // update in db
        try {
            $blog = blogModel::findOrFail($request->get('id'))->update($dataToBeUpdated);

        }catch (ModelNotFoundException $exp)
        {
            toastr()->error('Could not update ');
//            return redirect()->route('blog-show');
        }


        if ($blog){
            return response(['msg' => 'Updated Successfully.']);
        }

        toastr()->error('Failed to update this post, try again.');
        return redirect()->route('blog-edit', $data['id']);
    }


    /**
     * @param string $image
     * @return void
     */
    private function deleteImageFromStorage(string $image){
        // delete image from the uploaded images file
        $image = public_path('uploads/images/blog/') . $image;
        try {
            unlink($image);
        }catch (Exception $exception){
            // log that exception
        }
    }

    // =========================================================
    // FUNGSI UNTUK FRONTEND (HALAMAN DEPAN)
    // =========================================================

    /**
     * Menampilkan Halaman List Semua Blog
     */
    public function HomeBlog(Request $request)
    {
        $query = $request->input('q');

        $blogs = blogModel::when($query, function ($q) use ($query) {
            $q->where('title', 'LIKE', "%{$query}%")
              ->orWhere('post_description', 'LIKE', "%{$query}%");
        })->latest()->get();

        $categories = DB::table('blog_category')->get();
        $admin = User::first();

        return view('frontend.pages.blog.blog', [
            'data' => $blogs,
            'categories' => $categories,
            'admin' => $admin,
            'searchQuery' => $query,
        ]);
    }

    /**
     * Menampilkan Halaman Detail Blog
     * @param $id
     */
    public function BlogDetails($id)
    {
        $blog = blogModel::findOrFail($id);
        $categories = DB::table('blog_category')->get();
        $recent_blogs = blogModel::latest()->take(5)->get();
        $admin = User::first();

        return view('frontend.pages.blog.blog_details', compact('blog', 'categories', 'recent_blogs', 'admin'));
    }
}
