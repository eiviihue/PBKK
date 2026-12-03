<?php
namespace App\Controllers;

use App\Models\{EventCategoryModel, EventModel, TicketCategoryModel};

class HomeController extends BaseController
{
    public function index()
    {
        $q     = trim((string) $this->request->getGet('q'));
        $catId = (int) $this->request->getGet('category');

        $categoryModel = new EventCategoryModel();
        $eventModel    = new EventModel();
        $ticketModel   = new TicketCategoryModel();

        $categories = $categoryModel->findAll();
        foreach ($categories as &$cat) {
            $cat['event_count'] = $eventModel
                ->where(['category_id' => $cat['id'], 'status' => 'published'])
                ->countAllResults();
        }
        unset($cat);

        $builder = $eventModel
            ->select('events.*, event_categories.category_name')
            ->join('event_categories', 'event_categories.id = events.category_id')
            ->where('events.status', 'published');

        if ($q !== '') {
            $builder->groupStart()
                ->like('events.event_name', $q)
                ->orLike('events.venue', $q)
                ->orLike('events.address', $q)
                ->groupEnd();
        }
        if ($catId > 0) {
            $builder->where('events.category_id', $catId);
        }

        $events = $builder->orderBy('events.id', 'ASC')->findAll();

        foreach ($events as &$ev) {
            $tiers = $ticketModel
                ->where(['event_id' => $ev['id'], 'status' => 'active'])
                ->orderBy('price', 'ASC')
                ->findAll();

            $minPrice  = null;
            $available = 0;
            foreach ($tiers as &$t) {
                $avail = max(0, (int) $t['quota'] - (int) $t['reserved_qty'] - (int) $t['sold_qty']);
                $t['available'] = $avail;
                $available += $avail;
                if ($minPrice === null || (int) $t['price'] < $minPrice) {
                    $minPrice = (int) $t['price'];
                }
            }
            unset($t);

            $ev['min_price']       = $minPrice ?? 0;
            $ev['total_available'] = $available;
            $ev['tiers']           = $tiers;
        }
        unset($ev);

        $popularEvents = array_slice($events, 0, 4);
        $moreEvents    = array_slice($events, 4);

        return view('landing', [
            'title'          => 'TIKETIN — Temukan, Pesan, dan Nikmati Konser K-Pop Favoritmu',
            'categories'     => $categories,
            'popularEvents'  => $popularEvents,
            'moreEvents'     => $moreEvents,
            'allEvents'      => $events,
            'allEventsCount' => count($events),
            'q'              => $q,
            'catId'          => $catId,
            'isFiltered'     => ($q !== '' || $catId > 0),
        ]);
    }
}
