<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('klien');

        if ($filter === null && ! $request->filled('q')) {
            return view('dashboard.galleries.clients', [
                'clients' => Client::withCount('galleries')->ordered()->get(),
                'unassigned' => Gallery::whereNull('client_id')->count(),
            ]);
        }

        $client = $filter && $filter !== 'lainnya' ? Client::findOrFail($filter) : null;

        $galleries = Gallery::with(['cover', 'client'])
            ->withCount('photos')
            ->when($client, fn ($query) => $query->where('client_id', $client->id))
            ->when($filter === 'lainnya', fn ($query) => $query->whereNull('client_id'))
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->query('q').'%'))
            ->latestEvent()
            ->paginate(12)
            ->withQueryString();

        return view('dashboard.galleries.index', [
            'galleries' => $galleries,
            'client' => $client,
            'filter' => $filter,
        ]);
    }

    public function create(Request $request)
    {
        $clientId = $request->query('klien');

        return view('dashboard.galleries.form', [
            'gallery' => new Gallery([
                'event_date' => today(),
                'client_id' => $clientId && Client::whereKey($clientId)->exists() ? (int) $clientId : null,
            ]),
            'clients' => Client::ordered()->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $gallery = new Gallery();
        $this->save($request, $gallery);

        return redirect()->route('dashboard.galeri.edit', $gallery)->with('success', 'Album dibuat. Sekarang tambahkan foto atau videonya.');
    }

    public function edit(Gallery $gallery)
    {
        $gallery->load(['photos', 'client']);

        return view('dashboard.galleries.form', [
            'gallery' => $gallery,
            'clients' => Client::ordered()->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $this->save($request, $gallery);

        return redirect()->route('dashboard.galeri.edit', $gallery)->with('success', 'Detail album sudah disimpan.');
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->photos->each->delete();
        $gallery->delete();

        return redirect()->route('dashboard.galeri.index', ['klien' => $gallery->client_id ?? 'lainnya'])->with('success', 'Album "'.$gallery->title.'" beserta medianya sudah dihapus.');
    }

    protected function save(Request $request, Gallery $gallery): void
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('title'))]);

        $data = $request->validate([
            'client_id' => ['nullable', 'integer', 'exists:clients,id'],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:200', Rule::unique('galleries', 'slug')->ignore($gallery->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'event_date' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $data['client_id'] = $data['client_id'] ?? null;
        $data['is_published'] = $request->boolean('is_published');

        $gallery->fill($data)->save();
    }
}
