<?php
    use App\models\Categorie;

    function page($vue, $donnee) {

        $modelCateg = new Categorie(Flight::db());
        $categs = $modelCateg->liste_categories();
        
        Flight::render('partials/footer', [], 'footer');
        Flight::render('partials/header', ['categories' => $categs], 'header');
        Flight::render($vue, $donnee, 'contenu');
        Flight::render('layout');
    }
    
    Flight::route('/', function () {
        page('home', []);
    });

    Flight::route('GET /categorie/@id:[0-9]+', function ($id) {
            
        $modelCateg = new Categorie(Flight::db());
        $produits = $modelCateg->produits_par_categorie($id);
        page('produits', ['produits' => $produits]);
    });

    Flight::route('/produit/@id:[0-9]+', function ($id) {
        $modelCateg = new Categorie(Flight::db());
        $produit = $modelCateg->fiche_produit($id);
        if (!$produit) { Flight::notFound(); return; }
        page('fiche', ['produit' => $produit[0]]);
    });