<?php

namespace App\Services\Layout;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class LayoutHydrator
{
    protected $styles = [];
    protected $actions = [];

    public function __construct()
    {
        // Cache Styles and Actions to avoid N+1 queries during recursion
        $this->styles = Cache::remember('all_styles_map', 60, function () {
            return DB::table('app_styles')->pluck('properties', 'code')->toArray();
        });

        $this->actions = Cache::remember('all_actions_map', 60, function () {
            return DB::table('app_actions')->get()->keyBy('code')->toArray();
        });
    }

    /**
     * Main entry point to hydrate a screen layout
     * Refactored for Prompt 6: Block Library Model (Flat List)
     */
    public function hydrate($layoutConfig)
    {
        if (is_string($layoutConfig)) {
            $layoutConfig = json_decode($layoutConfig, true);
        }

        // Ensure it's a list (array of blocks)
        if (!$layoutConfig || !is_array($layoutConfig)) {
            return [];
        }

        // If it's a legacy tree (has 'type' -> CONTAINER at root), wrap it or treat children as blocks?
        // Prompt says "Think of layout_config as a flat array". 
        // If current data is object, let's look for 'children' or wrap it.
        // For strict adherence to "Flat Array":
        $blocks = isset($layoutConfig['children']) ? $layoutConfig['children'] : (isset($layoutConfig[0]) ? $layoutConfig : [$layoutConfig]);

        return $this->buildPage($blocks);
    }

    /**
     * Prompt 6: buildPage($blocks) - Flat Loop Logic
     */
    protected function buildPage(array $blocks)
    {
        $hydratedBlocks = [];

        foreach ($blocks as $block) {
            if (!is_array($block)) continue;
            
            // 1. Hydrate Style
            if (isset($block['style_code']) && isset($this->styles[$block['style_code']])) {
                $styleProps = json_decode($this->styles[$block['style_code']], true);
                $block['style'] = $styleProps ?: [];
            }

            // 2. Hydrate Action
            if (isset($block['action_code']) && isset($this->actions[$block['action_code']])) {
                $actionDef = $this->actions[$block['action_code']];
                $defMixed = json_decode($actionDef->definition, true);
                $block['action'] = [
                    'type' => $defMixed['type'] ?? 'UNKNOWN',
                    'target' => $defMixed['target'] ?? null,
                    'params' => $defMixed['params'] ?? [],
                ];
            }
            
            // Legacy support: If block HAS children (recursively), we can still hydrate them for internal complexity
            // but the main architecture is now flat.
            if (isset($block['children']) && is_array($block['children'])) {
                $block['children'] = $this->buildPage($block['children']);
            }

            $hydratedBlocks[] = $block;
        }

        return $hydratedBlocks;
    }
}
