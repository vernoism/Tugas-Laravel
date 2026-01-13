<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() : View
    {
        //get all products
        $products = Product::latest()->paginate(10);

        //render view with products
        return view('products.index', compact('products'));
    }

     public function create() : View{
        return view('products.create');
        }





    public function store(Request $request){
        $request->validate([
            'image' => 'required|image|max:5000',
            'title' => 'required|min:5',
            'description' => 'required|min:10',
            'price' => 'required|numeric|numeric',
            'stock' => 'required|integer|numeric',
        ]);

        $image = $request->file('image');
        $image->storeAs('products', $image->hashName());

        Product::create([
            'image' => $image->hashName(),
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);
        return redirect()->route('products.index')
            ->with('success', 'Product successfully added.');
    }

    public function show(Product $product) : View{
        return view('products.show', compact('product'));
    }

    public function edit(string $id) : View{

        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, string $id){
        $request->validate([
            'image' => 'sometimes|image|max:2048',
            'title' => 'required|min:5',
            'description' => 'required|min:10',
            'price' => 'required|numeric|numeric',
            'stock' => 'required|integer|numeric',
        ]);

        $product = Product::findOrFail($id);

        if ($request->hasFile('image')) {

            Storage::delete('products/' . $product->image);

            $image = $request->file('image');
            $image->storeAs('products', $image->hashName());


        $product->update([
            'image' => $request->hasFile('image') ? $image->hashName() : $product->image,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);
        } else {
        $product->update([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

             return redirect()->route('products.index')
            ->with('success', 'Product successfully updated.');
        }

    }



        public function destroy(string $id){

        $product = Product::findOrFail($id);

        storage::delete('products/' . $product->image);

        $product->delete();
        return redirect()->route('products.index')
            ->with('success', 'Product successfully deleted.');
        }


}
