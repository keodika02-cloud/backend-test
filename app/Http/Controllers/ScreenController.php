<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AppScreen;
use App\Services\Layout\BlockEngine;

class ScreenController extends Controller
{
    protected $blockEngine;

    public function __construct(BlockEngine $blockEngine)
    {
        $this->blockEngine = $blockEngine;
    }

    public function show($code)
    {
        // Fetch screen by code
        // Handle DASHBOARD alias
        if (strtoupper($code) === 'DASHBOARD') {
            $code = 'home';
        }

        $screen = AppScreen::where('code', $code)->first();

        // Safe fallback to 'home' if specific screen missing? 
        // No, strict 404 is better for debugging other screens. But 'home' is special.
        if (!$screen && strtolower($code) === 'home') {
             // If literally no home screen exists, return 404
             return $this->fail('Screen not found', 404);
        }
        
        if (!$screen) {
            // Try case-insensitive lookup
             $screen = AppScreen::whereRaw('LOWER(code) = ?', [strtolower($code)])->first();
             if(!$screen) return $this->fail('Screen not found: ' . $code, 404);
        }

        // Use Block Engine (Hydration)
        // Ensure layout_config is array
        $rawLayout = $screen->layout_config; 
        
        // 1. If it's a JSON string, decode it
        if(is_string($rawLayout)) $rawLayout = json_decode($rawLayout, true);

        // 2. If it's an array with a single string element (Double encoding artifact), decode that
        if(is_array($rawLayout) && count($rawLayout) === 1 && is_string($rawLayout[0])) {
            $decoded = json_decode($rawLayout[0], true);
            if(is_array($decoded)) $rawLayout = $decoded;
        }

        if(!is_array($rawLayout)) $rawLayout = [];

        $hydratedBlocks = $this->blockEngine->build($rawLayout);

        $data = [
            'id' => $screen->code,
            'title' => $screen->title,
            'options' => $screen->metadata ?? [], // Header/Footer config
            'blocks' => $hydratedBlocks,
        ];

        return $this->success($data, 'Success');
    }
}
