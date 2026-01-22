<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ActionController extends Controller
{
    public function index()
    {
        $actions = \Illuminate\Support\Facades\DB::table('app_actions')->get();
        return view('admin.actions.index', compact('actions'));
    }

    public function create()
    {
        return view('admin.actions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:app_actions,code',
            'type' => 'required|string',
            'target' => 'nullable|string',
            'params' => 'nullable|json',
        ]);

        \Illuminate\Support\Facades\DB::table('app_actions')->insert([
            'code' => $data['code'],
            'type' => $data['type'],
            'target' => $data['target'],
            'params' => $data['params'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('actions.index')->with('success', 'Action created successfully');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $action = \Illuminate\Support\Facades\DB::table('app_actions')->where('id', $id)->first();
        if (!$action) abort(404);
        return view('admin.actions.edit', compact('action'));
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'type' => 'required|string',
            'target' => 'nullable|string',
            'params' => 'nullable|json',
        ]);

        \Illuminate\Support\Facades\DB::table('app_actions')
            ->where('id', $id)
            ->update([
                'type' => $data['type'],
                'target' => $data['target'],
                'params' => $data['params'],
                'updated_at' => now(),
            ]);

        return redirect()->route('actions.index')->with('success', 'Action updated successfully');
    }

    public function destroy(string $id)
    {
        //
    }
}
