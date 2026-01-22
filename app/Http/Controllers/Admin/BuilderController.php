<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BuilderController extends Controller
{
    public function index($id)
    {
        // Redirect to the new Visual Builder (ScreenController@edit)
        // This prevents "Undefined property: layout" errors and unifies the experience.
        return redirect()->route('screens.edit', $id);
    }

    public function update(Request $request, $id)
    {
        // Validate JSON
        $data = $request->validate([
            'layout' => 'required|json',
        ]);

        // Update DB
        DB::table('app_screens')
            ->where('id', $id)
            ->update([
                'layout_config' => $data['layout'], // Column is layout_config
                'updated_at' => now(),
            ]);

        return response()->json(['success' => true, 'message' => 'Layout saved successfully!']);
    }
}
