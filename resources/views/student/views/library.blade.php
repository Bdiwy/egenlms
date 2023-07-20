@extends('student.layouts.app')



@section('styles')

@endsection

@section('title', 'Student Library')


@section('content')

<div class="col-md-6 col-xl-4">
    <a href="#">
        <div class="card mb-3">
            <img class="card-img-top" src="{{ asset('storage/assets/img/avatars/1.png') }}"
                alt="Card image cap">
            <div class="card-body">
                <h5 class="card-title">Arabic Language</h5>
                <p class="card-text">
                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Sequi ipsam magnam architecto quia
                    corporis
                    fugiat voluptatum minima, repellat quas dolore molestiae illo itaque voluptas. Enim doloremque
                    minima
                    corporis aperiam soluta!
                </p>
            </div>
        </div>
    </a>
</div>

@endsection


@section('scripts')

@endsection
