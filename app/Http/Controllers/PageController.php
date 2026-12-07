<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use App\Models\Article;
use App\Models\Client;
use App\Models\Commande;

class PageController extends Controller
{
    public function accueil()
    {
        return view('accueil');
    }

    public function services()
    {
        $services = [
            'Vente de matériel informatique',
            'Vente d\'ordinateurs et de périphériques',
            'Création de sites web',
            'Développement d\'applications web et mobiles',
            'Installation et configuration de logiciels',
            'Maintenance et dépannage informatique',
            'Conseil et assistance informatique'
        ];
        return view('services', compact('services'));
    }

    public function contact()
    {
        return view('contact');
    }


    public function produit()
    {
        $produits = [
            [
                'nom' => 'HP Pavilion 15',
                'prix' => 7200,
                'description' => 'Ordinateur portable performant pour le travail et les études.',
                'image' => 'hp-pavilion.png'
            ],
            [
                'nom' => 'Dell OptiPlex',
                'prix' => 5800,
                'description' => 'Ordinateur de bureau idéal pour les professionnels.',
                'image' => 'Dell-OptiPlex.png'
            ],
            [
                'nom' => 'Samsung Galaxy A56',
                'prix' => 4200,
                'description' => 'Smartphone moderne avec un écran de haute qualité.',
                'image' => 'Samsung-Galaxy-A56.png'
            ],
            [
                'nom' => 'Logitech K380',
                'prix' => 350,
                'description' => 'Clavier sans fil compact et pratique.',
                'image' => 'Logitech-K380.png'
            ],
            [
                'nom' => 'Logitech M185',
                'prix' => 120,
                'description' => 'Souris sans fil confortable et facile à utiliser.',
                'image' => 'Logitech-M185.png'
            ],
            [
                'nom' => 'Samsung Monitor 24 pouces',
                'prix' => 1450,
                'description' => 'Écran Full HD adapté au travail et au multimédia.',
                'image' => 'Samsung-24-inch-monitor.png'
            ],
            [
                'nom' => 'HP DeskJet 2720',
                'prix' => 1100,
                'description' => 'Imprimante multifonction pour vos documents.',
                'image' => 'HP-DeskJet-2720.png'
            ],
            [
                'nom' => 'JBL Tune 520BT',
                'prix' => 550,
                'description' => 'Casque audio sans fil avec un son de qualité.',
                'image' => 'JBL-Tune-520BT.png'
            ]
        ];

        return view('produit', compact('produits'));
    }


    public function detailProduit($id)
    {
        $produits = [
            1 => [
                'nom' => 'HP Pavilion 15',
                'prix' => 7200,

                'description' => 'Ordinateur portable performant adapté au travail, aux études et aux tâches quotidiennes.',
                'image' => 'hp-pavilion.png',
                'marque' => 'HP',
                'categorie' => 'Ordinateur portable',
                'reference' => 'HP-PAV-001',
                'disponibilite' => 'En stock',
                'garantie' => '12 mois',

                'caracteristiques' => [
                    'Processeur : Intel Core i5',
                    'Mémoire RAM : 8 Go',
                    'Stockage : SSD 512 Go',
                    'Écran : 15,6 pouces',
                    'Système : Windows 11'
                ]
            ],

            2 => [
                'nom' => 'Dell OptiPlex',
                'prix' => 5800,
                'description' => 'Ordinateur de bureau conçu pour offrir de bonnes performances dans un environnement professionnel.',
                'image' => 'Dell-OptiPlex.png',
                'marque' => 'Dell',
                'categorie' => 'Ordinateur de bureau',
                'reference' => 'DELL-OPT-002',
                'disponibilite' => 'En stock',
                'garantie' => '12 mois',
                'caracteristiques' => [
                    'Processeur : Intel Core i5',
                    'Mémoire RAM : 8 Go',
                    'Stockage : SSD 256 Go',
                    'Format : Tour compacte',
                    'Connectivité : USB, HDMI et Ethernet'

                ]
            ],

            3 => [
                'nom' => 'Samsung Galaxy A56',
                'prix' => 4200,
                'description' => 'Smartphone moderne offrant une expérience confortable pour la communication et le multimédia.',
                'image' => 'Samsung-Galaxy-A56.png',
                'marque' => 'Samsung',
                'categorie' => 'Smartphone',
                'reference' => 'SAM-A56-003',
                'disponibilite' => 'En stock',
                'garantie' => '12 mois',
                'caracteristiques' => [
                    'Écran : Super AMOLED 6,7 pouces',
                    'Mémoire RAM : 8 Go',
                    'Stockage : 128 Go',
                    'Appareil photo principal : 50 MP',
                    'Système : Android',

                ]
            ],

            4 => [
                'nom' => 'Logitech K380',
                'prix' => 350,
                'description' => 'Clavier sans fil compact, pratique pour travailler sur plusieurs appareils.',
                'image' => 'Logitech-K380.png',
                'marque' => 'Logitech',
                'categorie' => 'Clavier',
                'reference' => 'LOG-K380-004',
                'disponibilite' => 'En stock',
                'garantie' => '12 mois',
                'caracteristiques' => [
                    'Type : Clavier sans fil',
                    'Connexion : Bluetooth',
                    'Compatibilité : Windows, macOS et Android',
                    'Alimentation : Piles',
                    'Design : Compact'
                ]
            ],

            5 => [
                'nom' => 'Logitech M185',
                'prix' => 120,
                'description' => 'Souris sans fil ergonomique adaptée à une utilisation quotidienne.',
                'image' => 'Logitech-M185.png',
                'marque' => 'Logitech',
                'categorie' => 'Souris',
                'reference' => 'LOG-M185-005',
                'disponibilite' => 'En stock',
                'garantie' => '12 mois',
                'caracteristiques' => [
                    'Type : Souris sans fil',
                    'Connexion : Récepteur USB',
                    'Technologie : Optique',
                    'Nombre de boutons : 3',
                    'Utilisation : Bureau et maison'
                ]
            ],

            6 => [
                'nom' => 'Samsung Monitor 24 pouces',
                'prix' => 1450,
                'description' => 'Écran moderne offrant une bonne qualité d’image pour le travail et le divertissement.',
                'image' => 'Samsung-24-inch-monitor.png',
                'marque' => 'Samsung',
                'categorie' => 'Écran',
                'reference' => 'SAM-MON-006',
                'disponibilite' => 'En stock',
                'garantie' => '12 mois',
                'caracteristiques' => [
                    'Taille : 24 pouces',
                    'Résolution : Full HD 1920 x 1080',
                    'Type : LED',
                    'Connectivité : HDMI',
                    'Utilisation : Professionnelle et personnelle'
                ]
            ],

            7 => [
                'nom' => 'HP DeskJet 2720',
                'prix' => 1100,
                'description' => 'Imprimante multifonction permettant l’impression et la numérisation de documents.',
                'image' => 'HP-DeskJet-2720.png',
                'marque' => 'HP',
                'categorie' => 'Imprimante',
                'reference' => 'HP-DJ-007',
                'disponibilite' => 'En stock',
                'garantie' => '12 mois',
                'caracteristiques' => [
                    'Fonctions : Impression et numérisation',
                    'Connexion : Wi-Fi et USB',
                    'Type : Jet d’encre',
                    'Impression : Couleur',
                    'Utilisation : Maison et bureau'
                ]
            ],

            8 => [
                'nom' => 'JBL Tune 520BT',
                'prix' => 550,
                'description' => 'Casque audio sans fil offrant un son de qualité et un confort adapté à une utilisation quotidienne.',
                'image' => 'JBL-Tune-520BT.png',
                'marque' => 'JBL',
                'categorie' => 'Casque audio',
                'reference' => 'JBL-520-008',
                'disponibilite' => 'En stock',
                'garantie' => '12 mois',
                'caracteristiques' => [
                    'Type : Casque sans fil',
                    'Connexion : Bluetooth',
                    'Autonomie : Jusqu’à 57 heures (selon le fabricant)',
                    'Microphone : Intégré',
                    'Utilisation : Musique et appels'
                ]
            ]
        ];

        if (!isset($produits[$id])) {
            abort(404);
        }

        return view('detail-produit', [
            'produit' => $produits[$id]
        ]);
    }





    public function fournisseurs()
    {
        $fournisseurs = Fournisseur::withCount('articles')->get();
        return view('fournisseurs', compact('fournisseurs'));
    }


    public function articles()
    {
        $articles = Article::with('fournisseur')->get();
        return view('articles', compact('articles'));
    }

    public function clients()
    {
        $clients = Client::withCount('commandes')->get();
        return view('clients', compact('clients'));
    }


    public function commandes()
    {
        $commandes = Commande::with('clientAssocie')->get();
        return view('commandes', compact('commandes'));
    }

    public function deleteFournisseur($id)
    {
        Fournisseur::find($id)->delete();
        return redirect()->route('fournisseurs');
    }
}
