<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Realization;
use Illuminate\Http\Request;

class RealizationController extends Controller
{
    public function index()
    {
        $realizations = Realization::ordered()->paginate(20);

        return view('admin.realizations.index', compact('realizations'));
    }

    public function create()
    {
        $realization = new Realization([
            'is_active' => true,
            'position' => (int) Realization::max('position') + 1,
        ]);

        return view('admin.realizations.create', compact('realization'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = Realization::storeUploadedImage($request->file('image'), $data['title']);
        }

        Realization::create($data);

        return redirect()->route('admin.realizations.index')->with('success', 'Réalisation créée avec succès.');
    }

    public function edit(Realization $realization)
    {
        return view('admin.realizations.edit', compact('realization'));
    }

    public function update(Request $request, Realization $realization)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $realization->deleteUploadedImage();
            $data['image'] = Realization::storeUploadedImage($request->file('image'), $data['title']);
        } elseif ($request->boolean('remove_image')) {
            $realization->deleteUploadedImage();
            $data['image'] = null;
        }

        $realization->update($data);

        return redirect()->route('admin.realizations.index')->with('success', 'Réalisation mise à jour.');
    }

    public function destroy(Realization $realization)
    {
        $realization->deleteUploadedImage();
        $realization->delete();

        return redirect()->route('admin.realizations.index')->with('success', 'Réalisation supprimée.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'client' => ['nullable', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'categories' => ['nullable', 'string', 'max:255'],
            'services' => ['nullable', 'string', 'max:3000'],
            'technologies' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'string', 'max:100'],
            'team_size' => ['nullable', 'string', 'max:100'],
            'completed_at' => ['nullable', 'date'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [], [
            'title' => 'titre',
            'summary' => 'résumé',
            'content' => 'description détaillée',
            'image' => 'photo',
            'team_size' => 'équipe',
            'completed_at' => 'date de livraison',
        ]);

        unset($data['image']);
        $data['position'] = (int) ($data['position'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
