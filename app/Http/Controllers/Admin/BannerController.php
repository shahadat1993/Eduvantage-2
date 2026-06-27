<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\FileUploadService;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        return view('admin.banners.index', ['banners' => Banner::orderBy('type')->orderBy('order')->get()]);
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'subtitle'         => 'nullable|string|max:255',
            'description'      => 'nullable|string|max:500',
            'button_text'      => 'nullable|string|max:50',
            'button_link'      => 'nullable|string|max:255',
            'button_color'     => 'nullable|string|max:20',
            'type'             => 'required|in:hero,side,promo_1,promo_2',
            'background_color' => 'nullable|string|max:20',
            'text_color'       => 'nullable|string|max:20',
            'order'            => 'nullable|integer|min:0',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $data['image'] = FileUploadService::store($request->file('image'), 'banners');
        }

        Banner::create($data);

        return redirect()->route('admin.banners.index')->with('success', 'Banner created!');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'subtitle'         => 'nullable|string|max:255',
            'description'      => 'nullable|string|max:500',
            'button_text'      => 'nullable|string|max:50',
            'button_link'      => 'nullable|string|max:255',
            'button_color'     => 'nullable|string|max:20',
            'type'             => 'required|in:hero,side,promo_1,promo_2',
            'background_color' => 'nullable|string|max:20',
            'text_color'       => 'nullable|string|max:20',
            'order'            => 'nullable|integer|min:0',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            FileUploadService::delete($banner->image, 'banners');
            $data['image'] = FileUploadService::store($request->file('image'), 'banners');
        }

        $banner->update($data);

        return back()->with('success', 'Banner updated!');
    }

    public function destroy(Banner $banner)
    {
        FileUploadService::delete($banner->image, 'banners');
        $banner->delete();
        return redirect()->route('admin.banners.index')->with('success', 'Deleted!');
    }

    public function toggle(Banner $banner)
    {
        $banner->update(['is_active' => !$banner->is_active]);
        return back()->with('success', 'Updated!');
    }
}
