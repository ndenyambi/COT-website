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
                 <a href="{{ route('single-news', ['title' => str_replace(' ', '-', $ln)]) }}"
                     class="list-group-item list-group-item-action text-capitalize d-flex align-items-center">
                     <span class="g-icon"><i class="fas fa-greater-than"></i></span>
                     <span class="ms-1">{{ $ln }}</span>
                 </a>
             @endforeach
         </div>
     @endif
 </div>
