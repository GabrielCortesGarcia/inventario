<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Inertia\Inertia;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['q','category_id','stock']);
        $query = Product::with(['category','supplier'])
            ->when($filters['q'] ?? null, fn($q,$v)=>$q->where('name','like',"%$v%")
                ->orWhere('sku','like',"%$v%"))
            ->when($filters['category_id'] ?? null, fn($q,$v)=>$q->where('category_id',$v))
            ->when(isset($filters['stock']) && $filters['stock'] !== '', function($q) use ($filters){
                if ($filters['stock'] === 'low') $q->whereColumn('stock','<','min_stock');
                if ($filters['stock'] === 'zero') $q->where('stock','<=',0);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Products/Index', [
            'products' => $query,
            'categories' => Category::orderBy('name')->get(['id','name']),
            'suppliers' => Supplier::orderBy('name')->get(['id','name']),
            'filters' => $filters,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Products/Form', [
            'categories' => Category::orderBy('name')->get(['id','name']),
            'suppliers' => Supplier::orderBy('name')->get(['id','name']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $data = $request->validate([
            'name'=>'required','sku'=>'required|unique:products,sku',
            'category_id'=>'required|exists:categories,id',
            'supplier_id'=>'nullable|exists:suppliers,id',
            'price'=>'required|numeric','stock'=>'required|integer','min_stock'=>'nullable|integer'
        ]);
        Product::create($data);
        return redirect()->route('products.index')->with('success','Producto creado');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return Inertia::render('Products/Form', [
            'product' => $product->load(['category','supplier']),
            'categories' => Category::orderBy('name')->get(['id','name']),
            'suppliers' => Supplier::orderBy('name')->get(['id','name']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'=>'required','sku'=>'required|unique:products,sku,'.$product->id,
            'category_id'=>'required|exists:categories,id',
            'supplier_id'=>'nullable|exists:suppliers,id',
            'price'=>'required|numeric','stock'=>'required|integer','min_stock'=>'nullable|integer'
        ]);
        $product->update($data);
        return redirect()->route('products.index')->with('success','Producto actualizado');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->back()->with('success','Producto eliminado');
    }
    

}
