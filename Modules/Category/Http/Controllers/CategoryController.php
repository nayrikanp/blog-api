<?php

namespace Modules\Category\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CategoryController extends Controller
{
    // حذف constructor اگر از middleware استفاده می‌کند
    // public function __construct()
    // {
    //     $this->middleware('auth:sanctum');
    // }
    
    public function index()
    {
        return response()->json(['message' => 'ویرانم ولی میرانم']);
    }
    
    // سایر متدها...
}