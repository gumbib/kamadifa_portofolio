<?php

namespace App\Http\Controllers;

use App\Http\Requests\passwordUpdateRequest;
use App\Http\Requests\profileUpdateRequest;
use App\Models\blogModel;
use App\Models\contactModel;
use App\Models\PortfolioCategory;
use App\Models\User;
use App\MyHelpers;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class adminController extends Controller
{
    /**
     * Show admin dashboard with summary stats.
     */
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalCategories = PortfolioCategory::count();
        $totalBlogPosts = blogModel::count();
        $totalMessages = contactModel::count();
        $recentMessages = contactModel::latest('id')->take(5)->get();
        $allUsers = User::all(['id', 'username', 'name', 'email']);

        return view('admin.index', compact(
            'totalUsers',
            'totalCategories',
            'totalBlogPosts',
            'totalMessages',
            'recentMessages',
            'allUsers'
        ));
    }

    /**
     * @param UploadedFile $image
     * @return string
     */
    private function uploadImage(UploadedFile $image): string{
        return MyHelpers::uploadFile($image, public_path('uploads/images/admin_profile'));
    }

    /**
     * @return User
     */
    private function getAuthData() : User{
        $authId = Auth::user()->id;
        $authData = User::find($authId);
        return $authData;
    }

    /**
     * @param profileUpdateRequest $request
     * @return Response
     */
    public function profileUpdate(profileUpdateRequest $request){
        $request->validated();
        $data = $this->getAuthData();
        $data->name = $request->name;
        $data->email = $request->email;

        // moving the image to the uploads directory
        if ($request->file('image')){
            $imgName = MyHelpers::uploadImage($request->file('image'), 'uploads/images/admin_profile');
            $data->image = $imgName;
        }

        $data->save();

        return response(['msg' => 'Profile is Updated Successfully'], 200);
    }

    /**
     * @param passwordUpdateRequest $request
     * @return Response
     */
    public function passwordUpdate(passwordUpdateRequest $request){
        $data = $request->validated();

        if(Hash::check($data['old-password'], Auth::user()->getAuthPassword())){
            $user = User::find(Auth::id());
            $user->password = Hash::make($data['new-password']);
            $user->save();
            return response(['msg' => 'Password is updated.'], 200);
        }else{
            return response(['msg' => 'Current password is wrong.'], 400);
        }

    }

    /**
     * Search across dashboard data (messages & blog posts).
     */
    public function search(Request $request)
    {
        $query = $request->input('q', '');

        $messages = collect();
        $blogs = collect();

        if ($query) {
            $messages = contactModel::where('sender_name', 'LIKE', "%{$query}%")
                ->orWhere('sender_email', 'LIKE', "%{$query}%")
                ->orWhere('subject', 'LIKE', "%{$query}%")
                ->orWhere('message', 'LIKE', "%{$query}%")
                ->latest('id')->get();

            $blogs = blogModel::where('title', 'LIKE', "%{$query}%")
                ->orWhere('post_description', 'LIKE', "%{$query}%")
                ->latest()->get();
        }

        return view('admin.search_results', compact('query', 'messages', 'blogs'));
    }
}
