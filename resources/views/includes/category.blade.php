<!-- Categories -->
<div class="bg-white shadow-sm rounded-lg p-4">
  <h5 class="fw-bold mb-3">Categories</h5>
  <div class="d-flex flex-wrap gap-2 ">
    <a href="{{ route('posts.index', ['category' => 'Technology']) }}" class="text-decoration-none category-btn px-3 py-1 rounded-full {{ request('category') == 'Technology' ? 'active' : '' }}">Technology</a>
    <a href="{{ route('posts.index', ['category' => 'Travel']) }}" class="text-decoration-none category-btn px-3 py-1 rounded-full {{ request('category') == 'Travel' ? 'active' : '' }}">Travel</a>
    <a href="{{ route('posts.index', ['category' => 'Personal Development']) }}" class="text-decoration-none category-btn px-3 py-1 rounded-full {{ request('category') == 'Personal Development' ? 'active' : '' }}">Personal Development</a>
    <a href="{{ route('posts.index', ['category' => 'Lifestyle']) }}" class="text-decoration-none category-btn px-3 py-1 rounded-full {{ request('category') == 'Lifestyle' ? 'active' : '' }}">Lifestyle</a>
    <a href="{{ route('posts.index', ['category' => 'Photography']) }}" class="text-decoration-none category-btn px-3 py-1 rounded-full {{ request('category') == 'Photography' ? 'active' : '' }}">Photography</a>
    <a href="{{ route('posts.index', ['category' => 'Writing']) }}" class="text-decoration-none category-btn px-3 py-1 rounded-full {{ request('category') == 'Writing' ? 'active' : '' }}">Writing</a>
    <a href="{{ route('posts.index') }}" class="text-decoration-none category-btn px-3 py-1 rounded-full {{ !request('category') ? 'active' : '' }}">All</a>
  </div>
</div>