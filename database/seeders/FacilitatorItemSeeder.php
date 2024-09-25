<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Symfony\Component\Uid\Ulid;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FacilitatorItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $facilitator1 = DB::table('facilitators')->where('name', 'SC')->value('id');
        $facilitator2 = DB::table('facilitators')->where('name', 'SECURITY')->value('id');
        $facilitator3 = DB::table('facilitators')->where('name', 'ADMIN')->value('id');
        $facilitator4 = DB::table('facilitators')->where('name', 'HOUSEKEEPING')->value('id');
        $facilitator5 = DB::table('facilitators')->where('name', 'AER')->value('id');
        $facilitator6 = DB::table('facilitators')->where('name', 'STH-CAFE')->value('id');
        $facilitator7 = DB::table('facilitators')->where('name', 'UR')->value('id');



        $data =[
            ['id'=>1,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Breakfast Option 1','outsourced' => 0,'is_sharable'=>0, 'description' => 'Sliced Fruit Platter, Fresh Fruit Juices, Assorted Bakeries, Cereals, Dairy, Hot Dishes e.g. Plain Omellette/scrambled eggs, Condiments e.g. Jam, Marmalade, Honey, Maple syrup, Tea/Coffee/Chocolate'],
            ['id'=>2,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Breakfast Option 2','outsourced' => 0,'is_sharable'=>0,'description' => 'Sliced Fruit Platter, Fresh Fruit Juices, Assorted Bakeries, Cereals, Dairy, Hot Dishes e.g. Plain Omellette/scrambled eggs, Condiments e.g. Jam, Marmalade, Honey, Maple syrup, Tea/Coffee/Chocolate'],
            ['id'=>3,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Tea Option 1','outsourced' => 0,'is_sharable'=>0,'description' => '2 tea items (1 Savoury e.g sausage. 1 starch e.g cake), Tea/coffee/chocolate'],
            ['id'=>4,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Tea Option 2','outsourced' => 0,'is_sharable'=>0,'description' => '2 tea items (1 savoury e.g samosa. 1 starch), Juice or fruit, Tea/coffee/chocolate'],
            ['id'=>5,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Tea Option 3','outsourced' => 0,'is_sharable'=>0,'description' => '3 tea items (1 savoury 2 starches e.g arrow root),  Fruits & juice, Tea/coffee/chocolate'],
            ['id'=>6,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Tea Option 4','outsourced' => 0,'is_sharable'=>0,'description' => '4 tea items (1 Savoury, 3 starches), Fruit & juice, Yoghurt, Tea/coffee/chocolate'],
            ['id'=>7,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Lunch and Dinner Option 1','outsourced' => 0,'is_sharable'=>0,'description' => '1 salad, 1 protein (white meat e.g chicken), 2 starch e.g rice, potatoes, Fruits, Juice'],
            ['id'=>8,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Lunch and Dinner Option 2','outsourced' => 0,'is_sharable'=>0,'description' => '2 Salads, 2 proteins (white e.g fish & red e.g beef), 2 starches, 2 desserts, Fruit and cake, Juice/water'],
            ['id'=>9,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Lunch and Dinner Option 3','outsourced' => 0,'is_sharable'=>0,'description' => '3 salads, 3 proteins (1 white e.g pork & 2 red e.g lamb), 3 starches, 3 desserts, Juice/water'],
            ['id'=>10,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Lunch and Dinner Option 4','outsourced' => 0,'is_sharable'=>0,'description' => 'Soup, 3 salad, 3 proteins, 1 vegetarian protein e.g legumes, 4 starched, 4 desserts'],
            ['id'=>11,'facilitator_id'=>$facilitator2,'ulid' => Ulid::generate(),'name' => 'Parking Spaces (Internal)','outsourced' => 0,'is_sharable'=>0,'description' => 'Allocation of parking spaces for the Internal event'],
            ['id'=>12,'facilitator_id'=>$facilitator2,'ulid' => Ulid::generate(),'name' => 'Parking Spaces (External)','outsourced' => 0,'is_sharable'=>0,'description' => 'Allocation of parking spaces for the External event'],
            ['id'=>13,'facilitator_id'=>$facilitator3,'ulid' => Ulid::generate(),'name' => 'Flowers','outsourced' => 1,'is_sharable'=>0,'description' => 'Flower Arrangements'],
            ['id'=>14,'facilitator_id'=>$facilitator3,'ulid' => Ulid::generate(),'name' => 'Coverings','outsourced' => 0,'is_sharable'=>0,'description' => 'For covering items like furniture'],
            ['id'=>15,'facilitator_id'=>$facilitator3,'ulid' => Ulid::generate(),'name' => 'Registration Tables','outsourced' => 0,'is_sharable'=>0,'description' => 'E.g Open Day registration desks'],
            ['id'=>16,'facilitator_id'=>$facilitator3,'ulid' => Ulid::generate(),'name' => 'Tents','outsourced' => 1,'is_sharable'=>1,'description' => 'E.g Events on university grounds'],
            ['id'=>17,'facilitator_id'=>$facilitator4,'ulid' => Ulid::generate(),'name' => 'Sanitizer','outsourced' => 1,'is_sharable'=>0,'description' => 'Hand Sanitizers'],
            ['id'=>18,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Cocktail Menu 1','outsourced' => 0,'is_sharable'=>0,'description' => 'Spicy meat ball (tomato salsa), Chicken lollypops,  Vegetable spring roll, Mini Hawaii pizza, Assorted nuts & crisp, Swiss roll slices, Fresh juice'],
            ['id'=>19,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Cocktail Menu 2','outsourced' => 0,'is_sharable'=>0,'description' => 'Beef shashlik, Fish fingers with tartar dip, Chicken samosa, Veg spring roll, Mini vegetable pizza, Assorted fresh juice, Nuts & crisp'],
            ['id'=>20,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Cocktail Menu 3','outsourced' => 0,'is_sharable'=>0,'description' => 'Choma sausages, Chicken drumstick, Bhajia potatoes, Mushroom Vol-au-vent, Pizza margarita, Beef kebabs, Assorted Nuts & crisp, Fresh juice'],
            ['id'=>21,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Cocktail Menu 4','outsourced' => 0,'is_sharable'=>0,'description' => 'Spicy chicken wings • Shish kebabs, Tasty chicken bites, Apple & melon balls, Cheese straws, Sautéed potatoes w/t beef strips, Fish stick w/t dips, Assorted nuts & crisp, Fresh juice'],
            ['id'=>22,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Cocktail Menu 5','outsourced' => 0,'is_sharable'=>0,'description' => 'Chicken wing w/t mustard, Minute beef steak pepper steak, Spicy meat balls, Crispy Veg spring roll, Veg crudities w/t hummus, Assorted nuts & crisp, Fruit skewers, Freshly squeezed juice'],
            ['id'=>23,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Cocktail Menu 6','outsourced' => 0,'is_sharable'=>0,'description' => 'Deep fried arrowroots Minced beef patties, Cheese & cherry bites, Teriyaki chicken skewers, Marinated pork spare ribs, Boerewors sausages, Assorted Nuts & crisp, Fresh squeezed juice'],
            ['id'=>24,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'FRUIT CAKE','outsourced' => 0,'is_sharable'=>0,'description' => 'FRUIT CAKE'],
            ['id'=>25,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'VANILLA CAKE/PLAIN CAKE','outsourced' => 0,'is_sharable'=>0,'description' => 'VANILLA CAKE/PLAIN CAKE'],
            ['id'=>26,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'OREO CAKE','outsourced' => 0,'is_sharable'=>0,'description' => 'OREO CAKE'],
            ['id'=>27,'facilitator_id'=>$facilitator5,'ulid' => Ulid::generate(),'name' => 'Canvas leather Tote Bag','outsourced' => 1,'is_sharable'=>0,'description' => 'Canvas leather Tote Bag'],
            ['id'=>28,'facilitator_id'=>$facilitator5,'ulid' => Ulid::generate(),'name' => 'Laptop sleeve','outsourced' => 91,'is_sharable'=>0,'description' => 'Laptop sleeve'],
            ['id'=>29,'facilitator_id'=>$facilitator5,'ulid' => Ulid::generate(),'name' => 'Ceramic Mug','outsourced' => 1,'is_sharable'=>0,'description' => 'Ceramic Mug'],
            ['id'=>30,'facilitator_id'=>$facilitator5,'ulid' => Ulid::generate(),'name' => 'Thermal Flask','outsourced' => 1,'is_sharable'=>0,'description' => 'Thermal Flask'],
            ['id'=>31,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Tea Option A','outsourced' => 0,'is_sharable'=>0,'description' => 'One tea item ,Hot beverages (tea, coffee, chocolate)'],
            ['id'=>32,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Tea Option B','outsourced' => 0,'is_sharable'=>0,'description' => 'Two tea items (1 savoury, 1 starch) Hot beverage (tea, coffee,chocolate)'],
            ['id'=>33,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Tea Option C','outsourced' => 0,'is_sharable'=>0,'description' => 'Two tea items (1 savoury, 1 starch) , Hot beverage (tea, coffee, choco-late), Fruits or Juice'],
            ['id'=>34,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Tea Option D','outsourced' => 0,'is_sharable'=>0,'description' => 'Three tea items ,(1 savoury, 2 starches) , Fruit/Yoghurt,Juice'],
            ['id'=>35,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Main meal Option: LUNCH /DINNER: Option A','outsourced' => 0,'is_sharable'=>0,'description' => '1 protein(White), 2 starches, 1 vegetable, 1 dessert, juice,water'],
            ['id'=>36,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Main meal Option: LUNCH /DINNER: Option B','outsourced' => 0,'is_sharable'=>0,'description' => '2 proteins(White & Red), 2 starches,  vegetable (1 cooked, 2 Salads), 2 desserts, juice,water'],
            ['id'=>37,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Main meal Option: LUNCH /DINNER: Option C','outsourced' => 0,'is_sharable'=>0,'description' => '3 proteins, 3 starches,  vegetable (1 cooked, 2 Salads), 3 desserts, juice,water'],
            ['id'=>38,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Aperitif Drinks: Option A','outsourced' => 0,'is_sharable'=>0,'description' => 'Martini Rosso'],
            ['id'=>39,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Aperitif Drinks: Option B ','outsourced' => 0,'is_sharable'=>0,'description' => 'Martini Bianco'],
            ['id'=>40,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Aperitif Drinks: Option C','outsourced' => 0,'is_sharable'=>0,'description' => 'Cinzano Rosso/Bianco'],
            ['id'=>41,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Wines: Option A','outsourced' => 0,'is_sharable'=>0,'description' => 'Red/White wines (Cask)'],
            ['id'=>42,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Wines : Option B','outsourced' => 0,'is_sharable'=>0,'description' => ' Red/White wines (Bottles)'],
            ['id'=>43,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Beers : Option A','outsourced' => 0,'is_sharable'=>0,'description' => 'All local beers'],
            ['id'=>44,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Beers: Option B','outsourced' => 0,'is_sharable'=>0,'description' => 'All imported beers'],
            ['id'=>45,'facilitator_id'=>$facilitator6,'ulid' => Ulid::generate(),'name' => 'Beers : Option C','outsourced' => 0,'is_sharable'=>0,'description' => 'Canned beers(local)'],
            ['id'=>46,'facilitator_id'=>$facilitator7,'ulid' => Ulid::generate(),'name' => 'Photography','outsourced' => 0,'is_sharable'=>0,'description' => ' Photographic coverage of noteworthy events taking place on the SU campus'],
            ['id'=>47,'facilitator_id'=>$facilitator7,'ulid' => Ulid::generate(),'name' => 'Videography','outsourced' => 0,'is_sharable'=>0,'description' => ' Produces videos that feature events and activities on campus of special interest or newsworthiness'],
            ['id'=>48,'facilitator_id'=>$facilitator7,'ulid' => Ulid::generate(),'name' => 'Design work','outsourced' => 0,'is_sharable'=>0,'description' => '  What is the project about?( Announcement,  Notice, E-card invitation, Invitation Card, Posters/flyers, Brochure, Memo, Indoor and Outdoor advertisement e.g Banners, Rollup banner, Hanging Banner, Scrolling Banner,  Social media posters, Hype (e.g. 1 day to go ...)) , Medium of communication/where it will be shown( STC digital screen,Holding slide, Instagram, Twitter, Facebook,  LinkedIn,  WhatsApp, Website, Email)'],
            ['id'=>49,'facilitator_id'=>$facilitator7,'ulid' => Ulid::generate(),'name' => 'Email dissemination','outsourced' => 0,'is_sharable'=>0,'description' => 'Who should the email be sent to (All Staff, All Students, Full Time Staff only, Mailchimp (Share your mailing list as an excel file (csv)))'],
            ['id'=>50,'facilitator_id'=>$facilitator7,'ulid' => Ulid::generate(),'name' => 'Social Media & writing','outsourced' => 0,'is_sharable'=>0,'description' => 'Social Media & writing includes creating engaging content, managing posts, and handling the communication on various social media platforms. in the SU Campus'],
            ['id'=>51,'facilitator_id'=>$facilitator7,'ulid' => Ulid::generate(),'name' => 'Media Permit Form','outsourced' => 0,'is_sharable'=>0,'description' => 'Media Permit Form'],
            ['id'=>52,'facilitator_id'=>$facilitator7,'ulid' => Ulid::generate(),'name' => 'Media Consent Form','outsourced' => 0,'is_sharable'=>0,'description' => 'Media Consent Form'],

        ];
        DB::table('facilitator_items')->insert($data);

    }
}
