<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use Inertia\Inertia;

class SupplierController extends Controller
{
    public function index(){
        return Inertia::render('Suppliers/Index',[ 'suppliers'=>Supplier::orderBy('name')->paginate(10) ]);
    }
    public function store(Request $r){
        $data=$r->validate(['name'=>'required','email'=>'nullable|email','phone'=>'nullable','address'=>'nullable']);
        Supplier::create($data); return back()->with('success','Proveedor creado');
    }
    public function update(Request $r, Supplier $supplier){
        $data=$r->validate(['name'=>'required','email'=>'nullable|email','phone'=>'nullable','address'=>'nullable']);
        $supplier->update($data); return back()->with('success','Proveedor actualizado');
    }
    public function destroy(Supplier $supplier){ $supplier->delete(); return back()->with('success','Proveedor eliminado'); }
}
