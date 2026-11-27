<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StoneController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Stones/Index', [
            'stones' => Stone::orderBy('colour')->orderBy('sort_order')->paginate(24),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Stones/Form', ['stone' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Stone::create($this->validated($request));

        return redirect()->route('admin.stones.index')
            ->with('success', 'Stone created.');
    }

    public function edit(Stone $stone): Response
    {
        return Inertia::render('Admin/Stones/Form', ['stone' => $stone]);
    }

    public function update(Request $request, Stone $stone): RedirectResponse
    {
        $stone->update($this->validated($request, updating: true));

        return redirect()->route('admin.stones.index')
            ->with('success', 'Stone updated.');
    }

    public function destroy(Stone $stone): RedirectResponse
    {
        $stone->delete();

        return back()->with('success', 'Stone deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, bool $updating = false): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:190'],
            'colour' => ['required', 'string', 'max:60'],
            'finish' => ['nullable', 'string', 'max:120'],
            'pattern' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'applications' => ['nullable', 'array'],
            'applications.*' => ['string', 'max:120'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'image' => [$updating ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('uploads/stones', 'public');
        } else {
            unset($data['image']);
        }

        return $data;
    }
}
