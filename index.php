<?php

class Game
{
    public function __construct(
        private string $name,
        private string $genre,
        private float $kost
    ) {}

    private string $platform = "Onbekend";
    private int $rating = 0;

    public function setPlatform(string $platform): void
    {
        $this->platform = $platform;
    }

    public function setRating(int $rating): void
    {
        $this->rating = $rating;
    }

    public function pasAan(): void
    {
        $this->name .= " (2027)";
        $this->kost += 5;
    }

    public function toon(): void
    {
        echo "$this->name | $this->genre | €$this->kost | $this->platform | $this->rating/10" . PHP_EOL;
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

$games[0]->setPlatform("PC");
$games[0]->setRating(8);
$games[1]->setPlatform("PC");
$games[1]->setRating(8);
$games[2]->setPlatform("PC, console, mobiel");
$games[2]->setRating(9);
$games[3]->setPlatform("PC, console");
$games[3]->setRating(10);
$games[4]->setPlatform("PC, console");
$games[4]->setRating(8);
$games[5]->setPlatform("PC, mobiel");
$games[5]->setRating(7);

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