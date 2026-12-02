{{-- One generated sitemap / feed file with Open and Download links. --}}
<div class="d-flex align-items-start gap-3 border rounded p-3 mb-2">
    <div class="flex-shrink-0 text-primary fs-4 lh-1">
        <i class="ri-file-code-line"></i>
    </div>
    <div class="flex-grow-1" style="min-width: 0;">
        <h6 class="mb-1">{{ $file['label'] }}</h6>
        <p class="text-muted small mb-2">{{ $file['description'] }}</p>
        @if ($file['exists'])
            <span class="badge bg-soft-success text-success">Updated {{ $file['updated_at'] }}</span>
            <div class="small text-muted text-truncate mt-1" title="{{ $file['url'] }}">{{ $file['url'] }}</div>
        @else
            <span class="badge bg-soft-danger text-danger">Not generated yet</span>
        @endif
    </div>
    <div class="d-flex flex-column gap-1 flex-shrink-0">
        @if ($file['exists'])
            <a class="btn btn-sm btn-light" href="{{ $file['url'] }}" target="_blank" rel="noopener noreferrer">
                <i class="ri-external-link-line align-bottom me-1"></i> Open
            </a>
            <a class="btn btn-sm btn-outline-primary" href="{{ $file['url'] }}" download>
                <i class="ri-download-2-line align-bottom me-1"></i> Download
            </a>
        @else
            <span class="btn btn-sm btn-light disabled">Open</span>
            <span class="btn btn-sm btn-outline-primary disabled">Download</span>
        @endif
    </div>
</div>
