<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class MypageController extends Controller
{
    public function index(): View
    {
        return view('user.mypage.index', [
            'user' => auth()->user(),
        ]);
    }
}
