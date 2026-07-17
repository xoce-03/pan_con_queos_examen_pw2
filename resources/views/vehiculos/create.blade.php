<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Vehículo</title>
</head>
<body>
    <h1>Registrar Nuevo Vehículo</h1>

    <form action="{{ route('vehiculos.store') }}" method="POST">
        @csrf
        
        <div>
            <label>Placa:</label><br>
            <input type="text" name="placa" value="{{ old('placa') }}">
            @error('placa')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Marca:</label><br>
            <input type="text" name="marca" value="{{ old('marca') }}">
            @error('marca')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Modelo:</label><br>
            <input type="text" name="modelo" value="{{ old('modelo') }}">
            @error('modelo')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Año:</label><br>
            <input type="number" name="anio" value="{{ old('anio') }}">
            @error('anio')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Color:</label><br>
            <input type="text" name="color" value="{{ old('color') }}">
            @error('color')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Kilometraje:</label><br>
            <input type="number" name="kilometraje" value="{{ old('kilometraje', 0) }}">
            @error('kilometraje')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <button type="submit">Guardar Vehículo</button>
        <a href="{{ route('vehiculos.index') }}">Cancelar</a>
    </form>
</body>
</html>
