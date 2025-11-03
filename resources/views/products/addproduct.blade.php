@extends('layouts.index')
@section('content')

<div class="p-5 bg-light rounded mt-150 mb-150">
    <div class="container " style="margin: 150px">
        <div class="row g-4">
            <div class="col-12">
                <div class="text-center mx-auto" style="max-width: 700px;">
                    <h1 class="text-primary">اضافة منتج</h1>

                </div>
            </div>

            {{-- <div class="col-lg-17">
                <form action="/saveproduct"  method="POST" dir="rtl" enctype="multipart/form-data">
                    @csrf()
                    <input type="text"  class="w-100 form-control border-0 py-3 mb-4"placeholder="اسم المنتج" name="name" value="{{old('name')}}">
                      <span class="text-danger">
                        @error('name')
                        {{$message}}
                        @enderror
                      </span>
                    <input type="number" class="w-100 form-control border-0 py-3 mb-4" placeholder="السعر" name="Pricre" value="{{old('Pricre')}}">
                    <span class="text-danger">
                        @error('Pricre')
                        {{$message}}
                        @enderror
                    </span>
                    <select name="category_id" id="	category_id " class="w-100 form-control border-0 py-3 mb-4">
                        @foreach ($allcategory as $item )
                               <option value="{{$item->id}}"class="w-100 form-control border-0 py-3 mb-4">{{$item->name}}</option>
                        @endforeach
                        <select name="category_id" id="	category_id " class="w-100 form-control border-0 py-3 mb-4">
                            @foreach ($allcategory as $item )
                                   <option value="{{$item->id}}"class="w-100 form-control border-0 py-3 mb-4">{{$item->name}}</option>
                            @endforeach
                        </select>
                    <textarea class="w-100 form-control border-0 mb-4" rows="5" cols="10" placeholder="Description" name="description"  value="{{old('description')}}"></textarea>
                    <span class="text-danger">
                    @error('description')
                    {{$message}}
                    @enderror
                    </span>
                    <input type="file"  class="w-100 form-control border-0 py-3 mb-4"placeholder="Image Path" name="imagepath"  value="{{old('imagepath')}}">
                    <span class="text-danger">
                        @error('imagepath')
                        {{$message}}
                        @enderror
                    </span>
                    <button class="w-100 btn form-control border-secondary py-3 bg-white text-primary " type="submit">اضافة</button>
                </form>
            </div>


            <div class="p-5 bg-light rounded">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="text-center mx-auto" style="max-width: 700px;">
                            <h1 class="text-primary">Get in touch</h1>

                        </div>
                    </div> --}}

                    <div class="col-lg-15">
                        <form  action="/saveproduct"  method="POST" dir="rtl" enctype="multipart/form-data">
                            @csrf()
                            <input type="text" class="w-100 form-control border-0 py-3 mb-4" placeholder="اسم المنتج" name="name" value="{{old('name')}}">
                            <span class="text-danger">
                                @error('name')
                                {{$message}}
                                @enderror
                              </span>
                            <input type="number" class="w-100 form-control border-0 py-3 mb-4" placeholder="السعر" name="Pricre" value="{{old('Pricre')}}">
                            <span class="text-danger">
                                  @error('Pricre')
                                  {{$message}}
                                  @enderror
                            </span>
                            <input type="number" class="w-100 form-control border-0 py-3 mb-4" placeholder="الكمية " name="quantity" value="{{old('quantity')}}">
                            <span class="text-danger">
                                @error('quantity')
                                {{$message}}
                                @enderror
                            </span>
                            <select name="category_id" id="	category_id " class="w-100 form-control border-0 py-3 mb-4">
                                @foreach ($allcategory as $item )
                                       <option value="{{$item->id}}"class="w-100 form-control border-0 py-3 mb-4">{{$item->name}}</option>
                                @endforeach
                            </select>

                            <textarea class="w-100 form-control border-0 mb-4" rows="5" cols="10" placeholder="Description" name="description"  value="{{old('description')}}"></textarea>
                            <span class="text-danger">
                            @error('description')
                            {{$message}}
                            @enderror
                            </span>
                            <input type="file"  class="w-100 form-control border-0 py-3 mb-4"placeholder="Image Path" name="imagepath"  value="{{old('imagepath')}}">
                            <span class="text-danger">
                                @error('imagepath')
                                {{$message}}
                                @enderror
                            </span>
                            <button class="w-100 btn form-control border-secondary py-3 bg-white text-primary " type="submit">اضافة</button>
                        </form>
                    </div>

                </div>
            </div>




        </div>
    </div>

</div>


@endsection
