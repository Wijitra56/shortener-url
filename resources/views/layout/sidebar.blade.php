 @auth
     <aside id="sidebar" class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-dark collapse collapse-horizontal show">
         <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white"
             style=" height: calc(100vh - 56px);">

             <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start">
                 <li class="nav-item">
                     <a href="{{ route('links.index') }}" class="nav-link text-white px-0 align-middle">
                         <i class="fs-5 bi-link"></i>
                         <span class="ms-1 d-none d-sm-inline">Links</span>
                     </a>
                 </li>
             </ul>
         </div>
     </aside>
 @endauth
