<!doctype html>
<html lang="en">
<head>
    <title>Products Datails</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />

    <!-- Bootstrap CSS v5.2.1 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous"
    />
</head>

<body>
<header>
    <!-- place navbar here -->
</header>
<main></main>
div.container
    <h1 class="text-success">Clientes Details</h1>
    <a href="{{ route('clientes.index') }}" class="btn btn-primary">View Clientes</a>
    <div class="card mt-4">
        <div class="card-header">
            Cliente ID: {{ $cliente->id }}
        </div>
        <div class="card-body">
            <h5 class="card-title">Nombre: {{ $cliente->nombre }}</h5>
            <p class="card-text"><strong>DNI:</strong> {{ $cliente->dni }}</p>
            <p class="card-text"><strong>Correo:</strong> {{ $cliente->correo }}</p>
            <p class="card-text"><strong>Teléfono:</strong> {{ $cliente->telefono }}</p>
            <p class="card-text"><strong>Dirección:</strong> {{ $cliente->direccion }}</p>
            <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-warning">Editar</a>
            <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Eliminar</button>
            </form>
        </div>
    </div>
</div>
<!-- Bootstrap JavaScript Libraries -->
<script
    src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"
    integrity="sha384-oBqDVmMz9n6Z94W2N7Y+KLAqI5QQ1f2dkz8e3MoK7ZeZDyx"
    crossorigin="anonymous"
></script>
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
    integrity="sha384-cuYeSxntonz0PPNlHhBsD0e9qC3r/5LZpkaEXe+QH3u7hZrE9z6jIW3"
    crossorigin="anonymous"
></script>
</body>
</html>

