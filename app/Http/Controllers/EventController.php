<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsRequest;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $news = Event::query();

        $news->when($request->search_item, fn($q, $v) => $q
            ->where('title', 'LIKE', "%{$v}%"));

        $_news = $news->paginate(10);
        $exists = Event::exists();

        return Inertia::render('AdminNews/AdminNews', [
            'news' => $_news,
            'exists' => $exists,
            'search_item' => $request->search_item,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewsRequest $request)
    {
        $path = $request->image ? Storage::disk('upload')->put('news', $request->image) : null;
        $validatedData = $request->validated();
        $validatedData['image'] = $path;
        Event::create($validatedData);
        return to_route('event.index')->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(NewsRequest $request, $id)
    {
        $news = Event::find($id);
        if ($request->image) {
            if ($request->image != $news->image) {
                $path = Storage::disk('upload')->put('news', $request->image);
                $old = $news->image;
                if ($old) {
                    Storage::disk('upload')->delete($old);
                }
            } else {
                $path = $request->image;
            }
        } else {
            $path = $news->image;
        }
        $validatedData = $request->validated();
        $validatedData['image'] = $path;
        $news->update($validatedData);
        return to_route('event.index')->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($event, Request $request)
    {
        switch ($event) {
            case 'all':
                Event::each(function ($event) {
                    if ($event->image) {
                        Storage::disk('upload')->delete($event->image);
                    }
                    $event->delete();
                });
                break;

            default:
                $search_id = $event == 'param' ? $request->selected_ids : [$event];
                $events = Event::whereIn('id', $search_id)->get();
                foreach ($events as $event) {
                    if ($event->image) {
                        Storage::disk('upload')->delete($event->image);
                    }
                    $event->delete();
                }
                break;
        }
        return to_route('event.index')->with('message', 'Deleted Successfully!');
    }
}
