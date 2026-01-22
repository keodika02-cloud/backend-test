<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Actions\CheckInAction;

class ActionController extends Controller
{
    protected $actions = [
        'CHECKIN' => CheckInAction::class,
        'REQUEST_LEAVE' => \App\Services\Actions\RequestLeaveAction::class,
    ];

    public function handle(Request $request)
    {
        $cmd = $request->input('cmd');
        $data = $request->input('data', []);

        if (!$cmd || !isset($this->actions[$cmd])) {
            return $this->fail("Command [$cmd] not supported", 400);
        }

        try {
            $actionClass = $this->actions[$cmd];
            $action = new $actionClass();
            $result = $action->handle($data);
            
            return $this->success($result, 'Action processed successfully');
        } catch (\Throwable $e) {
            return $this->fail('Execution Error: ' . $e->getMessage(), 500, ['trace' => $e->getTraceAsString()]);
        }
    }
}
