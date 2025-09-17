@extends('layouts.app')

@section('content')
    <!-- Encabezado de página -->
    <h1 class="h3 mb-4 text-gray-800">Crear producto</h1>

    {{-- Mostrar errores de validación --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Card de formulario --}}
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('productos.store') }}" method="POST">
                @csrf

                {{-- Campo: Nombre --}}
                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" class="form-control" name="nombre" value="{{ old('nombre') }}" required>
                </div>

                {{-- Campo: Precio --}}
                <div class="form-group">
                    <label for="precio">Precio</label>
                    <input type="number" class="form-control" name="precio" value="{{ old('precio') }}" required>
                </div>

                {{-- Campo: Stock --}}
                <div class="form-group">
                    <label for="stock">Stock</label>
                    <input type="number" class="form-control" name="stock" value="{{ old('stock') }}" required>
                </div>

                {{-- Botones --}}
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
