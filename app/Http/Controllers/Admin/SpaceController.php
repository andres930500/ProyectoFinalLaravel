<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Space;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class SpaceController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->only(['buscar', 'tipo', 'disponibilidad']);

        $spaces = Space::query()
            ->withCount('reservations')
            ->when($filters['buscar'] ?? null, fn ($query, string $search) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");
            }))
            ->when($filters['tipo'] ?? null, fn ($query, string $type) => $query->where('type', $type))
            ->when(($filters['disponibilidad'] ?? null) !== null && ($filters['disponibilidad'] ?? '') !== '', fn ($query) => $query->where('is_available', (bool) $filters['disponibilidad']))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Spaces/Index', [
            'spaces' => $spaces,
            'filters' => $filters,
            'types' => Space::query()->orderBy('type')->pluck('type')->unique()->values(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Spaces/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSpace($request);
        $validated['slug'] = $this->uniqueSlug($validated['name']);
        $validated['usage_rules'] = $this->normalizeRules($validated['usage_rules'] ?? '');

        Space::create($validated);

        return redirect()->route('admin.spaces.index')->with('flash.banner', 'Espacio creado correctamente.');
    }

    public function edit(Space $space): Response
    {
        return Inertia::render('Admin/Spaces/Edit', [
            'space' => $this->spaceResource($space),
        ]);
    }

    public function show(Space $space): RedirectResponse
    {
        return redirect()->route('admin.spaces.edit', $space);
    }

    public function update(Request $request, Space $space): RedirectResponse
    {
        $validated = $this->validateSpace($request, $space);
        $validated['slug'] = $request->filled('slug') ? Str::slug($validated['slug']) : $space->slug;
        $validated['usage_rules'] = $this->normalizeRules($validated['usage_rules'] ?? '');

        $space->update($validated);

        return redirect()->route('admin.spaces.index')->with('flash.banner', 'Espacio actualizado correctamente.');
    }

    public function destroy(Space $space): RedirectResponse
    {
        $space->delete();

        return redirect()->route('admin.spaces.index')->with('flash.banner', 'Espacio eliminado correctamente.');
    }

    private function validateSpace(Request $request, ?Space $space = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                $space ? 'required' : 'nullable',
                'string',
                'max:255',
                Rule::unique('spaces', 'slug')->ignore($space?->id),
            ],
            'type' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'usage_rules' => ['nullable', 'string'],
            'availability' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'has_lighting' => ['boolean'],
            'is_available' => ['boolean'],
        ]);
    }

    private function normalizeRules(string $rules): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $rules))
            ->map(fn (string $rule) => trim($rule))
            ->filter()
            ->values()
            ->all();
    }

    private function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $candidate = $slug;
        $count = 2;

        while (Space::where('slug', $candidate)->exists()) {
            $candidate = "{$slug}-{$count}";
            $count++;
        }

        return $candidate;
    }

    private function spaceResource(Space $space): array
    {
        return [
            'id' => $space->id,
            'name' => $space->name,
            'slug' => $space->slug,
            'type' => $space->type,
            'capacity' => $space->capacity,
            'description' => $space->description,
            'usage_rules' => implode("\n", $space->usage_rules ?? []),
            'availability' => $space->availability,
            'location' => $space->location,
            'price_per_hour' => $space->price_per_hour,
            'has_lighting' => $space->has_lighting,
            'is_available' => $space->is_available,
        ];
    }
}
