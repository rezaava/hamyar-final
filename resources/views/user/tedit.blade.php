@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')
    <div class="page-titles">
        <h3>ویرایش ترخیص کار</h3>
    </div>
    <div class="row">
        <div class="col-12">
            {{-- @include('panel.layout.alert') --}}
        </div>
    </div>
    <div class="card" id="fcar" style="">
        <div class="card-header" id="c_header">اطلاعات ترحیص کار</div>
        <tedit :user="{{ $user }}" :country="{{ $countries }}" :border="{{ $borders }}"
            :myborders="{{ $myborders }}"></tedit>
    </div>
@endsection
@section('js')
    <script>
        // function selectrole(url, token) {
        var role = "{{ $role->id }}";
        var formData = new FormData();
        formData.append('role_id', role);
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            _token: "{{ csrf_token() }}",
            url: "{{ Route('user.showinputs') }}",
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(data) {
                $('#fcar').css('display', 'block');
                $('#c_header').html(data.sheader);
                $('#show_inputs').html(data.sdata);
            },
        });
        // }
    </script>
@endsection
@extends('layout.master')
