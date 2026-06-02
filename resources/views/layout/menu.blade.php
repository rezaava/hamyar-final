<table width="100%" cellspacing="0" cellpadding="0">

    <tr>
        <td style="width: 13%;"></td>
        <td style="min-width: 760px;"></td>
    </tr>


    <tr>
        <td valign="top">
            <div id="menuPlace" style="height: 1145px; overflow: hidden; background-color: #F2F2F2;">
                <div id="menuDiv">
                    <div class="menuD">
                        <span id="lblMenu">
                            <div class="level1">
                                <img class="icon" src="ایکون" />
                                <span>
                                    <p> داشبورد</p>
                                </span>
                            </div>
                            <div class="menuContent">
                                <div class="level2">
                                    <img class="menuIcon"
                                        src="{{ asset('panel/images/masterPage/menu/icons/userMenu.png') }}" />
                                    <div class="arrowClose2"></div>
                                    <span>
                                        <p> داشبورد</p>

                                    </span>
                                </div>
                                <div class="level3" style="display:none;overflow:hidden;">
                                    <a href='/' style='color:black; TEXT-DECORATION:none;'
                                        onmousedown="loadPage('wfrUserLoginSetting.aspx',this,event,'1')"><span>
                                            <p> خانه </p>
                                        </span></a>
                                    @if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('hamyar_admin'))
                                        <a href='/factory/list' style='color:black; TEXT-DECORATION:none;'
                                            onmousedown="loadPage('wf_changeUserPasswor.aspx',this,event,'1')"><span>
                                                <p> مدیریت کار خانه ها </p>
                                            </span></a>

                                        <a href="{{ Route('hamyar.statistics') }}"
                                            style='color:black; TEXT-DECORATION:none;'
                                            onmousedown="loadPage('wfrUserLoginSetting.aspx',this,event,'1')"><span>
                                                <p> آمار همیار ترخیص</p>
                                            </span></a>

                        </span></a>
                        <a href='/message/create' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wfrUserLineNumberList.aspx',this,event,'1')"><span>
                                <p> ثبت پیام جدید</p>
                            </span></a>
                        <a href='/message/list' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wfrUserLineNumberList.aspx',this,event,'1')"><span>
                                <p> لیست پیام ها</p>
                            </span></a>
                        @endif
                        
                        @if (Auth::user()->id == 1731 || Auth::user()->id == 1767)
                            <a href='{{route('charge')}}' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wfrUserLineNumberList.aspx',this,event,'1')"><span>
                                <p>افزایش اعتبار</p>
                            </span></a>
                        @endif

                        <a href='/statistics' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wfrUserLoginSetting.aspx',this,event,'1')"><span>
                                <p> آمار</p>
                            </span></a>
                        @if (!Auth::user()->hasRole('moshtari'))
                            <a href='{{ Route('jarime') }}' style='color:black; TEXT-DECORATION:none;'
                                onmousedown="loadPage('wfrUserLoginSetting.aspx',this,event,'1')"><span>
                                    <p>جریمه</p>
                                </span></a>
                        @endif
                        @if (Auth::user()->hasRole('hamyar_admin') || Auth::user()->hasRole('admin'))
                            <a href='{{ Route('morakhasi') }}' style='color:black; TEXT-DECORATION:none;'
                                onmousedown="loadPage('wfrUserLoginSetting.aspx',this,event,'1')"><span>
                                    <p>مرخصی</p>
                                </span></a>
                        @endif
                        @if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('hamyar_admin'))
                            <a href='{{ url('border') }}' style='color:black; TEXT-DECORATION:none;'
                                onmousedown="loadPage('wfrUserLoginSetting.aspx',this,event,'1')"><span>
                                    <p>مرز ها</p>
                                </span></a>
                            <a href='{{ Route('user.list') }}' style='color:black; TEXT-DECORATION:none;'
                                onmousedown="loadPage('wfrUserLoginSetting.aspx',this,event,'1')"><span>
                                    <p>ترخیص کار ها</p>
                                </span></a>
                        @endif
                        @if (Auth::user()->hasRole('hamyar_admin'))
                            <a href='{{ url('drivers-export') }}' style='color:black; TEXT-DECORATION:none;'
                                onmousedown="loadPage('wfrUserLoginSetting.aspx',this,event,'1')"><span>
                                    <p>دانلود اکسل راننده ها</p>
                                </span></a>
                        @endif
                    </div>

                    <div class="level2">
                        <img class="menuIcon" src="{{ asset('panel/images/masterPage/menu/icons/userMenu.png') }}" />
                        <div class="arrowClose2"></div>
                        <span>
                            <p> مالی</p>
                        </span>
                    </div>
                    <div class="level3" style="display:none;overflow:hidden;"> <a href='/wallet/list'
                            style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wfrFastReportPnl.aspx',this,event,'1')"><span>
                                <p> گزارش کیف پول</p>
                            </span></a><a href='/wallet/list-input' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wf_user_logList.aspx',this,event,'1')"><span>
                                <p> گزارش کیف پول واریز </p>
                            </span></a>
                        <a href='/wallet/list-output' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wf_changeUserPasswor.aspx',this,event,'1')"><span>
                                <p> گزارش کیف پول برداشت </p>
                            </span></a>
                        <a href='/wallet/charge' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wfrUserChangeIdentity.aspx',this,event,'1')"><span>
                                <p>شارژ کیف پول </p>
                            </span></a>
                    </div>

                    <div class="level2">
                        <img class="menuIcon" src="{{ asset('panel/images/masterPage/menu/icons/userMenu.png') }}" />
                        <div class="arrowClose2"></div>
                        <span>
                            <p>نامه نگاری</p>
                        </span>
                    </div>
                    <div class="level3" style="display:none;overflow:hidden;">
                        <a href='/letter/create' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wf_user_logList.aspx',this,event,'1')"><span>
                                <p> نامه جدید </p>
                            </span></a>
                        @if (Auth::user()->hasRole('admin|hamyar_admin'))
                            <a href='/letter/type/list' style='color:black; TEXT-DECORATION:none;'
                                onmousedown="loadPage('wf_changeUserPasswor.aspx',this,event,'1')"><span>
                                    <p> انواع نامه ها </p>
                                </span>
                            </a>
                        @endif

                        <a href='/letter/notverified_list' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wfrUserChangeIdentity.aspx',this,event,'1')"><span>
                                <p>درخواست های تایید نشده</p>
                            </span>
                        </a>
                        <a href="/letter/verified_list" style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wfrUserChangeIdentity.aspx',this,event,'1')"><span>
                                <p>درخواست های تایید شده</p>
                            </span>
                        </a>
                    </div>


                    <div class="level2">
                        <img class="menuIcon" src="{{ asset('panel/images/masterPage/menu/icons/userMenu.png') }}" />
                        <div class="arrowClose2"></div>
                        <span>
                            <p>بازرسی</p>
                        </span>
                    </div>
                    <div class="level3" style="display:none;overflow:hidden;">
                        <a href='/inspection/create' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wf_changeUserPasswor.aspx',this,event,'1')">
                            <span>
                                <p>بازرسی جدید</p>
                            </span>
                        </a>
                        <a href='/inspection/notverified_list' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wf_changeUserPasswor.aspx',this,event,'1')">
                            <span>
                                <p>درخواست های تایید نشده</p>
                            </span>
                        </a>
                        <a href='/inspection/verified_list' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wf_changeUserPasswor.aspx',this,event,'1')">
                            <span>
                                <p>درخواست های تایید شده</p>
                            </span>
                        </a>
                    </div>


                    <div class="level2">
                        <img class="menuIcon" src="{{ asset('panel/images/masterPage/menu/icons/userMenu.png') }}" />
                        <div class="arrowClose2"></div>
                        <span>
                            <p>گواهی مبدا</p>
                        </span>
                    </div>
                    <div class="level3" style="display:none;overflow:hidden;">

                        <a href='/source/create' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wf_changeUserPasswor.aspx',this,event,'1')">
                            <span>
                                <p>گواهی مبدا جدید</p>
                            </span>
                        </a>
                        <a href='/source/notverified_list' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wf_changeUserPasswor.aspx',this,event,'1')">
                            <span>
                                <p>درخواست های تایید نشده</p>
                            </span>
                        </a>
                        <a href='/source/verified_list' style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wf_changeUserPasswor.aspx',this,event,'1')">
                            <span>
                                <p>درخواست های تایید شده</p>
                            </span>
                        </a>
                    </div>

                    <!-- dashboard                    -->
                    <div class="level2"><img class="menuIcon"
                            src="{{ asset('panel/images/masterPage/menu/icons/export.png') }}" />
                        <div class="arrowClose2"></div><span>
                            <p>دور اظهاری صادرات</p>
                        </span>
                    </div>
                    <div class="level3" styel="display:none;">

                        @if (Auth::user()->hasRole('manager') || Auth::user()->hasRole('commerce') || Auth::user()->hasRole('export'))
                            <a href="{{ Route('request.create') }}" style='color:black; TEXT-DECORATION:none;'
                                onmousedown="loadPage('wfrUserPaymentsStatics.aspx',this,event,'1')"><span>
                                    <p> ثبت درخواست جدید</p>
                                </span></a>
                        @endif
                        <a href="{{ Route('request.list_not_verified') }}" style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wf_user_monthReport.aspx',this,event,'1')"><span>
                                <p>درخواست های تایید نشده </p>
                            </span></a>


                        <a href="{{ Route('request.list_verified') }}" style='color:black; TEXT-DECORATION:none;'
                            onmousedown="loadPage('wf_user_monthReport.aspx',this,event,'1')"><span>
                                <p> درخواست های تایید شده </p>
                            </span></a>
                        @if (Auth::user()->Factory()->first()?->id == 49)
                            <a href="{{ Route('request.OCR.index') }}" style='color:black; TEXT-DECORATION:none;'
                                onmousedown="loadPage('wf_user_monthReport.aspx',this,event,'1')"><span>
                                    <p> ثبت هوشمند درخواست (آزمایشی) </p>
                                </span></a>
                        @endif

                        {{-- <a href="{{Route('request.list_verified')}}"
                           style='color:black; TEXT-DECORATION:none;'
                           onmousedown="loadPage('wf_user_monthReport.aspx',this,event,'1')"><span>
                                                                    <p>ارشیو(تائید شده ها )  </p>
                                                                </span></a> --}}

                    </div>



                    <div class="level2">
                        <a href="/logout">
                            <img class="menuIcon"
                                src="{{ asset('panel/images/masterPage/menu/icons/logout.png') }}" />
                            <div class="arrowClose2"></div><span>
                                <p>خروج</p>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </td>
        <td style="color: Black;background-color:#F2F2F2" valign="top" align="right">
            <div class="ls" style="top: 84px; position: absolute; z-index: 140; left: 0px;">





            </div>




            <div class="frmH" id="frmH1" style="position: relative; height: 100%;">
                <table align="right" cellpadding="0" cellspacing="0" style="width: 100%; background-color: White;">
                    <tr>
                        <td style="height: 40px;">
                            <div id="toolBar"
                                style=" width: 99.9%; height: 30px; background-color: #FFFFFF; -moz-border-radius: 3px; padding-top: 5px; padding-right: 0px; margin-top: -4px;">
                                <table align="right" cellpadding="0" cellspacing="0" style="width: 100%">
                                    <tr>


                                        <td
                                            style="background-position: right top; width: 5%; padding-left: 5px; background-image: url('../images/masterPage/icon/sendBack.png'); background-repeat: no-repeat;">
                                            <table align="right" cellpadding="0" cellspacing="0"
                                                style="width: 230px; height: 25px; background-repeat: no-repeat;">
                                                <tr>
                                                    <td style="width: 90%; padding-right: 28px;" align="right">
                                                        <table align="right" cellpadding="0" cellspacing="0"
                                                            style="width: 100%">
                                                            <tr>


                                                                <td
                                                                    style=" width: 1%; padding-left: 2px; padding-right: 2px;">

                                                                    <a href='/statistics'>
                                                                        <img src="{{ asset('images/masterPage/icon/excelSendN.png') }}"
                                                                            alt=""
                                                                            style="cursor: pointer; width: 23px; height: 23px;"
                                                                            class="shCutSndEX"
                                                                            onclick=" $('#frameShow1').attr('src','wf_user_sendViaExcel.aspx');" />
                                                                    </a>
                                                                </td>
                                                    </td>
                                                    <td style="  width: 1%; padding-left: 2px; padding-right: 2px;">
                                                        <a href="/cal">
                                                            <img src="{{ asset('images/masterPage/icon/next.png') }}"
                                                                alt=""
                                                                style="cursor: pointer; width: 23px; height: 23px;"
                                                                onclick=" $('#frameShow1').attr('src','wf_user_sendGroupLatency.aspx');"
                                                                class="shCutSndLG" />
                                                        </a>
                                                    </td>
                                                    <td
                                                        style="border-width: 0px; border-color: #cccccc; width: 1%; padding-left: 2px; padding-right: 2px;">
                                                        <a href="/request/list/new">

                                                            <img src="{{ asset('images/masterPage/icon/inbox.png') }}"
                                                                alt=""
                                                                style="cursor: pointer; width: 23px; height: 23px;"
                                                                onclick=" $('#frameShow1').attr('src','wfrUserREciveList.aspx');"
                                                                class="shCutSndRC" />
                                                        </a>
                                                    </td>
                                                    <td style="  width: 96%; padding-left: 2px; padding-right: 2px;">
                                                        <a href="/request/list/NotVerified">
                                                            <img src="{{ asset('images/masterPage/icon/outbox.png') }}"
                                                                alt=""
                                                                style="cursor: pointer; width: 23px; height: 23px;"
                                                                onclick=" $('#frameShow1').attr('src','wfrSentList.aspx');"
                                                                class="shCutSndLST" />
                                                        </a>
                                                    </td>

                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                        </td>
                    </tr>
                </table>
            </div>
        </td>
    </tr>
    <tr>
        <td>

        </td>
    </tr>

    </tr>
</table>

</div>



<div class="frmH m-4" id="frmH1" style="position: relative; height: 100%;">
    @if (Session::has('success'))
        <p class="p-2" style="margin-top:50px;background-color: green;color:white">
            {{ Session::get('success') }}
        </p>
    @endif
    @if (Session::has('danger'))
        <p class="p-2" style="margin-top:50px;background-color: red;color:white">
            {{ Session::get('danger') }}
        </p>
    @endif
    {{-- @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif --}}

    @yield('content')

</div>
</td>
</tr>
</table>
