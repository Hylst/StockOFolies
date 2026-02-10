<nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-light sidebar offcanvas-md offcanvas-start">
    <div class="offcanvas-header d-md-none">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">            
            <li class="nav-item">
                <a class="nav-link {if $currentPage == 'products'}active{/if}" href="#">
                    <i class="bi bi-box me-2"></i>
                    Produits
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link {if $currentPage == 'categories'}active{/if}" href="#">
                    <i class="bi bi-tags me-2"></i>
                    Catégories
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link {if $currentPage == 'movements'}active{/if}" href="#">
                    <i class="bi bi-arrow-left-right me-2"></i>
                    Mouvements
                </a>
            </li>
        </ul>
    </div>
</nav>
