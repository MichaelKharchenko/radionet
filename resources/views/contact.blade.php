@extends('layouts.app')

@section('title', 'Контакти')

@section('content')

    <h1>Зворотний зв'язок</h1>

    <p>Надішліть пропозиції або запитання щодо системи RadioNet.</p>

    <form action="{{ route('contact.store') }}" method="POST" novalidate>

        @csrf

        <p>
            <label for="name">Ваше ім'я:</label><br>

            <input type="text" id="name" name="name"
                   value="{{ old('name') }}">

            @error('name')
                <br>
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="email">Електронна пошта:</label><br>

            <input type="email" id="email" name="email"
                   value="{{ old('email') }}">

            @error('email')
                <br>
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="message">Повідомлення:</label><br>

            <textarea id="message" name="message"
                      rows="6" cols="50">{{ old('message') }}</textarea>

            @error('message')
                <br>
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">Надіслати</button>

    </form>

@endsection