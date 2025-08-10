<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function productsExcel()
    {
        $products = Product::with(['category','supplier'])->orderBy('name')->get();
        return Excel::download(new class($products) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings {
            public function __construct(public $rows){}
            public function collection(){
                return $this->rows->map(fn($p)=>[
                    $p->id,$p->name,$p->sku,optional($p->category)->name,optional($p->supplier)->name,$p->price,$p->stock,$p->min_stock
                ]);
            }
            public function headings(): array { return ['ID','Nombre','SKU','Categoría','Proveedor','Precio','Stock','Mín. Stock']; }
        }, 'productos.xlsx');
    }

    public function productsPdf()
    {
        $products = Product::with(['category','supplier'])->orderBy('name')->get();
        $pdf = Pdf::loadView('reports.products', compact('products'));
        return $pdf->download('productos.pdf');
    }

    public function movementsExcel()
    {
        $movs = InventoryMovement::with(['product','user'])->latest()->get();
        return Excel::download(new class($movs) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings {
            public function __construct(public $rows){}
            public function collection(){
                return $this->rows->map(fn($m)=>[
                    $m->id, $m->created_at, $m->type, $m->product->name, $m->quantity, $m->user->name, $m->notes
                ]);
            }
            public function headings(): array { return ['ID','Fecha','Tipo','Producto','Cantidad','Usuario','Notas']; }
        }, 'movimientos.xlsx');
    }
}
