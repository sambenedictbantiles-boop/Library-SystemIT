<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = Category::query()->pluck('id', 'name');
        $books = [
            ['Noli Me Tangere', 'José Rizal', 1887, 'Fiction'],
            ['Florante at Laura', 'Francisco Balagtas', 1838, 'Poetry'],
            ['El Filibusterismo', 'José Rizal', 1891, 'Fiction'],
            ['Nínay', 'Pedro Paterno', 1885, 'Fiction'],
            ['Urbana at Felisa', 'Modesto de Castro', 1864, 'Reference'],
            ['Ibong Adarna', 'Anonymous', 1800, 'Folklore'],
            ['Banaag at Sikat', 'Lope K. Santos', 1906, 'Fiction'],
            ['Pinaglahuan', 'Faustino Aguilar', 1907, 'Fiction'],
            ['Nena at Neneng', 'Valeriano Hernández-Peña', 1905, 'Fiction'],
            ['Ang mga Anak Dalita', 'Patricio Mariano', 1911, 'Fiction'],
            ['Mga Kuwento ni Lola Basyang', 'Severino Reyes', 1925, 'Folklore'],
            ['Fray Botod', 'Graciano López Jaena', 1876, 'Fiction'],
            ['Kartilya ng Katipunan', 'Emilio Jacinto', 1896, 'History'],
            ['Pag-ibig sa Tinubuang Lupa', 'Andrés Bonifacio', 1896, 'Poetry'],
            ['Ang Dapat Mabatid ng mga Tagalog', 'Andrés Bonifacio', 1896, 'History'],
            ['Mi Último Adiós', 'José Rizal', 1896, 'Poetry'],
            ['The Philippines a Century Hence', 'José Rizal', 1889, 'Politics'],
            ['The Indolence of the Filipino', 'José Rizal', 1890, 'Politics'],
            ['Letter to the Women of Malolos', 'José Rizal', 1889, 'History'],
            ['Junto al Pasig', 'José Rizal', 1880, 'Drama'],
            ['Doctrina Christiana', 'Juan de Plasencia', 1593, 'Reference'],
            ['Sucesos de las Islas Filipinas', 'Antonio de Morga', 1609, 'History'],
            ['Vocabulario de la lengua tagala', 'Juan de Noceda and Pedro de Sanlúcar', 1754, 'Reference'],
            ['Biag ni Lam-ang', 'Anonymous', 1889, 'Folklore'],
            ['Hudhud ni Aliguyon', 'Ifugao oral epic', 1913, 'Folklore'],
            ['Hinilawod', 'Panay oral epic', 1956, 'Folklore'],
            ['Darangen', 'Maranao oral epic', 1960, 'Folklore'],
            ['The Child of Sorrow', 'Zoilo Galang', 1921, 'Fiction'],
            ['How My Brother Leon Brought Home a Wife and Other Stories', 'Manuel E. Arguilla', 1940, 'Fiction'],
            ['Without Seeing the Dawn', 'Stevan Javellana', 1947, 'Fiction'],
            ['America Is in the Heart', 'Carlos Bulosan', 1946, 'Biography'],
            ['The Mats', 'Francisco Arcellana', 1952, 'Fiction'],
            ["My Brother's Peculiar Chicken", 'Alejandro R. Roces', 1958, 'Fiction'],
            ['A Portrait of the Artist as Filipino', 'Nick Joaquin', 1950, 'Drama'],
            ['The Woman Who Had Two Navels', 'Nick Joaquin', 1961, 'Fiction'],
            ['The Summer Solstice and Other Stories', 'Nick Joaquin', 1966, 'Fiction'],
            ['The Bamboo Dancers', 'N. V. M. Gonzalez', 1959, 'Fiction'],
            ['The Pretenders', 'F. Sionil José', 1962, 'Fiction'],
            ['Tree', 'F. Sionil José', 1978, 'Fiction'],
            ['My Brother, My Executioner', 'F. Sionil José', 1973, 'Fiction'],
            ['Mass', 'F. Sionil José', 1973, 'Fiction'],
            ['Po-on', 'F. Sionil José', 1984, 'Fiction'],
            ['Mga Ibong Mandaragit', 'Amado V. Hernandez', 1969, 'Fiction'],
            ["Dekada '70", 'Lualhati Bautista', 1983, 'Fiction'],
            ['Bata, Bata... Pa\'no Ka Ginawa?', 'Lualhati Bautista', 1988, 'Fiction'],
            ['Dogeaters', 'Jessica Hagedorn', 1990, 'Fiction'],
            ['The Conjugal Dictatorship of Ferdinand and Imelda Marcos', 'Primitivo Mijares', 1976, 'Politics'],
            ['ABNKKBSNPLAko?!', 'Bob Ong', 2001, 'Fiction'],
            ['Smaller and Smaller Circles', 'F. H. Batacan', 2002, 'Fiction'],
            ['Filipino Popular Tales', 'Dean S. Fansler', 1911, 'Folklore'],
            ['The Philippines: Past and Present', 'Dean C. Worcester', 1914, 'History'],
            ['A History of the Philippines', 'David P. Barrows', 1905, 'History'],
            ['The Medicinal Plants of the Philippines', 'T. H. Pardo de Tavera', 1901, 'Science'],
            ['A Manual of Philippine Birds', 'Richard C. McGregor', 1909, 'Science'],
            ['The Bontoc Igorot', 'Albert Ernest Jenks', 1905, 'Science'],
        ];

        foreach ($books as $index => [$title, $author, $year, $category]) {
            $cover = 'covers/' . Str::slug($title) . '.svg';
            Storage::disk('public')->put($cover, $this->coverArtwork($title, $author, $index));

            $attributes = [
                'title' => $title,
                'author' => $author,
                'year' => $year,
                'category_id' => $categoryIds[$category],
                'cover' => $cover,
                'isbn' => null,
                'copies' => 1,
            ];

            $book = Book::query()->find($index + 1);
            if ($book) {
                $book->update($attributes);
            } else {
                Book::query()->create($attributes);
            }
        }
    }

    private function coverArtwork(string $title, string $author, int $index): string
    {
        $palettes = [
            ['#16324F', '#F3C969', '#B84A3A'],
            ['#285943', '#F4D58D', '#C65D3B'],
            ['#5C3D63', '#F2C879', '#A94B4B'],
            ['#174C5A', '#EACB82', '#BD573D'],
        ];
        [$background, $gold, $accent] = $palettes[$index % count($palettes)];
        $lines = explode("\n", wordwrap($title, 22, "\n", true));
        $startY = 150 - (count($lines) - 1) * 12;
        $titleLines = '';

        foreach ($lines as $lineIndex => $line) {
            $line = htmlspecialchars($line, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $y = $startY + $lineIndex * 25;
            $titleLines .= "<tspan x=\"120\" y=\"{$y}\">{$line}</tspan>";
        }

        $author = htmlspecialchars($author, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="240" height="340" viewBox="0 0 240 340">
  <rect width="240" height="340" fill="{$background}"/>
  <rect x="11" y="11" width="218" height="318" rx="5" fill="none" stroke="{$gold}" stroke-width="2"/>
  <path d="M120 34v-9m0 70v-9m35-26h9m-97 0h9m69-25 6-7m-62 62 6-7m50 0 6 7m-62-62 6 7" stroke="{$gold}" stroke-width="3" stroke-linecap="round"/>
  <circle cx="120" cy="60" r="20" fill="{$gold}"/>
  <circle cx="120" cy="60" r="8" fill="{$accent}"/>
  <text x="120" y="103" text-anchor="middle" fill="{$gold}" font-family="Georgia,serif" font-size="10" letter-spacing="3">FILIPINIANA</text>
  <text text-anchor="middle" fill="#FFF9E9" font-family="Georgia,serif" font-size="16" font-weight="bold">{$titleLines}</text>
  <text x="120" y="257" text-anchor="middle" fill="{$gold}" font-family="Georgia,serif" font-size="11">{$author}</text>
  <path d="M12 282 Q55 253 100 282 T228 282 V328 H12Z" fill="{$accent}" opacity=".92"/>
  <path d="M12 300 Q62 274 116 300 T228 300 V328 H12Z" fill="{$gold}" opacity=".75"/>
  <path d="M12 317 Q58 293 112 317 T228 317 V328 H12Z" fill="{$background}"/>
</svg>
SVG;
    }
}
