<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class AdminController extends Controller
{
    public function add_category()
    {
        return view('admin.add_category');
    }

    public function post_add_category(Request $request)
    {
        $category = new Category();

        $category->category_name = $request->category_name;

        $category->save();

        return redirect()->back();
    }
}
