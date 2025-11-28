<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MaterialController extends Controller
{
    // Materials management removed — keep stub to avoid fatal errors if route exists.
    public function __call($method, $args)
    {
        abort(404);
    }
}
