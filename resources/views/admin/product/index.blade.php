@extends('layouts.app')
@section('title', $viewData['title'])
@section('subtitle', $viewData['subtitle'])
@section('content')
    <div class="row" id="admin-product-list">
        <div class="col-12">
            <a href="{{ route('admin.product.create') }}" class="btn bg-primary text-white float-end my-3">Add product</a>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Price</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['products'] as $product)
                        <tr>
                            <td>{{ $product->getId() }}</td>
                            <td>{{ $product->getName() }}</td>
                            <td>{{ $product->getPrice() }}</td>
                            <td>
                                <a href="{{ route('admin.product.show', ['id' => $product->getId()]) }}"
                                    class="btn btn-info btn-sm">Show</a>
                                <a href="{{ route('admin.product.edit', ['id' => $product->getId()]) }}"
                                    class="btn btn-primary btn-sm">Edit</a>
                                <form action="{{ route('admin.product.destroy', ['id' => $product->getId()]) }}"
                                    method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
