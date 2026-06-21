<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductoController extends Controller
{
    /**
     * Listado de productos con filtro combinado (nombre o categoría)
     * y filtro por rango de fechas de carga.
     */
    public function index(Request $request): Response
    {
        $query = Producto::with('categoria');

        // Búsqueda combinada: el mismo campo de texto busca por
        // nombre de producto O por nombre de categoría.
        if ($request->filled('buscar')) {
            $termino = $request->input('buscar');

            $query->where(function ($q) use ($termino) {
                $q->where('nombre_producto', 'like', "%{$termino}%")
                  ->orWhereHas('categoria', function ($q2) use ($termino) {
                      $q2->where('nombre_categoria', 'like', "%{$termino}%");
                  });
            });
        }

        // Filtro por fecha de carga (desde / hasta)
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->input('fecha_desde'));
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->input('fecha_hasta'));
        }

        $productos = $query->orderBy('created_at', 'desc')->get();

        return Inertia::render('Productos/Index', [
            'productos' => $productos,
            'categorias' => Categoria::orderBy('nombre_categoria')->get(),
            'filtros' => $request->only(['buscar', 'fecha_desde', 'fecha_hasta']),
        ]);
    }

    public function store(ProductoRequest $request): RedirectResponse
    {
        Producto::create($request->validated());

        return redirect()->route('productos.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    public function update(ProductoRequest $request, Producto $producto): RedirectResponse
    {
        $producto->update($request->validated());

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto): RedirectResponse
    {
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
