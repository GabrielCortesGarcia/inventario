<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\InventoryMovement;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class InventoryMovementController extends Controller
{
    public function index(){
        $movs = InventoryMovement::with(['product','user'])->latest()->paginate(15);
        return Inertia::render('Inventory/Index', ['movements'=>$movs]);
    }

    public function store(Request $r){
        $data = $r->validate([
            'product_id'=>'required|exists:products,id',
            'type'=>'required|in:in,out',
            'quantity'=>'required|integer|min:1',
            'notes'=>'nullable'
        ]);
        DB::transaction(function() use ($data, $r){
            $movement = InventoryMovement::create($data + ['user_id'=>$r->user()->id]);
            $product = Product::lockForUpdate()->find($data['product_id']);
            $product->stock += $data['type']==='in' ? $data['quantity'] : -$data['quantity'];
            if ($product->stock < 0) abort(422, 'Stock insuficiente');
            $product->save();
        });
        return back()->with('success','Movimiento registrado');
    }
}
