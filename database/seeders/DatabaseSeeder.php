<?php

namespace Database\Seeders;

use App\Models\Foral;
use App\Models\Issuer;
use App\Models\Locality;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Associa os registos criados ao primeiro admin/editor existente (ou null se ainda não houver utilizadores)
        $autor = User::whereIn('role', ['admin', 'editor'])->first() ?? User::first();
        $autorId = $autor?->id;

        // 1. Criar 5 Localidades
        $guimaraes = Locality::firstOrCreate(
            ['locality' => 'Guimarães'],
            [
                'municipality'     => 'Guimarães',
                'current_district' => 'Braga',
                'latitude'         => 41.44250000,
                'longitude'        => -8.29180000,
            ]
        );

        $coimbra = Locality::firstOrCreate(
            ['locality' => 'Coimbra'],
            [
                'municipality'     => 'Coimbra',
                'current_district' => 'Coimbra',
                'latitude'         => 40.20330000,
                'longitude'        => -8.41030000,
            ]
        );

        $guarda = Locality::firstOrCreate(
            ['locality' => 'Guarda'],
            [
                'municipality'     => 'Guarda',
                'current_district' => 'Guarda',
                'latitude'         => 40.53730000,
                'longitude'        => -7.26580000,
            ]
        );

        $palmela = Locality::firstOrCreate(
            ['locality' => 'Palmela'],
            [
                'municipality'     => 'Palmela',
                'current_district' => 'Setúbal',
                'latitude'         => 38.56900000,
                'longitude'        => -8.90130000,
            ]
        );

        $alcobaca = Locality::firstOrCreate(
            ['locality' => 'Alcobaça'],
            [
                'municipality'     => 'Alcobaça',
                'current_district' => 'Leiria',
                'latitude'         => 39.55220000,
                'longitude'        => -8.97750000,
            ]
        );

        // 2. Criar 5 Emissores (respeitando o enum: Rei, Nobreza, Clero, Ordem Militar)
        $henriqueTeresa = Issuer::firstOrCreate(
            ['name' => 'Conde D. Henrique e D. Teresa'],
            ['type' => 'Nobreza']
        );

        $afonsoHenriques = Issuer::firstOrCreate(
            ['name' => 'D. Afonso Henriques'],
            ['type' => 'Rei']
        );

        $sanchoI = Issuer::firstOrCreate(
            ['name' => 'D. Sancho I'],
            ['type' => 'Rei']
        );

        $ordemSantiago = Issuer::firstOrCreate(
            ['name' => 'Ordem de Santiago'],
            ['type' => 'Ordem Militar']
        );

        $mosteiroAlcobaca = Issuer::firstOrCreate(
            ['name' => 'Mosteiro de Santa Maria de Alcobaça'],
            ['type' => 'Clero']
        );

        // 3. Criar 5 Forais
        $forais = [
            [
                'title'              => 'Foral de Guimarães',
                'year'               => 1096,
                'date'               => '1096-01-01',
                'locality_id'        => $guimaraes->id,
                'issuer_id'          => $henriqueTeresa->id,
                'source'             => 'PMH, Leges et Consuetudines, Vol. I',
                'volume'             => 1,
                'item'               => 12,
                'page'               => 350,
                'handwritten_source' => 'ANTT, Gaveta 15, mç. 1, n.º 4',
                'summary'            => 'Primeiro foral concedido pelos condes D. Henrique e D. Teresa aos povoadores de Guimarães, fixando privilégios fiscais e judiciais.',
                'transcription'      => 'In Dei nomine. Ego comes Henricus una cum uxore mea infante domna Tarasia facimus cartam firmitudinis vobis homines de Vimaranes...',
            ],
            [
                'title'              => 'Foral de Coimbra',
                'year'               => 1179,
                'date'               => '1179-05-01',
                'locality_id'        => $coimbra->id,
                'issuer_id'          => $afonsoHenriques->id,
                'source'             => 'PMH, Leges et Consuetudines, Vol. I',
                'volume'             => 1,
                'item'               => 45,
                'page'               => 415,
                'handwritten_source' => 'ANTT, Gaveta 15, mç. 3, n.º 12',
                'summary'            => 'Carta de foral outorgada por D. Afonso Henriques ao concelho de Coimbra, modelo para os forais da Estremadura.',
                'transcription'      => 'In nomine sancte et individue Trinitatis. Ego Alfonsus Dei gratia Portugalensium rex facio cartam stabilitatis et firmitudinis vobis hominibus de Colimbria...',
            ],
            [
                'title'              => 'Foral da Guarda',
                'year'               => 1199,
                'date'               => '1199-11-27',
                'locality_id'        => $guarda->id,
                'issuer_id'          => $sanchoI->id,
                'source'             => 'Chancelaria de D. Sancho I',
                'volume'             => 1,
                'item'               => 88,
                'page'               => 508,
                'handwritten_source' => 'ANTT, Forais Antigos, mç. 12, n.º 3',
                'summary'            => 'Foral de povoamento e defesa da cidade da Guarda outorgado por D. Sancho I.',
                'transcription'      => 'Ego Sancius Dei gratia Portugalie rex una cum uxore mea regina domna Dulcia facimus cartam populatoribus de Guarda...',
            ],
            [
                'title'              => 'Foral de Palmela',
                'year'               => 1185,
                'date'               => '1185-03-01',
                'locality_id'        => $palmela->id,
                'issuer_id'          => $ordemSantiago->id,
                'source'             => 'PMH, Leges et Consuetudines, Vol. I',
                'volume'             => 1,
                'item'               => 61,
                'page'               => 446,
                'handwritten_source' => 'ANTT, Ordem de Santiago, Liv. 1, fl. 14',
                'summary'            => 'Carta de foral concedida pela Ordem Militar de Santiago aos moradores de Palmela após a reconquista.',
                'transcription'      => 'Notum sit omnibus tam presentibus quam futuris quod nos magister et fratres milicie Sancti Jacobi damus et concedimus forum et consuetudines hominibus de Palmela...',
            ],
            [
                'title'              => 'Foral de Alcobaça',
                'year'               => 1210,
                'date'               => '1210-08-15',
                'locality_id'        => $alcobaca->id,
                'issuer_id'          => $mosteiroAlcobaca->id,
                'source'             => 'Cartulário de Alcobaça',
                'volume'             => 2,
                'item'               => 19,
                'page'               => 112,
                'handwritten_source' => 'ANTT, Mosteiro de Alcobaça, Liv. 4, fl. 22v',
                'summary'            => 'Carta de povoamento e foral outorgada pelo abade e convento de Alcobaça aos povoadores dos coutos.',
                'transcription'      => 'In Christi nomine. Ego abbas Alcobatie una cum omni conventu eiusdem loci facimus cartam populationis et fori vobis populatoribus de Alcobatia...',
            ],
        ];

        foreach ($forais as $dadosForal) {
            Foral::firstOrCreate(
                [
                    'title' => $dadosForal['title'],
                    'year'  => $dadosForal['year'],
                ],
                array_merge($dadosForal, [
                    'created_user_id' => $autorId,
                ])
            );
        }
    }
}
