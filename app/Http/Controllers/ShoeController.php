<?php

namespace App\Http\Controllers;

use App\Models\Shoe;
use Illuminate\Http\Request;

class ShoeController extends Controller
{
    public function index(Request $request)
    {
        $query = Shoe::query();

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->brand) {
            $query->where('brand', $request->brand);
        }

        if ($request->category) {
            $query->where('category', $request->category);
        }

        if ($request->color) {
            $query->where('color', $request->color);
        }

        $shoes = $query->get();

        $brands = Shoe::select('brand')->distinct()->pluck('brand');
        $categories = Shoe::select('category')->distinct()->pluck('category');
        $colors = Shoe::select('color')->distinct()->pluck('color');

        return view('shoes.index', compact('shoes', 'brands', 'categories', 'colors'));
    }

    public function create()
{
    return view('shoes.create');
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'brand' => 'required',
            'category' => 'required',
            'color' => 'required',
            'size' => 'required',
            'stock' => 'required',
            'price' => 'required',
            'description' => 'required',
        ]);

        Shoe::create($request->all());

        return redirect()->route('shoes.index')
            ->with('success', 'Shoe added successfully');
    }

    public function update(Request $request, Shoe $shoe)
    {
        $shoe->update($request->all());

        return redirect()->route('shoes.index')
            ->with('success', 'Shoe updated successfully');
    }

    public function destroy(Shoe $shoe)
    {
        $shoe->delete();

        return redirect()->route('shoes.index')
            ->with('success', 'Shoe deleted successfully');
    }
}