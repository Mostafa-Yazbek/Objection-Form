<?php
namespace Database\Seeders;
use App\Models\Location;
use Illuminate\Database\Seeder;
class LocationSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            [
                'code' => 'jobar',
                'name' => 'جوبر'
            ],
            ['code' => 'qaboun_residential', 'name' => 'القابون السكني'],
            ['code' => 'qaboun_industrial', 'name' => 'القابون الصناعي'],
            ['code' => 'bab_sharqi_east', 'name' => 'شرقي باب شرقي'],
            ['code' => 'harasta_expansion', 'name' => 'توسع حرستا']
        ] as $location) {
            Location::updateOrCreate([
                'code' => $location['code']
            ], $location);
        }
    }
}
