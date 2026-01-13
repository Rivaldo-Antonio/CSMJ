<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Provincia;
use App\Models\Comarca;

class ComarcaSeeder extends Seeder
{
    public function run()
    {
        $comarcas = [
            ['nome' => 'DEMBOS', 'codigo_comarca' => 'DB', 'provincia' => 'Bengo'],
            ['nome' => 'DANDE', 'codigo_comarca' => 'DD', 'provincia' => 'Bengo'],
            ['nome' => 'BENGUELA', 'codigo_comarca' => 'BGL', 'provincia' => 'Benguela'],
            ['nome' => 'CUBAL', 'codigo_comarca' => 'CB', 'provincia' => 'Benguela'],
            ['nome' => 'LOBITO', 'codigo_comarca' => 'LB', 'provincia' => 'Benguela'],
            ['nome' => 'ANDULO', 'codigo_comarca' => 'AD', 'provincia' => 'Bié'],
            ['nome' => 'CAMACUPA', 'codigo_comarca' => 'CP', 'provincia' => 'Bié'],
            ['nome' => 'CUITO', 'codigo_comarca' => 'CUI', 'provincia' => 'Bié'],
            ['nome' => 'BUCO ZAU', 'codigo_comarca' => 'BZ', 'provincia' => 'Cabinda'],
            ['nome' => 'CABINDA', 'codigo_comarca' => 'CBD', 'provincia' => 'Cabinda'],
            ['nome' => 'CUITO CUANAVALE', 'codigo_comarca' => 'CCU', 'provincia' => 'Cuando'],
            ['nome' => 'MAVINGA', 'codigo_comarca' => 'MV', 'provincia' => 'Cuando'],
            ['nome' => 'CUANGAR', 'codigo_comarca' => 'CG', 'provincia' => 'Cubango'],
            ['nome' => 'MENONGUE', 'codigo_comarca' => 'MG', 'provincia' => 'Cubango'],
            ['nome' => 'AMBACA', 'codigo_comarca' => 'AC', 'provincia' => 'Cuanza Norte'],
            ['nome' => 'CAMBAMBE', 'codigo_comarca' => 'CBB', 'provincia' => 'Cuanza Norte'],
            ['nome' => 'GOLUNGO ALTO', 'codigo_comarca' => 'GAT', 'provincia' => 'Cuanza Norte'],
            ['nome' => 'AMBOIM', 'codigo_comarca' => 'AMB', 'provincia' => 'Cuanza Sul'],
            ['nome' => 'CELA', 'codigo_comarca' => 'CL', 'provincia' => 'Cuanza Sul'],
            ['nome' => 'LIBOLO', 'codigo_comarca' => 'LBL', 'provincia' => 'Cuanza Sul'],
            ['nome' => 'PORTO AMBOIM', 'codigo_comarca' => 'PAMB', 'provincia' => 'Cuanza Sul'],
            ['nome' => 'QUIBALA', 'codigo_comarca' => 'QBL', 'provincia' => 'Cuanza Sul'],
            ['nome' => 'SUMBE', 'codigo_comarca' => 'SB', 'provincia' => 'Cuanza Sul'],
            ['nome' => 'CUANHAMA', 'codigo_comarca' => 'CUN', 'provincia' => 'Cunene'],
            ['nome' => 'OMBADJA', 'codigo_comarca' => 'OBJ', 'provincia' => 'Cunene'],
            ['nome' => 'BAILUNDO', 'codigo_comarca' => 'BLD', 'provincia' => 'Huambo'],
            ['nome' => 'CAALA', 'codigo_comarca' => 'CAA', 'provincia' => 'Huambo'],
            ['nome' => 'HUAMBO', 'codigo_comarca' => 'HUB', 'provincia' => 'Huambo'],
            ['nome' => 'CACONDA', 'codigo_comarca' => 'CCD', 'provincia' => 'Huíla'],
            ['nome' => 'LUBANGO', 'codigo_comarca' => 'LBG', 'provincia' => 'Huíla'],
            ['nome' => 'MATALA', 'codigo_comarca' => 'MTL', 'provincia' => 'Huíla'],
            ['nome' => 'QUILENGUES', 'codigo_comarca' => 'QLG', 'provincia' => 'Huíla'],
            ['nome' => 'ICOLO E BENGO', 'codigo_comarca' => 'IEB', 'provincia' => 'Icolo e Bengo'],
            ['nome' => 'BELAS', 'codigo_comarca' => 'BLA', 'provincia' => 'Luanda'],
            ['nome' => 'CACUACO', 'codigo_comarca' => 'CCC', 'provincia' => 'Luanda'],
            ['nome' => 'CAZENGA', 'codigo_comarca' => 'CZ', 'provincia' => 'Luanda'],
            ['nome' => 'LUANDA', 'codigo_comarca' => 'LUA', 'provincia' => 'Luanda'],
            ['nome' => 'VIANA', 'codigo_comarca' => 'VI', 'provincia' => 'Luanda'],
            ['nome' => 'CHITATO', 'codigo_comarca' => 'CTT', 'provincia' => 'Lunda Norte'],
            ['nome' => 'CUANGO', 'codigo_comarca' => 'CUA', 'provincia' => 'Lunda Norte'],
            ['nome' => 'LUCAPA', 'codigo_comarca' => 'LCP', 'provincia' => 'Lunda Norte'],
            ['nome' => 'MUCONDA', 'codigo_comarca' => 'MCD', 'provincia' => 'Lunda Sul'],
            ['nome' => 'SAURIMO', 'codigo_comarca' => 'SR', 'provincia' => 'Lunda Sul'],
            ['nome' => 'CACUSO', 'codigo_comarca' => 'CCS', 'provincia' => 'Malanje'],
            ['nome' => 'CAHOMBO', 'codigo_comarca' => 'CHB', 'provincia' => 'Malanje'],
            ['nome' => 'CALANDULA', 'codigo_comarca' => 'CLD', 'provincia' => 'Malanje'],
            ['nome' => 'CAMBUNDI CATEMBO', 'codigo_comarca' => 'CBC', 'provincia' => 'Malanje'],
            ['nome' => 'KUNDA DYA BAZE', 'codigo_comarca' => 'KDB', 'provincia' => 'Malanje'],
            ['nome' => 'MALANJE', 'codigo_comarca' => 'MLJ', 'provincia' => 'Malanje'],
            ['nome' => 'LUMBALA NGUIMBO', 'codigo_comarca' => 'LN', 'provincia' => 'Moxico'],
            ['nome' => 'MOXICO', 'codigo_comarca' => 'MXC', 'provincia' => 'Moxico'],
            ['nome' => 'LUAU', 'codigo_comarca' => 'LUU', 'provincia' => 'Moxico Leste'],
            ['nome' => 'BIBALA', 'codigo_comarca' => 'BB', 'provincia' => 'Namibe'],
            ['nome' => 'MOÇÂMEDES', 'codigo_comarca' => 'MMD', 'provincia' => 'Namibe'],
            ['nome' => 'TOMBWA', 'codigo_comarca' => 'TBW', 'provincia' => 'Namibe'],
            ['nome' => 'DAMBA', 'codigo_comarca' => 'DB', 'provincia' => 'Uíge'],
            ['nome' => 'NEGAGE', 'codigo_comarca' => 'NGG', 'provincia' => 'Uíge'],
            ['nome' => 'SANZA POMBO', 'codigo_comarca' => 'SP', 'provincia' => 'Uíge'],
            ['nome' => 'MBANZA CONGO', 'codigo_comarca' => 'MC', 'provincia' => 'Zaire'],
            ['nome' => 'NZETO', 'codigo_comarca' => 'NZT', 'provincia' => 'Zaire'],
            ['nome' => 'SOYO', 'codigo_comarca' => 'SY', 'provincia' => 'Zaire'],
        ];

        foreach ($comarcas as $comarca) {
            $provinciaNome = trim($comarca['provincia']);

            $provincia = Provincia::whereRaw('LOWER(nome) = ?', [mb_strtolower($provinciaNome)])->first();

            if ($provincia) {
                Comarca::create([
                    'nome' => $comarca['nome'],
                    'codigo_comarca' => $comarca['codigo_comarca'],
                    'provincia_id' => $provincia->id,
                ]);
            } else {
                echo "❌ Província não encontrada: {$provinciaNome}\n";
            }
        }
    }
}
