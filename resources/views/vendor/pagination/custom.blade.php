@if ($paginator->hasPages())
    <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-top: 24px;">
        {{-- Tombol Previous --}}
        @if ($paginator->onFirstPage())
            <span style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 8px; border: 1px solid #e2e8f0; background: #f8fafc; color: #cbd5e1; cursor: not-allowed;">
                <i class="bi bi-chevron-left"></i>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 8px; border: 1px solid #e2e8f0; background: #fff; color: #0f172a; text-decoration: none; transition: 0.2s;" onmouseover="this.style.borderColor='#1d4ed8'" onmouseout="this.style.borderColor='#e2e8f0'">
                <i class="bi bi-chevron-left"></i>
            </a>
        @endif

        {{-- Angka Halaman --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; font-weight: 600; color: #64748b;">...</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 8px; border: 1px solid #1d4ed8; background: #1d4ed8; color: #fff; font-weight: 600;">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 8px; border: 1px solid #e2e8f0; background: #fff; color: #0f172a; text-decoration: none; font-weight: 600; transition: 0.2s;" onmouseover="this.style.borderColor='#1d4ed8'" onmouseout="this.style.borderColor='#e2e8f0'">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Tombol Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 8px; border: 1px solid #e2e8f0; background: #fff; color: #0f172a; text-decoration: none; transition: 0.2s;" onmouseover="this.style.borderColor='#1d4ed8'" onmouseout="this.style.borderColor='#e2e8f0'">
                <i class="bi bi-chevron-right"></i>
            </a>
        @else
            <span style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 8px; border: 1px solid #e2e8f0; background: #f8fafc; color: #cbd5e1; cursor: not-allowed;">
                <i class="bi bi-chevron-right"></i>
            </span>
        @endif
    </div>
@endif
