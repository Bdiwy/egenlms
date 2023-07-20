@php
$title = __('dashboard.Confirmation');
$body = 'Are you sure you want to delete <strong>'. $user_name . '</strong>?';
@endphp
{{--<div class="modal modal-danger fade" id="danger_{{ $id }}">--}}
{{--  <div class="modal-dialog">--}}
{{--    <div class="modal-content">--}}
{{--      <div class="modal-header">--}}
{{--        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="float: {{ App::getLocale() == 'ar' ? 'left' : 'right' }}">--}}
{{--          <span aria-hidden="true">&times;</span>--}}
{{--        </button>--}}
{{--        <h4 class="modal-title">{{ $title }}</h4>--}}
{{--      </div>--}}
{{--      <div class="modal-body">--}}
{{--        <p>{!! $body !!}</p>--}}
{{--      </div>--}}
{{--      <div class="modal-footer">--}}
{{--        <button type="button" class="btn btn-outline pull-left" data-dismiss="modal">{{__('management.Close')}}</button>--}}
{{--        <button type="button" class="btn btn-outline delete-{{$id}}">{{__('management.OK')}}</button>--}}
{{--      </div>--}}
{{--    </div>--}}
{{--    <!-- /.modal-content -->--}}
{{--  </div>--}}
{{--  <!-- /.modal-dialog -->--}}
{{--</div>--}}



<div class="swal2-container swal2-center swal2-backdrop-show" id="danger_{{ $id }}" style="overflow-y: auto;">
    <div aria-labelledby="swal2-title" aria-describedby="swal2-html-container" class="swal2-popup swal2-modal swal2-icon-warning swal2-show" tabindex="-1" role="dialog" aria-live="assertive" aria-modal="true" style="display: grid;">
        <button type="button" class="swal2-close" aria-label="Close this dialog" style="display: none;">×
        </button><ul class="swal2-progress-steps" style="display: none;">

        </ul>
        <div class="swal2-icon swal2-warning swal2-icon-show" style="display: flex;">
            <div class="swal2-icon-content">!</div>
        </div>
        <img class="swal2-image" style="display: none;">
        <h2 class="swal2-title" id="swal2-title" style="display: none;"></h2>
        <div class="swal2-html-container" id="swal2-html-container" style="display: block;">
            {!! $body !!}
        </div>
        <input class="swal2-input" style="display: none;">
        <input type="file" class="swal2-file" style="display: none;">
        <div class="swal2-range" style="display: none;">
            <input type="range">
            <output></output>
        </div>
        <select class="swal2-select" style="display: none;">

        </select>
        <div class="swal2-radio" style="display: none;"></div>
        <label for="swal2-checkbox" class="swal2-checkbox" style="display: none;">
            <input type="checkbox">
            <span class="swal2-label"></span>
        </label>
        <textarea class="swal2-textarea" style="display: none;"></textarea>
        <div class="swal2-validation-message" id="swal2-validation-message" style="display: none;"></div>
        <div class="swal2-actions" style="display: flex;">
            <div class="swal2-loader"> </div>
            <button type="button" class="swal2-confirm btn btn-primary delete-{{$id}}" aria-label="" style="display: inline-block;">
                {{__('dashboard.OK')}}
            </button>
            <button type="button" class="swal2-deny" aria-label="" style="display: none;">
                {{__('dashboard.Close')}}
            </button>
            <button type="button" class="swal2-cancel btn btn-active-light" aria-label="" style="display: inline-block;">
                No, return
            </button>
        </div>
        <div class="swal2-footer" style="display: none;"></div>
        <div class="swal2-timer-progress-bar-container">
            <div class="swal2-timer-progress-bar" style="display: none;"></div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(".delete-{{$id}}").on('click', function(e){
        e.preventDefault();

        $.ajax({
            url: "{{route($resource.'.destroy',  $id)}}",
            type: 'post',
            data: {_method: 'delete', _token :"{{csrf_token()}}"},
            success: function( msg ) {
                $('.modal').modal('hide');
                if ($('.table-hover tr').length === 2){
                    if ("{{ isset($_GET['page']) && $_GET['page'] != 1 }}"){
                        location.reload();
                        window.location.href = "{{url('')}}"+window.location.pathname+"{{'?page='.($data->lastPage()-1)}}";
                    } else  {
                        location.reload();
                        window.location.href = "{{route($resource.'.index', App::getLocale())}}";
                    }
                } else {
                    $('.tr-{{$id}}').remove();
                }
            },
            error: function (data) {
                console.log(data);
            }
        });
    });
</script>
