<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\Notification;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function home(Request $r)
    {
        $stats = null;
        if ($userId = $r->session()->get('user_id')) {
            $loans = Loan::where('user_id', $userId)->get();
            $stats = [
                'total' => $loans->count(),
                'active' => $loans->whereIn('status', ['disetujui', 'dipinjam', 'pending'])->count(),
                'unread' => Notification::where('user_id', $userId)->where('is_read', false)->count(),
            ];
        }

        return view('home', ['stats' => $stats]);
    }

    public function index(Request $request)
    {
        $query = Item::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"));
        }
        if ($request->filled('jenis')) {
            $query->where('category', $request->input('jenis'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $items = $query->latest()->get();
        $jenisList = Item::query()->distinct()->orderBy('category')->pluck('category');

        return view('items', ['items' => $items, 'jenisList' => $jenisList]);
    }

    public function show(Item $item)
    {
        $bookings = Loan::where('item_id', $item->id)
            ->whereIn('status', ['reserved', 'pending', 'disetujui', 'dipinjam'])
            ->get(['borrowed_at', 'due_at', 'status']);

        return view('item', ['item' => $item, 'bookings' => $bookings]);
    }
}
