<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{

    public function show($id)
    {
        $event = Event::with([
            'category',
            'reviews.user'
        ])->findOrFail($id);

        return view('event-detail', compact('event'));
    }

    public function event()
    {
        return view('event-detail');
    }

    public function checkout()
    {
        return view('checkout');
    }

    public function ticket()
    {
        return view('ticket');
    }

    public function indexAdmin()
    {
        return view('admin.events.index');
    }

    public function create()
    {
        return view('admin.events.create');
    }


    public function store(Request $request)
    {
        return redirect('/admin/events')
            ->with('success', 'Event berhasil ditambahkan');
    }


    public function edit($id)
    {
        return view('admin.events.edit');
    }


    public function update(Request $request, $id)
    {
        return redirect('/admin/events')
            ->with('success', 'Event berhasil diupdate');
    }


    public function destroy($id)
    {
        return redirect('/admin/events')
            ->with('success', 'Event berhasil dihapus');
    }
}
