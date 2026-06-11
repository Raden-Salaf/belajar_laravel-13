@extends('main')
@section('title', 'Penjumlahan')
@section('content')



    <br><br>
    <form action="{{ route('action-penjumlahan') }}" method="post">
        @csrf
        <label for="">Angka 1</label>
        <input type="text" name="angka1" placeholder="Masukkan angka pertama">
        +
        <label for="">Angka 2</label>
        <input type="text" name="angka2" placeholder="Masukkan angka kedua">

        <br><br>
        <button type="submit">Hitung</button>
    </form>
    <h1>Hasil: {{ $tambah }}</h1>

@endsection