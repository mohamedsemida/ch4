<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    // Display all products
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // Show create form
    public function create()
    {
        return view('products.create');
    }

    // Store new product
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        Product::create($request->all());
        return redirect()->route('products.index')->with('success', 'Product created successfully');
    }

    // Show edit form - VULNERABLE to SQL Injection
    public function edit($id)
    {
        // VULNERABLE: Using raw query without prepared statements
        $product = DB::select("SELECT * FROM products WHERE id = $id");
        
        if (empty($product)) {
            abort(404);
        }
        
        return view('products.edit', ['product' => (object)$product[0]]);
    }

    // Update product
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());
        
        return redirect()->route('products.index')->with('success', 'Product updated successfully');
    }

    // Delete product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        
        return redirect()->route('products.index')->with('success', 'Product deleted successfully');
    }

    // Search products - VULNERABLE to SQL Injection
    public function search(Request $request)
    {
        $query = $request->input('q', '');
        
        // VULNERABLE: Using raw query without prepared statements
        $products = DB::select("SELECT * FROM products WHERE name LIKE '%$query%' OR description LIKE '%$query%'");
        
        return view('products.search', compact('products', 'query'));
    }

    // Secure search using prepared statements
    public function searchSecure(Request $request)
    {
        $query = $request->input('q', '');
        
        // SECURE: Using prepared statements
        $products = DB::select("SELECT * FROM products WHERE name LIKE ? OR description LIKE ?", ["%$query%", "%$query%"]);
        
        return view('products.search', compact('products', 'query'));
    }

    // Example using DB::unprepared - INTENTIONALLY VULNERABLE
    public function unpreparedExample(Request $request)
    {
        $query = $request->input('q', '');
        
        // DB::unprepared is used for DDL statements (CREATE, ALTER, DROP)
        // or for executing multiple statements at once
        // NEVER use it with user input for DML (SELECT, INSERT, UPDATE, DELETE)
        
        // DANGEROUS EXAMPLE - DO NOT USE IN PRODUCTION:
        DB::unprepared("SELECT * FROM products WHERE name = '$query'");
        
        return response()->json(['message' => 'This is intentionally vulnerable!']);
    }

    // Secure use of DB::unprepared
    public function unpreparedSecureExample()
    {
        // CORRECT usage: DB::unprepared is for DDL statements without user input
        // Example: Creating a stored procedure or trigger
        DB::unprepared('
            CREATE PROCEDURE IF NOT EXISTS get_expensive_products()
            BEGIN
                SELECT * FROM products WHERE price > 100;
            END
        ');
        
        return response()->json(['message' => 'Stored procedure created safely']);
    }
}
