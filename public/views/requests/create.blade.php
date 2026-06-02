@section('header')
    <h3 class="page-title">ثبت درخواست جدید</h3>


    <!-- Range slider -->
    <link rel="stylesheet" href="{{asset('vendors/range-slider/css/ion.rangeSlider.min.css')}}" type="text/css">

    <!-- begin::breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">درخواست ها</a></li>
            <li class="breadcrumb-item active" aria-current="page">ایجاد درخواست جدید</li>
        </ol>
    </nav>
@endsection

@section('content')

    <form action="{{Route('request.store')}}" id="requestForm" method="post" enctype="multipart/form-data">
        @CSRF

        <input name='status' value='{{$status}}' hidden>
        <input name='rider_count' id='ridercount' value='1' hidden>
        <input name='pack_count' id='packcount' value='1' hidden>
        <div class="card">
            <div class="card-body wizard">
                <div class="steps">
                    <ul role="tablist">
                        <li role="tab" class="first disabled " aria-disabled="false" aria-selected="true"
                            onclick="setTab(0)" id="wizard1-t-0">
                            <a href="#wizard1-h-0" aria-controls="wizard1-p-0">
                                <span class="current-info audible">قدم کنونی: </span>۱. اطلاعات پکینگ</a></li>
                        <li role="tab" class="disabled" id="wizard1-t-1"><a id="wizard1-t-1" onclick="setTab(1)"
                            >۲. اطلاعات
                                رانندگان</a></li>
                        <li role="tab" class="last disabled" id="wizard1-t-2" aria-disabled="true" onclick="setTab(2)">
                            <a
                                aria-controls="wizard1-p-2">۳.
                                اطلاعات نهایی</a></li>
                    </ul>
                </div>
                <p style="margin-top:7em"></p>

                <div id="wizard-from-tab1">
                    <div class="card" id="request">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <div class="widget-content widget-content-area">

                                <h3>اطلاعات پکینگ</h3>
                                <input name="is_yazd" id="is_yazd1" type="radio" value="1" checked>
                                <label for="is_yazd1">اظهار از یزد</label>
                                <input name="is_yazd" id="is_yazd0" type="radio" value="0">
                                <label for="is_yazd0">دور اظهاری</label>

                                <br/>
                                <br/>
                                <input name="is_plomp" id="is_plomp0" type="radio" value="0" checked>
                                <label for="is_plomp0">حامل فاقد پلمپ</label>
                                <input name="is_plomp" id="is_plomp1" type="radio" value="1">
                                <label for="is_plomp1">حامل دارای پلمپ</label>

                                <br/>
                                <br/>

                                <input required name="type" type="radio" id="one" checked value="1">
                                <label for="one">کاشی</label>
                                <!--<input name="type" type="radio" id="two" value="2"  required>-->
                                <!--<label for="two">هبلکس</label>-->


                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="table-responsive" hidden>
                                                <table class="table mb-4">
                                                    <thead>
                                                    <tr>
                                                        <th scope="col" class="text-center">#</th>
                                                        <th scope="col" class="text-center">درجه</th>
                                                        <th scope="col" class="text-center">اندازه</th>
                                                        <th scope="col" class="text-center">تعداد پالت ها</th>
                                                        <th   scope="col" class="text-center">تعداد
                                                            کارتن ها در هر پالت
                                                        </th>
                                                        <th v-if="type == '1'" scope="col" class="text-center">تعداد
                                                            کاشی در هر کارتن
                                                        </th>
                                                        <th v-if="type == '2'" scope="col" class="text-center">تعداد
                                                            هبلکس در پالت
                                                        </th>
                                                        <th v-if="type == '1'" scope="col" class="text-center">وزن هر
                                                            کارتن
                                                        </th>
                                                        <th v-if="type == '2'" scope="col" class="text-center">وزن هر
                                                            هبلکس
                                                        </th>
                                                        <th v-if="type == '1'" scope="col" class="text-center">متراژ هر
                                                            کارتن
                                                        </th>
                                                        <th v-if="type == '2'" scope="col" class="text-center">متراژ هر
                                                            هبلکس
                                                        </th>
                                                        <th scope="col" class="text-center">کارتن ها</th>
                                                        <th scope="col" class="text-center">متراژ کل</th>
                                                        <th scope="col" class="text-center">ارزش دلاری</th>
                                                        <th scope="col" class="text-center">مجموع ارزش دلاری</th>
                                                        <th scope="col" class="text-center">وزن خالص</th>
                                                        <th scope="col" class="text-center">وزن ناخالص</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>

                                                    <tr id="tr">
                                                        <td class='text-center' id='td1'></td>
                                                        <td class='text-center' id='td1'></td>
                                                        <td class='text-center' id='td2' style="width: 70px"></td>
                                                        <td class='text-center' id='td3'></td>
                                                        <td class='text-center' id='td4'></td>
                                                        <td v-if="this.type == '1'" class='text-center' id='td5'></td>
                                                        <td class='text-center' id='td6'></td>
                                                        <td class='text-center' id='td7'></td>
                                                        <td class='text-center' id='td8'></td>
                                                        <td class='text-center' id='td9'></td>
                                                        <td class='text-center' id='td10'></td>
                                                        <td class='text-center' id='td11'></td>
                                                        <td class='text-center' id='td12'></td>
                                                        <td class='text-center' id='td13'></td>
                                                    </tr>


                                                    <tr class='table-light'>
                                                        <td class='text-center'><strong>مجموع</strong></td>
                                                        <td class='text-center' id='td2'></td>
                                                        <td class='text-center' id='td3'></td>
                                                        <td class='text-center' id='td4'></td>
                                                        <td class='text-center' id='td5'></td>
                                                        <td class='text-center' id='td6'></td>
                                                        <td class='text-center' id='td7'></td>
                                                        <td class='text-center' id='td8'></td>
                                                        <td class='text-center' id='td9'></td>
                                                        <td class='text-center' id='td10'></td>
                                                        <td class='text-center' id='td11'></td>
                                                        <td class='text-center' id='td12'></td>
                                                        <td class='text-center' id='td14'></td>
                                                        <td class='text-center' id='td13'></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="requestForm2">


                                        <div id="inputha" class='isset'>
                                            <hr>
                                            <div class='row mb-3 input'>
                                                <div class='col-12'>
                                                    <h4><strong>ردیف شماره[0]</strong></h4>
                                                </div>
                                            </div>
                                            <div class='row'>


                                                <div class='col-5'>
                                                    <div class='form-group'>
                                                        <label for="editor" class='form-control-label'>شرح کالا <span
                                                                class='text-danger'>*</span></label>
                                                        <textarea type='text' name="requestdesc[0]" id="editor"
                                                                  class='form-control' rows="4" required
                                                        ></textarea>
                                                    </div>
                                                </div>
                                                <div class='col-3'>
                                                    <label class='form-control-label'>درجه کالا <span
                                                            class='text-danger'>*</span></label>
                                                    <div class="form-group" style="margin-top: 10px;">
                                                        <input type="text" id="test-rang" name="requestgrade[0]"
                                                               required>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <div class='form-group'>
                                                        <label for="editor" class='form-control-label'>حواله</label>
                                                        <textarea type='text' name="requesthavale[0]" id=""
                                                                  class='form-control' rows="4"
                                                        ></textarea>
                                                    </div>
                                                </div>

                                            </div>


                                            <div class='row mb-3'>


                                                <div class='col-12 col-md-3 input-group'>
                                                    <label for="requestsize" class='form-control-label'>طول و عرض<span
                                                            class='text-danger'>*</span></label>
                                                    <div class="input-group">
                                                        <input placeholder="طول" type="number" class="form-control"
                                                               name="requestheight[0]" id="requestheight[0]"
                                                               onkeyup='metrajharcrton(0)' required>
                                                        <input placeholder="عرض" type="number" class="form-control"
                                                               required name="requestwidth[0]" id="requestwidth[0]"
                                                               onkeyup='metrajharcrton(0)'>
                                                        <!--<input  placeholder="ارتفاع" type="text" class="form-control" required name="requestlength[0]" id="" onkeyup=''  >-->
                                                    </div>
                                                </div>
                                                <div class='col-12 col-md-3'>
                                                    <label for="requestqtyofpallets" class='form-control-label'>تعداد
                                                        پالت ها<span
                                                            class='text-danger'>*</span></label>
                                                    <input type="number" required name="requestqtyofpallets[0]"
                                                           class='form-control' id="requestqtyofpallets[0]"
                                                           onkeyup='tedadcarton(0)'>
                                                </div>
                                                <div class='col-12 col-md-3'>
                                                    <label for="requestqtyofcartons" class='form-control-label'>تعداد
                                                        کارتن ها<span></span> در هر پالت<span
                                                            class='text-danger'>*</span></label>
                                                    <input type="number" required class='form-control'
                                                           name="requestqtyofcartons[0]" id="requestqtyofcartons[0]"
                                                           value='1' onkeyup='tedadcarton(0)'
                                                    >
                                                </div>
                                                <div class='col-12 col-md-3'>
                                                    <label for="requestqtyoftile" class='form-control-label'>تعداد کاشی
                                                        در هر کارتن<span
                                                            class='text-danger'>*</span></label>
                                                    <input type="number" class='form-control'
                                                           name="requestqtyoftile[0]" id="requestqtyoftile[0]" value='1'
                                                           onkeyup='metrajharcrton(0)'
                                                    >
                                                </div>
                                            </div>
                                            <div class='row mb-3'>
                                                <div class='col-12 col-md-3'>
                                                    <label for="requestweightofcarton" class='form-control-label'>وزن هر
                                                        <span>کارتن</span><span></span><span
                                                            class='text-danger'>*</span></label>
                                                    <input type="number" required class='form-control'
                                                           name="requestweightofcarton[0]" id="requestweightofcarton[0]"
                                                           value='1' onkeyup='vazn(0)'
                                                    >
                                                </div>
                                                <div class='col-12 col-md-3'>
                                                    <label for="requestsqmeterincarton" class='form-control-label'>متراژ
                                                        هر <span>کارتن</span><span>  (متر مربع) </span><span
                                                            class='text-danger'>*</span></label>
                                                    <input type="number" step="0.01" required class='form-control'
                                                           readonly
                                                           name="requestsqmeterincarton[0]"
                                                           id="requestsqmeterincarton[0]"
                                                           onkeyup='metraj(0)'>

                                                </div>

                                                <div class='col-12 col-md-3'>
                                                    <label for="requestcartons" class='form-control-label'><span>کارتن ها</span><span>تعداد </span><span
                                                            class='text-danger'>*</span></label>
                                                    <input type="number" required class='form-control' readonly
                                                           name="requestcartons[0]" id="requestcartons[0]"
                                                           onkeyup='tedadcarton(0)'>
                                                </div>


                                                <div class='col-12 col-md-3'>
                                                    <label for="requestqtysqm" class='form-control-label'>متراژ کل<span> (متر مکعب) </span><span
                                                            class='text-danger'>*</span></label>
                                                    <input type="number" step="0.01" required class='form-control'
                                                           name="requestqtysqm[0]"
                                                           id="requestqtysqm[0]" readonly onkeyup=''/>
                                                </div>

                                            </div>
                                            <div class='row mb-3'>
                                                <div class='col-12 col-md-3'>
                                                    <label for="requestunitprice" class='form-control-label'>ارزش
                                                        دلاری<span
                                                            class='text-danger'>*</span></label>
                                                    <input type="number" required class='form-control'
                                                           name="requestunitprice[0]" id="requestunitprice[0]" value='1'
                                                           onkeyup='arzesh(0)'>
                                                </div>
                                                <div class='col-12 col-md-3'>
                                                    <label for="requesttotalprice" class='form-control-label'>مجموع ارزش
                                                        دلاری<span
                                                            class='text-danger'>*</span></label>
                                                    <input type='number' step="0.01" readonly class='form-control'
                                                           name="requesttotalprice[0]"
                                                           id="requesttotalprice[0]" onkeyup=''/>
                                                </div>
                                                <div class='col-12 col-md-3'>
                                                    <label for="requestnetweight" class='form-control-label'>وزن
                                                        خالص<span
                                                            class='text-danger'>*</span></label>
                                                    <input type='text' required readonly class='form-control'
                                                           name="requestnetweight[0]" id="requestnetweight[0]" value='1'
                                                           onkeyup=''
                                                    >
                                                </div>
                                                <div class='col-12 col-md-3'>
                                                    <label for="requestgrossweight" class='form-control-label'>وزن
                                                        ناخالص<span class='text-danger'>*</span></label>
                                                    <input type='text' required class='form-control'
                                                           name="requestgrossweight[0]" id="requestgrossweight[0]"
                                                           value='1' onkeyup='changeVazn(0)'
                                                    >
                                                </div>

                                            </div>

                                        </div>


                                    </div>
                                    <p style="margin-top:3em"></p>
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <span class="btn btn-success" id="btn" onclick="plusrow()">
                                            <i class="fa fa-plus"> +</i>
                                        </span>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
                <div id="wizard-from-tab2">


                    <div class="card" id="rider">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <div class="widget-content widget-content-area">


                                <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                    <h4>اطلاعات رانندگان</h4>

                                </div>

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="table-responsive" hidden>
                                                <table class="table mb-4">
                                                    <thead>
                                                    <tr>
                                                        <th scope="col" class="text-center">#</th>
                                                        <th scope="col" class="text-center">شماره ماشین</th>
                                                        <th scope="col" class="text-center">شماره ترانزیت</th>
                                                        <th scope="col" class="text-center">کد ملی راننده</th>
                                                        <th scope="col" class="text-center">نام راننده</th>
                                                        <th scope="col" class="text-center">شماره موبایل</th>
                                                        <th scope="col" class="text-center">نوع تریلی</th>
                                                        <th scope="col" class="text-center">تعداد پالت</th>
                                                        <th scope="col" class="text-center">وزن خالی قبض باسکول</th>
                                                        <th scope="col" class="text-center">وزن پر قبض باسکول</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <driver-row v-for="driver in data.drivers" :key="driver.key"
                                                                :id="driver.key"></driver-row>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>


                                    <div id="riderinput" class='riderisset'>

                                        <div id="dri">
                                            <hr>
                                            <div class='row mb-3 riderinput'>
                                                <div id="driverinputha">

                                                    <div class='col-12'>
                                                        <h3><strong>مشخصات راننده </strong></h3>
                                                    </div>


                                                    <div class="row mb-3">
                                                        <div class='col-12 col-md-12'>
                                                            <div class='form-group'>
                                                                <label for='carnumber' class='form-control-label'>شماره
                                                                    ماشین<span class='text-danger'>*</span></label>
                                                                <div class='justify-content-between'>
                                                                    <style>
                                                                        .pelak {
                                                                            text-align: center;
                                                                            background-image: url({{asset('pelak.jpeg')}});
                                                                            height: 100px;
                                                                            background-repeat: no-repeat;
                                                                            background-position: 50%;
                                                                            padding-left: 57px;
                                                                            padding-top: 32px;
                                                                            background-size: contain;
                                                                        }

                                                                    </style>
                                                                    <div class='col-12 pelak'>
                                                                        <div class="row" style="width: 370px; margin:auto;">
                                                                            <input style="width: 70px !important;" required
                                                                                   type='number' name="carnum4[0]"
                                                                                   id="carnum4[0]"
                                                                                   class='form-control w-20 text-center ml-1 '
                                                                                   min='11' max='99'>
                                                                            <span style="width: auto !important;"
                                                                                  class='w-5'>&nbsp;&nbsp;</span>
                                                                            <input style="width: 80px !important;" required
                                                                                   type='number' name="carnum3[0]"
                                                                                   id="carnum3[0]"
                                                                                   class='form-control w-30 text-center mx-1'
                                                                                   min='111' max='999'>
                                                                            <select required name="carnum2[0]"
                                                                                    class="form-control w-15 text-center mx-1"
                                                                                    style='padding:0.375rem;width: 90px !important;'>
                                                                                <option value="" disabled selected>انتخاب
                                                                                    کنید
                                                                                </option>
                                                                                <option value="الف">الف</option>
                                                                                <option value="ب">ب</option>
                                                                                <option value="پ">پ</option>
                                                                                <option value="ت">ت</option>
                                                                                <option value="ث">ث</option>
                                                                                <option value="ج">ج</option>
                                                                                <option value="چ">چ</option>
                                                                                <option value="ح">ح</option>
                                                                                <option value="خ">خ</option>
                                                                                <option value="د">د</option>
                                                                                <option value="ذ">ذ</option>
                                                                                <option value="ز">ر</option>
                                                                                <option value="ژ">ژ</option>
                                                                                <option value="س">س</option>
                                                                                <option value="ش">ش</option>
                                                                                <option value="ص">ص</option>
                                                                                <option value="ض">ض</option>
                                                                                <option value="ط">ط</option>
                                                                                <option value="ظ">ظ</option>
                                                                                <option value="ع">ع</option>
                                                                                <option value="غ">غ</option>
                                                                                <option value="ف">ف</option>
                                                                                <option value="ق">ق</option>
                                                                                <option value="ک">ک</option>
                                                                                <option value="گ">گ</option>
                                                                                <option value="ل">ل</option>
                                                                                <option value="م">م</option>
                                                                                <option value="ن">ن</option>
                                                                                <option value="و">و</option>
                                                                                <option value="ه">ه</option>
                                                                                <option value="ی">ی</option>
                                                                            </select>
                                                                            <input style="width: 80px !important;" required
                                                                                   type='number' name='carnum1[0]'
                                                                                   id="carnum1[0]"
                                                                                   class='form-control w-20 text-center mr-1'
                                                                                   min='11' max='99'>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row" style="text-align: center">
                                                                    <small>مثال : 23 - 533 ع 71</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class='row mb-3'>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="ridercode" class='form-control-label'>شماره
                                                                ترانزیت</label>
                                                            <input type='text' class='form-control' name='ridertransit[0]'>
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="ridercode" class='form-control-label'>کد ملی
                                                                راننده<span class='text-danger'>*</span></label>
                                                            <input required length='10' type='number' min='1111111111'
                                                                   max='9999999999' class='form-control' id="ridercode[0]"
                                                                   name='ridercode[0]'>
                                                        </div>
                                                        <div class="col-12 col-md-3">
                                                            <label for="ridercode" class='form-control-label'></label>
                                                            <button onclick="search(0)" style="width:100%;margin-top:5px"
                                                                    class="btn btn-danger" type="button"> جستجو
                                                            </button>
                                                        </div>

                                                        <script>
                                                            function search(item) {
                                                                melli = document.getElementById('ridercode[' + item + ']')
                                                                var xhttp = new XMLHttpRequest();
                                                                xhttp.onreadystatechange = function () {
                                                                    if (this.readyState == 4 && this.status == 200) {
                                                                        document.getElementById('ridername[' + item + ']').value = JSON.parse(this.responseText).name
                                                                        document.getElementById('ridermobile[' + item + ']').value = JSON.parse(this.responseText).phone_number
                                                                    }
                                                                };
                                                                xhttp.open("GET", "/request/driver/search?meli_code=" + melli.value, true);
                                                                xhttp.send();
                                                            }
                                                        </script>


                                                        <div class='col-12 col-md-3'>
                                                            <label for="ridername" class='form-control-label'>نام
                                                                راننده<span class='text-danger'>*</span></label>
                                                            <input required type='text' name='ridername[0]'
                                                                   id='ridername[0]' class='form-control'>
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="ridermobile" class='form-control-label'>شماره موبایل<span
                                                                    class='text-danger'>*</span></label>
                                                            <input required type='text' class='form-control'
                                                                   name='ridermobile[0]' id="ridermobile[0]">
                                                        </div>
                                                    </div>

                                                    <div class='row mb-3'>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="ridertypecar" class='form-control-label'>نوع
                                                                تریلی<span class='text-danger'>*</span></label>
                                                            <select required class='form-control' name='ridertypecar[0]'
                                                                    id="ridertypecar[0]">
                                                                <option value='' disabled selected>نوع تریلی را مشخص کنید
                                                                </option>
                                                                <option>کفی</option>
                                                                <option>لبه</option>
                                                                <option>چادری</option>
                                                                <option>ترانزیت</option>
                                                                <option>کانتینر 20 فوت</option>
                                                                <option>کانتینر 40 فوت</option>
                                                                <option>تریلیر تک</option>
                                                                <option>خاور</option>
                                                                <option>10چرخ</option>
                                                                <option>وانت</option>
                                                                <option>نیسان</option>
                                                                <option>یخچالدر و کمپرسی</option>
                                                                <option>کشنده تیغه</option>
                                                            </select>
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="riderqtyofpallet" class='form-control-label'>تعداد
                                                                پالت<span class='text-danger'>*</span></label>
                                                            <input required type='number' class='form-control'
                                                                   name='riderqtyofpallet[0]' id="riderqtyofpallet[0]">
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="riderbaskolnullweight" class='form-control-label'>وزن
                                                                خالی قبض باسکول<span class='text-danger'>*</span></label>
                                                            <input required type='number' class='form-control'
                                                                   name='riderbaskolnullweight[0]'>
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="riderbaskolfullweight" class='form-control-label'>وزن
                                                                پر قبض باسکول<span class='text-danger'>*</span></label>
                                                            <input required type='number' class='form-control'
                                                                   name='riderbaskolfullweight[0]'
                                                                   id="riderbaskolfullweight[0]">
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-3">
                                                        <div class="form-group">
                                                            <label for="baskol_upload" class="form-control-label ml-1">آپلود
                                                                قبض باسکول<span class='text-danger'>*</span></label>
                                                            <input id="baskol_upload[0]" required type="file"
                                                                   class="form-control" name='baskol_upload[0]'>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class='row mb-3'>
                                                    <div class='col-12'>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>




                                    </div>


                                    <p style="margin-top:3em"></p>
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <button type="button" class="btn btn-success" id="btn" onclick="addRowDriver()">
                                            <i class="fa fa-plus">+</i>
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>


                </div>
                <div id="wizard-from-tab3">

                    <div class="card">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <div class="widget-content widget-content-area">


                                <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                    <h4>اطلاعات تکمیلی</h4>

                                </div>

                                <div class="card-body">
                                    <div class="row">

                                        <div class="col-12 col-md-4" style="padding-bottom: 30px;">
                                            <div class="form-check">
                                                <input type="checkbox" name="driver_call" class="new-check-input"
                                                       id="defaultCheck1" checked>
                                                <label class="form-check-label" for="defaultCheck1">به راننده پیامک
                                                    شود؟</label>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-4" style="padding-bottom: 30px;">
                                            <div class="form-check">
                                                <input type="checkbox" name="tarkhis_bijak"
                                                       class="new-control-input" value="" id="defaultCheck2">
                                                <label class="form-check-label" for="defaultCheck2"
                                                       style="    font-size: 14px;">
                                                    نام ترخیص کار در پکینگ بیاید؟
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-4" style="padding-bottom: 30px;">
                                            <div class="form-check" style="margin-top: 10px;">
                                                <input type="checkbox" name="rec_call" id="defaultCheck3"
                                                       class="new-control-input">
                                                <label class="form-check-label" for="defaultCheck3"
                                                       style="    font-size: 14px;">
                                                    به ترخیص کار پیامک شود؟
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3">
                                            <div class="form-group ">
                                                <label class="form-control-label ml-1">کشور<span
                                                        class='text-danger'>*</span></label>
                                                <select onchange="countrySelect()"
                                                        required
                                                        name="country" id="country" class="form-control nested">
                                                    <option selected value="">کشور را مشخص کنید</option>
                                                    @foreach($countries as $country)
                                                        <option value="{{$country->id}}">{{$country->name}} </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <script>
                                            function countrySelect() {
                                                country = document.getElementById('country')
                                                var xhttp = new XMLHttpRequest();
                                                xhttp.onreadystatechange = function () {
                                                    if (this.readyState == 4 && this.status == 200) {
                                                        text = ' <option value="" selected >مرز را مشخص کنید</option>'
                                                        for (border of JSON.parse(this.responseText)) {

                                                            text += '<option value="' + border.id + '" >' + border.name + '</option>'
                                                        }
                                                        document.getElementById('border').innerHTML = text
                                                    }
                                                };
                                                xhttp.open("GET", "/request/borders?id=" + country.value, true);
                                                xhttp.send();
                                            }
                                        </script>


                                        <script>
                                            function borderselect() {
                                                border = document.getElementById('border')
                                                var xhttp = new XMLHttpRequest();
                                                xhttp.onreadystatechange = function () {
                                                    if (this.readyState == 4 && this.status == 200) {
                                                        text = ' <option value="" selected >مرز را مشخص کنید</option>'
                                                        for (border of JSON.parse(this.responseText)) {
                                                            text += '<option value="' + border.id + '" >' + border.name + ' ' + border.family + '</option>'
                                                        }
                                                        document.getElementById('tarkhis_id').innerHTML = text
                                                    }
                                                };
                                                xhttp.open("GET", "/request/tarkhiskarha/" + border.value, true);
                                                xhttp.send();
                                            }
                                        </script>


                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label class="form-control-label ml-1">مرز<span
                                                        class='text-danger'>*</span></label>
                                                <select onchange="borderselect()"
                                                        required
                                                        name="border" id="border" class="form-control nested">
                                                    <option value="" selected>مرز را مشخص کنید</option>
                                                    <option value="1">مرز 2را مشخص کنید</option>
                                                </select>

                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label class="form-control-label ml-1">نام ترخیص کار<span
                                                        class='text-danger'>*</span></label>
                                                <select ref="tarkhis" required
                                                        class="form-control" data-live-search="true" name="tarkhis_id"
                                                        id="tarkhis_id"
                                                >
                                                    <option value="" selected>ترخیص کار را مشخص کنید</option>
                                                    <option>

                                                    </option>
                                                    <option>سایر</option>
                                                </select>

                                            </div>

                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label class="form-control-label">آپلود فاکتور</label>
                                                <input type="file" class="form-control" name="factor_upload">
                                            </div>
                                        </div>
                                        <!--<div class="col-12 col-md-3">-->
                                        <!--    <div class="form-group">-->
                                        <!---->
                                        <!--        <label for="packing_id" class="form-control-label ml-1">شماره درخواست</label>-->
                                        <!--        <input id="packing_id" type="text" class="form-control"  -->
                                        <!--               disabled="disabled" name="request_id">-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                        <!--<div class="col-12 col-md-3">-->
                                        <!--    <div class="form-group">-->
                                        <!---->
                                        <!--        <label for="border_price" class="form-control-label ml-1">هزینه باسکول (کیف پول)</label>-->
                                        <!--        <input id="border_price" type="text" class="form-control" value=""-->
                                        <!--               disabled="disabled" name="request_id">-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                        <!--<div class="col-12 col-md-3">-->
                                        <!--    <div class="form-group">-->
                                        <!--        <label for="requestdate" class="form-control-label ml-1">تاریخ</label>-->
                                        <!--        <input id="requestdate" type="text" class="form-control" -->
                                        <!--               disabled="disabled"-->
                                        <!--               name="requestdate">-->
                                        <!---->
                                        <!--    </div>-->
                                        <!--</div>-->
                                        <!--<div class="col-12 col-md-3">-->
                                        <!--    <div class="form-group">-->
                                        <!--        <label for="requester_name" class="form-control-label ml-1">نام درخواست دهنده</label>-->
                                        <!---->
                                        <!--        <input type="text" class="form-control"  -->
                                        <!--               disabled="disabled" name="requester_name">-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label for="requester_name" class="form-control-label ml-1">نام نام
                                                    خانوادگی صاحب کالا (الزامی
                                                    نیست)</label>
                                                <input type="text" class="form-control"
                                                       name="requester_receiver_name" id="requester_name">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label for="requester_name" class="form-control-label ml-1">موبایل صاحب
                                                    کالا (الزامی
                                                    نیست)</label>
                                                <input type="text"
                                                       class="form-control"
                                                       name="requester_receiver_mobile">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label for="requester_name" class="form-control-label ml-1">نام نام
                                                    خانوادگی گیرنده بیجک
                                                    (الزامی
                                                    )</label>
                                                <input type="text" class="form-control"
                                                       name="requester_rec_name" required>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label for="requester_name" class="form-control-label ml-1">تلفن گیرنده
                                                    بیجک (الزامی
                                                    )</label>
                                                <input type="text" class="form-control"
                                                       name="requester_rec_mobile" required>
                                            </div>
                                        </div>
                                    </div>


                                </div>

                            </div>
                        </div>
                    </div>


                </div>
                <div class="actions clearfix">
                    <ul role="menu" aria-label="صفحه بندی">
                        <li class="disabled" style="display:inline;" id="wizard-form-action-prev"><a class="btn"
                                                                                                     style="color: #fff"
                                                                                                     href="#previous"
                                                                                                     onclick="prevTab()"
                                                                                                     role="menuitem">قبلی</a>
                        </li>

                        <li style="display:inline;" id="wizard-form-action-next"><a class="btn"
                                                                                    style="color: #fff"
                                                                                    href="#next"
                                                                                    onclick="nextTab()"
                                                                                    role="menuitem">بعدی</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-12 col-md-6">
                <button class="btn btn-info" onclick="saveform2()" type="submit">ذخیره</button>
                <script>
                    function saveform2() {

//                                 $('#requestForm').submit(function(evt) {
//   if (! $('#myForm').validate()) {
//     evt.preventDefault();
//   }
// });
//                                  document.getElementById("requestForm").submit();

                    }
                </script>
            </div>
        </div>

    </form>
@endsection

@section('js')

    <!-- Form wizard -->
    <script src="{{asset('vendors/form-wizard/jquery.steps.min.js')}}"></script>
    <script src="{{asset('assets/js/examples/form-wizard.js')}}"></script>
    <script src="{{asset('assets/js/custom.js')}}"></script>

    <script src="{{asset('vendors/bundle.js')}}"></script>
    <!-- Range slider -->
    <script src="{{asset('vendors/range-slider/js/ion.rangeSlider.min.js')}}"></script>
    <script src="{{asset('assets/js/examples/range-slider.js')}}"></script>


    <script src="{{asset('assets/js/app.js')}}"></script>
    <script>
        var tabNum = 0;
        loadTabs()

        function nextTab() {
            if (tabNum <= 1) {
                tabNum += 1;
            }
            loadTabs();
            window.scrollTo(0, 0);
        }

        function setTab(tabNumber) {
            tabNum = tabNumber;
            loadTabs();
        }

        function prevTab() {
            if (tabNum >= 1) {
                tabNum -= 1;
            }
            loadTabs();
            window.scrollTo(0, 0);
        }

        function loadTabs() {
            var content1 = document.getElementById("wizard-from-tab1");
            var content2 = document.getElementById("wizard-from-tab2");
            var content3 = document.getElementById("wizard-from-tab3");

            var tab1 = document.getElementById("wizard1-t-0");
            var tab2 = document.getElementById("wizard1-t-1");
            var tab3 = document.getElementById("wizard1-t-2");

            content1.style.display = 'none';
            content2.style.display = 'none';
            content3.style.display = 'none';

            tab1.classList.remove("current");
            tab2.classList.remove("current");
            tab3.classList.remove("current");

            switch (tabNum) {
                case 0:
                    content1.style.display = 'block';
                    tab1.classList.add("current");
                    break;
                case 1:
                    content2.style.display = 'block';
                    tab2.classList.add("current");
                    break;
                case 2:
                    content3.style.display = 'block';
                    tab3.classList.add("current");
                    break;
            }

            document.getElementById("wizard-form-action-prev").classList.remove("disabled")
            document.getElementById("wizard-form-action-next").classList.remove("disabled")

            if (tabNum === 0) {
                document.getElementById("wizard-form-action-prev").classList.add("disabled")
            }
            if (tabNum === 2) {
                document.getElementById("wizard-form-action-next").classList.add("disabled")
            }
        }


    </script>

    <script>
        oldProductNumber = 0
        newProductNumber = 1


        function plusrow() {
            old = document.getElementById('requestForm').innerHTML


            item = document.getElementById('inputha').innerHTML
            item = item.replaceAll('0', newProductNumber)
            item = item.replaceAll('(0)', '(' + newProductNumber + ')')
            newProductNumber += 1
            oldProductNumber += 1
            document.getElementById('packcount').value = newProductNumber


            $("#requestForm2").append(' <div id="" class="isset">' + item + '</div>');
        }

        oldDriverNumber = 0
        newDriverNumber = 1


        function addRowDriver() {

            old = document.getElementById('requestForm').innerHTML


            item = document.getElementById('dri').innerHTML
            item = item.replaceAll('[0]','['+ newDriverNumber+']')
            item = item.replaceAll('(0)', '(' + newDriverNumber + ')')
            newDriverNumber += 1
            oldDriverNumber += 1
            document.getElementById('ridercount').value = newDriverNumber

            $("#riderinput").append(' <div id="dri" >' + item + '</div>');
        }
    </script>
    <script>
        function metrajharcrton(item) {
            tol = document.getElementById('requestheight[' + item + ']').value
            arz = document.getElementById('requestwidth[' + item + ']').value

            teddkashidarcrton = document.getElementById('requestqtyoftile[' + item + ']').value

            metrharcarton = document.getElementById('requestsqmeterincarton[' + item + ']')
            metrharcarton.value = ((tol * arz * teddkashidarcrton) / 10000).toFixed(2)

            metraj(item)

        }

        function tedadcarton(item) {
            tedadpallet = document.getElementById('requestqtyofpallets[' + item + ']').value
            cartondarpalet = document.getElementById('requestqtyofcartons[' + item + ']').value
            document.getElementById('requestcartons[' + item + ']').value = tedadpallet * cartondarpalet
            metraj(item)
            vazn(item)
        }

        function metraj(item) {

            tedadcartonha = document.getElementById('requestcartons[' + item + ']').value
            metrharcarton = document.getElementById('requestsqmeterincarton[' + item + ']').value

            document.getElementById('requestqtysqm[' + item + ']').value = (tedadcartonha * metrharcarton).toFixed(2)
            arzesh(item)

        }

        function vazn(item) {
            vaznnakhales = document.getElementById('requestgrossweight[' + item + ']').value
            vaznharcarton = document.getElementById('requestweightofcarton[' + item + ']').value
            tedadcartonha = document.getElementById('requestcartons[' + item + ']').value
            document.getElementById('requestnetweight[' + item + ']').value = (vaznharcarton * tedadcartonha)

        }

        function arzesh(item) {
            dolari = document.getElementById('requestunitprice[' + item + ']').value
            metr = document.getElementById('requestqtysqm[' + item + ']').value

            document.getElementById('requesttotalprice[' + item + ']').value = (dolari * metr)

        }

    </script>
@endsection

@section('css')
    <link rel="stylesheet" href="{{asset('vendors/form-wizard/jquery.steps.css')}}" type="text/css">

    <style>

        html {
            scroll-behavior: smooth;
        }
    </style>

@endsection
@include('layout.master')
