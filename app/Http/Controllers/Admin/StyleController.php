<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StyleController extends Controller
{
    public function index()
    {
        $styles = \Illuminate\Support\Facades\DB::table('app_styles')->get();
        return view('admin.styles.index', compact('styles'));
    }

    public function create()
    {
        return view('admin.styles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:app_styles,code',
            'properties' => 'required|json',
        ]);

        \Illuminate\Support\Facades\DB::table('app_styles')->insert([
            'code' => $data['code'],
            'properties' => $data['properties'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('styles.index')->with('success', 'Style created successfully');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $style = \Illuminate\Support\Facades\DB::table('app_styles')->where('id', $id)->first();
        if (!$style) abort(404);
        return view('admin.styles.edit', compact('style'));
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'properties' => 'required|json',
        ]);

        \Illuminate\Support\Facades\DB::table('app_styles')
            ->where('id', $id)
            ->update([
                'properties' => $data['properties'],
                'updated_at' => now(),
            ]);

        return redirect()->route('styles.index')->with('success', 'Style updated successfully');
    }

    public function destroy(string $id)
    {
        //
    }
}
