<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $tags = collect(['Azione', 'Commedia', 'Drammatico', 'Fantascienza', 'Avventura', 'Thriller'])
            ->map(fn ($name) => Tag::firstOrCreate(['name' => $name]));

        $articles = [
            [
                'title' => 'Il ritorno del grande cinema',
                'subtitle' => 'Le uscite più attese della stagione',
                'body' => 'Un viaggio tra i film che hanno segnato il ritorno del pubblico in sala, tra grandi produzioni e piccole sorprese d\'autore.',
            ],
            [
                'title' => 'Cinque registi da tenere d\'occhio',
                'subtitle' => 'I nuovi nomi del panorama internazionale',
                'body' => 'Dalla regia visionaria alle storie intime, ecco i talenti emergenti che stanno ridefinendo il linguaggio del cinema contemporaneo.',
            ],
            [
                'title' => 'La rinascita della commedia italiana',
                'subtitle' => 'Tra tradizione e nuove voci',
                'body' => 'La commedia all\'italiana torna protagonista con storie che mescolano ironia e attualità, conquistando una nuova generazione di spettatori.',
            ],
            [
                'title' => 'Fantascienza: il futuro è adesso',
                'subtitle' => 'Quando il cinema anticipa la realtà',
                'body' => 'Mondi distopici, intelligenze artificiali e viaggi nello spazio: il genere continua a interrogare il nostro presente.',
            ],
        ];

        foreach ($articles as $data) {
            $article = Article::create($data);
            $article->tags()->attach(
                $tags->random(rand(2, 3))->pluck('id')->toArray()
            );
        }
    }
}