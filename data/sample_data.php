<?php
return [
  'units' => [
    'Rekruten' => ['hp'=>10,'atk'=>4,'def'=>1,'type'=>'infantry'],
    'Milizen' => ['hp'=>12,'atk'=>5,'def'=>2,'type'=>'infantry'],
    'Soldaten' => ['hp'=>20,'atk'=>8,'def'=>4,'type'=>'infantry'],
    'Elitesoldaten' => ['hp'=>30,'atk'=>12,'def'=>6,'type'=>'infantry'],
    'Reiterei' => ['hp'=>25,'atk'=>10,'def'=>5,'type'=>'cavalry'],
    'Bogenschützen' => ['hp'=>15,'atk'=>9,'def'=>2,'type'=>'ranged'],
    'Langbogenschützen' => ['hp'=>18,'atk'=>11,'def'=>3,'type'=>'ranged'],
    'Armbrustschützen' => ['hp'=>16,'atk'=>10,'def'=>3,'type'=>'ranged'],
    'Kanoniere' => ['hp'=>40,'atk'=>25,'def'=>2,'type'=>'siege'],

    'Schwertkämpfer' => ['hp'=>35,'atk'=>14,'def'=>8,'type'=>'elite_infantry'],
    'Berittene Schwertkämpfer' => ['hp'=>40,'atk'=>16,'def'=>9,'type'=>'elite_cavalry'],
    'Ritter' => ['hp'=>60,'atk'=>22,'def'=>12,'type'=>'heavy_cavalry'],
    'Scharfschütze' => ['hp'=>20,'atk'=>18,'def'=>4,'type'=>'sniper'],
    'Gepanzerter Scharfschütze' => ['hp'=>28,'atk'=>20,'def'=>6,'type'=>'sniper'],
    'Berittener Scharfschütze' => ['hp'=>30,'atk'=>22,'def'=>6,'type'=>'sniper_cavalry'],
    'Belagerer' => ['hp'=>50,'atk'=>30,'def'=>5,'type'=>'siege_elite'],
  ],
  'generals' => [
    'Default' => ['name'=>'Default','role'=>'general','bonuses'=>[]],
    'Angreifer1' => ['name'=>'Angreifer1','role'=>'attacker','bonuses'=>[]],
    'Verteidiger1' => ['name'=>'Verteidiger1','role'=>'defender','bonuses'=>[]],
  ],
  'islands' => [
    1 => [
      'name' => 'Insel Alpha',
      'camps' => [
        1 => [
          'name' => 'Lager A1',
          'generals' => ['Verteidiger1'],
          'units' => [
            'Rekruten' => 200,
            'Bogenschützen' => 120,
            'Soldaten' => 80,
          ]
        ],
        2 => [
          'name' => 'Lager A2',
          'generals' => ['Verteidiger1'],
          'units' => [
            'Milizen' => 300,
            'Langbogenschützen' => 100,
            'Kanoniere' => 10,
          ]
        ],
      ]
    ],
    2 => [
      'name' => 'Insel Beta',
      'camps' => [
        1 => [
          'name' => 'Lager B1',
          'generals' => ['Verteidiger1'],
          'units' => [
            'Soldaten' => 150,
            'Reiterei' => 60,
            'Armbrustschützen' => 80,
          ]
        ]
      ]
    ]
  ]
];