 <!-- Navigation -->
 <nav class="navbar navbar-expand-lg navbar-dark">
     <div class="container">
         <a class="navbar-brand" href="/">
             <img src="{{asset('assets/img/logo.svg')}}" alt="">
         </a>
         <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
             <span class="navbar-toggler-icon"></span>
         </button>
         <div class="collapse navbar-collapse" id="navbarNav">
             <ul class="navbar-nav justify-content-center align-items-center w-100">
                 <li class="nav-item">
                     <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="">Accueil</a>
                 </li>

                 <li class="nav-item">
                     <a class="nav-link {{ request()->is('clients*') ? 'active' : '' }}" href="/clients">Clients</a>
                 </li>

             </ul>
             <a href="#" class="btn btn-secondary rounded-25 text-nowrap">Générer ma vidéo magique</a>
         </div>
     </div>
 </nav>