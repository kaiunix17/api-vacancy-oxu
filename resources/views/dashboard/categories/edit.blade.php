@extends('dashboard.layouts.master')
@section('content')
    <div class="card">
        <form action="{{ route('dashboard.categories.update',$category) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card-header">
                <h5 class="mb-0">Vakansiya categoriyalarini qo'shish</h5>
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger">{{$error}}</div>
                    @endforeach
                @endif
            </div>

            <div class="card-body row">
                <div class="mb-3 col-md-12">
                    <label for="title" class="form-label">Categoriya nomi</label>
                    <textarea type="text" id="title" class="form-control" rows="5" cols="3"
                              name="title"
                              placeholder="Sarlavha">{{ $category->title }}</textarea>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary w-100">Saqlash <i class="ph-paper-plane-tilt ms-2"></i>
                </button>
            </div>
        </form>
    </div>
@endsection
