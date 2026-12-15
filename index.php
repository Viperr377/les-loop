<?php

class Game
{
    public function __construct(
        private string $name,
        private string $genre,
        private float $kost
    ) {}

    public function pasAan(): void
    {
        $this->name .= " (2027)";
        $this->kost += 5;
    }

    public function toon(): void
    {
        echo "$this->name | $this->genre | €$this->kost" . PHP_EOL;
    }
}

$games = [
    new Game("League of Legends", "MOBA", 0),
    new Game("Valorant", "FPS", 0),
    new Game("Minecraft", "Sandbox", 26.95),
    new Game("The Witcher 3", "RPG", 39.99),
    new Game("Cyberpunk 2077", "RPG", 59.99),
    new Game("Among Us", "Party", 4.99)
];

echo "Voor de aanpassing" . PHP_EOL;
foreach ($games as $game) {
    $game->toon();
}

foreach ($games as $game) {
    $game->pasAan();
}

echo PHP_EOL . "Na de aanpassing" . PHP_EOL;
foreach ($games as $game) {
    $game->toon();
}



