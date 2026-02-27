<?php

namespace App\Http\Controllers;

use App\Models\Text;
use Illuminate\Http\Request;

class TextController extends Controller
{
    /**
     * Display all texts.
     */
    public function index()
    {
        $texts = Text::latest()->get();
        return view('texts.index', compact('texts'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('texts.create');
    }

    /**
     * Store a new text.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:1',
        ]);

        Text::create($validated);

        return redirect()->route('texts.index')->with('success', 'Text added successfully!');
    }

    /**
     * Show edit form.
     */
    public function edit(Text $text)
    {
        return view('texts.edit', compact('text'));
    }

    /**
     * Update text.
     */
    public function update(Request $request, Text $text)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:1',
        ]);

        $text->update($validated);

        return redirect()->route('texts.index')->with('success', 'Text updated successfully!');
    }

    /**
     * Delete text.
     */
    public function destroy(Text $text)
    {
        $text->delete();

        return redirect()->route('texts.index')->with('success', 'Text deleted successfully!');
    }
}
