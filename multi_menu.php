<?php
$menu = [
    [
        "nama" => "Beranda"
    ],
    [
        "nama" => "Berita",
        "subMenu" => [
            [ 
                "nama" => "Wisata",
                "subMenu" => [
                    [ 
                        "nama" => "Pantai"
                    ],
                    [
                        "nama" => "Gunung"
                    ]
                ]
            ],
            [
                "nama" => "Kuliner"
            ],
            [
               "nama" => "Hiburan"
            ]
        ]
    ],
    [
        "nama" => "Tentang Kami"
    ],
    [
        "nama" => "Kontak"
    ]
];

function tampilkanMenuBetingkat (array $menu){
    echo "<ul>";
    foreach ($menu as $key => $item) {
        echo "<li>{$item['nama']}";      
    
        if(isset($item['subMenu'])){
            tampilkanMenuBetingkat($item['subMenu']);
        }
        echo "</li>";
    }
    echo "</ul>";
}
tampilkanMenuBetingkat($menu);
?>