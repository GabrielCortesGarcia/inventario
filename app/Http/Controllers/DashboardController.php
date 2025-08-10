<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\InventoryMovement;
use Carbon\Carbon;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $lowStock = Product::whereColumn('stock','<','min_stock')->count();
        $totalProducts = Product::count();

        $since = Carbon::now()->subDays(30);
        $ins = InventoryMovement::where('type','in')->where('created_at','>=',$since)->sum('quantity');
        $outs = InventoryMovement::where('type','out')->where('created_at','>=',$since)->sum('quantity');

        $top = InventoryMovement::selectRaw('product_id, SUM(CASE WHEN type="out" THEN quantity ELSE 0 END) as sold')
            ->where('created_at','>=',$since)
            ->groupBy('product_id')
            ->orderByDesc('sold')->with('product')->limit(5)->get();

        // Serie diaria últimos 14 días
        $days = collect(range(0,13))->map(fn($i)=>Carbon::now()->subDays(13-$i)->format('Y-m-d'));
        $seriesIn = [];$seriesOut=[];
        foreach($days as $d){
            $seriesIn[] = InventoryMovement::whereDate('created_at',$d)->where('type','in')->sum('quantity');
            $seriesOut[] = InventoryMovement::whereDate('created_at',$d)->where('type','out')->sum('quantity');
        }

        return Inertia::render('Dashboard', [
            'cards' => [
                'totalProducts' => $totalProducts,
                'lowStock' => $lowStock,
                'in30' => $ins,
                'out30' => $outs,
            ],
            'topProducts' => $top->map(fn($t)=>[ 'name'=>$t->product?->name, 'sold'=>(int)$t->sold ]),
            'chart' => [ 'labels'=>$days, 'in'=>$seriesIn, 'out'=>$seriesOut ],
        ]);
    }
}
