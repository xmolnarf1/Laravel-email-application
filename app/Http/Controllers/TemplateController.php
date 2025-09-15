<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function index(Request $request)
    {
        $templates = auth()->user()->templates()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhere('subject', 'like', "%$search%");
            })
            ->get();

        return view('templates.index', compact('templates'));
    }

    public function create()
    {
        return view('templates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'content_text' => 'required|string',
            'content_html' => 'nullable|string',
        ]);

        auth()->user()->templates()->create($request->all());

        return redirect()->route('templates.index')->with('success', 'Template created!');
    }

    public function edit(Template $template)
    {
        return view('templates.edit', compact('template'));
    }

    public function update(Request $request, Template $template)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'content_text' => 'required|string',
            'content_html' => 'nullable|string',
        ]);

        $template->update($request->all());

        return redirect()->route('templates.index')->with('success', 'Template updated!');
    }

    public function destroy(Template $template)
    {
        $template->delete();
        return redirect()->route('templates.index')->with('success', 'Template deleted!');
    }

    public function duplicate(Template $template)
    {
        $newTemplate = $template->replicate();
        $newTemplate->name = 'Copy of ' . $template->name;
        $newTemplate->save();

        return redirect()->route('templates.edit', $newTemplate)->with('success', 'Template duplicated!');
    }
}
