 <!-- One link -->
 <li class="nav-item dropdown">
     <a class="nav-link dropdown-toggle {{ request()->routeIs('admin-staff*') ? 'active' : '' }}" aria-current="page"
         data-bs-toggle="dropdown" href="#">
         <span><i class="fas fa-users"></i></span>
         <span>staffs</span>
     </a>
     <ul class="dropdown-menu">
         <li><a class="dropdown-item" href="{{ route('admin-staffs') }}">show</a></li>
         <li><a class="dropdown-item" href="{{ route('admin-staff-create') }}">create</a></li>
     </ul>
 </li>
 <!-- One link -->
 <li class="nav-item dropdown">
     <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-testimonial*') ? 'active' : '' }}"
         aria-current="page" data-bs-toggle="dropdown" href="#">
         <span><i class="fas fa-comments"></i></span>
         <span>testimonials</span>
     </a>
     <ul class="dropdown-menu">
         <li><a class="dropdown-item" href="{{ route('admin-testimonials') }}">show</a></li>
         <li><a class="dropdown-item" href="{{ route('admin-testimonial-create') }}">create</a>
         </li>
     </ul>
 </li>
 <!-- One link -->
 <li class="nav-item dropdown">
     <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-exco*') ? 'active' : '' }}" aria-current="page"
         data-bs-toggle="dropdown" href="#">
         <span><i class="fas fa-users-slash"></i></span>
         <span>excos</span>
     </a>
     <ul class="dropdown-menu">
         <li><a class="dropdown-item" href="{{ route('admin-excos') }}">show</a></li>
         <li><a class="dropdown-item" href="{{ route('admin-exco-create') }}">create</a>
         </li>
     </ul>
 </li>
 <!-- One link -->
 <li class="nav-item dropdown">
     <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-news*') ? 'active' : '' }}" aria-current="page"
         data-bs-toggle="dropdown" href="#">
         <span><i class="fab fa-hacker-news-square"></i></span>
         <span>news</span>
     </a>
     <ul class="dropdown-menu">
         <li><a class="dropdown-item" href="{{ route('admin-news') }}">show</a></li>
         <li><a class="dropdown-item" href="{{ route('admin-news-create') }}">create</a>
         </li>
     </ul>
 </li>
 <!-- One link -->
 <li class="nav-item dropdown">
     <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-achievement*') ? 'active' : '' }}"
         aria-current="page" data-bs-toggle="dropdown" href="#">
         <span><i class="fas fa-gifts"></i></span>
         <span>achievements</span>
     </a>
     <ul class="dropdown-menu">
         <li><a class="dropdown-item" href="{{ route('admin-achievements') }}">show</a></li>
         <li><a class="dropdown-item" href="{{ route('admin-achievement-create') }}">create</a>
         </li>
     </ul>
 </li>
 <!-- One link -->
 <li class="nav-item dropdown">
     <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-requirement*') ? 'active' : '' }}"
         aria-current="page" data-bs-toggle="dropdown" href="#">
         <span><i class="fas fa-hand-holding-water"></i></span>
         <span>requirements</span>
     </a>
     <ul class="dropdown-menu">
         <li><a class="dropdown-item" href="{{ route('admin-requirements') }}">show</a></li>
         <li><a class="dropdown-item" href="{{ route('admin-requirement-create') }}">create</a>
         </li>
     </ul>
 </li>
 <!-- One link -->
 <li class="nav-item dropdown">
     <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-department*') ? 'active' : '' }}"
         aria-current="page" data-bs-toggle="dropdown" href="#">
         <span><i class="fas fa-school"></i></span>
         <span>departments</span>
     </a>
     <ul class="dropdown-menu">
         <li><a class="dropdown-item" href="{{ route('admin-department-create') }}">create</a>
         </li>
         <li><a class="dropdown-item" href="{{ route('admin-department-option-create') }}">create
                 option</a>
         </li>
     </ul>
 </li>
 <!-- One link -->
 <li class="nav-item dropdown">
     <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-course*') ? 'active' : '' }}" aria-current="page"
         data-bs-toggle="dropdown" href="#">
         <span><i class="fas fa-book"></i></span>
         <span>courses</span>
     </a>
     <ul class="dropdown-menu">
         <li><a class="dropdown-item" href="{{ route('admin-courses') }}">show</a>
         </li>
         <li><a class="dropdown-item" href="{{ route('admin-course-create') }}">create</a>
         </li>
     </ul>
 </li>

 <!-- One link -->
 <li class="nav-item dropdown">
     <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-faq*') ? 'active' : '' }}" aria-current="page"
         data-bs-toggle="dropdown" href="#">
         <span><i class="fas fa-question"></i></span>
         <span>FAQs</span>
     </a>
     <ul class="dropdown-menu">
         <li><a class="dropdown-item" href="{{ route('admin-faqs') }}">show</a>
         </li>
         <li><a class="dropdown-item" href="{{ route('admin-faq-create') }}">create</a>
         </li>
     </ul>
 </li>

 <!-- One link -->
 <li class="nav-item dropdown">
     <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-developer*') ? 'active' : '' }}"
         aria-current="page" data-bs-toggle="dropdown" href="#">
         <span><i class="fas fa-user"></i></span>
         <span>Developers</span>
     </a>
     <ul class="dropdown-menu">
         <li><a class="dropdown-item" href="{{ route('admin-developers') }}">show</a></li>
         <li><a class="dropdown-item" href="{{ route('admin-developer-create') }}">create</a>
         </li>
     </ul>
 </li>
