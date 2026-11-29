@if ($paginator->hasPages() || $paginator->total() > 0)
  <div class="mo-pagination-wrapper">
    <!-- Thống kê số lượng kết quả -->
    <div class="mo-pagination-info">
      Hiển thị <strong>{{ $paginator->firstItem() ?? 0 }}</strong> - <strong>{{ $paginator->lastItem() ?? 0 }}</strong>
      trong tổng số <strong>{{ $paginator->total() }}</strong> tòa nhà
    </div>

    <!-- Thanh chuyển trang (Pagination Nav) -->
    <div class="mo-pagination-nav">
      {{-- Nút Trang Trước (Previous) --}}
      @if ($paginator->onFirstPage())
        <button class="mo-page-btn" type="button" disabled title="Trang đầu">
          <i class="fa-solid fa-chevron-left" style="font-size:12px;"></i>
        </button>
      @else
        <button class="mo-page-btn" type="button" wire:click="previousPage" wire:loading.attr="disabled"
                x-on:click="document.querySelector('.mo-listings-wrapper')?.scrollIntoView({ behavior: 'smooth' })"
                title="Trang trước">
          <i class="fa-solid fa-chevron-left" style="font-size:12px;"></i>
        </button>
      @endif

      {{-- Danh sách 3 số trang linh hoạt --}}
      @php
        $currentPage = $paginator->currentPage();
        $lastPage = max(1, $paginator->lastPage());
        $startPage = max(1, min($currentPage - 1, $lastPage - 2));
        $endPage = min($lastPage, $startPage + 2);
      @endphp

      @for ($page = $startPage; $page <= $endPage; $page++)
        @if ($page == $currentPage)
          <button class="mo-page-btn active" type="button" wire:key="page-btn-active-{{ $page }}">
            {{ $page }}
          </button>
        @else
          <button class="mo-page-btn" type="button" wire:key="page-btn-{{ $page }}"
                  wire:click="gotoPage({{ $page }})"
                  x-on:click="document.querySelector('.mo-listings-wrapper')?.scrollIntoView({ behavior: 'smooth' })">
            {{ $page }}
          </button>
        @endif
      @endfor

      {{-- Nút Trang Kế (Next) --}}
      @if ($paginator->hasMorePages())
        <button class="mo-page-btn" type="button" wire:click="nextPage" wire:loading.attr="disabled"
                x-on:click="document.querySelector('.mo-listings-wrapper')?.scrollIntoView({ behavior: 'smooth' })"
                title="Trang kế tiếp">
          <i class="fa-solid fa-chevron-right" style="font-size:12px;"></i>
        </button>
      @else
        <button class="mo-page-btn" type="button" disabled title="Trang cuối">
          <i class="fa-solid fa-chevron-right" style="font-size:12px;"></i>
        </button>
      @endif
    </div>
  </div>
@endif
