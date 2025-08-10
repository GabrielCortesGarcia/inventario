<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index(){
        return Inertia::render('Categories/Index',[ 'categories'=>Category::orderBy('name')->paginate(10) ]);
    }
    public function store(Request $r){
        $data=$r->validate(['name'=>'required|unique:categories,name']);
        Category::create($data); return back()->with('success','Categoría creada');
    }
    public function update(Request $r, Category $category){
        $data=$r->validate(['name'=>'required|unique:categories,name,'.$category->id]);
        $category->update($data); return back()->with('success','Categoría actualizada');
    }
    public function destroy(Category $category){ $category->delete(); return back()->with('success','Categoría eliminada'); }
}
