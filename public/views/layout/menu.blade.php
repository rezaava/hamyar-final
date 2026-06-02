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
                                                                 src="{{asset('panel/images/masterPage/menu/icons/userMenu.png')}}" />
                                                            <div class="arrowClose2"></div>
                                                            <span>
                                                                <p> داشبورد</p>

                                                            </span>
                                                        </div>



                                                        <div class="level3" style="display:none;overflow:hidden;"> <a href='/border'
                                                                                                                      style='color:black; TEXT-DECORATION:none;'
                                                                                                                      onmousedown="loadPage('wfrFastReportPnl.aspx',this,event,'1')"><span>
                                                                    <p> مرز ها </p>
                                                                </span></a><a href='#'
                                                                              style='color:black; TEXT-DECORATION:none;'
                                                                              onmousedown="loadPage('wf_user_logList.aspx',this,event,'1')"><span>
                                                                    <p> ترخیص کار ها </p>
                                                                </span></a>

                                                            <a href='#'
                                                               style='color:black; TEXT-DECORATION:none;'
                                                               onmousedown="loadPage('wf_changeUserPasswor.aspx',this,event,'1')"><span>
                                                                    <p> مدیریت کار خانه ها </p>
                                                                </span></a>


                                                                <a href='#'
                                                                   style='color:black; TEXT-DECORATION:none;'
                                                                   onmousedown="loadPage('wfrUserChangeIdentity.aspx',this,event,'1')"><span>
                                                                    <p>دانلود اکسل راننده ها </p>
                                                                </span></a>

                                                                <a href="{{Route('hamyar.statistics')}}"
                                                                   style='color:black; TEXT-DECORATION:none;'
                                                                   onmousedown="loadPage('wfrUserLoginSetting.aspx',this,event,'1')"><span>
                                                                    <p> آمار همیار ترخیص</p>
                                                                </span></a>

                                                                <a href='/statistics'
                                                                   style='color:black; TEXT-DECORATION:none;'
                                                                   onmousedown="loadPage('wfrUserLoginSetting.aspx',this,event,'1')"><span>
                                                                    <p> آمار</p>
                                                                </span></a>

                                                            <a href='#'
                                                               style='color:black; TEXT-DECORATION:none;'
                                                               onmousedown="loadPage('wfrUserReserveLineNumber.aspx',this,event,'1')"><span>
                                                                    <p> مدیریت پیام ها</p>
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

                    </div>
                    <!-- dashboard                    -->
                    <div class="level2"><img class="menuIcon"
                                             src="{{asset('panel/images/masterPage/menu/icons/export.png')}}" />
                        <div class="arrowClose2"></div><span>
                                                                <p>دور اظهاری صادرات</p>
                                                            </span>
                    </div>
                    <div class="level3" styel="display:none;">

                        @if(Auth::user()->hasRole('manager') || Auth::user()->hasRole('commerce') || Auth::user()->hasRole('export'))

                            <a href="{{Route('request.create')}}"
                               style='color:black; TEXT-DECORATION:none;'
                               onmousedown="loadPage('wfrUserPaymentsStatics.aspx',this,event,'1')"><span>
                                                                    <p> ثبت درخواست جدید</p>
                                                                </span></a>
                        @endif
                        <a href="{{Route('request.list_not_verified')}}"
                           style='color:black; TEXT-DECORATION:none;'
                           onmousedown="loadPage('wf_user_monthReport.aspx',this,event,'1')"><span>
                                                                    <p>درخواست های تایید نشده </p>
                                                                </span></a>


                        <a href="/request/list/new"
                           style='color:black; TEXT-DECORATION:none;'
                           onmousedown="loadPage('wf_user_monthReport.aspx',this,event,'1')"><span>
                                                                    <p> درخواست های  تایید شده(3 روز قبل) </p>
                                                                </span></a>

                        <a href="{{Route('request.list_verified')}}"
                           style='color:black; TEXT-DECORATION:none;'
                           onmousedown="loadPage('wf_user_monthReport.aspx',this,event,'1')"><span>
                                                                    <p>ارشیو(تائید شده ها )  </p>
                                                                </span></a>

                    </div>

                </div>
            </div>
        </td>
        <td style="color: Black;background-color:#F2F2F2" valign="top" align="right">
            <div class="ls" style="top: 84px; position: absolute; z-index: 140; left: 0px;">
            </div>
            <div class="frmH m-4" id="frmH1" style="position: relative; height: 100%;">
                @yield('content')
            </div>
        </td>
    </tr>
</table>
