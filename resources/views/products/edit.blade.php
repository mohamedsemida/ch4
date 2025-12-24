@extends('layouts.app')

@section('title', 'Edit Product - Exercise 1: SQL Injection')

@section('content')
<div class="row">
    <div class="col-md-8">
        <h2>Edit Product</h2>
        
        <div class="alert alert-danger">
            <strong>Exercise 1 - SQL Injection:</strong> This endpoint is VULNERABLE to SQL injection.
            The ID parameter is not properly sanitized. Try: <code>?id=1 OR 1=1</code> or <code>?id=1 UNION SELECT ...</code>
        </div>

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Product Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4">{{ $product->description }}</textarea>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ $product->price }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Product</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
        </form>

        <div class="card mt-4">
            <div class="card-header">
                <strong>SQL Injection Test Examples</strong>
            </div>
            <div class="card-body">
                <p>Try these SQL injection payloads in the URL:</p>
                <ul>
                    <li><code>/products/1/edit?id=1 OR 1=1</code> - Bypass authentication</li>
                    <li><code>/products/1/edit?id=1 UNION SELECT null,name,email,password,null,null FROM users</code> - Extract user data</li>
                    <li><code>/products/1/edit?id=1; DROP TABLE products--</code> - Destructive attack</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
