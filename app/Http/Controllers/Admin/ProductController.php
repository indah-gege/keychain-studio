<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomOrder;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $totalSales     = Order::where('payment_status', 'verified')->sum('total_price');
        $newOrders      = Order::where('order_status', 'pending')->count();
        $totalProducts  = Product::count();
        $totalCustomers = User::where('role', 'user')->count();
        $newCustomOrders = CustomOrder::where('status', 'pending')->count();
        $recentOrders   = Order::with(['user', 'items'])->latest()->take(10)->get();
        $products = Product::paginate(10); // atau Product::all()
    return view('admin.products', compact('products'));

        return view('admin.products', compact(
            'totalSales', 'newOrders', 'totalProducts',
            'totalCustomers', 'newCustomOrders', 'recentOrders'
        ));
    }
        // method lain: index, create, store, dll

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produk berhasil dihapus.');
    }
        public function edit($id)
    {
         $product = Product::findOrFail($id);
    $categories = Category::all(); // ambil semua kategori dari model

    return view('admin.edit', compact('product', 'categories'));
    }

     public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

    $validated = $request->validate([
        'name'        => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'price'       => 'required|numeric|min:0',
        'stock'       => 'required|integer|min:0',
        'is_active'   => 'required|boolean',
        'description' => 'nullable|string',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // handle upload image
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('products', 'public');
        $validated['image'] = $path;
    }
    $product->update($validated);
    return redirect()->route('admin.products.index')
                     ->with('success', 'Produk berhasil diperbarui.');
    }

        public function create()
    {
        $categories = Category::all(); // ambil semua kategori untuk dropdown
        return view('admin.create', compact('categories'));
    }

       public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'is_active'   => 'required|boolean',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // handle upload image
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $validated['image'] = $path;
        }

         $validated['slug'] = Str::slug($validated['name']);

        Product::create($validated);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produk berhasil ditambahkan.');
    }
}