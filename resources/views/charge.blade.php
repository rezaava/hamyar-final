@section('css')
@endsection
@section('content')
    <div class="page-titles">
        <h3>شارژ کیف پول</h3>
    </div>
    <div class="row">
        <div class="col-12">
            {{-- @include('panel.layout.alert') --}}
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('charge_post') }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="factory_id" class="form-label">انتخاب کارخانه</label>
                            <select class="form-select" name="factory_id" id="factory_id">
                                <option selected>انتخاب کنید</option>
                                @foreach ($factories as $factory)
                                    <option value="{{ $factory->id }}">{{ $factory->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="price" class="form-label">مبلغ</label>
                            <input type="number" class="form-control" name="price" id="price"
                                aria-describedby="مبلغ را به تومان وارد کنید" placeholder="مبلغ واریزی به تومان" />
                            <small id="مبلغ را به تومان وارد کنید" class="form-text text-muted">مبلغ را به تومان وارد
                                کنید</small>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">شارژ کیف پول کارخانه</button>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('js')

@endsection

@extends('layout.master')
