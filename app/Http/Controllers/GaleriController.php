<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Gallery;
use Illuminate\Support\Facades\Auth;

class GaleriController extends Controller
{
    public function index()
    {
        $clients = Client::whereHas('galleries', fn ($query) => $query->visible())
            ->withCount(['galleries' => fn ($query) => $query->visible()])
            ->ordered()
            ->get();

        return view('pages.galeri.index', [
            'clients' => $clients,
            'galleries' => Gallery::visible()
                ->whereNull('client_id')
                ->with('cover')
                ->withCount('photos')
                ->latestEvent()
                ->paginate(12),
        ]);
    }

    public function client(Client $client)
    {
        $galleries = Gallery::visible()
            ->where('client_id', $client->id)
            ->with('cover')
            ->withCount('photos')
            ->latestEvent()
            ->paginate(12);

        abort_if($galleries->isEmpty() && $galleries->currentPage() === 1 && ! Auth::check(), 404);

        return view('pages.galeri.client', compact('client', 'galleries'));
    }

    public function show(Gallery $gallery)
    {
        abort_unless($gallery->is_published || Auth::check(), 404);

        $gallery->load(['photos', 'client']);

        $others = Gallery::visible()
            ->whereKeyNot($gallery->id)
            ->with('cover')
            ->orderByRaw('client_id <=> ? DESC', [$gallery->client_id])
            ->latestEvent()
            ->take(3)
            ->get();

        return view('pages.galeri.show', compact('gallery', 'others'));
    }
}
