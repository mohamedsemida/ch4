@extends('layouts.app')

@section('title', 'Products - Exercise 2 & 3: XSS Attacks')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Product Listing</h2>
        
        <!-- Exercise 2: Reflected XSS - User Info Display (VULNERABLE) -->
        @auth
        <div class="card my-2">
            <div class="card-body">
                Dear <span id='name'>{{ auth()->user()->name }}</span>, your credit is <span id='credit'>{{ auth()->user()->credit }}</span>
            </div>
        </div>
        @endauth

        <div class="mb-3">
            <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
            <a href="{{ route('products.search') }}" class="btn btn-secondary">Search Products</a>
        </div>

        <div class="alert alert-warning">
            <strong>Exercise 2 - Reflected XSS:</strong> Try accessing this page with a malicious query parameter to steal user info.<br>
            <strong>Exercise 3 - Stored XSS:</strong> Products below may contain stored XSS payloads.
        </div>

        <div class="row">
            @forelse($products as $product)
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <!-- VULNERABLE: Not escaping output for Exercise 3 (Stored XSS) -->
                            <h5 class="card-title">{!! $product->name !!}</h5>
                            <p class="card-text">{!! $product->description !!}</p>
                            <p class="card-text"><strong>Price: ${{ $product->price }}</strong></p>
                            <div class="btn-group" role="group">
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted">No products found.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<!-- Exercise 4: DOM-based XSS - Process URL parameters -->
<script>
    // VULNERABLE: DOM-based XSS
    window.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const message = urlParams.get('message');
        
        if (message) {
            // VULNERABLE: Directly inserting user input into DOM
            const messageDiv = document.createElement('div');
            messageDiv.className = 'alert alert-info';
            messageDiv.innerHTML = message; // DANGEROUS!
            document.querySelector('.container').insertBefore(messageDiv, document.querySelector('.container').firstChild);
        }
    });
</script>
@endpush
@endsection
