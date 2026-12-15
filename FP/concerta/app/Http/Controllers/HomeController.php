<?php

namespace App\Http\Controllers;

use App\Models\{Event, EventCategory};
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $q     = trim((string) $request->query('q'));
        $catId = (int) $request->query('category');

        $categories = EventCategory::withCount(['events' => fn($qry) => $qry->where('status', 'published')])->get();

        $events = Event::with(['category', 'ticketCategories'])
            ->where('status', 'published')
            ->when($q !== '', function ($qry) use ($q) {
                $qry->where(function ($sub) use ($q) {
                    $sub->where('event_name', 'like', "%{$q}%")
                        ->orWhere('venue', 'like', "%{$q}%")
                        ->orWhere('address', 'like', "%{$q}%");
                });
            })
            ->when($catId > 0, fn($qry) => $qry->where('category_id', $catId))
            ->orderBy('id', 'asc')
            ->get();

        return view('landing', [
            'categories'    => $categories,
            'events'        => $events,
            'popularEvents' => $events->take(4),
            'moreEvents'    => $events->slice(4),
            'q'             => $q,
            'catId'         => $catId,
            'isFiltered'    => ($q !== '' || $catId > 0),
        ]);
    }

    public function show(string $slug)
    {
        $event = Event::with(['category', 'organizer', 'ticketCategories' => fn($q) => $q->orderBy('price')])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('events.show', compact('event'));
    }
}
