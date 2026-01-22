<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function report(Request $request)
    {
        $request->validate([
            'target' => 'required',
            'reason' => 'required'
        ]);

        // Logic to store report (stub)
        
        return $this->success([], 'Đã nhận báo cáo');
    }
}
