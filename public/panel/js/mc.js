function showInputs(i) {
    $("#input" + i).remove();
    var pack_count = parseInt($("#pack_count").val()) + 1;
    $("#pack_count").val(pack_count);
    var j = i + 1;
    if (i > 1) {
        var before = i - 1;
        $("#input" + before + " .row:last-child").remove();
    }
    $("#request .card-body").append("<div id=input" + i + " class='isset'>" +
        "<hr>" +
        "<div class='row mb-3 input" + i + "'>" +
        "<div class='col-12'>" +
        "<h3><strong>پکینگ شماره " + i + "</h3>" +
        "</div>" +
        "</div>" +
        "<div class='row'>" +
        "<div class='col-12'>" +
        "<div class='form-group'>" +
        "<label for=editor" + i + " class='form-control-label'>توضیحات<span class='text-danger'>*</span></label>" +
        "<textarea type='text' name=requestdesc" + i + " id=editor" + i + " class='form-control'></textarea>" +
        "</div>" +
        "</div>" +
        "</div>" +
        "<div class='row mb-3'>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=requestsize" + i + " class='form-control-label'>اندازه<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' id=requestsize" + i + " name=requestsize" + i + " onkeyup=showtable(" + i + ",2," + "'requestsize" + i + "')>" +
        "<small>مثال : 20*20</small>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=requestqtyofpallets" + i + " class='form-control-label'>تعداد پالت ها<span class='text-danger'>*</span></label>" +
        "<input type='text' name=requestqtyofpallets" + i + " class='form-control' id=requestqtyofpallets" + i + " value='1' onkeyup=showtable(" + i + ",3," + "'requestqtyofpallets" + i + "')>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=requestqtyofcartons" + i + " class='form-control-label'>تعداد کارتن ها در هر پالت<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' name=requestqtyofcartons" + i + " id=requestqtyofcartons" + i + " value='1' onkeyup=showtable(" + i + ",4," + "'requestqtyofcartons" + i + "')>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=requestqtyoftile" + i + " class='form-control-label'>تعداد کاشی در هر کارتن<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' name=requestqtyoftile" + i + " id=requestqtyoftile" + i + " value='1' onkeyup=showtable(" + i + ",5," + "'requestqtyoftile" + i + "')>" +
        "</div>" +
        "</div>" +
        "<div class='row mb-3'>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=requestweightofcarton" + i + " class='form-control-label'>وزن هر کارتن<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' name=requestweightofcarton" + i + " id=requestweightofcarton" + i + " value='1' onkeyup=showtable(" + i + ",6," + "'requestweightofcarton" + i + "')>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=requestsqmeterincarton" + i + " class='form-control-label'>sq. meter in a carton<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' name=requestsqmeterincarton" + i + " id=requestsqmeterincarton" + i + " value='1' onkeyup=showtable(" + i + ",7," + "'requestsqmeterincarton" + i + "')>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=requestcartons" + i + " class='form-control-label'>کارتن ها<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' name=requestcartons" + i + " id=requestcartons" + i + " value='1' onkeyup=showtable(" + i + ",8," + "'requestcartons" + i + "')>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=requestqtysqm" + i + " class='form-control-label'>QTY. sqm<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' name=requestqtysqm" + i + " id=requestqtysqm" + i + " value='1' onkeyup=showtable(" + i + ",9," + "'requestqtysqm" + i + "')>" +
        "</div>" +
        "</div>" +
        "<div class='row mb-3'>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=requestunitprice" + i + " class='form-control-label'>قیمت واحد<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' name=requestunitprice" + i + " id=requestunitprice" + i + " value='1' onkeyup=showtable(" + i + ",10," + "'requestunitprice" + i + "')>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=requesttotalprice" + i + " class='form-control-label'>قیمت مجموع<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' name=requesttotalprice" + i + " id=requesttotalprice" + i + " value='1' onkeyup=showtable(" + i + ",11," + "'requesttotalprice" + i + "')>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=requestnetweight" + i + " class='form-control-label'>Net/Kg Weight<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' name=requestnetweight" + i + " id=requestnetweight" + i + " value='1' onkeyup=showtable(" + i + ",12," + "'requestnetweight" + i + "')>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=requestgrossweight" + i + " class='form-control-label'>Gross/Kg Weight<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' name=requestgrossweight" + i + " id=requestgrossweight" + i + " value='1' onkeyup=showtable(" + i + ",13," + "'requestgrossweight" + i + "')>" +
        "</div>" +
        "</div>" +
        "<div class='row mb-3'>" +
        "<div class='col-12'>" +
        "<button class='btn btn-success' id=btn" + i + " onclick='showInputs(" + j + ")'><i class='fas fa-plus'></i></button>" +
        "<button class='btn btn-danger mr-2' id=btnhide" + i + " onclick='hideInputs(" + i + ")'><i class='fas fa-minus'></i></button>" +
        "</div>" +
        "</div>" +
        "</div>"
    );
    if (i == 1) {
        $("#showrequests tbody").append(
            "<tr id=tr" + i + ">" +
            "<td class='text-center' id='td1'>" + i + "</td>" +
            "<td class='text-center' id='td2'></td>" +
            "<td class='text-center' id='td3'></td>" +
            "<td class='text-center' id='td4'></td>" +
            "<td class='text-center' id='td5'></td>" +
            "<td class='text-center' id='td6'></td>" +
            "<td class='text-center' id='td7'></td>" +
            "<td class='text-center' id='td8'></td>" +
            "<td class='text-center' id='td9'></td>" +
            "<td class='text-center' id='td10'></td>" +
            "<td class='text-center' id='td11'></td>" +
            "<td class='text-center' id='td12'></td>" +
            "<td class='text-center' id='td13'></td>" +
            "</tr>" +
            "<tr class='table-light'>" +
            "<td class='text-center'><strong>مجموع</strong></td>" +
            "<td class='text-center' id='td2'></td>" +
            "<td class='text-center' id='td3'></td>" +
            "<td class='text-center' id='td4'></td>" +
            "<td class='text-center' id='td5'></td>" +
            "<td class='text-center' id='td6'></td>" +
            "<td class='text-center' id='td7'></td>" +
            "<td class='text-center' id='td8'></td>" +
            "<td class='text-center' id='td9'></td>" +
            "<td class='text-center' id='td10'></td>" +
            "<td class='text-center' id='td11'></td>" +
            "<td class='text-center' id='td12'></td>" +
            "<td class='text-center' id='td13'></td>" +
            "</tr>"
        );
    }
    if (i > 1) {
        $("#showrequests tbody tr:last-child").before(
            "<tr id=tr" + i + ">" +
            "<td class='text-center' id='td1'>" + i + "</td>" +
            "<td class='text-center' id='td2'></td>" +
            "<td class='text-center' id='td3'></td>" +
            "<td class='text-center' id='td4'></td>" +
            "<td class='text-center' id='td5'></td>" +
            "<td class='text-center' id='td6'></td>" +
            "<td class='text-center' id='td7'></td>" +
            "<td class='text-center' id='td8'></td>" +
            "<td class='text-center' id='td9'></td>" +
            "<td class='text-center' id='td10'></td>" +
            "<td class='text-center' id='td11'></td>" +
            "<td class='text-center' id='td12'></td>" +
            "<td class='text-center' id='td13'></td>" +
            "</tr>"
        );
    }
    CKEDITOR.replace('editor' + i);
}

function showtable(i, j, id) {
    var text = $("#" + id).val();
    $("#tr" + i + " > #td" + j).empty();
    $("#tr" + i + " > #td" + j).append("<p>" + text + "</p>");
    showSum();
}

function hideInputs(i) {
    var pack_count = parseInt($("#pack_count").val()) - 1;
    $("#pack_count").val(pack_count);
    var sumRequest3 = parseInt($("#showrequests tbody tr:last-child #td3").text());
    var Request3 = parseInt($("#showrequests tbody #tr" + i + " #td3").text());
    var Result3 = sumRequest3 - Request3;
    $("#showrequests tbody tr:last-child #td3").empty();
    $("#showrequests tbody tr:last-child #td3").append(Result3);
    var sumRequest4 = parseInt($("#showrequests tbody tr:last-child #td4").text());
    var Request4 = parseInt($("#showrequests tbody #tr" + i + " #td4").text());
    var Result4 = sumRequest4 - Request4;
    $("#showrequests tbody tr:last-child #td4").empty();
    $("#showrequests tbody tr:last-child #td4").append(Result4);
    var sumRequest5 = parseInt($("#showrequests tbody tr:last-child #td5").text());
    var Request5 = parseInt($("#showrequests tbody #tr" + i + " #td5").text());
    var Result5 = sumRequest5 - Request5;
    $("#showrequests tbody tr:last-child #td5").empty();
    $("#showrequests tbody tr:last-child #td5").append(Result5);
    var sumRequest6 = parseInt($("#showrequests tbody tr:last-child #td6").text());
    var Request6 = parseInt($("#showrequests tbody #tr" + i + " #td6").text());
    var Result6 = sumRequest6 - Request6;
    $("#showrequests tbody tr:last-child #td6").empty();
    $("#showrequests tbody tr:last-child #td6").append(Result6);
    var sumRequest7 = parseInt($("#showrequests tbody tr:last-child #td7").text());
    var Request7 = parseInt($("#showrequests tbody #tr" + i + " #td7").text());
    var Result7 = sumRequest7 - Request7;
    $("#showrequests tbody tr:last-child #td7").empty();
    $("#showrequests tbody tr:last-child #td7").append(Result7);
    var sumRequest8 = parseInt($("#showrequests tbody tr:last-child #td8").text());
    var Request8 = parseInt($("#showrequests tbody #tr" + i + " #td8").text());
    var Result8 = sumRequest8 - Request8;
    $("#showrequests tbody tr:last-child #td8").empty();
    $("#showrequests tbody tr:last-child #td8").append(Result8);
    var sumRequest9 = parseInt($("#showrequests tbody tr:last-child #td9").text());
    var Request9 = parseInt($("#showrequests tbody #tr" + i + " #td9").text());
    var Result9 = sumRequest9 - Request9;
    $("#showrequests tbody tr:last-child #td9").empty();
    $("#showrequests tbody tr:last-child #td9").append(Result9);
    var sumRequest10 = parseInt($("#showrequests tbody tr:last-child #td10").text());
    var Request10 = parseInt($("#showrequests tbody #tr" + i + " #td10").text());
    var Result10 = sumRequest10 - Request10;
    $("#showrequests tbody tr:last-child #td10").empty();
    $("#showrequests tbody tr:last-child #td10").append(Result10);
    var sumRequest11 = parseInt($("#showrequests tbody tr:last-child #td11").text());
    var Request11 = parseInt($("#showrequests tbody #tr" + i + " #td11").text());
    var Result11 = sumRequest11 - Request11;
    $("#showrequests tbody tr:last-child #td11").empty();
    $("#showrequests tbody tr:last-child #td11").append(Result11);
    var sumRequest12 = parseInt($("#showrequests tbody tr:last-child #td12").text());
    var Request12 = parseInt($("#showrequests tbody #tr" + i + " #td12").text());
    var Result12 = sumRequest12 - Request12;
    $("#showrequests tbody tr:last-child #td12").empty();
    $("#showrequests tbody tr:last-child #td12").append(Result12);
    var sumRequest13 = parseInt($("#showrequests tbody tr:last-child #td13").text());
    var Request13 = parseInt($("#showrequests tbody #tr" + i + " #td13").text());
    var Result13 = sumRequest13 - Request13;
    $("#showrequests tbody tr:last-child #td13").empty();
    $("#showrequests tbody tr:last-child #td13").append(Result13);

    $("#input" + i).remove();
    $("#showrequests tbody #tr" + i).remove();

    if ($(".isset").length == 0) {
        $("#input" + i).remove();
        $("#showrequests tbody tr:last-child").remove();
        $("#request .card-body").append("<div id=input" + i + "><div class='row mb-3'>" +
            "<div class='col-12'>" +
            "<button class='btn btn-success' id=btn" + i + " onclick='showInputs(" + i + ")'><i class='fas fa-plus'></i></button>" +
            "</div>" +
            "</div>" +
            "</div>"
        );
    }
    if ($(".isset").length > 0) {
        var before = i - 1;
        $("#input" + before).append("<div class='row mb-3'>" +
            "<div class='col-12'>" +
            "<button class='btn btn-success' id=btn" + before + " onclick='showInputs(" + i + ")'><i class='fas fa-plus'></i></button>" +
            "<button class='btn btn-danger mr-2' id=btnhide" + before + " onclick='hideInputs(" + before + ")'><i class='fas fa-minus'></i></button>" +
            "</div>" +
            "</div>"
        );
    }
}

function showSum() {
    var len = $("#showrequests tbody tr").length;
    var sumRequestNumber = 0;
    var sumRequestQtyOfCartons = 0;
    var sumRequestQtyOfTile = 0;
    var sumRequestWeightOfCarton = 0;
    var sumRequestsqMeterInCarton = 0;
    var sumRequestCartons = 0;
    var sumRequestQtySqm = 0;
    var sumRequestUnitPrice = 0;
    var sumRequestTotalPrice = 0;
    var sumRequestNetWeight = 0;
    var sumRequestGrossWeight = 0;
    for (i = 1; i < len; i++) {
        sumRequestNumber = sumRequestNumber + parseInt($("#tr" + i + " #td3").text());
        sumRequestQtyOfCartons = sumRequestQtyOfCartons + parseInt($("#tr" + i + " #td4").text());
        sumRequestQtyOfTile = sumRequestQtyOfTile + parseInt($("#tr" + i + " #td5").text());
        sumRequestWeightOfCarton = sumRequestWeightOfCarton + parseInt($("#tr" + i + " #td6").text());
        sumRequestsqMeterInCarton = sumRequestsqMeterInCarton + parseInt($("#tr" + i + " #td7").text());
        sumRequestCartons = sumRequestCartons + parseInt($("#tr" + i + " #td8").text());
        sumRequestQtySqm = sumRequestQtySqm + parseInt($("#tr" + i + " #td9").text());
        sumRequestUnitPrice = sumRequestUnitPrice + parseInt($("#tr" + i + " #td10").text());
        sumRequestTotalPrice = sumRequestTotalPrice + parseInt($("#tr" + i + " #td11").text());
        sumRequestNetWeight = sumRequestNetWeight + parseInt($("#tr" + i + " #td12").text());
        sumRequestGrossWeight = sumRequestGrossWeight + parseInt($("#tr" + i + " #td13").text());

    }
    if (sumRequestNumber > 0) {
        $("#showrequests tbody tr:last-child #td3").empty();
        $("#showrequests tbody tr:last-child #td3").append("<strong>" + sumRequestNumber + "</strong>")
    }
    if (sumRequestQtyOfCartons > 0) {
        $("#showrequests tbody tr:last-child #td4").empty();
        $("#showrequests tbody tr:last-child #td4").append("<strong>" + sumRequestQtyOfCartons + "</strong>")
    }
    if (sumRequestQtyOfTile > 0) {
        $("#showrequests tbody tr:last-child #td5").empty();
        $("#showrequests tbody tr:last-child #td5").append("<strong>" + sumRequestQtyOfTile + "</strong>")
    }
    if (sumRequestWeightOfCarton > 0) {
        $("#showrequests tbody tr:last-child #td6").empty();
        $("#showrequests tbody tr:last-child #td6").append("<strong>" + sumRequestWeightOfCarton + "</strong>")
    }
    if (sumRequestsqMeterInCarton > 0) {
        $("#showrequests tbody tr:last-child #td7").empty();
        $("#showrequests tbody tr:last-child #td7").append("<strong>" + sumRequestsqMeterInCarton + "</strong>")
    }
    if (sumRequestCartons > 0) {
        $("#showrequests tbody tr:last-child #td8").empty();
        $("#showrequests tbody tr:last-child #td8").append("<strong>" + sumRequestCartons + "</strong>")
    }
    if (sumRequestQtySqm > 0) {
        $("#showrequests tbody tr:last-child #td9").empty();
        $("#showrequests tbody tr:last-child #td9").append("<strong>" + sumRequestQtySqm + "</strong>")
    }
    if (sumRequestUnitPrice > 0) {
        $("#showrequests tbody tr:last-child #td10").empty();
        $("#showrequests tbody tr:last-child #td10").append("<strong>" + sumRequestUnitPrice + "</strong>")
    }
    if (sumRequestTotalPrice > 0) {
        $("#showrequests tbody tr:last-child #td11").empty();
        $("#showrequests tbody tr:last-child #td11").append("<strong>" + sumRequestTotalPrice + "</strong>")
    }
    if (sumRequestNetWeight > 0) {
        $("#showrequests tbody tr:last-child #td12").empty();
        $("#showrequests tbody tr:last-child #td12").append("<strong>" + sumRequestNetWeight + "</strong>")
    }
    if (sumRequestGrossWeight > 0) {
        $("#showrequests tbody tr:last-child #td13").empty();
        $("#showrequests tbody tr:last-child #td13").append("<strong>" + sumRequestGrossWeight + "</strong>")
    }
}

/*Rider*/

function riderShowInputs(i) {
    var pack_count = parseInt($("#rider_count").val()) + 1;
    $("#rider_count").val(pack_count);
    $("#riderinput" + i).remove();
    var j = i + 1;
    if (i > 1) {
        var before = i - 1;
        $("#riderinput" + before + " .row:last-child").remove();
    }
    $("#rider .card-body").append(
        "<div id=riderinput" + i + " class='riderisset'>" +
        "<hr>" +
        "<div class='row mb-3 riderinput" + i + "'>" +
        "<div class='col-12'>" +
        "<h3><strong>راننده " + i + "</h3>" +
        "</div>" +
        "</div>" +
        "<div class='row mb-3'>" +
        "<div class='col-12 col-md-3'>" +
        "<div class='form-group'>" +
        "<label for='carnumber' class='form-control-label'>شماره ماشین<span class='text-danger'>*</span></label>" +
        "<div class='row justify-content-between'>" +
        "<div class='col-12'>" +
        "<input type='text' name=carnum4" + i + " id=carnum4" + i + " class='form-control w-20 text-center ml-1' maxlength='2' onkeyup=ridercarnumber(" + i + ")>" +
        "<span class='w-5'>-</span>" +
        "<input type='text' name=carnum3" + i + " id=carnum3" + i + " class='form-control w-30 text-center mx-1' maxlength='3' onkeyup=ridercarnumber(" + i + ")>" +
        "<input type='text' name=carnum2" + i + " id=carnum2" + i + " class='form-control w-15 text-center mx-1' style='padding:0.375rem 0.45rem;' maxlength='1' onkeyup=ridercarnumber(" + i + ")>" +
        "<input type='text' name=carnum1" + i + " id=carnum1" + i + " class='form-control w-20 text-center mr-1' maxlength='2' onkeyup=ridercarnumber(" + i + ")>" +
        "</div>" +
        "</div>" +
        "<small>مثال : 23 - 533 ع 71</small>" +
        "</div>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=ridercode" + i + " class='form-control-label'>کد ملی راننده<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' id=ridercode" + i + " name=ridercode" + i + " onkeyup=ridershowtable(" + i + ",3," + "'ridercode" + i + "')>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=ridername" + i + " class='form-control-label'>نام راننده<span class='text-danger'>*</span></label>" +
        "<input type='text' name=ridername" + i + " class='form-control' id=ridername" + i + " onkeyup=ridershowtable(" + i + ",4," + "'ridername" + i + "')>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=ridermobile" + i + " class='form-control-label'>شماره موبایل<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' name=ridermobile" + i + " id=ridermobile" + i + " value='09' onkeyup=ridershowtable(" + i + ",5," + "'ridermobile" + i + "')>" +
        "</div>" +
        "</div>" +
        "<div class='row mb-3'>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=ridertypecar" + i + " class='form-control-label'>نوع تریلی<span class='text-danger'>*</span></label>" +
        "<select class='form-control' name=ridertypecar" + i + " id=ridertypecar" + i + " onchange=ridershowtable(" + i + ",6," + "'ridertypecar" + i + "')>" +
        "<option disabled selected>نوع تریلی را مشخص کنید</option>"+
        "<option>کفی</option>"+
        "<option>لبه</option>"+
        "<option>چادری</option>"+
        "<option>ترانزیت</option>"+
        "<option>کانتینر 20 فوت</option>"+
        "<option>کانتینر 40 فوت</option>"+
        "</select>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=riderqtyofpallet" + i + " class='form-control-label'>تعداد پالت<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' name=riderqtyofpallet" + i + " id=riderqtyofpallet" + i + " value='1' onkeyup=ridershowtable(" + i + ",7," + "'riderqtyofpallet" + i + "')>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=riderbaskolnullweight" + i + " class='form-control-label'>وزن خالی قبض باسکول<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' name=riderbaskolnullweight" + i + " id=riderbaskolnullweight" + i + " value='1' onkeyup=ridershowtable(" + i + ",8," + "'riderbaskolnullweight" + i + "')>" +
        "</div>" +
        "<div class='col-12 col-md-3'>" +
        "<label for=riderbaskolfullweight" + i + " class='form-control-label'>وزن پر قبض باسکول<span class='text-danger'>*</span></label>" +
        "<input type='text' class='form-control' name=riderbaskolfullweight" + i + " id=riderbaskolfullweight" + i + " value='1' onkeyup=ridershowtable(" + i + ",9," + "'riderbaskolfullweight" + i + "')>" +
        "</div>" +
        "</div>" +
        "<div class='row mb-3'>" +
        "<div class='col-12'>" +
        "<div class='form-group'>" +
        "<label for=ridereditor" + i + " class='form-control-label'>توضیحات<span class='text-danger'>*</span></label>" +
        "<textarea type='text' name=riderdesc" + i + " id=ridereditor" + i + " class='form-control'></textarea>" +
        "</div>" +
        "</div>" +
        "</div>" +
        "<div class='row mb-3'>" +
        "<div class='col-12'>" +
        "<button class='btn btn-success' id=btn" + i + " onclick='riderShowInputs(" + j + ")'><i class='fas fa-plus'></i></button>" +
        "<button class='btn btn-danger mr-2' id=btnhide" + i + " onclick='riderHideInputs(" + i + ")'><i class='fas fa-minus'></i></button>" +
        "</div>" +
        "</div>" +
        "</div>"
    );

    $("#showrider tbody").append(
        "<tr id=ridertr" + i + ">" +
        "<td class='text-center' id='td1'>" + i + "</td>" +
        "<td class='text-center' id='td2'></td>" +
        "<td class='text-center' id='td3'></td>" +
        "<td class='text-center' id='td4'></td>" +
        "<td class='text-center' id='td5'></td>" +
        "<td class='text-center' id='td6'></td>" +
        "<td class='text-center' id='td7'></td>" +
        "<td class='text-center' id='td8'></td>" +
        "<td class='text-center' id='td9'></td>" +
        "</tr>"
    );

    CKEDITOR.replace('ridereditor' + i);
}

function ridershowtable(i, j, id) {
    var text = $("#" + id).val();
    $("#ridertr" + i + " > #td" + j).empty();
    $("#ridertr" + i + " > #td" + j).append("<p>" + text + "</p>");
}

function riderHideInputs(i) {
    var pack_count = parseInt($("#rider_count").val()) - 1;
    $("#rider_count").val(pack_count);
    var sumRequest3 = parseInt($("#showrider tbody tr:last-child #td3").text());
    var Request3 = parseInt($("#showrider tbody #ridertr" + i + " #td3").text());
    var Result3 = sumRequest3 - Request3;
    $("#showrider tbody tr:last-child #td3").empty();
    $("#showrider tbody tr:last-child #td3").append(Result3);
    var sumRequest4 = parseInt($("#showrider tbody tr:last-child #td4").text());
    var Request4 = parseInt($("#showrider tbody #ridertr" + i + " #td4").text());
    var Result4 = sumRequest4 - Request4;
    $("#showrider tbody tr:last-child #td4").empty();
    $("#showrider tbody tr:last-child #td4").append(Result4);
    var sumRequest5 = parseInt($("#showrider tbody tr:last-child #td5").text());
    var Request5 = parseInt($("#showrider tbody #ridertr" + i + " #td5").text());
    var Result5 = sumRequest5 - Request5;
    $("#showrider tbody tr:last-child #td5").empty();
    $("#showrider tbody tr:last-child #td5").append(Result5);
    var sumRequest6 = parseInt($("#showrider tbody tr:last-child #td6").text());
    var Request6 = parseInt($("#showrider tbody #ridertr" + i + " #td6").text());
    var Result6 = sumRequest6 - Request6;
    $("#showrider tbody tr:last-child #td6").empty();
    $("#showrider tbody tr:last-child #td6").append(Result6);
    var sumRequest7 = parseInt($("#showrider tbody tr:last-child #td7").text());
    var Request7 = parseInt($("#showrider tbody #ridertr" + i + " #td7").text());
    var Result7 = sumRequest7 - Request7;
    $("#showrider tbody tr:last-child #td7").empty();
    $("#showrider tbody tr:last-child #td7").append(Result7);
    var sumRequest8 = parseInt($("#showrider tbody tr:last-child #td8").text());
    var Request8 = parseInt($("#showrider tbody #ridertr" + i + " #td8").text());
    var Result8 = sumRequest8 - Request8;
    $("#showrider tbody tr:last-child #td8").empty();
    $("#showrider tbody tr:last-child #td8").append(Result8);
    var sumRequest9 = parseInt($("#showrider tbody tr:last-child #td9").text());
    var Request9 = parseInt($("#showrider tbody #ridertr" + i + " #td9").text());
    var Result9 = sumRequest9 - Request9;
    $("#showrider tbody tr:last-child #td9").empty();
    $("#showrider tbody tr:last-child #td9").append(Result9);

    $("#riderinput" + i).remove();
    $("#showrider tbody #ridertr" + i).remove();

    if ($(".riderisset").length == 0) {
        $("#riderinput" + i).remove();
        $("#showrider tbody tr:last-child").remove();
        $("#rider .card-body").append("<div id=riderinput" + i + "><div class='row mb-3'>" +
            "<div class='col-12'>" +
            "<button class='btn btn-success' id=riderbtn" + i + " onclick='riderShowInputs(" + i + ")'><i class='fas fa-plus'></i></button>" +
            "</div>" +
            "</div>" +
            "</div>"
        );
    }
    if ($(".riderisset").length > 0) {
        var before = i - 1;
        $("#riderinput" + before).append("<div class='row mb-3'>" +
            "<div class='col-12'>" +
            "<button class='btn btn-success' id=riderbtn" + before + " onclick='riderShowInputs(" + i + ")'><i class='fas fa-plus'></i></button>" +
            "<button class='btn btn-danger mr-2' id=btnhide" + before + " onclick='riderHideInputs(" + before + ")'><i class='fas fa-minus'></i></button>" +
            "</div>" +
            "</div>"
        );
    }
}

function ridercarnumber(i, id) {
    var text = '';
    var carnum1 = $("#carnum1" + i).val();
    var carnum2 = $("#carnum2" + i).val();
    var carnum3 = $("#carnum3" + i).val();
    var carnum4 = $("#carnum4" + i).val();
    text = carnum4 + ' - ' + carnum3 + ' ' + carnum2 + ' ' + carnum1;
    $("#ridertr" + i + " > #td2").empty();
    $("#ridertr" + i + " > #td2").append("<p>" + text + "</p>");
}
