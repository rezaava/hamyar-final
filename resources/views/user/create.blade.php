@extends('panel.layout.layout')
@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('main')
    <div class="page-titles"><h3>ثبت کارمند جدید</h3></div>
    <div class="row">
        <div class="col-12">
            @include('panel.layout.alert')
        </div>
    </div>
    <form action="{{Route('user.store')}}" method="post">
        {{csrf_field()}}
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="tarkhisname" class="form-control-label ml-1">نوع کارمند را انتخاب
                                نمایید.</label>
                            <select class="form-control" name="role"
                                    onchange="selectrole('{{Route('user.showinputs')}}','{{csrf_token()}}')" id="srole">
                                <option value="" selected disabled>کارمند خود را انتخاب نمایید</option>
                                @foreach($sroles as $srole)
                                    <option value="{{$srole->id}}">{{$srole->display_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card" id="fcar" style="display: none;">
            <div class="card-header" id="c_header"></div>
            <div class="card-body" id="card_inputs">
                <div class="row" id="show_inputs">

                </div>
            </div>
        </div>
    </form>
@endsection
@section('js')
    <script>
        function selectrole(url, token) {
            var role = $('#srole').val();
            var formData = new FormData();
            formData.append('role_id', role);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                _token: token,
                url: url,
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function (data) {
                    $('#fcar').css('display','block');
                    $('#c_header').html(data.sheader);
                    $('#show_inputs').html(data.sdata);
                },
            });
        }
    </script>
@endsection