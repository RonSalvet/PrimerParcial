<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Vehículo</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 30px auto; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box; }
        .error { color: red; margin: 4px 0 0; font-size: 14px; }
        button { margin-top: 16px; padding: 8px 20px; background: #f59e0b; color: white; border: none; cursor: pointer; }
        a { display: inline-block; margin-top: 16px; }
    </style>
</head>
<body>
    <h1>Editar Vehículo</h1>

    <form action="{{ route('vehiculos.update', $vehiculo) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Placa:</label>
        <input type="text" name="placa" value="{{ old('placa', $vehiculo->placa) }}">
        @error('placa') <p class="error">{{ $message }}</p> @enderror

        <label>Marca:</label>
        <input type="text" name="marca" value="{{ old('marca', $vehiculo->marca) }}">
        @error('marca') <p class="error">{{ $message }}</p> @enderror

        <label>Modelo:</label>
        <input type="text" name="modelo" value="{{ old('modelo', $vehiculo->modelo) }}">
        @error('modelo') <p class="error">{{ $message }}</p> @enderror

        <label>Año:</label>
        <input type="number" name="anio" value="{{ old('anio', $vehiculo->anio) }}">
        @error('anio') <p class="error">{{ $message }}</p> @enderror

        <label>Color:</label>
        <input type="text" name="color" value="{{ old('color', $vehiculo->color) }}">
        @error('color') <p class="error">{{ $message }}</p> @enderror

        <button type="submit">Actualizar</button>
    </form>

    <a href="{{ route('vehiculos.index') }}">← Volver al listado</a>
</body>
</html>
