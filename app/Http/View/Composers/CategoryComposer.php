<?php

namespace App\Http\View\Composers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryComposer
{
    public function compose(View $view)
    {
        $categories = Category::where('is_active', true)->whereNull('parent_id')->with('children')->get();
        $view->with('categories', $categories);
    }
}
