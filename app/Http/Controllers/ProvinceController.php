<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Province;
use App\Models\ProvinceMeta;

class ProvinceController extends Controller
{
    public function index(Request $request) {
        $provinces = Province::with('meta')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search . '%');
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.map.list', compact('provinces'));
    }

    public function add_meta(Request $request) {
        $request->validate([
            "meta_key"=> "required",
            "meta_description"=> "required",
            "province_id"=> "required",
        ]);

        $province = Province::findOrFail($request->province_id);

        $province->meta()->create([
            'meta_key' => $request->meta_key,
            'meta_description' => $request->meta_description,
        ]);

        return redirect()
            ->route('province.meta.index')
            ->with('success', 'Province metadata added successfully.');
    }

    public function edit_meta(Request $request, $id)
    {
        $request->validate([
            'meta_key' => 'required|string|max:255',
            'meta_description' => 'required|string',
            'province_id' => 'required|exists:provinces,id',
        ]);

        $province_meta = ProvinceMeta::where('id', $id)
            ->where('province_id', $request->province_id)
            ->firstOrFail();

        $province_meta->update([
            'meta_key' => $request->meta_key,
            'meta_description' => $request->meta_description,
        ]);

        return redirect()
            ->route('province.meta.index')
            ->with('success', 'Province metadata updated successfully.');
    }

    public function delete_meta($id)
    {
        $province_meta = ProvinceMeta::findOrFail($id);

        $province_meta->delete();

        return redirect()
            ->route('province.meta.index')
            ->with('success', 'Province metadata deleted successfully.');
    }

}
