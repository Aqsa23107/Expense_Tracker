<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Faker\Guesser\Name;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories=Auth::user()->categories()->get();

    return view("categories.index",compact("categories"));
    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("categories.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data=$request->validate([
                'name' => ['required', 'string', 'max:60', 'min:3', 
                Rule::unique('categories', 'name')
                    ->where('user_id', Auth::user()->id)
                    ->where('type', $request->type)],
            'type' => ['required', 'string', 'in:income,expense'],
        ]);
//store category by user eho is logged in
             Category::create([
            'name' => $data['name'],
            'type' => $data['type'],
            'user_id' => Auth::user()->id
        ]);


               // redirect to category page
       return redirect()->route("categories.index")->with("success", "Category successfully created");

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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          // check category is exists on that $id ? 
        $category = Category::findOrfail($id);

      // Check if the logged-in user owns this category
         abort_unless($category->user_id === Auth::user()->id, 404);


        $category->delete();

// redirect  to categories page
       return redirect()->route("categories.index")->with("success", "Category successfully deleted");
    }
}
