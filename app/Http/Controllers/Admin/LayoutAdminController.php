<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AppScreen;
use App\Models\AppStyle;
use App\Models\AppAction;

class LayoutAdminController extends Controller
{
    // API for Builder to fetch resources
    public function getResources()
    {
        return response()->json([
            'styles' => AppStyle::all()->pluck('code'), // Just codes or full object? Prompt says "get list"
            'actions' => AppAction::all()->pluck('code'),
        ]);
    }

    // Update Layout Config
    public function updateLayout(Request $request, $screenId)
    {
        $screen = AppScreen::findOrFail($screenId);
        
        $validated = $request->validate([
            'blocks' => 'required|array', // The flat block list
        ]);

        $screen->layout_config = $validated['blocks'];
        $screen->save();

        return response()->json(['message' => 'Layout updated successfully']);
    }

    // Serve the Builder View (if separate) or reuse ScreenController edit
    // ...
}
