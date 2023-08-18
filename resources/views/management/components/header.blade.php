
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-style2 mb-0">
        <li class="breadcrumb-item"><a href="{{route('management.home')}}">Dashboard</a></li>
        @if(@isset($resource['new_action']) && $resource['new_action'] == 'Create New Copy')
            <li class="breadcrumb-item active">{{$resource['new_action']}}</li>
        @else
            @foreach ($headers as $item => $route)
                @if($loop->last)
                    <li class="breadcrumb-item active">{{$item}}</li>
                @else
                    <li class="breadcrumb-item">
                        <a href="{{ route($route) }}">{{$item}}</a>
                    </li>
                @endif
            @endforeach
        @endif

    </ol>
</nav>

