<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ListController extends Controller
{
    public function index()
    {
        $lists = \App\Models\AppList::orderBy('created_at', 'desc')->get();
        return view('admin.lists.index', compact('lists'));
    }

    public function create()
    {
        return view('admin.lists.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|unique:app_lists,code|uppercase',
            'name' => 'required',
            'items' => 'nullable|json' // items will be submitted as JSON string
        ]);

        \App\Models\AppList::create([
            'code' => $data['code'],
            'name' => $data['name'],
            'type' => 'static',
            'items' => isset($data['items']) ? json_decode($data['items'], true) : []
        ]);

        return redirect()->route('lists.index')->with('success', 'Data Source created!');
    }

    public function edit(string $id)
    {
        $list = \App\Models\AppList::findOrFail($id);
        return view('admin.lists.edit', compact('list'));
    }

    public function update(Request $request, string $id)
    {
        $list = \App\Models\AppList::findOrFail($id);
        $data = $request->validate([
            'name' => 'required',
            'items' => 'nullable|json'
        ]);

        $list->update([
            'name' => $data['name'],
            'items' => isset($data['items']) ? json_decode($data['items'], true) : []
        ]);

        return redirect()->route('lists.index')->with('success', 'Data Source updated!');
    }
    
    public function destroy(string $id)
    {
        \App\Models\AppList::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Deleted successfully');
    }
}
