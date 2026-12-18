@php
    $petugasName = $report->petugas?->name ?? $report->executor_name ?? 'Petugas';
    $initial = strtoupper(substr($petugasName, 0, 1));
    $petugasPhotoUrl = $report->petugas_photo_url;
    $fallbackAvatar = 'data:image/svg+xml;utf8,' . rawurlencode(
        '<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64">'
        . '<rect width="64" height="64" fill="#0F294A"/>'
        . '<text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" fill="#ffffff" font-family="Arial, sans-serif" font-size="26" font-weight="700">'
        . e($initial)
        . '</text></svg>'
    );
@endphp
<article class="ba">
    <div class="ba-photos">
        <figure class="mb-0">
            <span class="ba-cap ba-cap-before">Sebelum</span>
            <img src="{{ $report->photo_before_url }}" alt="Foto sebelum: {{ $report->title }}" loading="lazy">
        </figure>
        <figure class="mb-0">
            <span class="ba-cap ba-cap-after">Sesudah</span>
            <img src="{{ $report->photo_after_url }}" alt="Foto sesudah: {{ $report->title }}" loading="lazy">
        </figure>
    </div>
    <div class="ba-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-1">
            <span class="badge text-bg-light border text-primary" style="font-size:.7rem;">{{ $report->report_code }}</span>
            <span class="small text-muted" style="font-size:.75rem;">
                {{ $report->updated_at->locale('id')->translatedFormat('j F Y') }}
            </span>
        </div>

        <h3>{{ $report->title }}</h3>
        <p class="small text-muted">{{ $report->category->name }} · {{ $report->location }}</p>
        <p class="small">{{ \Illuminate\Support\Str::limit($report->executor_note, 110) }}</p>

        <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2 min-w-0">
                @if ($petugasPhotoUrl)
                    <img src="{{ $petugasPhotoUrl }}"
                         onerror="this.onerror=null;this.src='{{ $fallbackAvatar }}';"
                         alt="Foto {{ $petugasName }}"
                         class="rounded-circle flex-shrink-0 border"
                         style="width:32px;height:32px;object-fit:cover;">
                @else
                    <div class="rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center fw-bold text-white"
                         style="width:32px;height:32px;font-size:.78rem;background:#0F294A;">
                        {{ $initial }}
                    </div>
                @endif
                <div class="min-w-0">
                    <div class="small fw-bold text-dark text-truncate" style="font-size:.78rem;">
                        {{ $petugasName }}
                        <i class="fa-solid fa-circle-check text-primary" style="font-size:.7rem;" title="Petugas Resmi Kelurahan"></i>
                    </div>
                    <div class="text-muted text-truncate" style="font-size:.7rem;">
                        Eksekutor: {{ $report->executor_name }}
                    </div>
                </div>
            </div>

            @if ($report->rating)
                <span class="badge text-bg-warning text-dark flex-shrink-0">
                    <i class="fa-solid fa-star"></i> {{ number_format($report->rating, 1) }}
                </span>
            @endif
        </div>
    </div>
</article>
