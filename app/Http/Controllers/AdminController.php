<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * عرض لوحة التحكم الرئيسية للمشرف.
     */
    public function dashboard()
    {
        return view('dashboard.index');
    }
}
