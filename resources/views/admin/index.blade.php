@extends('layouts.app')
@section('title', $viewData['title'])
@section('subtitle', $viewData['subtitle'])
@section('content')
    <div class="row">
        <div class="col-md-6 col-lg-3 mb-2">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Products</h5>
                    <p class="card-text">Manage products</p>
                    <a href="{{ route('admin.product.index') }}" class="btn btn-light">Go to Products</a>
                </div>
            </div>
        </div>
    </div>
@endsection
