<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Vehículo</title>
</head>
<body>
    <h1>Editar Vehículo</h1>

    <form action="{{ route('vehiculos.update', $vehiculo->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div>
            <label>Placa:</label><br>
            <input type="text" name="placa" value="{{ old('placa', $vehiculo->placa) }}">
            @error('placa')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Marca:</label><br>
            <input type="text" name="marca" value="{{ old('marca', $vehiculo->marca) }}">
            @error('marca')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Modelo:</label><br>
            <input type="text" name="modelo" value="{{ old('modelo', $vehiculo->modelo) }}">
            @error('modelo')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Año:</label><br>
            <input type="number" name="anio" value="{{ old('anio', $vehiculo->anio) }}">
            @error('anio')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Color:</label><br>
            <input type="text" name="color" value="{{ old('color', $vehiculo->color) }}">
            @error('color')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Kilometraje:</label><br>
            <input type="number" name="kilometraje" value="{{ old('kilometraje', $vehiculo->kilometraje) }}">
            @error('kilometraje')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <button type="submit">Actualizar Vehículo</button>
        <a href="{{ route('vehiculos.index') }}">Cancelar</a>
    </form>
</body>
</html>
