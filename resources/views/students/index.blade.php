<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Students Review Bro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..900&family=Inria+Serif&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Sour+Gummy:ital,wdth,wght@0,101.6,100..900;1,101.6,100..900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/index.css"/>
</head>
<body>

<div class="content">

    @foreach($students as $student)
        <div class="card">
            <div class="card-1">
                <img src="{{ $student['foto'] }}"/>
                <div class="card-2">
                    <a href="{{ url('/students/' . $student['id']) }}">{{$student['nama']}}</a>
                    <p>{{ $student['username'] }}</p>
                </div>
            </div>

            <p>{{  $student['deskripsi']  }}</p>
        </div>
    @endforeach
{{--        <div class="card">--}}
{{--            <div class="card-1">--}}
{{--                <img src="{{ $students[0]['foto'] }}"/>--}}
{{--                <div class="card-2">--}}
{{--                    <a href="{{ url('/students/' . $students[0]['id']) }}">{{$students[0]['nama']}}</a>--}}
{{--                    <p>{{ $students[0]['username'] }}</p>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <p>{{  $students[0]['deskripsi']  }}</p>--}}
{{--        </div>--}}

{{--    <div class="card">--}}
{{--        <div class="card-1">--}}
{{--            <img src="{{ $students[1]['foto'] }}"/>--}}
{{--            <div class="card-2">--}}
{{--                <a href="{{ url('/students/' . $students[1]['id']) }}">{{$students[1]['nama']}}</a>--}}
{{--                <p>{{ $students[1]['username'] }}</p>--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        <p>{{  $students[1]['deskripsi']  }}</p>--}}
{{--    </div>--}}

{{--    <div class="card">--}}
{{--        <div class="card-1">--}}
{{--            <img src="{{ $students[2]['foto'] }}"/>--}}
{{--            <div class="card-2">--}}
{{--                <a href="{{ url('/students/' . $students[2]['id']) }}">{{$students[2]['nama']}}</a>--}}
{{--                <p>{{ $students[2]['username'] }}</p>--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        <p>{{  $students[2]['deskripsi']  }}</p>--}}
{{--    </div>--}}

{{--    <div class="card">--}}
{{--        <div class="card-1">--}}
{{--            <img src="{{ $students[3]['foto'] }}"/>--}}
{{--            <div class="card-2">--}}
{{--                <a href=" {{ url('/students/' . $students[3]['id']) }}  ">{{$students[3]['nama']}}</a>--}}
{{--                <p>{{ $students[3]['username'] }}</p>--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        <p>{{  $students[3]['deskripsi']  }}</p>--}}
{{--    </div>--}}
</div>

</body>
</html>
