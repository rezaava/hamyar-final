<template>
    <div class="row">

        <div v-if="this.role == 'admin' || this.role == 'clearance' || this" class="col-sm-12 col-md-2">
            <label for="exampleFormControlInput1">شرکت</label>
            <select name="factory" class="form-control">
                <option selected value="">شرکت را انتخاب کنید</option>
                @foreach($factories as $factory)
                <option @if(isset($old) && $old['factory'] == $factory->id) selected @endif value="{{$factory->id}}">{{$factory->name}}</option>
                @endforeach
            </select>
        </div>

        <div class="col-sm-12 @if($role == "admin" || $role == "clearance") col-md-2 @else col-md-3 @endif">
        <label for="exampleFormControlInput1">کشور</label>
        <select name="country" class="country-statis form-control">
            <option selected value="">کشور را مشخص کنید</option>
            <!--<input v-validate="'required'" type="text" class="form-control" name="country">-->
            @foreach($countries as $country)
            <option @if(isset($old) && $old['country'] == $country->name) selected @endif value="{{$country->name}}">{{$country->name}}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-12 @if($role == "admin" || $role == "clearance") col-md-2 @else col-md-3 @endif">
    <label for="exampleFormControlInput1">مرز</label>
    <select name="border" class="form-control">
        <option selected value="">مرز را مشخص کنید</option>
        @foreach($borders as $border)
        <option @if(isset($old) && $old['border'] == $border) selected @endif>{{$border}}</option>
        @endforeach
    </select>
    </div>
    <div class="col-sm-12 col-md-3">
        <div class="form-group">
            <label for="exampleFormControlInput1">تاریخ شروع</label>
            <input name="start" type="text" @if(isset($old) && $old['start'] != null) value="{{$old['start']}}" @endif class="form-control datapicker" id="exampleFormControlInput1" placeholder="">
        </div>
    </div>
    <div class="col-sm-12 col-md-3">
        <div class="form-group">
            <label for="exampleFormControlInput1">تاریخ پایان</label>
            <input name="end" type="text" @if(isset($old) && $old['end'] != null) value="{{$old['end']}}" @endif class="form-control datapicker" id="exampleFormControlInput1" placeholder="">
        </div>
    </div>
    <div class="col-sm-12 col-md-3">
        <div class="form-group">
            <label for="exampleFormControlInput1">نوع</label>
            <select name="type" type="text" class="form-control">
                <option selected value="">نوع را انتخاب کنید</option>
                <option @if(isset($old) && $old['type'] == "1") selected @endif value="1">وصول</option>
                <option @if(isset($old) && $old['type'] == "2") selected @endif value="2">عدم وصول</option>
                <option @if(isset($old) && $old['type'] == "3") selected @endif value="3">جریمه</option>
                <option @if(isset($old) && $old['type'] == "4") selected @endif value="4">ابطال شده</option>
                <option @if(isset($old) && $old['type'] == "5") selected @endif value="5">استرداد</option>
                <option @if(isset($old) && $old['type'] == "6") selected @endif value="6">ورود از محل موقت</option>
            </select>
        </div>
    </div>
    <div class="col-sm-12 col-md-9" style="padding: 28px;">
        <button name="subject[]" value="get" type="submit" class="btn btn-info">دریافت آمار</button>
        <button name="subject[]" value="excel" type="submit" class="btn btn-success">دریافت اکسل</button>
    </div>
    </div>
</template>

<script>
    export default {
        name: "Statistic",
        props : ["role"]
    }
</script>

<style scoped>

</style>
