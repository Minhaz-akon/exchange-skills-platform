<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
    $query = Skill::with(['user', 'category'])->latest();

    // Search by Skill Name
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // Filter by Category
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    $skills = $query->paginate(10)->withQueryString();

    $categories = Category::orderBy('name')->get();

    return view('skills.index', compact('skills', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('skills.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        auth()->user()->skills()->create($validated);

        return redirect()->route('skills.index')
            ->with('success', 'Skill added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $skill = Skill::with(['user', 'category', 'videos'])->findOrFail($id);

        return view('skills.show', compact('skill'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $skill = auth()->user()->skills()->findOrFail($id);

        $categories = Category::orderBy('name')->get();

        return view('skills.edit', compact('skill', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $skill = auth()->user()->skills()->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        $skill->update($validated);

        return redirect()->route('skills.index')
            ->with('success', 'Skill updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $skill = auth()->user()->skills()->findOrFail($id);

        $skill->delete();

        return redirect()->route('skills.index')
            ->with('success', 'Skill deleted successfully!');
    }
}
