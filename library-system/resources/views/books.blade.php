@extends('layouts.main')
@section('title', 'Books')
@section('content')
<h2>Daftar Buku Perpustakaan</h2>

@php
$books = [
['judul' => 'Moby-Dick', 'penulis' => 'Herman Melville', 'tahun_terbit' => 1851],
['judul' => 'Harry Potter and the Philosopher’s Stone', 'penulis' => 'J.K. Rowling', 'tahun_terbit' => 1997],
['judul' => 'The Hobbit', 'penulis' => 'J.R.R. Tolkien', 'tahun_terbit' => 1937],
];
@endphp

<table border="1" cellpadding="8" cellspacing="0">
  <thead>
    <tr>
      <th>Judul</th>
      <th>Penulis</th>
      <th>Tahun Terbit</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($books as $book)
    <tr>
      <td>{{ $book['judul'] }}</td>
      <td>{{ $book['penulis'] }}</td>
      <td>{{ $book['tahun_terbit'] }}</td>
    </tr>
    @endforeach
  </tbody>
</table>

<p>Project ini dibuat sebagai latihan praktikum Laravel.</p>
@endsection