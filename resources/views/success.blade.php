@extends('layouts.app')

@section('title', 'Підтвердження')

@section('content')

    <h1>Дякуємо за звернення!</h1>

    <p>{{ session('name') }}, вашу форму успішно оброблено.</p>

    <p>
        <a href="{{ route('contact') }}">Повернутися до форми</a>
    </p>

    <p>
        <a href="{{ url('/') }}">На головну сторінку</a>
    </p>

@endsection