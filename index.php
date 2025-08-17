<!DOCTYPE html>
<html lang="fr">

<?php include 'header.html'; ?>

<body>
    
 <!-- Section Hero - Design amélioré -->
<section class="hero">
    <div class="hero-container">
        <!-- Image avec effets avancés -->
        <div class="hero-image-wrapper">
            <img src="img/hero/walid.jpeg" 
                 alt="Collection Mode Hiver" 
                 class="hero-image">
            <div class="hero-overlay"></div>
            <div class="hero-scroll-indicator">
                <span>Défiler vers le bas</span>
                <div class="arrow-down"></div>
            </div>
        </div>
        
        <!-- Contenu texte amélioré -->
        <div class="hero-content">
            <div class="brand-header">
                <span class="hero-subtitle">Bienvenue chez</span>
                <h1 class="hero-title">
                 <span id="typing-text" class="typed-text"></span>
                    <span class="cursor">|</span>
                 </h1>
        </div>
            <p class="hero-description">Manteaux en laine premium fabriqués avec des matériaux durables pour une élégance intemporelle.</p>
            
            <!-- Boutons améliorés -->
            <div class="hero-cta">
                <a href="#" class="cta-primary">
                    <span>Boutique</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="#" class="cta-secondary">
                    <span>Voir le lookbook</span>
                    <i class="fas fa-book-open"></i>
                </a>
            </div>
            
            <!-- Réseaux sociaux -->
            <div class="hero-social">
                <a href="#" aria-label="Instagram" class="social-icon">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" aria-label="Facebook" class="social-icon">
                    <i class="fab fa-facebook"></i>
                </a>
                <a href="#" aria-label="Pinterest" class="social-icon">
                    <i class="fab fa-pinterest"></i>
                </a>
                <a href="#" aria-label="TikTok" class="social-icon">
                    <i class="fab fa-tiktok"></i>
                </a>
            </div>
        </div>
    </div>
</section>

  <!-- Section Bannière -->
<section class="banner-section">
    <div class="container">
        <div class="banner-grid">
            <!--  Bannière 1  -->
            <div class="banner-item main-banner">
                <div class="banner-image">
                    <img src="img/banner/banner-1.png" alt="Collections Vêtements 2030" class="img-fluid">
                    <div class="banner-overlay"></div>
                </div>
                <div class="banner-content">
                    <h2 class="banner-title">Collections Vêtements 2030</h2>
                    <p class="banner-subtitle">Nouveautés avec style moderne</p>
                    <a href="#" class="banner-btn">ACHETER MAINTENANT <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <!-- Bannière 2 -->
            <div class="banner-item accessories-banner">
                <div class="banner-image">
                    <img src="img/banner/banner-2.png" alt="Accessoires" class="img-fluid">
                    <div class="banner-overlay"></div>
                </div>
                <div class="banner-content">
                    <h2 class="banner-title">Accessoires</h2>
                    <p class="banner-subtitle">Complétez votre look</p>
                    <a href="#" class="banner-btn">ACHETER MAINTENANT <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            
            <!--  Bannière 3 -->
            <div class="banner-item shoes-banner">
                <div class="banner-image">
                    <img src="img/banner/banner-4.png" alt="Chaussures Printemps 2030" class="img-fluid">
                    <div class="banner-overlay"></div>
                </div>
                <div class="banner-content">
                    <h2 class="banner-title">Chaussures Printemps 2030</h2>
                    <p class="banner-subtitle">Nouveaux styles pour la saison</p>
                    <a href="#" class="banner-btn">ACHETER MAINTENANT <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!--  Bannière 4 -->
            <div class="banner-item main-banner">
                <div class="banner-image">
                    <img src="img/banner/banner-5.png" alt="Collections Vêtements 2030" class="img-fluid">
                    <div class="banner-overlay"></div>
                </div>
                <div class="banner-content">
                    <h2 class="banner-title">Collections Vêtements 2030</h2>
                    <p class="banner-subtitle">Nouveautés avec style moderne</p>
                    <a href="#" class="banner-btn">ACHETER MAINTENANT <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
        </div>
    </div>
</section>
<!-- Fin Section Bannière -->

   <!-- Section Produits -->
<section class="product spad">
    <div class="container">
        <div class="row">
            <div class="col-12">
            <div class="filter-buttons">
                 <button class="filter-btn active" data-filter="*">Meilleures ventes</button>
                 <button class="filter-btn" data-filter=".new-arrivals">Nouveautés</button>
                 <button class="filter-btn" data-filter=".hot-sales">Promotions</button>
      </div>
            </div>
        </div>
        <div class="row product__filter">
            <!-- Produit 1 -->
            <div class="col-6 col-md-3 mb-4 mix new-arrivals">
                <div class="product__item">
                    <div class="product__item__pic set-bg" data-setbg="img/product/product-14.png">
                        <span class="label">Nouveau</span>
                        <ul class="product__hover">
                            <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                            <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                        </ul>
                    </div>
                    <div class="product__item__text">
                        <h6>Veste Bleue Totale</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>$47.24</h5>
                            <a href="#" class="add-cart">+</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Produit 2 -->
            <div class="col-6 col-md-3 mb-4 mix hot-sales">
                <div class="product__item">
                    <div class="product__item__pic set-bg" data-setbg="img/product/product-2.jpg">
                        <ul class="product__hover">
                            <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                            <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                        </ul>
                    </div>
                    <div class="product__item__text">
                        <h6>Veste Bleue Totale</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>$47.24</h5>
                            <a href="#" class="add-cart">+</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Produit 3 -->
            <div class="col-6 col-md-3 mb-4 mix new-arrivals">
                <div class="product__item sale">
                    <div class="product__item__pic set-bg" data-setbg="img/product/product-16.png">
                        <span class="label">Solde</span>
                        <ul class="product__hover">
                            <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                            <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                        </ul>
                    </div>
                    <div class="product__item__text">
                        <h6>Sac à Poitrine Multi-Poches</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>$43.48</h5>
                            <a href="#" class="add-cart">+</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Produit 4 -->
            <div class="col-6 col-md-3 mb-4 mix hot-sales">
                <div class="product__item">
                    <div class="product__item__pic set-bg" data-setbg="img/product/product-4.jpg">
                        <ul class="product__hover">
                            <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                            <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                        </ul>
                    </div>
                    <div class="product__item__text">
                        <h6>Casque Texturé Diagonal</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>$60.9</h5>
                            <a href="#" class="add-cart">+</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Produit 5 -->
            <div class="col-6 col-md-3 mb-4 mix new-arrivals">
                <div class="product__item">
                    <div class="product__item__pic set-bg" data-setbg="img/product/product-13.png">
                        <ul class="product__hover">
                            <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                            <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                        </ul>
                    </div>
                    <div class="product__item__text">
                        <h6>Lotive Bolognix</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>$31.37</h5>
                            <a href="#" class="add-cart">+</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Produit 6 -->
            <div class="col-6 col-md-3 mb-4 mix hot-sales">
                <div class="product__item sale">
                    <div class="product__item__pic set-bg" data-setbg="img/product/product-9.jpg">
                        <span class="label">Solde</span>
                        <ul class="product__hover">
                            <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                            <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                        </ul>
                    </div>
                    <div class="product__item__text">
                        <h6>Bottes à la Cheville</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>$98.49</h5>
                            <a href="#" class="add-cart">+</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Produit 7 -->
            <div class="col-6 col-md-3 mb-4 mix new-arrivals">
                <div class="product__item">
                    <div class="product__item__pic set-bg" data-setbg="img/product/product-20.png">
                        <ul class="product__hover">
                            <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                            <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                        </ul>
                    </div>
                    <div class="product__item__text">
                        <h6>T-shirt à Poche Contrastée</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>$49.66</h5>
                            <a href="#" class="add-cart">+</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Produit 8 -->
            <div class="col-6 col-md-3 mb-4 mix hot-sales">
                <div class="product__item">
                    <div class="product__item__pic set-bg" data-setbg="img/product/product-18.png">
                        <ul class="product__hover">
                            <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                            <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                        </ul>
                    </div>
                    <div class="product__item__text">
                        <h6>Écharpe Basique Flottante</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>$26.28</h5>
                            <a href="#" class="add-cart">+</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Fin Section Produits -->

    <!-- Section Catégories -->
    <section class="categories spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="categories__text">
                        <h2>Vêtements Tendances <br /> <span>Collection Chaussures</span> <br /> Accessoires</h2>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="categories__hot__deal">
                        <img src="img/tn1.png" alt="">
                        <div class="hot__deal__sticker">
                            <span>Promotion</span>
                            <h5>$29.99</h5>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 offset-lg-1">
                    <div class="categories__deal__countdown">
                        <span>Offre limitée</span>
                        <h2>TN</h2>
                        <div class="categories__deal__countdown__timer" id="countdown">
                            <div class="cd-item">
                                <span>3</span>
                                <p>Jours</p>
                            </div>
                            <div class="cd-item">
                                <span>1</span>
                                <p>Heures</p>
                            </div>
                            <div class="cd-item">
                                <span>50</span>
                                <p>Minutes</p>
                            </div>
                            <div class="cd-item">
                                <span>18</span>
                                <p>Secondes</p>
                            </div>
                        </div>
                        <a href="#" class="primary-btn">Acheter maintenant</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Fin Section Catégories -->

   <!-- Section Instagram -->

<section class="instagram spad">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-12">
                <div class="instagram-scroll-container">
                    <div class="instagram-scroll">
                        <div class="instagram__item">
                            <img src="img/instagram/w-1.png" alt="Post Instagram" class="img-fluid">
                            <div class="instagram__overlay">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </div>
                        <div class="instagram__item">
                            <img src="img/instagram/w-2.png" alt="Post Instagram" class="img-fluid">
                            <div class="instagram__overlay">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </div>
                        <div class="instagram__item">
                            <img src="img/instagram/w-3.png" alt="Post Instagram" class="img-fluid">
                            <div class="instagram__overlay">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </div>
                        <div class="instagram__item">
                            <img src="img/instagram/w-4.png" alt="Post Instagram" class="img-fluid">
                            <div class="instagram__overlay">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </div>
                        <div class="instagram__item">
                            <img src="img/instagram/w-5.png" alt="Post Instagram" class="img-fluid">
                            <div class="instagram__overlay">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </div>
                        <div class="instagram__item">
                            <img src="img/instagram/w-6.png" alt="Post Instagram" class="img-fluid">
                            <div class="instagram__overlay">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="instagram__info">
                    <h2 class="section-title">Suivez-nous sur Instagram</h2>
                    <p class="instagram__desc">Découvrez les dernières tendances mode, les coulisses et des offres exclusives en nous suivant sur Instagram.</p>
                    <a href="https://www.instagram.com/walid__shopp/" target="_blank" class="instagram__btn">
                        <button class="elegant-red-btn" style="margin-left: 22%;">
                            <span class="btn-text">Cliquez ici</span>
                            <span class="btn-icon">→</span>
                        </button>         
                    </a>
                    <div class="instagram__stats">
                        <div class="stat-item">
                            <span class="stat-number">25K+</span>
                            <span class="stat-label">Abonnés</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">1K+</span>
                            <span class="stat-label">Posts</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Fin Section Instagram -->

<!-- Section Blog -->
<section class="latest-blog spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-title">
                    <span class="subtitle">Histoires Tendances</span>
                    <h2 class="title">Aperçus & Tendances Mode</h2>
                    <p class="section-description">Découvrez les dernières tendances mode, conseils de style et actualités de l'industrie</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                <div class="blog-card">
                    <div class="blog-card__image">
                        <img src="img/blog/blog-1.jpg" alt="Fers à boucler" class="img-fluid">
                        <div class="blog-card__date">16 Fév 2020</div>
                    </div>
                    <div class="blog-card__content">
                        <div class="blog-card__meta">
                            <span class="category">Coiffure</span>
                            <span class="read-time">5 min de lecture</span>
                        </div>
                        <h3 class="blog-card__title">Quels sont les meilleurs fers à boucler</h3>
                        <p class="blog-card__excerpt">Découvrez les meilleurs fers à boucler pour chaque type de cheveu et comment choisir celui qui correspond à vos besoins.</p>
                        <a href="#" class="blog-card__link">
                            Lire plus
                            <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 7H17M17 7L11 1M17 7L11 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                <div class="blog-card">
                    <div class="blog-card__image">
                        <img src="img/blog/blog-2.jpg" alt="Bagues éternité" class="img-fluid">
                        <div class="blog-card__date">21 Fév 2020</div>
                    </div>
                    <div class="blog-card__content">
                        <div class="blog-card__meta">
                            <span class="category">Bijoux</span>
                            <span class="read-time">4 min de lecture</span>
                        </div>
                        <h3 class="blog-card__title">Les bagues éternité durent pour toujours</h3>
                        <p class="blog-card__excerpt">Explorez l'élégance intemporelle des bagues éternité et comment prendre soin de ces précieux bijoux.</p>
                        <a href="#" class="blog-card__link">
                            Lire plus
                            <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 7H17M17 7L11 1M17 7L11 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                <div class="blog-card">
                    <div class="blog-card__image">
                        <img src="img/blog/blog-3.jpg" alt="Lunettes de soleil" class="img-fluid">
                        <div class="blog-card__date">28 Fév 2020</div>
                    </div>
                    <div class="blog-card__content">
                        <div class="blog-card__meta">
                            <span class="category">Lunettes</span>
                            <span class="read-time">6 min de lecture</span>
                        </div>
                        <h3 class="blog-card__title">Les bienfaits des lunettes de soleil</h3>
                        <p class="blog-card__excerpt">Apprenez comment des lunettes de soleil de qualité protègent vos yeux et améliorent votre style avec les dernières tendances.</p>
                        <a href="#" class="blog-card__link">
                            Lire plus
                            <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 7H17M17 7L11 1M17 7L11 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-12 text-center">
                <a href="#" class="btn-view-all">Voir tous les articles</a>
            </div>
        </div>
    </div>
</section>
<!-- Fin Section Blog -->

    <script>
// Effet de dactylographie
function initTypingEffect() {
    const text = "Walid Shop";
    const typingElement = document.getElementById('typing-text');
    const cursor = document.querySelector('.cursor');
    
    // Code d'effet de dactylographie ici
}

// Exécuter la fonction au chargement de la page
document.addEventListener('DOMContentLoaded', initTypingEffect);

// Filtrage des produits
document.addEventListener('DOMContentLoaded', function() {
  const filterButtons = document.querySelectorAll('.filter-btn');
  
  filterButtons.forEach(button => {
    button.addEventListener('click', function() {
      // Supprimer la classe active de tous les boutons
      filterButtons.forEach(btn => btn.classList.remove('active'));
      
      // Ajouter la classe active au bouton cliqué
      this.classList.add('active');
      
      // Code de filtrage ici
    });
  });
 });

 </script>

    <!-- Pied de page -->
    <?php include 'footer.html'; ?>

</body>

</html>