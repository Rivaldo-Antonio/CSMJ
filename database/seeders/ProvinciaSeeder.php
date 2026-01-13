<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Provincia;
class ProvinciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       $provincias = [

         ['nome' => 'Bengo', 'codigo_provincia' => 'BNG'],
         ['nome' => 'Benguela', 'codigo_provincia' => 'BGL'],
         ['nome' => 'Bié', 'codigo_provincia' => 'BI'],
         ['nome' => 'Cabinda', 'codigo_provincia' => 'CAB'],
         ['nome' => 'Cuando', 'codigo_provincia' => 'CUA'],
         ['nome' => 'Cubango', 'codigo_provincia' => 'CUB'],
         ['nome' => 'Cuanza Norte', 'codigo_provincia' => 'CN'],
         ['nome' => 'Cuanza Sul', 'codigo_provincia' => 'CS'],
         ['nome' => 'Cunene', 'codigo_provincia' => 'CUN'],
         ['nome' => 'Huambo', 'codigo_provincia' => 'HUA'],
         ['nome' => 'Huíla', 'codigo_provincia' => 'HUI'],
         ['nome' => 'Icolo e Bengo', 'codigo_provincia' => 'IB'],
         ['nome' => 'Luanda', 'codigo_provincia' => 'LUA'],
         ['nome' => 'Lunda Norte', 'codigo_provincia' => 'LN'],
         ['nome' => 'Lunda Sul', 'codigo_provincia' => 'LS'],
         ['nome' => 'Malanje', 'codigo_provincia' => 'MJ'],
         ['nome' => 'Moxico', 'codigo_provincia' => 'MX'],
         ['nome' => 'Moxico Leste', 'codigo_provincia' => 'ML'],
         ['nome' => 'Namibe', 'codigo_provincia' => 'NM'],
         ['nome' => 'Uíge', 'codigo_provincia' => 'UI'],
         ['nome' => 'Zaire', 'codigo_provincia' => 'ZR'],

 ];

        foreach ($provincias as $provincia) {
            Provincia::create($provincia);
        }
    }
}