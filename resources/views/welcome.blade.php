<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>E-commerce</title>
</head>
<body>
    <h1>Bienvenido a nuestro E-commerce</h1>
    @php
        echo 'hello por php';
    @endphp

    <h1>Lista de productos</h1>
    <ul>
        @foreach($products as $product)
            <li>{{ $product }}</li>
        @endforeach
    </ul>
    {{-- Ciclo for --}}
{{--
    @for($i=0; $i < 10; $i++)
        <p>Producto {{$i}}</p>   --}}
         {{-- Ciclo if condicional  --}}
         {{--
        @if ($i==3)
            <h2>Te hemos encontrado {{$i}}</h2>
        @endif
    @endfor
    --}}

</body>
</html>
