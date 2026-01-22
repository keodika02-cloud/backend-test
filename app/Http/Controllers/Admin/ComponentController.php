<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AppComponent;
use Illuminate\Support\Facades\DB;

class ComponentController extends Controller
{
    public function index()
    {
        $components = AppComponent::orderBy('updated_at', 'desc')->get();
        return view('admin.components.index', compact('components'));
    }

    public function create()
    {
        // Get available Styles and Actions for the editor dropdowns
        $styles = DB::table('app_styles')->pluck('properties', 'code');
        // 'definition' column removed in Clean Slate. Use type/target.
        $actions = DB::table('app_actions')->select('code', 'type', 'target')->get();
        return view('admin.components.create', compact('styles', 'actions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:header,body,footer',
            'html_content' => 'nullable|string',
            'layout_json' => 'nullable|json',
            'style_token' => 'nullable|string',
            'data_source' => 'nullable|string',
        ]);

        AppComponent::create($data);

        return redirect()->route('components.index')->with('success', 'Component created successfully');
    }

    public function edit(string $id)
    {
        $component = AppComponent::findOrFail($id);
        $styles = DB::table('app_styles')->pluck('properties', 'code');
        $actions = DB::table('app_actions')->select('code', 'definition')->get();
        return view('admin.components.create', compact('component', 'styles', 'actions'));
    }

    public function update(Request $request, string $id)
    {
        $component = AppComponent::findOrFail($id);
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:header,body,footer',
            'html_content' => 'nullable|string',
            'layout_json' => 'nullable|json',
            'style_token' => 'nullable|string',
            'data_source' => 'nullable|string',
        ]);

        $component->update($data);

        return redirect()->route('components.index')->with('success', 'Component updated successfully');
    }

    public function destroy(string $id)
    {
        AppComponent::destroy($id);
        return redirect()->route('components.index')->with('success', 'Component deleted');
    }
}
