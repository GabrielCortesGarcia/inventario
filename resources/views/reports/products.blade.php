<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #ddd; padding: 6px; }
    th { background: #f5f5f5; }
  </style>
</head>
<body>
  <h2>Listado de productos</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th><th>Nombre</th><th>SKU</th><th>Categoría</th><th>Proveedor</th><th>Precio</th><th>Stock</th><th>Mín.</th>
      </tr>
    </thead>
    <tbody>
      @foreach($products as $p)
      <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->name }}</td>
        <td>{{ $p->sku }}</td>
        <td>{{ optional($p->category)->name }}</td>
        <td>{{ optional($p->supplier)->name }}</td>
        <td>{{ number_format($p->price,2) }}</td>
        <td>{{ $p->stock }}</td>
        <td>{{ $p->min_stock }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
