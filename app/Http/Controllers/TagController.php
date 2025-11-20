<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Tag;     

class TagController extends Controller
{
 public function search(Request $request)
{
    $q = $request->get('q', '');
    if ($q === '') return response()->json([]);

    $tags = Tag::where('name', 'like', $q.'%')
        ->limit(10)
        ->pluck('name');

    return response()->json($tags);
}


}
