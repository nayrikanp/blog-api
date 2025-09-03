<?php

namespace Modules\Tag\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TagController extends Controller
{
    // حذف constructor اگر از middleware استفاده می‌کند
    // public function __construct()
    // {
    //     $this->middleware('auth:sanctum');
    // }
    
    public function index()
    {
        return response()->json(['message' => 'هایااااح']);
    }
    
    // سایر متدها...
}