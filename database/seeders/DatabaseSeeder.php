<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['nom' => 'Pizzas',   'ordre' => 1],
            ['nom' => 'Sushis',   'ordre' => 2],
            ['nom' => 'Pâtes',    'ordre' => 3],
            ['nom' => 'Burgers',  'ordre' => 4],
            ['nom' => 'Salades',  'ordre' => 5],
            ['nom' => 'Desserts', 'ordre' => 6],
            ['nom' => 'Boissons', 'ordre' => 7],
        ]);

        DB::table('plats')->insert([
            // Pizzas
            ['category_id'=>1,'nom'=>'Margherita',      'description'=>'Tomate, mozzarella fraîche, basilic',                'prix'=>65,  'photo'=>'pizza-margherita.jpg'],
            ['category_id'=>1,'nom'=>'4 Fromages',      'description'=>'Mozzarella, gorgonzola, emmental, chèvre',           'prix'=>85,  'photo'=>'pizza-4fromages.jpg'],
            ['category_id'=>1,'nom'=>'Poulet BBQ',      'description'=>'Poulet grillé, sauce BBQ, oignons, poivrons',        'prix'=>90,  'photo'=>'pizza-poulet.jpg'],
            // Sushis
            ['category_id'=>2,'nom'=>'California Roll', 'description'=>'Crabe, avocat, concombre, tobiko',                   'prix'=>75,  'photo'=>'sushi-california.jpg'],
            ['category_id'=>2,'nom'=>'Saumon Avocat',   'description'=>'Saumon frais, avocat crémeux, sésame doré',          'prix'=>85,  'photo'=>'sushi-saumon.jpg'],
            ['category_id'=>2,'nom'=>'Dragon Roll',     'description'=>'Crevette tempura, avocat, sauce anguille',           'prix'=>95,  'photo'=>'sushi-dragon.jpg'],
            // Pâtes
            ['category_id'=>3,'nom'=>'Carbonara',       'description'=>'Spaghetti, lardons fumés, parmesan, oeuf',           'prix'=>70,  'photo'=>'pate-carbonara.jpg'],
            ['category_id'=>3,'nom'=>'Penne Arrabiata', 'description'=>'Penne, tomate épicée, ail, basilic frais',           'prix'=>65,  'photo'=>'pate-arrabiata.jpg'],
            ['category_id'=>3,'nom'=>'Lasagne',         'description'=>'Boeuf haché, béchamel maison, parmesan gratiné',     'prix'=>80,  'photo'=>'pate-lasagne.jpg'],
            // Burgers
            ['category_id'=>4,'nom'=>'Classic Paradise','description'=>'Boeuf 180g, cheddar, salade, tomate, sauce maison',  'prix'=>90,  'photo'=>'burger-classic.jpg'],
            ['category_id'=>4,'nom'=>'Crispy Chicken',  'description'=>'Poulet croustillant, coleslaw, pickles, mayo',       'prix'=>85,  'photo'=>'burger-chicken.jpg'],
            ['category_id'=>4,'nom'=>'Végétarien',      'description'=>'Galette légumes, avocat, tomate, fromage de chèvre', 'prix'=>75,  'photo'=>'burger-veg.jpg'],
            // Salades
            ['category_id'=>5,'nom'=>'César',           'description'=>'Romaine, poulet grillé, croûtons, parmesan, César',  'prix'=>60,  'photo'=>'salade-cesar.jpg'],
            ['category_id'=>5,'nom'=>'Grecque',         'description'=>'Tomate, concombre, feta, olives, oignon rouge',      'prix'=>55,  'photo'=>'salade-grecque.jpg'],
            ['category_id'=>5,'nom'=>'Paradise Mix',    'description'=>'Quinoa, avocat, mangue, grenade, vinaigrette miel',  'prix'=>70,  'photo'=>'salade-paradise.jpg'],
            // Desserts
            ['category_id'=>6,'nom'=>'Tiramisu',        'description'=>'Mascarpone, café espresso, cacao amer, amaretto',    'prix'=>45,  'photo'=>'dessert-tiramisu.jpg'],
            ['category_id'=>6,'nom'=>'Cheesecake',      'description'=>'Base biscuit, crème cheese, coulis fruits rouges',   'prix'=>50,  'photo'=>'dessert-cheesecake.jpg'],
            ['category_id'=>6,'nom'=>'Fondant Choco',   'description'=>'Coeur coulant au chocolat noir 70%, glace vanille',  'prix'=>48,  'photo'=>'dessert-fondant.jpg'],
            // Boissons
            ['category_id'=>7,'nom'=>'Jus Frais',       'description'=>'Orange, citron ou mangue — pressé à la commande',    'prix'=>25,  'photo'=>'boisson-jus.jpg'],
            ['category_id'=>7,'nom'=>'Smoothie Fruits', 'description'=>'Fraise, banane, fruits rouges, lait d\'amande',      'prix'=>35,  'photo'=>'boisson-smoothie.jpg'],
            ['category_id'=>7,'nom'=>'Limonade Maison', 'description'=>'Citron frais, menthe, sirop sucre, eau gazeuse',     'prix'=>30,  'photo'=>'boisson-limonade.jpg'],
        ]);
    }
}