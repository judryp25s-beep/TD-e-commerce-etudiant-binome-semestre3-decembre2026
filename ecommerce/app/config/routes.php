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

    Flight::route('/categorie@id:[0-9]+', function ($id) {
        // echo "Travail en cours : id=". $id;
    });

