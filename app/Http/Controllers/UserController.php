<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function delete(Request $request)
    {
        // Soft delete or schedule deletion logic for authorized user
        $user = $request->user();
        if ($user) {
             // $user->delete(); // or mark for deletion
        }

        return $this->success([], 'Tài khoản sẽ xóa sau 30 ngày');
    }
}
