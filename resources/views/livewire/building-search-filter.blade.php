<div>
  @include('livewire.building-search-filter.filter-bar')
  @include('livewire.building-search-filter.results-grid')
  @script
  <script>
    $wire.on('scroll-to-listings', () => {
      setTimeout(() => {
        const el = document.getElementById('mo-building-listings');
        if (el) {
          el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      }, 100);
    });
  </script>
  @endscript
</div>
