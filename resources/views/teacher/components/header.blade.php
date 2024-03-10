
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-style2 mb-0">
        <li class="breadcrumb-item"><a href="{{route('teacher.home')}}">Home</a></li>
        @foreach ($headers as $item => $route)
            @if($loop->last)
                <li class="breadcrumb-item active">{{$item}}</li>
            @else
                <li class="breadcrumb-item">
                    {{$route}}
                    <a href="{{ route($route) }}">{{$item}}</a>
                </li>
            @endif
        @endforeach
    </ol>
</nav>

