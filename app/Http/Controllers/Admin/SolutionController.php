<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Solution;
use Illuminate\Http\Request;

class SolutionController extends Controller
{
    public function index()
    {
        $solutions = Solution::ordered()->paginate(20);

        return view('admin.solutions.index', compact('solutions'));
    }

    public function create()
    {
        $solution = new Solution([
            'is_active' => true,
            'position' => (int) Solution::max('position') + 1,
        ]);

        return view('admin.solutions.create', compact('solution'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, imageRequired: true);
        $data['image'] = Solution::storeUploadedImage($request->file('image'), $data['name']);

        Solution::create($data);

        return redirect()->route('admin.solutions.index')->with('success', 'Solution créée avec succès.');
    }

    public function edit(Solution $solution)
    {
        return view('admin.solutions.edit', compact('solution'));
    }

    public function update(Request $request, Solution $solution)
    {
        $data = $this->validated($request, imageRequired: false);
        unset($data['image']);

        if ($request->hasFile('image')) {
            $solution->deleteUploadedImage();
            $data['image'] = Solution::storeUploadedImage($request->file('image'), $data['name']);
        }

        $solution->update($data);

        return redirect()->route('admin.solutions.index')->with('success', 'Solution mise à jour.');
    }

    public function destroy(Solution $solution)
    {
        $solution->deleteUploadedImage();
        $solution->delete();

        return redirect()->route('admin.solutions.index')->with('success', 'Solution supprimée.');
    }

    private function validated(Request $request, bool $imageRequired): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            // URL complète (https://…) ou lien interne (/contact)
            'link' => ['nullable', 'string', 'max:255', 'regex:#^(https?://|/)#'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'link.regex' => 'Le lien doit commencer par https:// (site externe) ou / (page du site).',
            'image.required' => 'Ajoute une photo pour cette solution.',
        ], [
            'name' => 'nom',
            'title' => 'titre',
            'image' => 'photo',
            'link' => 'lien',
        ]);

        $data['position'] = (int) ($data['position'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
