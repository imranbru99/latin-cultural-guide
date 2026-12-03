<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Son, samba, and cumbia'],
            [
                'title' => 'Son, samba, and cumbia',
                'happened_on' => 'Three dances',
                'place' => 'Cuba, Brazil, the Caribbean coast',
                'summary' => 'Son is Cuban. Samba is Brazilian. Cumbia has Colombian and other coastal histories.',
                'practice' => 'One playlist line, one country.',
                'source' => 'Music history',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The rabbit and the jaguar'],
            [
                'title' => 'The rabbit and the jaguar',
                'happened_on' => 'For children',
                'place' => 'A public telling',
                'summary' => 'Many Indigenous and mestizo stories warn a clever animal. Tell one you can source to a people.',
                'practice' => 'Name the people. Do not invent a myth and call it Maya.',
                'source' => 'Story ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A pollera and a huipil'],
            [
                'title' => 'A pollera and a huipil',
                'happened_on' => 'Worn by someone',
                'place' => 'Andes and Mesoamerica',
                'summary' => 'A pollera is a full skirt with a region. A huipil is a woven blouse with a community\'s pattern.',
                'practice' => 'Do not buy a sacred pattern as a beach dress.',
                'source' => 'Dress custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A greeting in context'],
            [
                'title' => 'A greeting in context',
                'happened_on' => 'Buenos días is not enough',
                'place' => 'The language of the house',
                'summary' => 'Spanish, Portuguese, Guaraní, Quechua, Kreyòl, and Nahuatl are all spoken in this region.',
                'practice' => 'Write the language on the card.',
                'source' => 'Everyday speech',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A cemetery on 2 November'],
            [
                'title' => 'A cemetery on 2 November',
                'happened_on' => 'The visit',
                'place' => 'Mexico and the Andes',
                'summary' => 'Families sit, eat, and play music at graves. A tourist camera is the thing most likely to be unwelcome.',
                'practice' => 'Ask, or stay at the gate.',
                'source' => 'Visitor ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A padrino for each thing'],
            [
                'title' => 'A padrino for each thing',
                'happened_on' => 'The sponsorship',
                'place' => 'Mexico and elsewhere',
                'summary' => 'Godparents sponsor the lasso, the coins, the Bible, or the cake. The list is the couple\'s.',
                'practice' => 'Do not invent a role.',
                'source' => 'Wedding custom',
            ]
        );
    }
}
