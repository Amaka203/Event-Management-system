<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventCategory;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventCategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = EventCategory::paginate(0);


        $archivedCount = EventCategory::onlyTrashed()->count();


        return view('admin.event-categories.index', compact('categories', 'archivedCount'));
    }
    public function archieved()
    {
        $categories = EventCategory::onlyTrashed()->paginate();
        $activeCount = EventCategory::count();
        return view('admin.event-categories.archieved',  compact('categories', 'activeCount'));
    }


    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {

        return view('admin.event-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|unique:event_categories,name',
            'category_status' => 'required',
            'category_image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048']
        ], [
            'category_image.image' => 'File must be an image .',
        ]);



        try {
            $image = $request->file('category_image');
            $filename = Str::uuid() . '.' . $image->getClientOriginalExtension();
            $storagePath = 'category-images/';
            $imagePath = $image->storeAs($storagePath, $filename, 'public');




            EventCategory::create([
                'name' => $validated['category_name'],
                'slug' => Str::slug($validated['category_name']),
                'status' => $validated['category_status'],
                'image' => $filename
            ]);
            return redirect()->route('admin.event-categories.index')->with('success', 'Category created successfully.');
        } catch (\Exception $e) {
            if (isset($filename)) {
                Storage::disk('public')->delete('category-images/' . $filename);
            }

            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EventCategory $eventCategory)
    {
        return view('admin.event-categories.edit', compact('eventCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EventCategory $eventCategory)
    {
        $validated = $request->validate([
            'category_name' => 'required|unique:event_categories,name,' . $eventCategory->id,
            'category_status' => 'required',
            'category_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048']
        ], [
            'category_image.image' => 'File must be an image .',
        ]);



        try {
            $data = [
                'name' => $validated['category_name'],
                'slug' => Str::slug($validated['category_name']),
                'status' => $validated['category_status'],
            ];

            if ($request->hasFile('category_image')) {
                if ($eventCategory->image) {
                    Storage::disk('public')->delete('category_images/' . $eventCategory->image);
                }


                $image = $request->file('category_image');
                $filename = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $storagePath = 'category-images/';
                $imagePath = $image->storeAs($storagePath, $filename, 'public');

                $data['image'] = $filename;
            }
            $eventCategory->update($data);
            return redirect()->route('admin.event-categories.index')->with('success', 'Category updated successfully');
        } catch (Exception $e) {

            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EventCategory $eventCategory)
    {
        $eventCategory->delete();
        return redirect()->back()->with('success', 'Category archived successfully.');
    }

    public function restore($id)
    {
        $category = EventCategory::onlyTrashed()->findOrFail($id);
        $category->restore();
        return redirect()->route('admin.event-categories.archieved')->with('success', 'Event category restored successfully');
    }

    public function forceDelete($id)
    {
        $category = EventCategory::onlyTrashed()->findOrFail($id);
        if ($category->image) {
            Storage::disk('public')->delete('category-images/' . $category->image);
        }
        $category->forceDelete();
        return redirect()->route('admin.event-categories.archieved')->with('success', 'Event category permanently deleted ');
    }
}





//  --- IGNORE ---
// create a blog category controller with resource methods
// Name status slug image
// add soft delete to the model
// Use the resource methods to create the following methods