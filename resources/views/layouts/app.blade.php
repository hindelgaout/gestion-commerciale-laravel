<!DOCTYPE html> 
<html lang="fr"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1"> 
    <title>@yield('title', 'Mon site Laravel')</title> 
    <style> 
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f7fb; color: #18324a; } 
        header { background: #1e3a5f; color: white; padding: 18px 8%; } 
        nav a { color: white; margin-right: 22px; text-decoration: none; } 
        nav a:hover { text-decoration: underline; } 
        main { max-width: 850px; margin: 36px auto; padding: 28px; 
               background: white; border-radius: 12px; } 
       .main-accueil {
    width: 100%;
    max-width: none;
    min-height: 100vh;
    margin: 0;
    padding: 0;
    box-sizing: border-box;

    background-image: url('{{ asset('images/background.png') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}
        .btn { display: inline-block; padding: 11px 16px; background: #1876a3; 
               color: white; text-decoration: none; border-radius: 6px; } 
        footer { text-align: center; color: #607080; padding: 24px; } 
        

         .products-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    padding: 20px;
}

.product-card {
    width: auto;
    padding: 20px;
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

@media (max-width: 700px) {
    .products-container {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 450px) {
    .products-container {
        grid-template-columns: 1fr;
    }
}
    .product-card h2 {
        color: #333;
    }

    .product-card strong {
        color: green;
    }
    nav a { display: inline-block; margin: 5px 10px; } 
    table { width: 100%; border-collapse: collapse; margin-top: 16px; background: white; } 
th, td { border: 1px solid #d7dfe8; padding: 10px; text-align: left; } 
th { background: #1E3A5F; color: white; } 
tbody tr:nth-child(even) { background: #f2f6fa; } 
h1 { color: #1E3A5F; }

.product-image {
    width: 100%;
    height: 180px;
    object-fit: contain;
    margin-bottom: 15px;
}

.detail-image {
    width: 100%;
    text-align: center;
    margin-bottom: 20px;
}

.detail-image img {
    width: 100%;
    max-width: 350px;
    height: 250px;
    object-fit: contain;
}
.accueil-background {
    background: transparent;
    min-height: 400px;
    padding: 30px;
}

.services-page {
    text-align: center;
}

.services-intro {
    color: #607080;
    margin-bottom: 30px;
}

.services-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin: 30px 0;
}

.service-card {
    background: #f4f8fc;
    padding: 25px 15px;
    border-radius: 12px;
    transition: 0.3s;
    border: 1px solid #e1eaf2;
}

.service-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 5px 15px rgba(30, 58, 95, 0.15);
    background: white;
}

.service-icon {
    font-size: 35px;
    color: #1876a3;
    margin-bottom: 15px;
}

.service-card h3 {
    color: #1e3a5f;
    font-size: 17px;
}

.service-card p {
    color: #607080;
    font-size: 10px;
    line-height: 1.6;
}

.services-contact {
    background: #edf5fc;
    padding: 25px;
    border-radius: 12px;
    margin-top: 30px;
}

.services-contact h2 {
    color: #1e3a5f;
}

@media (max-width: 700px) {
    .services-container {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 450px) {
    .services-container {
        grid-template-columns: 1fr;
    }
}

    </style> 

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head> 
<body> 
    <header> 
        <h2>Gestion Commerciale</h2> 
        <nav> 
            <a href="{{ route('accueil') }}">Accueil</a> 
            <a href="{{ route('services') }}">Services</a> 
            <a href="{{ route('contact') }}">Contact</a> 
            <a href="{{ route('produit') }}">Produits</a> 
            <a href="{{ route('fournisseurs') }}">Fournisseurs</a> 
            <a href="{{ route('articles') }}">Articles</a> 
            <a href="{{ route('clients') }}">Clients</a> 
            <a href="{{ route('commandes') }}">Commandes</a> 
        </nav> 
    </header> 
    <main class="{{ request()->routeIs('accueil') ? 'main-accueil' : '' }}">
    @yield('content')
</main>
    <footer>Gestion Commerciale</footer> 
</body> 
</html> 