@extends('layouts.app')
{{-- @section('content') --}}

<div class="container  mt-5">

    <form action="{{ route('products.store') }}" method="POST" class="w-50 mx-auto border p-5 rounded ">
         @csrf
           @include('layouts.includes.success')
           @include('layouts.includes.errors')

            @if (session()->has('errors'))
              <div class="alert alert-danger">
                @foreach (session('errors')->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
              </div>
          @endif
        <h3 class="mb-2 text-secondary">create product</h3>
        <div class="mb-3">
            <label for="name" class="form-label"> Product Name</label>
            <input type="text" class="form-control" name="name" id="name" value="{{old('name')}}" placeholder="enter product name....">
         {{-- @error('name')

            <span class="text-danger">{{$message}}</span>

        @enderror --}}
        </div>

        <div class="mb-3">
            <label for="price" class="form-label"> Product Price</label>
            <input type="number" class="form-control" name="price" id="price"
                value="{{old('price')}}" placeholder="enter product price....">
            {{-- @error('price')

            <span class="text-danger">{{$message}}</span>

            @enderror --}}
        </div>
        <div class="mb-3">
            <label for="category" class="form-label"></label>
            <select class="form-select" name="category_id" id="category">
                <option value="{{old('category_id')}}">Select Category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>

        </div>
        <div class="mb-3">
           <label for="sub_category" class="form-label"></label>
            <select class="form-select" name="sub_category_id" id="sub_category">
                 <option value="{{old('sub_category_id')}}">Select Sub Category </option>
                 @foreach ($categories as $category)
                 <optgroup label="{{ $category->name }}">
                     @foreach ($category->children as $subCategory)
                         <option value="{{ $subCategory->id }}">{{ $subCategory->name }}</option>
                     @endforeach
                 </optgroup>
                 @endforeach

            </select>

        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>



{{-- @endsection --}}

