<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReligiousEventRequest;
use App\Models\ReligiousEvent;
use App\Support\ImageUploader;
use App\Support\PortalData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReligiousEventController extends Controller
{
    public function index(Request $request): View
    {
        $kategori = (string) $request->query('kategori', '');
        $status = (string) $request->query('status', '');
        $q = trim((string) $request->query('q', ''));

        $items = ReligiousEvent::query()
            ->when($kategori !== '', fn ($query) => $query->where('category', $kategori))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->whereLike('title', "%{$q}%")
                    ->orWhereLike('speaker', "%{$q}%")
                    ->orWhereLike('location', "%{$q}%");
            }))
            ->orderBy('event_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', [
            'items' => $items,
            'kategori' => $kategori,
            'status' => $status,
            'q' => $q,
            'categories' => ReligiousEvent::CATEGORIES,
            'statuses' => PortalData::statusMeta(),
        ]);
    }

    public function create(): View
    {
        return view('admin.events.create', [
            'categories' => ReligiousEvent::CATEGORIES,
            'statuses' => PortalData::statusMeta(),
        ]);
    }

    public function store(ReligiousEventRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $request->hasFile('image')
            ? ImageUploader::store($request->file('image'), 'events')
            : null;

        ReligiousEvent::create($data);

        return redirect()->route('admin.events.index')->with('status', 'Agenda kajian berhasil ditambahkan.');
    }

    public function edit(ReligiousEvent $event): View
    {
        return view('admin.events.edit', [
            'event' => $event,
            'categories' => ReligiousEvent::CATEGORIES,
            'statuses' => PortalData::statusMeta(),
        ]);
    }

    public function update(ReligiousEventRequest $request, ReligiousEvent $event): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            ImageUploader::delete($event->image);
            $data['image'] = ImageUploader::store($request->file('image'), 'events');
        } else {
            unset($data['image']);
        }

        $event->update($data);

        return redirect()->route('admin.events.index')->with('status', 'Agenda kajian berhasil diperbarui.');
    }

    public function destroy(ReligiousEvent $event): RedirectResponse
    {
        ImageUploader::delete($event->image);
        $event->delete();

        return redirect()->route('admin.events.index')->with('status', 'Agenda kajian berhasil dihapus.');
    }
}
