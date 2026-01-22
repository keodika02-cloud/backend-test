<?php

namespace App\Services\Layout;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class BlockEngine
{
    protected $styles = [];
    protected $actions = [];

    public function __construct()
    {
        // 1. Cache metadata to avoid N+1
        $this->styles = Cache::remember('all_styles_map', 60, function () {
            return DB::table('app_styles')->pluck('properties', 'code')->toArray();
        });

        $this->actions = Cache::remember('all_actions_map', 60, function () {
            return DB::table('app_actions')->get()->keyBy('code')->toArray();
        });
    }

    /**
     * Build the final ready-to-render layout from database config
     * @param array $rawLayout The flat array of blocks from app_screens
     * @return array Hydrated blocks
     */
    public function build(array $rawLayout)
    {
        // Safety check for empty or invalid layout
        if (empty($rawLayout)) {
            return [];
        }

        // Logic: Flat Map
        $hydrated = array_map(function ($block) {
            // Ensure block is array
            if (!is_array($block)) return $block;

            // 1. Hydrate Style
            if (isset($block['style_code']) && isset($this->styles[$block['style_code']])) {
                $rawStyle = $this->styles[$block['style_code']];
                // Decode if stored as JSON string in DB
                $styleProps = is_string($rawStyle) ? json_decode($rawStyle, true) : $rawStyle;
                $block['style'] = $styleProps ?: [];
            }

            // 2. Hydrate Action
            if (isset($block['action_code']) && isset($this->actions[$block['action_code']])) {
                $actionRaw = $this->actions[$block['action_code']];
                
                // Decode params if JSON string
                $params = $actionRaw->params;
                if (is_string($params)) {
                    $params = json_decode($params, true);
                }

                $block['action'] = [
                    'type' => $actionRaw->type,
                    'target' => $actionRaw->target,
                    'params' => $params ?: [],
                ];
            }

            return $block;
        }, $rawLayout);

        return $hydrated;
    }
}
