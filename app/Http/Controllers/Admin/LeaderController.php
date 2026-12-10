<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Leader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LeaderController extends Controller
{
    public function index(): View
    {
        return view('admin.leadership.index', [
            'leaders' => Leader::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.leadership.create', [
            'leader' => new Leader(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('leadership', 'public');
        }

        Leader::create($data);

        return redirect()->route('admin.leadership.index')
            ->with('success', 'Director profile created successfully.');
    }

    public function edit(Leader $leadership): View
    {
        return view('admin.leadership.edit', [
            'leader' => $leadership,
        ]);
    }

    public function update(Request $request, Leader $leadership): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->boolean('remove_photo') && $leadership->photo && ! $request->hasFile('photo')) {
            $this->deleteStoredPhoto($leadership->photo);
            $data['photo'] = null;
        }

        if ($request->hasFile('photo')) {
            $newPath = $request->file('photo')->store('leadership', 'public');
            $this->deleteStoredPhoto($leadership->photo);
            $data['photo'] = $newPath;
        }

        $leadership->update($data);

        return redirect()->route('admin.leadership.index')
            ->with('success', 'Director profile updated successfully.');
    }

    public function destroy(Leader $leadership): RedirectResponse
    {
        $this->deleteStoredPhoto($leadership->photo);
        $leadership->delete();

        return redirect()->route('admin.leadership.index')
            ->with('success', 'Director profile deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'bio' => ['required', 'string', 'max:5000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'social_links' => ['nullable', 'array'],
            'social_links.linkedin' => ['nullable', 'url', 'max:2048'],
            'social_links.twitter' => ['nullable', 'url', 'max:2048'],
            'social_links.facebook' => ['nullable', 'url', 'max:2048'],
            'social_links.instagram' => ['nullable', 'url', 'max:2048'],
            'social_links.email' => ['nullable', 'email', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $socialLinks = array_filter(
            $validated['social_links'] ?? [],
            fn (?string $value) => filled($value),
        );

        return [
            'name' => $validated['name'],
            'position' => $validated['position'],
            'department' => $validated['department'] ?? null,
            'bio' => $validated['bio'],
            'social_links' => $socialLinks ?: null,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }

    private function deleteStoredPhoto(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http://') && ! str_starts_with($path, 'https://')) {
            Storage::disk('public')->delete($path);
        }
    }
}
