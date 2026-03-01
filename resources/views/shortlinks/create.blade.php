@extends('layouts.app')

@section('title', 'URL Shortener')

@section('content')

    <h1>URL Shortener</h1>

    @if ($errors->any())
        <div class="red">
            {{ $errors->first('url') }}
            {{ $errors->first('email') }}
        </div>
    @endif

    <form class="mt-20" method="POST" action="{{ route('shortlinks.store') }}">
        @csrf
        <input
            type="text"
            name="url"
            class="long"
            placeholder="Enter long URL"
            value="{{ old('url') }}"
        >
        <button type="submit">Shorten</button>
    </form>

    @if (session('short_url'))
        <div class="mt-20">
            <strong>Short URL:</strong>
            <a href="{{ session('short_url') }}" target="_blank">
                {{ session('short_url') }}
            </a>
        </div>

        <div class="mt-20">
            <p>Want to receive usage statistics? Enter your email below:</p>
            <form method="POST" action="{{ route('shortlinks.email') }}">
                @csrf
                <input type="hidden" name="short_url" value="{{ session('short_url') }}">
                <input
                    type="email"
                    name="email"
                    class="long"
                    placeholder="Enter your email (optional)"
                >
                <button type="submit">Send me statistics</button>
            </form>

            @if (session('email_saved'))
                <p class="green">{{ session('email_saved') }}</p>
            @endif
        </div>
    @endif

@endsection
