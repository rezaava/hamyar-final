@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('panel/datatable/datatables.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('panel/switchery/dist/switchery.css') }}">
@endsection
@section('content')
    <div class="page-titles">
        <h3>لیست کارمندان</h3>
    </div>
    <div class="row">
        <div class="col-12">
            {{-- @include('panel.layout.alert') --}}
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="datatable">
                            <thead class="thead-dark">
                                <tr>
                                    <th scope="col" class="w-10 text-center">#</th>
                                    <th scope="col" class="text-center">نام</th>
                                    <th scope="col" class="text-center">شماره موبایل</th>
                                    @if (isset($users[0]->border))
                                        {{-- <th scope="col" class="text-center">مرز</th> --}}
                                    @else
                                        <th scope="col" class="text-center">ایمیل</th>
                                    @endif
                                    <th scope="col" class="text-center">وظیفه</th>
                                    <th scope="col" class="text-center">وضعیت</th>
                                    <th scope="col" class="text-center">عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; ?>
                                @foreach ($users as $user)
                                    <tr>
                                        <td class="text-center">{{ $i }}</td>
                                        <td class="text-center">{{ $user->FullName }}</td>
                                        <td class="text-center">{{ $user->mobile }}</td>

                                        {{-- @if (isset($user->border)) --}}
                                        {{-- <td class="text-center">{{$user->border->name}}</td> --}}
                                        {{-- @else --}}
                                        {{-- <td class="text-center">{{$user->email}}</td> --}}
                                        {{-- @endif --}}
                                        <td class="text-center">{{ $user->Role[0]->display_name }}</td>
                                        <td class="text-center">
                                            <div class="checkbox">
                                                <label>
                                                    <input id="status{{ $i }}" type="checkbox" class="js-switch"
                                                        onclick="change_status('{{ $i }}','{{ $user->id }}','{{ Route('user.cstatus') }}','{{ csrf_token() }}')"
                                                        {{ $user->active == 1 ? 'checked' : '' }} />
                                                </label>
                                            </div>
                                        </td>
                                        <td class="text-center"><a href="/user/edit/{{ $user->id }}"
                                                class="btn btn-danger">ویرایش کنید</a></td>
                                    </tr>
                                    <?php $i++; ?>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{$users->links('pagination::bootstrap-5')}}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script type="text/javascript" src="{{ asset('panel/datatable/datatables.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('panel/switchery/dist/switchery.js') }}"></script>
    <script>
        var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
        elems.forEach(function(html) {
            var switchery = new Switchery(html, {
                color: '#7c8bc7',
                size: 'small'
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#datatable').DataTable();
        });
    </script>
    <script>
        function change_status(i, user_id, url, token) {
            var formData = new FormData();
            if ($('#status' + i).is(':checked') == true)
                formData.append('status', 1);
            else
                formData.append('status', 0);
            formData.append('user_id', user_id);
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
                success: function(data) {
                    if (data.success) {
                        location.reload();
                    }
                },
            });
        }
    </script>
@endsection

@extends('layout.master')
