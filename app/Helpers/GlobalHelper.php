<?php


use App\Models\Category;


// global use in category
if(!function_exists('getCategories')){
    function getCategories(){
        return Category::with('subCategory')->get();
    }
}

if(!function_exists('setSidebar')){
    function setSidebar(array $routes): ?String
    {
        foreach($routes as $route){
            if(request()->routeIs($route)){
                return "mm-active";
            }
        }

        return null;
    }
}



?>


