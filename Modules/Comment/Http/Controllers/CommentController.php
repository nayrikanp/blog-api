<?php

namespace Modules\Comment\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

class CommentController extends Controller
{
    public function index()
    {
        return response()->json(['message' => 'عیسی داداشم چطوری']);
    }
    
    // سایر متدها...
}