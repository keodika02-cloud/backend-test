<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ScreenController extends Controller
{
    public function index()
    {
        $screens = \Illuminate\Support\Facades\DB::table('app_screens')->get();
        return view('admin.screens.index', compact('screens'));
    }

    public function create()
    {
        return view('admin.screens.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:app_screens,code',
            'status' => 'required|in:draft,published',
        ]);

        $id = \Illuminate\Support\Facades\DB::table('app_screens')->insertGetId([
            'title' => $data['title'],
            'code' => $data['code'],
            'layout_config' => json_encode([]), // Empty layout initially
            'status' => $data['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('screens.edit', $id)->with('success', 'Screen created! Start building.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        // Use Model to get automatic casting of layout_config to array
        $screen = \App\Models\AppScreen::findOrFail($id);
        
        // Fetch all styles for live preview mapping
        $styles = \Illuminate\Support\Facades\DB::table('app_styles')->pluck('properties', 'code');
        
        // Fetch all actions for dropdown
        // Clean Slate: Use type + target instead of definition
        $actions = \Illuminate\Support\Facades\DB::table('app_actions')
            ->select('code', \Illuminate\Support\Facades\DB::raw("CONCAT(type, ' -> ', IFNULL(target,'')) as label"))
            ->pluck('label', 'code');

        return view('admin.screens.edit', compact('screen', 'styles', 'actions'));
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'title' => 'nullable|string',
            'layout_config' => 'required', // json string from form
        ]);

        $screen = \App\Models\AppScreen::findOrFail($id);
        
        // Decode JSON string from form to array for Eloquent
        $config = is_string($data['layout_config']) ? json_decode($data['layout_config'], true) : $data['layout_config'];
        
        $metadata = $request->input('metadata');
        if(is_string($metadata)) $metadata = json_decode($metadata, true);

        $screen->update([
            'layout_config' => $config,
            'metadata' => $metadata,
            'title' => $data['title'] ?? $screen->title,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Screen updated successfully');
    }

    public function duplicate(string $id)
    {
        $original = \App\Models\AppScreen::findOrFail($id);
        
        $new = $original->replicate();
        $new->title = $original->title . ' (Copy)';
        $new->code = $original->code . '_copy_' . time(); // Ensure unique code
        $new->status = 'draft';
        $new->created_at = now();
        $new->updated_at = now();
        $new->save();

        return redirect()->route('screens.index')->with('success', 'Đã nhân bản màn hình thành công! Bạn có thể chỉnh sửa bản copy này cho dịp lễ/sự kiện.');
    }

    public function publish(Request $request, string $id)
    {
        $screen = \App\Models\AppScreen::findOrFail($id);
        
        // Target code (e.g., 'home') to active this screen as
        $targetCode = $request->input('target_code'); 
        
        if(!$targetCode) return redirect()->back()->with('error', 'Chưa nhập mã mục tiêu');

        // Check if conflict
        if ($screen->code !== $targetCode) {
            $conflict = \App\Models\AppScreen::where('code', $targetCode)->first();
            if ($conflict) {
                // Rename conflict to backup
                $midCode = $targetCode . '_backup_' . time();
                $conflict->code = $midCode;
                $conflict->status = 'archived';
                $conflict->save();
            }

            // Update current
            $screen->code = $targetCode;
        }

        $screen->status = 'published';
        $screen->save();

        return redirect()->back()->with('success', "Đã kích hoạt giao diện này thành '$targetCode' cho Mobile App!");
    }

    public function destroy(string $id)
    {
        //
    }
}
