<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Train;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TrainController extends Controller
{
    public function index(): View
    {
        $trains = Train::query()->withCount('schedules')->orderBy('code')->paginate(15);
        return view('admin.trains.index', compact('trains'));
    }

    public function create(): View
    {
        return view('admin.trains.form', ['train' => new Train()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9-]+$/', 'unique:trains,code'],
            'name' => ['required', 'string', 'max:100'],
            'class' => ['required', Rule::in(['Ekonomi', 'Bisnis', 'Eksekutif'])],
        ]);
        $data['code'] = strtoupper($data['code']);
        Train::create($data);
        return to_route('admin.trains.index')->with('success', 'Data kereta berhasil ditambahkan.');
    }

    public function edit(Train $train): View
    {
        return view('admin.trains.form', compact('train'));
    }

    public function update(Request $request, Train $train): RedirectResponse
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9-]+$/', Rule::unique('trains', 'code')->ignore($train->id)],
            'name' => ['required', 'string', 'max:100'],
            'class' => ['required', Rule::in(['Ekonomi', 'Bisnis', 'Eksekutif'])],
        ]);
        $data['code'] = strtoupper($data['code']);
        $train->update($data);
        return to_route('admin.trains.index')->with('success', 'Data kereta berhasil diperbarui.');
    }

    public function destroy(Train $train): RedirectResponse
    {
        if ($train->schedules()->whereHas('bookings')->exists()) {
            return back()->withErrors(['train' => 'Kereta memiliki jadwal dengan pesanan dan tidak dapat dihapus.']);
        }
        $train->delete();
        return to_route('admin.trains.index')->with('success', 'Data kereta berhasil dihapus.');
    }
}
