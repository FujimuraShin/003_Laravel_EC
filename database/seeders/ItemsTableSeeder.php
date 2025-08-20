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
        ['itemName' => 'アンティークの時計', 'itemDetail' => '明治時代に、海外から、神戸開港に際して、舶来した、英国製の、アンティークの時計', 'itemImageName' => 'Clock.jpg','itemPrice' => 18000, 'itemStock' => 5,'created_at' => now(), 'updated_at' => now()],
        ['itemName' => 'アンティーク製のデスクライト', 'itemDetail' => 'アンティーク製のデスクライトで、アメリカよりの寄贈品', 'itemImageName' => 'Desk.jpg','itemPrice' => 16000, 'itemStock' => 5,'created_at' => now(), 'updated_at' => now()]
    ]);
    }
}
