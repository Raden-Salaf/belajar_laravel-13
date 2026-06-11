<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? '' }}</title>
</head>
<body>
    <h1 class="text-primary">Perhitungan Matematikaa</h1>
    <a href="{{route('penjumlahan')}}">Penjumlahan</a>
    <a href="{{route('pengurangan')}}">Pengurangan</a>
    <a href="{{route('perkalian')}}">Perkalian</a>
    <a href="{{route('pembagian')}}">Pembagian</a>
    <a href="{{url ()->previous()}}">Return</a>

    <main>
        @yield('content')
    </main>
</body>
</html>