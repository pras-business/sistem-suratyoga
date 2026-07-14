<div class="d-flex justify-content-between mb-3 align-items-center flex-wrap">
    <!-- Show Entries Dropdown -->
    <div class="d-flex align-items-center mb-2 mb-sm-0">
        <form action="{{ url()->current() }}" method="GET" class="d-flex align-items-center">
            @foreach(request()->except('per_page') as $key => $value)
                @if(is_array($value))
                    @foreach($value as $v)
                        <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                    @endforeach
                @else
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
            <span class="me-2 text-muted font-w500">Show</span>
            <select name="per_page" class="form-select form-select-sm me-2 shadow-sm" style="width: 80px;" onchange="this.form.submit()">
                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
            </select>
            <span class="text-muted font-w500">entries</span>
        </form>
    </div>

    <!-- Filter Buttons -->
    <div class="d-flex align-items-center">
        @if(request()->hasAny(['cari', 'huruf', 'bulan', 'tahun']))
            <a href="{{ url()->current() }}" class="btn btn-danger btn-sm me-2 shadow-sm">
                <i class="flaticon-381-error me-1"></i> Reset Filter
            </a>
        @endif
        <button class="btn btn-outline-primary btn-sm shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
            <i class="flaticon-381-search-1 me-1"></i> Pencarian Spesifik
        </button>
    </div>
</div>

<div class="collapse {{ request()->hasAny(['cari', 'huruf', 'bulan', 'tahun']) ? 'show' : '' }}" id="collapseFilter">
    <div class="card-body border-bottom pt-3 pb-3 bg-light rounded-bottom">
        <form action="{{ url()->current() }}" method="GET" class="row gx-2 gy-2 align-items-center">
            <div class="col-md-3">
                <label class="form-label text-primary font-w600">Kata Kunci</label>
                <input type="text" name="cari" class="form-control" placeholder="Nama / NIK..." value="{{ request('cari') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label text-primary font-w600">Awalan Huruf</label>
                <select name="huruf" class="form-control">
                    <option value="">-- Semua --</option>
                    @foreach(range('A', 'Z') as $char)
                        <option value="{{ $char }}" {{ request('huruf') == $char ? 'selected' : '' }}>{{ $char }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label text-primary font-w600">Bulan</label>
                <select name="bulan" class="form-control">
                    <option value="">-- Semua --</option>
                    @php
                        $bulans = [
                            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                            '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                            '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                        ];
                    @endphp
                    @foreach($bulans as $key => $namaBulan)
                        <option value="{{ $key }}" {{ request('bulan') == $key ? 'selected' : '' }}>{{ $namaBulan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label text-primary font-w600">Tahun</label>
                <select name="tahun" class="form-control">
                    <option value="">-- Semua --</option>
                    @for($i = date('Y'); $i >= 2023; $i--)
                        <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100 shadow-sm" style="margin-top: 28px;">
                    Terapkan
                </button>
            </div>
        </form>
    </div>
</div>
