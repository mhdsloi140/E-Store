@extends('layouts.index')
@section('content')
<div class="p-5 bg-light rounded">
    <div class="row g-4" style="margin-top: 150px">
        <div class="col-12">
            <div class="text-center mx-auto" style="max-width: 100%;">
                <h1 class="text-primary">ابقى على تواصل</h1>

            </div>
        </div>

        <div class="col-lg-20">
            <form action="/savereview" method="POST" dir="rtl">
                @csrf()
                <input type="text" class="w-100 form-control border-0 py-3 mb-4" placeholder="الاسم" name="name"  width="100%">
                <input type="email" class="w-100 form-control border-0 py-3 mb-4" placeholder="البريد الالكتروني" name="email" width="100%">
                <input type="text" class="w-100 form-control border-0 py-3 mb-4" placeholder="رقم الهاتف" name="phonenumber">
                <input type="text" class="w-100 form-control border-0 py-3 mb-4" placeholder="المهنة" name="job">

            <textarea class="w-100 form-control border-0 mb-4" rows="5" cols="10" placeholder=" الرسالة" name="message"></textarea>
                <button class="w-100 btn form-control border-secondary py-3 bg-white text-primary " type="submit">مشاركة</button>
            </form>
        </div>

    </div>
</div>
@endsection
