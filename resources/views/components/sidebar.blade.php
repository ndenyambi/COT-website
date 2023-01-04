 <!-- Sidebar -->
 <div class="px-3 py-5 shadow">
     <!-- Search form -->
     <form action="{{ route('news') }}">
         <div class="input-group input-group-lg">
             <input type="text" name="search" value="{{ request()->query('search') ?? '' }}" placeholder="Search..."
                 class="form-control">
             <button type="submit" class="btn btn-cot" style="z-index: -1">
                 <i class="fas fa-search"></i>
             </button>
         </div>
     </form>
     <!-- Recent posts -->
     @if ($latest_news->count() > 0)
         <div class="section-title mt-4">
             <h4>recent posts</h4>
         </div>
         <div class="list-group list-group-flush">
             @foreach ($latest_news as $ln)
                 <a href="{{ route('single-news', ['title' => str_replace(' ', '-', $ln->title)]) }}"
                     class="list-group-item list-group-item-action text-capitalize d-flex sidebar-item align-items-start">
                     <img src="/storage/{{ $ln->photo }}" alt="" class="img-fluid">
                     <div class="ms-2">
                         <div class="title">{{ $ln->title }}</div>
                         <div class="mins-ago">{{ $ln->created_at->diffForHumans() }}</div>
                     </div>
                 </a>
             @endforeach
         </div>
     @endif
 </div>
