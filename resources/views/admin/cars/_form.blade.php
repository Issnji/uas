{{-- Field form mobil, dipakai bersama oleh create & edit (BAB 2: @include) --}}
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Merek</label>
        {{-- Dropdown berisi data dari database --}}
        <select name="brand_id" class="form-select @error('brand_id') is-invalid @enderror" required>
            <option value="">-- pilih merek --</option>
            @foreach ($brands as $brand)
                <option value="{{ $brand->id }}" @selected(old('brand_id', $car->brand_id) == $brand->id)>{{ $brand->name }}</option>
            @endforeach
        </select>
        @error('brand_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-5">
        <label class="form-label">Nama / tipe</label>
        <input type="text" name="name" value="{{ old('name', $car->name) }}" class="form-control @error('name') is-invalid @enderror" placeholder="Avanza 1.3 G" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Tahun</label>
        <input type="number" name="year" value="{{ old('year', $car->year) }}" class="form-control @error('year') is-invalid @enderror" required>
        @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="price" value="{{ old('price', $car->price) }}" class="form-control @error('price') is-invalid @enderror" placeholder="195000000" required>
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Kilometer</label>
        <input type="number" name="mileage" value="{{ old('mileage', $car->mileage ?? 0) }}" class="form-control @error('mileage') is-invalid @enderror" required>
        @error('mileage') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Warna</label>
        <input type="text" name="color" value="{{ old('color', $car->color) }}" class="form-control">
    </div>

    <div class="col-md-3">
        <label class="form-label">Transmisi</label>
        <select name="transmission" class="form-select">
            @foreach (\App\Models\Car::TRANSMISI as $t)
                <option @selected(old('transmission', $car->transmission) === $t)>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Bahan bakar</label>
        <select name="fuel" class="form-select">
            @foreach (\App\Models\Car::BAHAN_BAKAR as $f)
                <option @selected(old('fuel', $car->fuel) === $f)>{{ $f }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            @foreach (\App\Models\Car::STATUS as $s)
                <option value="{{ $s }}" @selected(old('status', $car->status) === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        {{-- BAB 6: input tanggal dengan datepicker bawaan browser --}}
        <label class="form-label">Mulai dijual</label>
        <input type="date" name="listed_at" value="{{ old('listed_at', $car->listed_at?->format('Y-m-d')) }}" class="form-control">
    </div>

    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" rows="4" class="form-control">{{ old('description', $car->description) }}</textarea>
    </div>

    <div class="col-md-6">
        {{-- BAB 10: upload foto --}}
        <label class="form-label">Foto utama {{ $car->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
        <input type="file" name="photo" accept="image/*" class="form-control @error('photo') is-invalid @enderror" {{ $car->exists ? '' : 'required' }}>
        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    @if ($car->photo)
        <div class="col-md-6">
            <img src="{{ $car->photo_url }}" class="rounded" height="90" alt="foto saat ini">
        </div>
    @endif
</div>
