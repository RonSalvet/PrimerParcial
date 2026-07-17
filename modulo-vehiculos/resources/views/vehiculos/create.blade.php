<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Vehículo</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 30px auto; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box; }
        .error { color: red; margin: 4px 0 0; font-size: 14px; }
        button { margin-top: 16px; padding: 8px 20px; background: #2563eb; color: white; border: none; cursor: pointer; }
        a { display: inline-block; margin-top: 16px; }
    </style>
</head>
<body>
    <h1>Registrar Vehículo</h1>

    <form action="{{ route('vehiculos.store') }}" method="POST">
        @csrf

        <label>Placa:</label>
        <input type="text" name="placa" value="{{ old('placa') }}">
        @error('placa') <p class="error">{{ $message }}</p> @enderror

        <label>Marca:</label>
        <input type="text" name="marca" value="{{ old('marca') }}">
        @error('marca') <p class="error">{{ $message }}</p> @enderror

        <label>Modelo:</label>
        <input type="text" name="modelo" value="{{ old('modelo') }}">
        @error('modelo') <p class="error">{{ $message }}</p> @enderror

        <label>Año:</label>
        <input type="number" name="anio" value="{{ old('anio') }}">
        @error('anio') <p class="error">{{ $message }}</p> @enderror

        <label>Color:</label>
        <input type="text" name="color" value="{{ old('color') }}">
        @error('color') <p class="error">{{ $message }}</p> @enderror

        <button type="submit">Guardar</button>
    </form>

    <a href="{{ route('vehiculos.index') }}">← Volver al listado</a>
</body>
</html>
