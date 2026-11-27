<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Award;
use Illuminate\Http\Request;

class AwardController extends Controller
{
    public function index()
    {
        $awards = Award::ordered()->paginate(30);

        return view('admin.awards.index', compact('awards'));
    }

    public function create()
    {
        $award = new Award([
            'is_active' => true,
            'position' => (int) Award::max('position') + 1,
        ]);

        return view('admin.awards.create', compact('award'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, imageRequired: true);
        $data['image'] = Award::storeUploadedImage($request->file('image'), $data['name']);

        Award::create($data);

        return redirect()->route('admin.awards.index')->with('success', 'Reconnaissance ajoutée.');
    }

    public function edit(Award $award)
    {
        return view('admin.awards.edit', compact('award'));
    }

    public function update(Request $request, Award $award)
    {
        $data = $this->validated($request, imageRequired: false);

        if ($request->hasFile('image')) {
            $award->deleteUploadedImage();
            $data['image'] = Award::storeUploadedImage($request->file('image'), $data['name']);
        }

        $award->update($data);

        return redirect()->route('admin.awards.index')->with('success', 'Reconnaissance mise à jour.');
    }

    public function destroy(Award $award)
    {
        $award->deleteUploadedImage();
        $award->delete();

        return redirect()->route('admin.awards.index')->with('success', 'Reconnaissance supprimée.');
    }

    private function validated(Request $request, bool $imageRequired): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1990', 'max:' . (now()->year + 1)],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'link' => ['nullable', 'url:http,https', 'max:255'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'image.required' => 'Ajoute le logo ou la photo de cette reconnaissance.',
        ], [
            'name' => 'nom',
            'year' => 'année',
            'image' => 'logo',
            'link' => 'lien',
        ]);

        unset($data['image']);
        $data['position'] = (int) ($data['position'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
