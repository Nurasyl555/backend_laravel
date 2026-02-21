@extends('layouts.main')

@section('title', 'about me')

@section('content')
    <section style="text-align: center; padding: 20px 0">
        <h1 style="color: #111827;">
            Hi, I'm beginner developer!
        </h1>
        <a href="https://github.com/Nurasyl555" class="btn">This is my github</a>
    </section>

    <hr style="border: 0; border-top: 1px solid #eeeeec; margin: 30px 0;">

    <h3>My skill</h3>
    <div>
        @foreach(['PHP', 'laravel', 'Django', 'Java', 'Maya'] as $skill)
            <span class="badge">{{ $skill }}</span>
        @endforeach
    </div>
    <div>
        @if(date('H') < 18)
            <p> Now i'm studing</p>
        @else
            <p>not related</p>
        @endif
    </div>
@endsection
