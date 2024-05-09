@php use App\Models\Country; @endphp
@extends('management.layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}"/>
@endsection



@section('content')
<div>
    <div class="button d-flex justify-content-start">

    <a href="{{ route('management.timezone.conv') }}">
        <button type="button" class="my-2 btn btn-primary">
            Time Convertor</button>
    </a>
    </div>
</div>
<div class="card">
    <div class="col-12">

            <div class="ms-4 mt-4 mb-5 me-4">
                {{-- <form action="{{route('management.update_timezone')}}" method="POST"> --}}
                    @csrf
                    <h4 class="me-3">Choose Countries To Update Their Time</h4>
                    <div class="d-flex align-items-center">
                        <!-- Wrapper div for select and button -->
                        <select class="select2 form-control" name="country">
                            @foreach($countries as $country)
                                <option value="{{$country}}" id="{{$country}}">{{Country::find($country)->name}}</option>
                            @endforeach
                        </select>
                        <div style="margin-left: 7rem; margin-right: 5rem; font-size: large">
                            <h5>
                                Time Change
                            </h5>
                            <div class="d-flex" id="time_change">
                            </div>
                            <h5 class="mt-5">
                                Transition Date
                            </h5>
                            <div id="transition_date">
                            </div>

                        </div>
                    </div>
                    {{-- <button class="btn btn-primary mt-5">Submit</button> --}}
                {{-- </form> --}}
            </div>
        </div>
    </div>

    <!-- / Content -->
@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script>
        $('.select2').select2({
            placeholder: 'Country',
        });

        $('.select2').on('change', function (element) {
            getTimeChange(element)
        });
        getTimeChange()

        function getTimeChange() {
            const selectedOptionId = $('.select2').children("option:selected").attr("id");
            $.ajax({
                url: link + "/management/system/timezone-updater-example",
                type: 'get',
                data: {
                    id: selectedOptionId,
                },
                beforeSend: function () {

                },
                success: function (data) {
                    $('#time_change').html(data['time_change']);
                    $('#transition_date').html(data['transition_date']);
                }
            })
        }
    </script>
@endsection

