@section('css')
    <style>
        .imgSize {
            width: 200px;
            height: 200px;
        }
    </style>
@endsection
@section('header')
    <h3 class="page-title"> گواهی مبدا </h3>

    <!-- begin::breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">گواهی مبدا</a></li>
            <li class="breadcrumb-item active" aria-current="page">بررسی</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="row">

        <div class="col-3"></div>

        <div class="card col-6">
            <div class="card-header">
                <h3 class="card-title"> بررسی</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form action="/source/recreate/{{$source->id}}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">

                        <div class="input-group">

                            <label for="jane">اتاق بازرگانی:</label>
                            <select id="room" name="room" class="form-control rtl"
                                    @if($source->status!=11 )
                                        disabled
                                @endif
                            >
                                @foreach($rooms as $room)
                                    <option value="{{$room->id}}"
                                            @if($source->room==$room->id) selected @endif>{{$room->name}}</option>
                                @endforeach
                            </select>

                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <label for="startDate">شماره کوتاژ:</label>
                            <input placeholder=" " type="text" class="form-control rtl"
                                   id="kotaj" name="kotaj" value="{{$source->kotaj}}"
                                   @if($source->status!=11  )
                                       disabled
                                @endif
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <label for="startDate"> پکینگ لیست:</label>
                            @if($source->status==11  )
                                <input placeholder=" " type="file" class="form-control rtl"
                                       id="packing" name="packing">

                            @endif

                            <a target="_blank" href="{{'http://dl.hamyartarkhis.com/file/mabda/packing/'.$source->packing}}"><img
                                    class="imgSize" src="{{'http://dl.hamyartarkhis.com/file/mabda/packing/'.$source->packing}}"></a>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <label for="invoice">invoice:</label>
                            @if($source->status==11  )
                                <input placeholder=" " type="file" class="form-control rtl"
                                       id="invoice" name="invoice">

                            @endif

                            <a target="_blank" href="{{'http://dl.hamyartarkhis.com/file/mabda/invoice/'.$source->invoice}}"><img
                                    class="imgSize" src="{{'http://dl.hamyartarkhis.com/file/mabda/invoice/'.$source->invoice}}"></a>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <label for="introd"> معرفی نامه:</label>
                            @if($source->status==11 )
                                <input placeholder=" " type="file" class="form-control rtl"
                                       id="introd" name="introd">
                            @endif
                            <a target="_blank"
                               href="{{'http://dl.hamyartarkhis.com/file/mabda/introd/'.$source->introd}}">@if($source->introd)
                                    <img
                                        class="imgSize" src="{{'http://dl.hamyartarkhis.com/file/mabda/introd/'.$source->introd}}">
                                @endif</a>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <label for="ezhar"> اظهار نامه:</label>
                            @if($source->status==11  )
                                <input placeholder=" " type="file" class="form-control rtl"
                                       id="ezhar" name="ezhar">
                            @endif
                            <a target="_blank" href="{{'http://dl.hamyartarkhis.com/file/mabda/ezhar/'.$source->ezhar}}"><img class="imgSize"
                                                                                                         src="{{'http://dl.hamyartarkhis.com/file/mabda/ezhar/'.$source->ezhar}}"></a>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <label for="barname"> بار نامه:</label>
                            @if($source->status==11  )
                                <input placeholder=" " type="file" class="form-control rtl"
                                       id="barname" name="barname">
                            @endif
                            <a target="_blank"
                               href="{{'http://dl.hamyartarkhis.com/file/mabda/barname/'.$source->barname}}">@if($source->barname)
                                    <img
                                        class="imgSize" src="{{'http://dl.hamyartarkhis.com/file/mabda/barname/'.$source->barname}}">
                                @endif</a>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <label for="tozih">توضیحات:</label>
                            <textarea class="form-control rtl"
                                      id="tozih" name="tozih"
                                      @if($source->status!=11  )
                                          disabled
                                      @endif
                                      >{{$source->description}}</textarea>
                        </div>
                    </div>
                    @if($source->dalil)
                        <div class="form-group">
                            <div class="input-group">
                                <label for=" ">نظرات:</label>
                                <p class=" rtl">{!!$source->dalil!!}</p>
                            </div>
                        </div>
                    @endif
                    @if($source->status==11  && (Auth::user()->factory()->first()==$source->factory_id))
                        <button type="submit" class="btn btn-outline-success" style="width: 100%"><i
                                class="fa fa-plus-square">بروزرسانی</i></button>
                    @endif
                </form>

                <hr>
                @if($source->draft)
                    <p>فایل درفت:</p>
                    <a target="_blank" href="{{'http://dl.hamyartarkhis.com/file/mabda/draft/'.$source->draft}}"><img class="imgSize"
                                                                                                 src="{{'http://dl.hamyartarkhis.com/file/mabda/draft/'.$source->draft}}"></a>
                @endif
                @if($source->status==10 )
                    <p>فایل اصلی:</p>
                    <a target="_blank" href="{{'http://dl.hamyartarkhis.com/file/mabda/orginal/'.$source->orginal}}"><img
                            class="imgSize" src="{{'http://dl.hamyartarkhis.com/file/mabda/orginal/'.$source->orginal}}"></a>

                @endif


                @if(($source->status==1 || $source->status==3)&&(Auth::user()->hasRole('admin|hamyar_admin')))

                    {{-- reject admin--}}
                    <form action="/source/accept/{{$source->id}}/11" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <div class="input-group">
                                <label for="draft"> دلیل رد:</label>
                                <textarea class="form-control rtl"
                                          id="dalil" name="dalil" required minlength="6"></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-outline-danger" style="width: 100%"><i
                                class="fa fa-plus-square">رد</i></button>
                    </form>


                    {{--draft--}}

                    <form action="/source/accept/{{$source->id}}/2" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <div class="input-group">
                                <label for="draft"> بارگذاری درفت:</label>
                                <input placeholder=" " type="file" class="form-control rtl"
                                       id="draft" name="draft" required>

                            </div>
                        </div>

                        <button type="submit" class="btn btn-outline-success" style="width: 100%"><i
                                class="fa fa-plus-square">ذخیره</i></button>
                    </form>
                @elseif($source->status==2 && (Auth::user()->factory()->first()==$source->factory_id))
                    {{-- reject karkhane--}}
                    <form action="/source/accept/{{$source->id}}/3" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <div class="input-group">
                                <label for="draft"> دلیل رد:</label>
                                <textarea class="form-control rtl"
                                          id="dalil" name="dalil" required minlength="6"></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-outline-danger" style="width: 100%"><i
                                class="fa fa-plus-square">رد</i></button>
                    </form>
                    {{-- accept--}}
                    <form action="/source/accept/{{$source->id}}/4" method="post" enctype="multipart/form-data">
                        @csrf


                        <button type="submit" class="btn btn-outline-success" style="width: 100%"><i
                                class="fa fa-plus-square">تائید</i></button>
                    </form>
                @elseif($source->status==4 && Auth::user()->hasRole('admin|hamyar_admin'))
                    {{--original--}}
                    <form action="/source/accept/{{$source->id}}/10" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <div class="input-group">
                                <label for="draft"> بارگذاری اصلی:</label>
                                <input placeholder=" " type="file" class="form-control rtl"
                                       id="orginal" name="orginal" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-outline-success" style="width: 100%"><i
                                class="fa fa-plus-square">تائید نهایی</i></button>
                    </form>
                @endif

            </div>
        </div>
    </div>

@endsection

@section('js')


@endsection

@section('css')

    <style>

        html {
            scroll-behavior: smooth;
        }
    </style>
@endsection

@include('layout.master')
