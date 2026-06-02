@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('panel/datatable/datatables.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('panel/switchery/dist/switchery.css') }}">
@endsection
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="page-titles">
                <h3>لیست درخواست ها</h3>
            </div>

            <div class="row">
                @if (Auth::user()->id == 1731 || Auth::user()->id == 2 || Auth::user()->id == 5)
                    <div class="col-md-12 p-3 border">
                        <a href="{{ route('factory.new') }}" class="btn btn-primary">کارخانه جدید</a>
                    </div>
                @endif
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="datatable">
                            <thead class="thead-dark">
                                <tr>
                                    <th scope="col" class="w-10 text-center">#</th>
                                    <th scope="col" class="w-50 text-center">نام</th>
                                    <th scope="col" class="w-50 text-center">وضعیت</th>
                                    <th scope="col" class="w-50 text-center">گزارش کیف پول</th>
                                    <th scope="col" class="w-50 text-center">پروفایل</th>
                                    <th scope="col" class="w-50 text-center">فی</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; ?>
                                @foreach ($factories as $factory)
                                    <tr>
                                        <td class="text-center">{{ $i }}</td>
                                        <td class="text-center">{{ $factory->name }}</td>
                                        <td class="text-center">
                                            <div class="checkbox">
                                                <label>
                                                    <input id="status{{ $i }}" type="checkbox" class="js-switch"
                                                        onclick="change_status('{{ $i }}','{{ $factory->id }}','{{ Route('factory.cstatus') }}','{{ csrf_token() }}')"
                                                        {{ $factory->active == 1 ? 'checked' : '' }} />
                                                </label>
                                            </div>
                                        </td>
                                        <td class="text-center"><a href="/profile/{{ $factory->id }}/wallet"
                                                class="btn btn-info" style="color: white">کیف پول</a></td>
                                        <td class="text-center"><a href="/profile/{{ $factory->id }}"
                                                class="btn btn-danger" style="color: white">مشاهده</a></td>
                                        <td class="text-center"><a href="/fee/{{ $factory->id }}" class="btn btn-primary"
                                                style="color: white">فی</a></td>
                                    </tr>
                                    <?php $i++; ?>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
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
        function change_status(i, factory_id, url, token) {
            var formData = new FormData();
            if ($('#status' + i).is(':checked') == true)
                formData.append('status', 1);
            else
                formData.append('status', 0);
            formData.append('factory_id', factory_id);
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
