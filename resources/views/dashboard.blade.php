<x-app-layout>
    <div class="container my-5">
        <div class="row g-4 justify-content-center">
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-semibold">Data Rumah Sakit</h5>
                        <p class="card-text text-muted mb-3 fs-5">{{ $totalRumahSakit }}</p>
                        <a href="{{ route('rumahsakit.index') }}" class="btn btn-primary">
                            Lihat Data
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-semibold">Data Pasien</h5>
                        <p class="card-text text-muted mb-3 fs-5">{{ $totalPasien }}</p>
                        <a href="{{ route('pasien.index') }}" class="btn btn-primary">
                            Lihat Data
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
