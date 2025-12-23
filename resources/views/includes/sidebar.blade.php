<!-- Sidebar -->
<aside>
  <div class="bg-white shadow-sm rounded-lg p-4 mb-4 position-relative" style="z-index:100;">
    <h5 class="fw-bold mb-3">Search</h5>
    <form action="{{ route('posts.index') }}" method="GET" autocomplete="off" id="search-form" style="position:relative;">
      <div class="input-group">
        <input 
          type="text" 
          name="search" 
          class="form-control" 
          placeholder="Search posts..." 
          id="search-input"
          value="{{ request('search') }}"
          autocomplete="off">
          <span class="input-group-text bg-white border-0">
          <svg fill="currentColor" height="20" width="20" viewBox="0 0 256 256"><path d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"></path></svg>
        </span>
      </div>
      <div id="search-suggestions" class="list-group" style="position:absolute;top:100%;left:0;width:100%;display:none;z-index:9999;"></div>
    </form>
  </div>
  <!-- Popular Posts -->
  <div class="bg-white shadow-sm rounded-lg p-4 mb-4">
    <h5 class="fw-bold mb-3">Popular Posts</h5>
    <ul class="list-unstyled">
      @forelse($popularPosts as $popular)
        <li class="d-flex gap-3 mb-3">
          <img src="{{ $popular->image ? asset('storage/' . $popular->image) : asset('storage/images/default-img.png') }}" alt="Popular post" class="popular-img" style="width:48px;height:48px;object-fit:cover;border-radius:.6rem;">
          <div>
            <a class="fw-bold text-decoration-none text-dark hover:text-primary-custom" href="{{ route('posts.detail', $popular->id) }}">
              {{ \Illuminate\Support\Str::limit($popular->title, 48) }}
            </a>
            <p class="small subtle-light mt-1 mb-0">{{ $popular->category ?? 'Uncategorized' }}</p>
          </div>
        </li>
      @empty
        <li class="mb-0 text-muted small">No popular posts yet.</li>
      @endforelse
    </ul>
  </div>
</aside>

<style>
#search-suggestions {
  max-height: 240px;
  overflow-y: auto;
  border-radius: 0 0 .5rem .5rem;
  box-shadow: 0 4px 24px rgba(0,0,0,0.07);
  background: #fff;
  border: 1px solid #eee;
  border-top: none;
}
#search-suggestions button.list-group-item {
  border: none;
  background: none;
  width: 100%;
  text-align: left;
  padding: .5rem 1rem;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 10px;
}
#search-suggestions button.list-group-item:hover,
#search-suggestions button.list-group-item:focus {
  background: #f0f4ff;
}
#search-suggestions img {
  width: 28px;
  height: 28px;
  object-fit: cover;
  border-radius: 50%;
  margin-right: 8px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('search-input');
  const suggestionsBox = document.getElementById('search-suggestions');
  let debounceTimeout;

  searchInput.addEventListener('input', function() {
    clearTimeout(debounceTimeout);
    const query = this.value.trim();
    if (query.length < 2) {
      suggestionsBox.innerHTML = '';
      suggestionsBox.style.display = 'none';
      return;
    }
    debounceTimeout = setTimeout(function() {
      fetch(`{{ route('posts.suggest') }}?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
          suggestionsBox.innerHTML = '';
          if (data.length > 0) {
            data.forEach(suggestion => {
              const item = document.createElement('button');
              item.type = 'button';
              item.className = 'list-group-item list-group-item-action text-start d-flex align-items-center';
              item.tabIndex = 0;

              // Icon image
              const img = document.createElement('img');
              img.src = suggestion.image;
              img.alt = 'Post image';

              // Title
              const span = document.createElement('span');
              span.textContent = suggestion.title;

              item.appendChild(img);
              item.appendChild(span);

              item.addEventListener('click', function() {
                searchInput.value = suggestion.title;
                suggestionsBox.innerHTML = '';
                suggestionsBox.style.display = 'none';
                searchInput.form.submit();
              });
              suggestionsBox.appendChild(item);
            });
            suggestionsBox.style.display = 'block';
          } else {
            suggestionsBox.style.display = 'none';
          }
        })
        .catch(err => {
          console.error('Suggestion fetch error:', err);
          suggestionsBox.innerHTML = '';
          suggestionsBox.style.display = 'none';
        });
    }, 200);
  });

  // Hide suggestions when clicking outside
  document.addEventListener('click', function(e) {
    if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
      suggestionsBox.innerHTML = '';
      suggestionsBox.style.display = 'none';
    }
  });
});
</script>