<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::latest()->get();
        return view('assets.index', compact('assets'));
    }

    public function create()
    {
        return view('assets.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'asset_code' => 'required|unique:assets,asset_code',
            'asset_name' => 'required',
            'category'   => 'required',
            'location'   => 'required',
        ]);

        Asset::create($request->all());

        return redirect()->route('assets.index')
            ->with('success', 'Asset berhasil ditambahkan');
    }
    
    public function show(Asset $asset)
    {
    return view('assets.show', compact('asset'));
    }

    public function print(Asset $asset)
    {
    return view('assets.print', compact('asset'));
    }

}
