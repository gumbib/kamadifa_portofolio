<?php

namespace App\Http\Controllers;

use App\Http\Requests\awardRequest;
use App\Models\AwardModel;
use App\MyHelpers;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class awardController extends Controller
{
    // =========================================================
    // FUNGSI UNTUK BACKEND (ADMIN DASHBOARD)
    // =========================================================

    /**
     * Membuat penghargaan baru
     */
    public function awardCreate(awardRequest $request)
    {
        $data = $request->validated();

        $requestHasImage = $request->file('image');
        if ($requestHasImage) {
            $imgName = MyHelpers::uploadImage($request->file('image'), 'uploads/images/awards');
            $data['image'] = $imgName;
        }

        $award = AwardModel::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'award_date' => $data['award_date'] ?? null,
            'image' => $data['image'] ?? null,
        ]);

        if ($award) {
            return response(['msg' => 'Penghargaan berhasil ditambahkan.']);
        }

        toastr()->error('Gagal menambahkan penghargaan, coba lagi.');
        return redirect()->route('award-add');
    }

    /**
     * Menghapus penghargaan
     */
    public function awardRemove(Request $request)
    {
        try {
            $award = AwardModel::findOrFail($request->get('id'));
            if ($award->delete()) {
                $this->deleteImageFromStorage($award->image);
            }
            return response(['msg' => 'Penghargaan berhasil dihapus.'], 200);
        } catch (ModelNotFoundException $exception) {
            return redirect()->route('award-show');
        }
    }

    /**
     * Menampilkan form edit penghargaan
     */
    public function awardEdit($id)
    {
        try {
            $data = AwardModel::findOrFail($id);
            return view('admin.award.award_edit', ['data' => $data]);
        } catch (ModelNotFoundException $exception) {
            return redirect()->route('award-show');
        }
    }

    /**
     * Update penghargaan
     */
    public function awardUpdate(awardRequest $request)
    {
        $data = $request->validated();

        $requestHasImage = $request->file('image');
        if ($requestHasImage) {
            $imgName = MyHelpers::uploadImage($request->file('image'), 'uploads/images/awards');
            $data['image'] = $imgName;
        }

        $dataToBeUpdated = [
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'award_date' => $data['award_date'] ?? null,
        ];

        if ($requestHasImage) {
            $dataToBeUpdated['image'] = $data['image'];
        }

        try {
            $award = AwardModel::findOrFail($request->get('id'))->update($dataToBeUpdated);
        } catch (ModelNotFoundException $exp) {
            toastr()->error('Gagal memperbarui penghargaan.');
            return redirect()->route('award-show');
        }

        if ($award) {
            return response(['msg' => 'Penghargaan berhasil diperbarui.']);
        }

        toastr()->error('Gagal memperbarui penghargaan, coba lagi.');
        return redirect()->route('award-edit', $data['id']);
    }

    /**
     * Menghapus gambar dari storage
     */
    private function deleteImageFromStorage($image)
    {
        if (empty($image)) return;
        $imagePath = public_path('uploads/images/awards/') . $image;
        try {
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        } catch (\Exception $exception) {
            // log that exception
        }
    }

    // =========================================================
    // FUNGSI UNTUK FRONTEND (HALAMAN DEPAN)
    // =========================================================

    /**
     * Menampilkan Halaman List Semua Penghargaan
     */
    public function HomeAward()
    {
        $awards = AwardModel::latest()->get();

        return view('frontend.pages.awards', [
            'data' => $awards
        ]);
    }
}
