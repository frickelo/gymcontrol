<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Muestra el listado de productos
     */
    public function index()
    {
        // Obtener todos los productos de la base de datos
        $productos = Producto::all();

        // Retornar la vista 'productos.index' con la lista de productos
        return view('productos.index', compact('productos'));
    }

    /**
     * Muestra el formulario para crear un nuevo producto
     */
    public function create()
    {
        // Retornar la vista 'productos.create' para mostrar el formulario
        return view('productos.create');
    }

    /**
     * Guarda un nuevo producto en la base de datos
     */
   public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'precio' => 'required|integer|min:0',
        'stock'  => 'required|integer|min:0', // validamos stock
    ]);

    Producto::create($request->only(['nombre', 'precio', 'stock']));

    return redirect()->route('productos.index')
                     ->with('success', 'Producto creado correctamente.');
}


    /**
     * Muestra el formulario para editar un producto existente
     */
    public function edit($id)
    {
        // Buscar el producto por su ID
        $producto = Producto::findOrFail($id);

        // Retornar la vista 'productos.edit' con los datos del producto
        return view('productos.edit', compact('producto'));
    }

    /**
     * Actualiza un producto existente en la base de datos
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'precio' => 'required|integer|min:0',
        'stock'  => 'required|integer|min:0', // validamos stock
    ]);

    $producto = Producto::findOrFail($id);
    $producto->update($request->only(['nombre', 'precio', 'stock']));

    return redirect()->route('productos.index')
                     ->with('success', 'Producto actualizado correctamente.');
}

    /**
     * Elimina un producto de la base de datos
     */
    public function destroy($id)
    {
        // Buscar y eliminar el producto
        $producto = Producto::findOrFail($id);
        $producto->delete();

        // Redirigir con mensaje de éxito
        return redirect()->route('productos.index')
                         ->with('success', 'Producto eliminado correctamente.');
    }
}
