<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Vehículos</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; }
        table { border-collapse: collapse; width: 100%; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
        .success { color: green; }
        .btn { padding: 5px 12px; border: none; cursor: pointer; text-decoration: none; font-size: 14px; }
        .btn-nuevo { background: #2563eb; color: white; }
        .btn-editar { background: #f59e0b; color: white; }
        .btn-eliminar { background: #dc2626; color: white; }
    </style>
</head>
<body>
    <h1>Listado de Vehículos</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <a href="{{ route('vehiculos.create') }}" class="btn btn-nuevo">Nuevo Vehículo</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Placa</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Año</th>
            <th>Color</th>
            <th>Acciones</th>
        </tr>
        @forelse($vehiculos as $vehiculo)
            <tr>
                <td>{{ $vehiculo->id }}</td>
                <td>{{ $vehiculo->placa }}</td>
                <td>{{ $vehiculo->marca }}</td>
                <td>{{ $vehiculo->modelo }}</td>
                <td>{{ $vehiculo->anio }}</td>
                <td>{{ $vehiculo->color }}</td>
                <td>
                    <a href="{{ route('vehiculos.edit', $vehiculo) }}" class="btn btn-editar">Editar</a>
                    <form action="{{ route('vehiculos.destroy', $vehiculo) }}"
                          method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-eliminar"
                                onclick="return confirm('¿Eliminar este vehículo?')">
                            Eliminar
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No hay vehículos registrados</td>
            </tr>
        @endforelse
    </table>
</body>
</html>
