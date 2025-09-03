<?php

namespace Modules\Post\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PostController extends Controller
{
    // حذف constructor اگر از middleware استفاده می‌کند
    // public function __construct()
    // {
    //     $this->middleware('auth:sanctum');
    // }
    
    public function index()
    {
        return response()->json(['message' => 'سلام بهونه قشنگ من ']);
    }
    
    // سایر متدها...
}