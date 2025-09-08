<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Medicine::query()->with('category')->available();

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('brand', 'like', "%$search%")
                  ->orWhere('type', 'like', "%$search%");
            });
        }

        if ($cat = $request->get('category')) {
            $query->whereHas('category', function ($q) use ($cat) {
                $q->where('slug', $cat);
            });
        }

        if ($brand = $request->get('brand')) {
            $query->where('brand', $brand);
        }

        if ($type = $request->get('type')) {
            $query->where('type', $type);
        }

        if ($availability = $request->get('availability')) {
            $query->where('is_available', $availability === 'in');
        }

        if ($min = $request->get('min_price')) {
            $query->where('price', '>=', (float)$min);
        }
        if ($max = $request->get('max_price')) {
            $query->where('price', '<=', (float)$max);
        }

        $medicines = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('medicines.index', compact('medicines', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Show the form for uploading medicine images.
     */
    public function uploadImages()
    {
        $medicines = Medicine::orderBy('name')->get();
        return view('medicines.upload-images', compact('medicines'));
    }

    /**
     * Store uploaded medicine image.
     */
    public function storeImage(Request $request)
    {
        $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'image' => 'required|image|mimes:jpeg,jpg,png|max:2048'
        ]);

        $medicine = Medicine::findOrFail($request->medicine_id);
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = 'medicine_' . $medicine->id . '_' . time() . '.jpg';
            $path = $image->storeAs('medicines', $filename, 'public');
            
            $medicine->update(['image_path' => $path]);
            
            return redirect()->back()->with('success', 'Image uploaded successfully for ' . $medicine->name);
        }

        return redirect()->back()->with('error', 'Failed to upload image');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Medicine $medicine)
    {
        $suggested = Medicine::available()
            ->where('id', '!=', $medicine->id)
            ->when($medicine->category_id, function ($q) use ($medicine) {
                $q->where('category_id', $medicine->category_id);
            })
            ->limit(8)
            ->get();

        return view('medicines.show', compact('medicine', 'suggested'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medicine $medicine)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Medicine $medicine)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicine $medicine)
    {
        //
    }
}
