<?php

namespace App\Http\Controllers\Admin;

use App\Exports\TemplateMobilExport;
use App\Http\Controllers\Controller;
use App\Imports\CarsImport;
use App\Models\Brand;
use App\Models\Car;
use App\Models\CarPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

// BAB 5 (CRUD), BAB 6 (search, pagination, flash), BAB 10 (upload foto),
// BAB 11 (import Excel), BAB 12 (galeri foto)
class CarController extends Controller
{
    public function index(Request $request)
    {
        $cars = Car::with('brand')
            ->withCount('orders')
            ->cari($request->q)
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.cars.index', compact('cars'));
    }

    public function create()
    {
        return view('admin.cars.create', [
            'car'    => new Car(['listed_at' => now(), 'status' => 'tersedia']),
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('cars', 'public');
        }

        $car = Car::create($data);

        return redirect()->route('admin.cars.edit', $car)
            ->with('success', 'Mobil berhasil ditambahkan. Silakan tambahkan foto galeri bila perlu.');
    }

    public function edit(Car $car)
    {
        $car->load('photos');

        return view('admin.cars.edit', [
            'car'    => $car,
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Car $car)
    {
        $data = $this->validasi($request, $car);

        if ($request->hasFile('photo')) {
            if ($car->photo) {
                Storage::disk('public')->delete($car->photo);   // hapus foto lama
            }
            $data['photo'] = $request->file('photo')->store('cars', 'public');
        }

        $car->update($data);

        return redirect()->route('admin.cars.index')->with('success', 'Data mobil berhasil diperbarui.');
    }

    public function destroy(Car $car)
    {
        $file = $car->photos->pluck('path')->push($car->photo)->filter()->all();
        Storage::disk('public')->delete($file);
        $car->delete();

        return back()->with('success', 'Mobil berhasil dihapus.');
    }

    // ===== Galeri foto (BAB 12) =====
    public function storePhotos(Request $request, Car $car)
    {
        $request->validate([
            'photos'   => 'required|array|max:10',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'caption'  => 'nullable|string|max:100',
        ]);

        foreach ($request->file('photos') as $file) {
            $car->photos()->create([
                'path'    => $file->store('galeri', 'public'),
                'caption' => $request->caption,
            ]);
        }

        return back()->with('success', count($request->file('photos')).' foto ditambahkan ke galeri.');
    }

    public function destroyPhoto(CarPhoto $photo)
    {
        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return back()->with('success', 'Foto galeri dihapus.');
    }

    // ===== Import Excel (BAB 11) =====
    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,csv|max:2048']);

        $import = new CarsImport;
        Excel::import($import, $request->file('file'));

        return back()->with('success', "{$import->jumlah} data mobil berhasil diimport.");
    }

    public function template()
    {
        return Excel::download(new TemplateMobilExport, 'template-import-mobil.xlsx');
    }

    private function validasi(Request $request, ?Car $car = null): array
    {
        return $request->validate([
            'brand_id'     => 'required|exists:brands,id',
            'name'         => 'required|string|max:100',
            'year'         => 'required|integer|min:1980|max:'.(date('Y') + 1),
            'price'        => 'required|integer|min:1000000',
            'mileage'      => 'required|integer|min:0',
            'transmission' => ['required', Rule::in(Car::TRANSMISI)],
            'fuel'         => ['required', Rule::in(Car::BAHAN_BAKAR)],
            'color'        => 'nullable|string|max:30',
            'description'  => 'nullable|string|max:2000',
            'status'       => ['required', Rule::in(Car::STATUS)],
            'listed_at'    => 'nullable|date',
            'photo'        => ($car ? 'nullable' : 'required').'|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
