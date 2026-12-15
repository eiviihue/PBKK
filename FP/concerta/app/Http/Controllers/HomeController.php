<?php

namespace App\Http\Controllers;

use App\Models\{Event, EventCategory};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $q     = trim((string) $request->query('q'));
        $catId = (int) $request->query('category');
        $like  = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $categories = EventCategory::withCount(['events' => fn($qry) => $qry->where('status', 'published')])->get();

        $events = Event::with(['category', 'ticketCategories'])
            ->where('status', 'published')
            ->when($q !== '', function ($qry) use ($q, $like) {
                $qry->where(function ($sub) use ($q, $like) {
                    $sub->where('event_name', $like, "%{$q}%")
                        ->orWhere('venue', $like, "%{$q}%")
                        ->orWhere('address', $like, "%{$q}%");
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
