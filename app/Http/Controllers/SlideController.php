<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slide;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SlideController extends Controller
{
    public function getList()
    {
        $slides = Slide::paginate(10);
        return view('admin.slide.list', compact('slides'));
    }

    public function getAdd()
    {
        return view('admin.slide.add');
    }

    public function postAdd(Request $req)
    {
        $req->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'link' => 'nullable|string|max:100',
        ]);

        try {
            $slide = new Slide();
            $slide->link = $req->link ?? '';

            if ($req->hasFile('image')) {
                $file = $req->file('image');
                // Use a cleaner filename to avoid length issues
                $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $path = public_path('image/slide');
                
                if (!file_exists($path)) {
                    if (!mkdir($path, 0777, true)) {
                        throw new \Exception("Cannot create directory: $path");
                    }
                }

                $file->move($path, $filename);
                $slide->image = $filename;
            }

            $slide->save();
            return redirect()->route('admin.slide.list')->with('success', 'Thêm Slide thành công');
        } catch (\Throwable $e) {
            Log::error('Lỗi thêm slide: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return redirect()->back()->withErrors(['error' => 'Đã có lỗi xảy ra: ' . $e->getMessage()])->withInput();
        }
    }

    public function getEdit($id)
    {
        $slide = Slide::findOrFail($id);
        return view('admin.slide.edit', compact('slide'));
    }

    public function postEdit(Request $req, $id)
    {
        $slide = Slide::findOrFail($id);
        $slide->link = $req->link ? $req->link : '';

        if ($req->hasFile('image')) {
            // Delete old image
            $oldPath = public_path('image/slide/' . $slide->image);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }

            $file = $req->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('image/slide'), $filename);
            $slide->image = $filename;
        }

        $slide->save();
        return redirect()->route('admin.slide.list')->with('success', 'Cập nhật Slide thành công');
    }

    public function getDelete($id)
    {
        $slide = Slide::findOrFail($id);
        $oldPath = public_path('image/slide/' . $slide->image);
        if (File::exists($oldPath)) {
            File::delete($oldPath);
        }
        $slide->delete();
        return redirect()->back()->with('success', 'Xóa Slide thành công');
    }
}
