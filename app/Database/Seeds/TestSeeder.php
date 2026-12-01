<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Datos de ejemplo para el Core (se pueden volver a ejecutar sin duplicar nada):
 *  - 34 personajes de las 8 partes (protagonistas, aliados y villanos)
 *  - 10 preguntas del test, con sus opciones y pesos (0-3) hacia personajes y géneros
 *  - un catálogo de anime con sus géneros (ratings aproximados, solo de referencia)
 *
 * Los pesos se generan a partir de "rasgos" de personalidad:
 *  cada personaje tiene hasta 3 rasgos (el 1.º pesa 3, el 2.º pesa 2 y el 3.º pesa 1) y cada opción
 *  de respuesta expresa 1 o 2 rasgos; el peso de la opción hacia un personaje es la suma (máx. 3).
 *
 * Ejecutar:  php spark db:seed TestSeeder
 */
class TestSeeder extends Seeder
{
    private const PERSONAJES = <<<'JSON'
[
 {
  "nombre": "Jonathan Joestar",
  "parte": 1,
  "stand": null,
  "rol": "Protagonista",
  "desc": "Caballero inglés de enorme fuerza y nobleza, domina la técnica Hamon.",
  "rasgos": [
   "hon",
   "det",
   "lea"
  ]
 },
 {
  "nombre": "Robert E. O. Speedwagon",
  "parte": 1,
  "stand": null,
  "rol": "Aliado",
  "desc": "Ex delincuente de buen corazón que se vuelve el aliado más fiel de Jonathan.",
  "rasgos": [
   "lea",
   "ast",
   "hon"
  ]
 },
 {
  "nombre": "Will A. Zeppeli",
  "parte": 1,
  "stand": null,
  "rol": "Aliado",
  "desc": "Maestro del Hamon que entrena a Jonathan para enfrentar a Dio.",
  "rasgos": [
   "hon",
   "cal",
   "det"
  ]
 },
 {
  "nombre": "Joseph Joestar",
  "parte": 2,
  "stand": "Hermit Purple",
  "rol": "Protagonista",
  "desc": "Nieto de Jonathan: bromista, impredecible y muy ingenioso en combate.",
  "rasgos": [
   "imp",
   "car",
   "ast"
  ]
 },
 {
  "nombre": "Caesar Zeppeli",
  "parte": 2,
  "stand": null,
  "rol": "Aliado",
  "desc": "Orgulloso usuario del Hamon que se convierte en el mejor amigo de Joseph.",
  "rasgos": [
   "hon",
   "det",
   "car"
  ]
 },
 {
  "nombre": "Lisa Lisa",
  "parte": 2,
  "stand": null,
  "rol": "Aliado",
  "desc": "Severa maestra del Hamon, serena y de gran temple.",
  "rasgos": [
   "cal",
   "det",
   "ast"
  ]
 },
 {
  "nombre": "Kars",
  "parte": 2,
  "stand": null,
  "rol": "Antagonista",
  "desc": "Hombre Pilar ambicioso que aspira a convertirse en el ser supremo.",
  "rasgos": [
   "amb",
   "cal",
   "ast"
  ]
 },
 {
  "nombre": "Jotaro Kujo",
  "parte": 3,
  "stand": "Star Platinum",
  "rol": "Protagonista",
  "desc": "Estudiante serio y poderoso, de pocas palabras.",
  "rasgos": [
   "cal",
   "det",
   "lea"
  ]
 },
 {
  "nombre": "Dio Brando",
  "parte": 3,
  "stand": "The World",
  "rol": "Antagonista",
  "desc": "Vampiro ambicioso y carismático que busca dominar el mundo.",
  "rasgos": [
   "amb",
   "car",
   "ast"
  ]
 },
 {
  "nombre": "Muhammad Avdol",
  "parte": 3,
  "stand": "Magician's Red",
  "rol": "Aliado",
  "desc": "Adivino egipcio noble y sereno que protege al grupo.",
  "rasgos": [
   "hon",
   "lea",
   "cal"
  ]
 },
 {
  "nombre": "Noriaki Kakyoin",
  "parte": 3,
  "stand": "Hierophant Green",
  "rol": "Aliado",
  "desc": "Joven estratega, tranquilo y muy leal a sus amigos.",
  "rasgos": [
   "cal",
   "ast",
   "lea"
  ]
 },
 {
  "nombre": "Jean Pierre Polnareff",
  "parte": 3,
  "stand": "Silver Chariot",
  "rol": "Aliado",
  "desc": "Espadachín francés orgulloso y vistoso, siempre fiel a su palabra.",
  "rasgos": [
   "hon",
   "car",
   "lea"
  ]
 },
 {
  "nombre": "Iggy",
  "parte": 3,
  "stand": "The Fool",
  "rol": "Aliado",
  "desc": "Perro terco y valiente, muy poco amigo de seguir órdenes.",
  "rasgos": [
   "imp",
   "det",
   "car"
  ]
 },
 {
  "nombre": "Josuke Higashikata (Parte 4)",
  "parte": 4,
  "stand": "Crazy Diamond",
  "rol": "Protagonista",
  "desc": "Joven leal que protege su ciudad y a quienes quiere.",
  "rasgos": [
   "lea",
   "det",
   "imp"
  ]
 },
 {
  "nombre": "Okuyasu Nijimura",
  "parte": 4,
  "stand": "The Hand",
  "rol": "Aliado",
  "desc": "Amigo ingenuo e impulsivo de Josuke, siempre dispuesto a ayudar.",
  "rasgos": [
   "lea",
   "imp",
   "det"
  ]
 },
 {
  "nombre": "Koichi Hirose",
  "parte": 4,
  "stand": "Echoes",
  "rol": "Aliado",
  "desc": "Chico que crece a base de coraje y constancia.",
  "rasgos": [
   "det",
   "lea",
   "ast"
  ]
 },
 {
  "nombre": "Rohan Kishibe",
  "parte": 4,
  "stand": "Heaven's Door",
  "rol": "Aliado",
  "desc": "Mangaka de gran ego, curioso y de carácter fuerte.",
  "rasgos": [
   "car",
   "ast",
   "det"
  ]
 },
 {
  "nombre": "Yoshikage Kira",
  "parte": 4,
  "stand": "Killer Queen",
  "rol": "Antagonista",
  "desc": "Asesino meticuloso que sueña con una vida tranquila.",
  "rasgos": [
   "cal",
   "amb",
   "hon"
  ]
 },
 {
  "nombre": "Giorno Giovanna",
  "parte": 5,
  "stand": "Gold Experience",
  "rol": "Protagonista",
  "desc": "Joven con un sueño: convertirse en un gángster con principios.",
  "rasgos": [
   "det",
   "amb",
   "hon"
  ]
 },
 {
  "nombre": "Bruno Bucciarati",
  "parte": 5,
  "stand": "Sticky Fingers",
  "rol": "Aliado",
  "desc": "Líder del equipo, íntegro y leal hasta el final.",
  "rasgos": [
   "lea",
   "hon",
   "amb"
  ]
 },
 {
  "nombre": "Guido Mista",
  "parte": 5,
  "stand": "Sex Pistols",
  "rol": "Aliado",
  "desc": "Pistolero supersticioso, divertido y muy leal.",
  "rasgos": [
   "imp",
   "lea",
   "car"
  ]
 },
 {
  "nombre": "Leone Abbacchio",
  "parte": 5,
  "stand": "Moody Blues",
  "rol": "Aliado",
  "desc": "Ex policía reservado, de ideales firmes.",
  "rasgos": [
   "cal",
   "hon",
   "lea"
  ]
 },
 {
  "nombre": "Diavolo",
  "parte": 5,
  "stand": "King Crimson",
  "rol": "Antagonista",
  "desc": "Jefe de la pandilla, obsesionado con ocultar su identidad.",
  "rasgos": [
   "amb",
   "ast",
   "cal"
  ]
 },
 {
  "nombre": "Jolyne Cujoh",
  "parte": 6,
  "stand": "Stone Free",
  "rol": "Protagonista",
  "desc": "Joven decidida y valiente que lucha por su familia.",
  "rasgos": [
   "det",
   "lea",
   "imp"
  ]
 },
 {
  "nombre": "Ermes Costello",
  "parte": 6,
  "stand": "Kiss",
  "rol": "Aliado",
  "desc": "Chica de carácter explosivo y gran lealtad.",
  "rasgos": [
   "imp",
   "det",
   "lea"
  ]
 },
 {
  "nombre": "Weather Report",
  "parte": 6,
  "stand": "Weather Report",
  "rol": "Aliado",
  "desc": "Reservado y estratega, controla el clima con su Stand.",
  "rasgos": [
   "cal",
   "ast",
   "lea"
  ]
 },
 {
  "nombre": "Emporio Alnino",
  "parte": 6,
  "stand": "Burning Down the House",
  "rol": "Aliado",
  "desc": "Niño ingenioso y valiente que ayuda al grupo.",
  "rasgos": [
   "ast",
   "det",
   "lea"
  ]
 },
 {
  "nombre": "Enrico Pucci",
  "parte": 6,
  "stand": "Whitesnake",
  "rol": "Antagonista",
  "desc": "Sacerdote fanático dispuesto a todo por su plan.",
  "rasgos": [
   "amb",
   "det",
   "cal"
  ]
 },
 {
  "nombre": "Johnny Joestar",
  "parte": 7,
  "stand": "Tusk",
  "rol": "Protagonista",
  "desc": "Joven que busca superarse y reencontrarse a sí mismo.",
  "rasgos": [
   "det",
   "lea",
   "ast"
  ]
 },
 {
  "nombre": "Gyro Zeppeli",
  "parte": 7,
  "stand": "Ball Breaker",
  "rol": "Aliado",
  "desc": "Verdugo italiano de gran código de honor y mucha labia.",
  "rasgos": [
   "hon",
   "car",
   "ast"
  ]
 },
 {
  "nombre": "Diego Brando",
  "parte": 7,
  "stand": "Scary Monsters",
  "rol": "Antagonista",
  "desc": "Jinete ambicioso, astuto y sin escrúpulos.",
  "rasgos": [
   "amb",
   "ast",
   "imp"
  ]
 },
 {
  "nombre": "Funny Valentine",
  "parte": 7,
  "stand": "Dirty Deeds Done Dirt Cheap",
  "rol": "Antagonista",
  "desc": "Presidente que defiende su país con una determinación implacable.",
  "rasgos": [
   "amb",
   "hon",
   "ast"
  ]
 },
 {
  "nombre": "Josuke Higashikata (JoJolion)",
  "parte": 8,
  "stand": "Soft & Wet",
  "rol": "Protagonista",
  "desc": "Joven sin memoria, sereno y curioso, en busca de su pasado.",
  "rasgos": [
   "cal",
   "lea",
   "imp"
  ]
 },
 {
  "nombre": "Yasuho Hirose",
  "parte": 8,
  "stand": "Paisley Park",
  "rol": "Aliado",
  "desc": "Estudiante lista y decidida que apoya a Josuke.",
  "rasgos": [
   "ast",
   "det",
   "lea"
  ]
 }
]
JSON;

    private const RASGO_GENERO = <<<'JSON'
{
 "det": {
  "Acción": 2,
  "Aventura": 1
 },
 "ast": {
  "Misterio": 2
 },
 "cal": {
  "Misterio": 1,
  "Drama": 1
 },
 "imp": {
  "Comedia": 1,
  "Aventura": 2
 },
 "lea": {
  "Drama": 2,
  "Aventura": 1
 },
 "amb": {
  "Terror": 1,
  "Sobrenatural": 1,
  "Acción": 1
 },
 "car": {
  "Comedia": 2
 },
 "hon": {
  "Drama": 1,
  "Acción": 1
 }
}
JSON;

    private const PREGUNTAS = <<<'JSON'
[
 {
  "texto": "¿Cómo enfrentas un problema difícil?",
  "opciones": [
   {
    "texto": "Con determinación y fuerza de voluntad, sin retroceder",
    "rasgos": [
     "det"
    ],
    "extra": {}
   },
   {
    "texto": "Con astucia: busco la debilidad del rival",
    "rasgos": [
     "ast"
    ],
    "extra": {}
   },
   {
    "texto": "Con calma, observando antes de actuar",
    "rasgos": [
     "cal"
    ],
    "extra": {}
   },
   {
    "texto": "Improviso y confío en mi suerte",
    "rasgos": [
     "imp"
    ],
    "extra": {}
   }
  ]
 },
 {
  "texto": "¿Qué es lo más importante para ti?",
  "opciones": [
   {
    "texto": "Proteger a mis amigos y a mi familia",
    "rasgos": [
     "lea"
    ],
    "extra": {}
   },
   {
    "texto": "Cumplir mi palabra y actuar con honor",
    "rasgos": [
     "hon"
    ],
    "extra": {}
   },
   {
    "texto": "Alcanzar mis metas y llegar a lo más alto",
    "rasgos": [
     "amb"
    ],
    "extra": {}
   },
   {
    "texto": "Divertirme y ser fiel a mi propio estilo",
    "rasgos": [
     "car"
    ],
    "extra": {}
   }
  ]
 },
 {
  "texto": "En un grupo de amigos, tu papel suele ser…",
  "opciones": [
   {
    "texto": "El líder que toma la iniciativa",
    "rasgos": [
     "det",
     "amb"
    ],
    "extra": {}
   },
   {
    "texto": "El estratega que planea cada paso",
    "rasgos": [
     "ast",
     "cal"
    ],
    "extra": {}
   },
   {
    "texto": "El leal que nunca abandona a nadie",
    "rasgos": [
     "lea",
     "hon"
    ],
    "extra": {}
   },
   {
    "texto": "El animador que mantiene el ánimo arriba",
    "rasgos": [
     "car",
     "imp"
    ],
    "extra": {}
   }
  ]
 },
 {
  "texto": "Un rival más fuerte que tú te desafía. ¿Qué haces?",
  "opciones": [
   {
    "texto": "Lo enfrento de frente, aunque sea arriesgado",
    "rasgos": [
     "det",
     "imp"
    ],
    "extra": {}
   },
   {
    "texto": "Preparo una trampa para ganar con ingenio",
    "rasgos": [
     "ast"
    ],
    "extra": {}
   },
   {
    "texto": "Mantengo la sangre fría y espero su error",
    "rasgos": [
     "cal",
     "ast"
    ],
    "extra": {}
   },
   {
    "texto": "Busco aliados para vencerlo juntos",
    "rasgos": [
     "lea"
    ],
    "extra": {}
   }
  ]
 },
 {
  "texto": "¿Qué te motiva a seguir adelante?",
  "opciones": [
   {
    "texto": "Un sueño o ambición que quiero cumplir",
    "rasgos": [
     "amb",
     "det"
    ],
    "extra": {}
   },
   {
    "texto": "Honrar a alguien que perdí o proteger a quienes amo",
    "rasgos": [
     "hon",
     "lea"
    ],
    "extra": {}
   },
   {
    "texto": "El desafío y la emoción de lo desconocido",
    "rasgos": [
     "imp",
     "car"
    ],
    "extra": {}
   },
   {
    "texto": "La curiosidad y las ganas de entender el mundo",
    "rasgos": [
     "ast",
     "cal"
    ],
    "extra": {}
   }
  ]
 },
 {
  "texto": "¿Cómo describirías tu forma de vestir y de actuar?",
  "opciones": [
   {
    "texto": "Elegante y con presencia",
    "rasgos": [
     "car",
     "amb"
    ],
    "extra": {}
   },
   {
    "texto": "Sencillo y reservado",
    "rasgos": [
     "cal"
    ],
    "extra": {}
   },
   {
    "texto": "Llamativo y teatral",
    "rasgos": [
     "car",
     "imp"
    ],
    "extra": {}
   },
   {
    "texto": "Práctico: lo que sea útil para el día",
    "rasgos": [
     "ast",
     "lea"
    ],
    "extra": {}
   }
  ]
 },
 {
  "texto": "Descubres que un amigo guarda un secreto peligroso. ¿Qué haces?",
  "opciones": [
   {
    "texto": "Lo apoyo sin juzgar, pase lo que pase",
    "rasgos": [
     "lea"
    ],
    "extra": {}
   },
   {
    "texto": "Investigo por mi cuenta hasta descubrir la verdad",
    "rasgos": [
     "ast",
     "det"
    ],
    "extra": {}
   },
   {
    "texto": "Hablo con calma y busco una solución justa",
    "rasgos": [
     "cal",
     "hon"
    ],
    "extra": {}
   },
   {
    "texto": "Me lanzo a ayudar sin pensarlo demasiado",
    "rasgos": [
     "imp",
     "det"
    ],
    "extra": {}
   }
  ]
 },
 {
  "texto": "Si tuvieras un Stand, ¿cuál preferirías?",
  "opciones": [
   {
    "texto": "Uno de fuerza y combate cuerpo a cuerpo",
    "rasgos": [
     "det"
    ],
    "extra": {
     "Sobrenatural": 2
    }
   },
   {
    "texto": "Uno de control y manipulación del entorno",
    "rasgos": [
     "amb",
     "ast"
    ],
    "extra": {
     "Sobrenatural": 2
    }
   },
   {
    "texto": "Uno de apoyo, para proteger y sanar a otros",
    "rasgos": [
     "lea",
     "cal"
    ],
    "extra": {
     "Sobrenatural": 2
    }
   },
   {
    "texto": "Uno extraño e impredecible",
    "rasgos": [
     "imp",
     "car"
    ],
    "extra": {
     "Sobrenatural": 2
    }
   }
  ]
 },
 {
  "texto": "¿Cómo manejas el poder y la autoridad?",
  "opciones": [
   {
    "texto": "Lo uso para proteger a quienes dependen de mí",
    "rasgos": [
     "lea",
     "hon"
    ],
    "extra": {}
   },
   {
    "texto": "Lo busco: quien manda decide el destino",
    "rasgos": [
     "amb"
    ],
    "extra": {
     "Terror": 1
    }
   },
   {
    "texto": "Lo evito, prefiero trabajar desde las sombras",
    "rasgos": [
     "cal",
     "ast"
    ],
    "extra": {}
   },
   {
    "texto": "No me interesa, prefiero vivir mi propia aventura",
    "rasgos": [
     "imp",
     "car"
    ],
    "extra": {}
   }
  ]
 },
 {
  "texto": "¿Qué frase te define mejor?",
  "opciones": [
   {
    "texto": "«Jamás me rendiré»",
    "rasgos": [
     "det",
     "lea"
    ],
    "extra": {}
   },
   {
    "texto": "«Todo se gana con ingenio»",
    "rasgos": [
     "ast",
     "car"
    ],
    "extra": {}
   },
   {
    "texto": "«Quien domina, decide»",
    "rasgos": [
     "amb",
     "cal"
    ],
    "extra": {}
   },
   {
    "texto": "«Mi honor no se negocia»",
    "rasgos": [
     "hon",
     "det"
    ],
    "extra": {}
   }
  ]
 }
]
JSON;

    private const ANIMES = <<<'JSON'
[
 {
  "titulo": "JoJo's Bizarre Adventure (2012)",
  "sinopsis": "Las primeras dos partes de la saga: Jonathan Joestar contra Dio y Joseph Joestar contra los Hombres Pilar.",
  "episodios": 26,
  "anio": 2012,
  "rating": 8.5,
  "generos": [
   "Acción",
   "Aventura",
   "Sobrenatural"
  ]
 },
 {
  "titulo": "JoJo's Bizarre Adventure: Stardust Crusaders",
  "sinopsis": "Jotaro y sus aliados viajan a Egipto para vencer a Dio.",
  "episodios": 48,
  "anio": 2014,
  "rating": 8.6,
  "generos": [
   "Acción",
   "Aventura",
   "Sobrenatural"
  ]
 },
 {
  "titulo": "JoJo's Bizarre Adventure: Diamond Is Unbreakable",
  "sinopsis": "Josuke y sus amigos persiguen a un asesino en Morioh.",
  "episodios": 39,
  "anio": 2016,
  "rating": 8.7,
  "generos": [
   "Misterio",
   "Sobrenatural",
   "Comedia"
  ]
 },
 {
  "titulo": "JoJo's Bizarre Adventure: Golden Wind",
  "sinopsis": "Giorno Giovanna se infiltra en una pandilla italiana para cambiarla desde adentro.",
  "episodios": 39,
  "anio": 2018,
  "rating": 8.6,
  "generos": [
   "Acción",
   "Drama",
   "Sobrenatural"
  ]
 },
 {
  "titulo": "JoJo's Bizarre Adventure: Stone Ocean",
  "sinopsis": "Jolyne Cujoh lucha por probar su inocencia desde una prisión de máxima seguridad.",
  "episodios": 38,
  "anio": 2021,
  "rating": 8.0,
  "generos": [
   "Acción",
   "Misterio",
   "Sobrenatural"
  ]
 },
 {
  "titulo": "Death Note",
  "sinopsis": "Un estudiante encuentra un cuaderno capaz de matar y se enfrenta a un genio detective.",
  "episodios": 37,
  "anio": 2006,
  "rating": 8.6,
  "generos": [
   "Misterio",
   "Sobrenatural",
   "Drama"
  ]
 },
 {
  "titulo": "Fullmetal Alchemist: Brotherhood",
  "sinopsis": "Dos hermanos alquimistas buscan recuperar sus cuerpos.",
  "episodios": 64,
  "anio": 2009,
  "rating": 9.1,
  "generos": [
   "Acción",
   "Aventura",
   "Drama"
  ]
 },
 {
  "titulo": "Hunter x Hunter (2011)",
  "sinopsis": "Gon se propone ser cazador para encontrar a su padre.",
  "episodios": 148,
  "anio": 2011,
  "rating": 9.0,
  "generos": [
   "Aventura",
   "Acción"
  ]
 },
 {
  "titulo": "Kimetsu no Yaiba",
  "sinopsis": "Tanjiro se convierte en cazador de demonios para salvar a su hermana.",
  "episodios": 26,
  "anio": 2019,
  "rating": 8.4,
  "generos": [
   "Acción",
   "Sobrenatural",
   "Drama"
  ]
 },
 {
  "titulo": "Jujutsu Kaisen",
  "sinopsis": "Un estudiante se une a hechiceros para enfrentar maldiciones.",
  "episodios": 24,
  "anio": 2020,
  "rating": 8.6,
  "generos": [
   "Acción",
   "Sobrenatural",
   "Terror"
  ]
 },
 {
  "titulo": "One Punch Man",
  "sinopsis": "Un héroe invencible busca un rival a su altura.",
  "episodios": 12,
  "anio": 2015,
  "rating": 8.5,
  "generos": [
   "Acción",
   "Comedia"
  ]
 },
 {
  "titulo": "Konosuba",
  "sinopsis": "Un aventurero y su grupo poco convencional viven peripecias de fantasía.",
  "episodios": 10,
  "anio": 2016,
  "rating": 8.1,
  "generos": [
   "Comedia",
   "Aventura"
  ]
 },
 {
  "titulo": "Mob Psycho 100",
  "sinopsis": "Un chico con poderes psíquicos intenta llevar una vida normal.",
  "episodios": 12,
  "anio": 2016,
  "rating": 8.5,
  "generos": [
   "Acción",
   "Comedia",
   "Sobrenatural"
  ]
 },
 {
  "titulo": "Steins;Gate",
  "sinopsis": "Un grupo de amigos descubre cómo enviar mensajes al pasado.",
  "episodios": 24,
  "anio": 2011,
  "rating": 9.1,
  "generos": [
   "Misterio",
   "Drama"
  ]
 },
 {
  "titulo": "Another",
  "sinopsis": "Un estudiante nuevo descubre una maldición que afecta a su clase.",
  "episodios": 12,
  "anio": 2012,
  "rating": 7.5,
  "generos": [
   "Terror",
   "Misterio"
  ]
 }
]
JSON;

    public function run(): void
    {
        $this->call('CoreSeeder'); // partes y géneros base
        $this->generos();
        $this->personajes();
        $this->preguntas();
        $this->animes();
    }

    private function generos(): void
    {
        foreach (['Acción', 'Aventura', 'Comedia', 'Misterio', 'Drama', 'Sobrenatural', 'Terror'] as $nombre) {
            if ($this->db->table('genres')->where('name', $nombre)->countAllResults() === 0) {
                $this->db->table('genres')->insert(['name' => $nombre, 'description' => '']);
            }
        }
    }

    private function personajes(): void
    {
        // En el seeder básico el protagonista de la parte 4 se llamaba solo "Josuke Higashikata"
        $parte4 = $this->db->table('jojo_parts')->where('number', 4)->get()->getRowArray();
        if ($parte4) {
            $this->db->table('characters')
                ->where(['name' => 'Josuke Higashikata', 'part_id' => $parte4['id']])
                ->update(['name' => 'Josuke Higashikata (Parte 4)']);
        }

        foreach (json_decode(self::PERSONAJES, true) as $p) {
            if ($this->db->table('characters')->where('name', $p['nombre'])->countAllResults() > 0) {
                continue;
            }

            $parte = $this->db->table('jojo_parts')->where('number', $p['parte'])->get()->getRowArray();
            if (! $parte) {
                continue;
            }

            $this->db->table('characters')->insert([
                'part_id'     => $parte['id'],
                'name'        => $p['nombre'],
                'stand_name'  => $p['stand'],
                'role'        => $p['rol'],
                'description' => $p['desc'],
            ]);
        }
    }

    private function preguntas(): void
    {
        $personajes  = json_decode(self::PERSONAJES, true);
        $rasgoGenero = json_decode(self::RASGO_GENERO, true);

        $idPersonaje = array_column($this->db->table('characters')->get()->getResultArray(), 'id', 'name');
        $idGenero    = array_column($this->db->table('genres')->get()->getResultArray(), 'id', 'name');

        foreach (json_decode(self::PREGUNTAS, true) as $i => $q) {
            if ($this->db->table('quiz_questions')->where('text', $q['texto'])->countAllResults() > 0) {
                continue;
            }

            $this->db->table('quiz_questions')->insert(['text' => $q['texto'], 'position' => $i + 1, 'is_active' => 0]);
            $preguntaId = $this->db->insertID();

            foreach ($q['opciones'] as $o) {
                $this->db->table('quiz_options')->insert(['question_id' => $preguntaId, 'text' => $o['texto']]);
                $opcionId = $this->db->insertID();

                // Pesos hacia personajes
                foreach ($personajes as $p) {
                    $peso = 0;
                    foreach ($o['rasgos'] as $rasgo) {
                        $pos = array_search($rasgo, $p['rasgos'], true);
                        if ($pos !== false) {
                            $peso += [3, 2, 1][$pos];
                        }
                    }
                    $peso = min(3, $peso);

                    if ($peso > 0 && isset($idPersonaje[$p['nombre']])) {
                        $this->db->table('option_character_weights')->insert([
                            'option_id' => $opcionId, 'character_id' => $idPersonaje[$p['nombre']], 'weight' => $peso,
                        ]);
                    }
                }

                // Pesos hacia géneros
                $porGenero = [];
                foreach ($o['rasgos'] as $rasgo) {
                    foreach ($rasgoGenero[$rasgo] as $genero => $peso) {
                        $porGenero[$genero] = ($porGenero[$genero] ?? 0) + $peso;
                    }
                }
                foreach ((array) $o['extra'] as $genero => $peso) {
                    $porGenero[$genero] = ($porGenero[$genero] ?? 0) + $peso;
                }
                foreach ($porGenero as $genero => $peso) {
                    if (isset($idGenero[$genero])) {
                        $this->db->table('option_genre_weights')->insert([
                            'option_id' => $opcionId, 'genre_id' => $idGenero[$genero], 'weight' => min(3, $peso),
                        ]);
                    }
                }
            }

            // Se activa al final, cuando ya cumple la regla (>= 2 opciones con pesos)
            $this->db->table('quiz_questions')->where('id', $preguntaId)->update(['is_active' => 1]);
        }
    }

    private function animes(): void
    {
        $idGenero = array_column($this->db->table('genres')->get()->getResultArray(), 'id', 'name');

        foreach (json_decode(self::ANIMES, true) as $a) {
            if ($this->db->table('animes')->where('title', $a['titulo'])->countAllResults() > 0) {
                continue;
            }

            $this->db->table('animes')->insert([
                'title'        => $a['titulo'],
                'synopsis'     => $a['sinopsis'],
                'episodes'     => $a['episodios'],
                'release_year' => $a['anio'],
                'rating'       => $a['rating'],
                'cover_url'    => null,
            ]);
            $animeId = $this->db->insertID();

            foreach ($a['generos'] as $genero) {
                if (isset($idGenero[$genero])) {
                    $this->db->table('anime_genres')->insert(['anime_id' => $animeId, 'genre_id' => $idGenero[$genero]]);
                }
            }
        }
    }
}
