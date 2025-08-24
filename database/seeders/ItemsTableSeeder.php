<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB; 

use Illuminate\Support\Carbon;



class ItemsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         DB::table('items')->insert([
        ['itemName' => 'アンティークの時計', 'itemDetail' => '明治時代に、海外から、神戸開港に際して、舶来した、英国製の、アンティークの時計', 'itemImageName' => '001_Clock.jpg','itemPrice' => 18000, 'itemStock' => 5,'created_at' => now(), 'updated_at' => now()],
        ['itemName' => 'アンティーク製のデスクライト', 'itemDetail' => 'アンティーク製のデスクライトで、アメリカよりの寄贈品', 'itemImageName' => '002_Desk.jpg','itemPrice' => 16000, 'itemStock' => 5,'created_at' => now(), 'updated_at' => now()],
        ['itemName' => '穂のかな灯りの、デスクライト', 'itemDetail' => '夜の、勉強に、最適な、優しい灯りを燈す、デスクライト', 'itemImageName' => '003_DeskLight.jpg','itemPrice' => 9000, 'itemStock' => 5,'created_at' => now(), 'updated_at' => now()],

        ['itemName' => '深夜に、穂のかに、なごむ、丸い、オーナメント', 'itemDetail' => '白い光が、穂のかに、醸し出さしてくれる、安心感を与えてくれる、丸いオーナメント', 'itemImageName' => '004_Ornament.jpg','itemPrice' => 8000, 'itemStock' => 5,'created_at' => now(), 'updated_at' => now()],
        ['itemName' => '釣り下げ式の、航海船に使われていた様な、ペンダントライト', 'itemDetail' => 'スペースの取らない、こじんまりとした、ひきだしも、ゆったりの、昔風のサイドテーブル', 'itemImageName' => '005_PendantLight.jpg','itemPrice' => 12000, 'itemStock' => 5,'created_at' => now(), 'updated_at' => now()],
        ['itemName' => '快適空間での、作業のしやすい、サイドテーブル', 'itemDetail' => '夜の、勉強に、最適な、優しい灯りを燈す、デスクライト', 'itemImageName' => '006_SideTable.jpg','itemPrice' => 18000, 'itemStock' => 5,'created_at' => now(), 'updated_at' => now()],

        ['itemName' => '夏の強い、日差しも、簡単に、避けてくれる、白い、カーテン', 'itemDetail' => '忙しい、日々にも、安息感と、安心感を、もたらせてくれる、紺色系統の壁紙一式', 'itemImageName' => '007_Carten.jpg','itemPrice' => 21000, 'itemStock' => 5,'created_at' => now(), 'updated_at' => now()],
        ['itemName' => 'お部屋に、重厚感を、与えてくれる、紺色系統の壁紙', 'itemDetail' => '忙しい、日々にも、安息感と、安心感を、もたらせてくれる、紺色系統の壁紙一式', 'itemImageName' => '008_WallPaper.jpg','itemPrice' => 21000, 'itemStock' => 5,'created_at' => now(), 'updated_at' => now()],
        ['itemName' => '大人数の家族さんでも、和気あいあいで、お料理を、作りあえる、広さのある、キッチン', 'itemDetail' => '奥行感の充分あり、広さもかなり、確保された、バイキング料理も、手軽に作れるほど、快適な、キッチン', 'itemImageName' => '009_Kitchin.jpg','itemPrice' => 52000, 'itemStock' => 5,'created_at' => now(), 'updated_at' => now()],
    ]);
    }
}
