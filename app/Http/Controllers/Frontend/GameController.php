<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class GameController extends Controller
{
    /**
     * Master game data list with official demo URLs
     */
    public static function getGamesData(): array
    {
        return [
            'pragmaticplay' => [
                'name' => 'PragmaticPlay',
                'icon' => '💎',
                'color' => '#e94560',
                'games' => [
                    ['id' => 'vs20olympgate',    'name' => 'Gates of Olympus 1000', 'category' => 'slot', 'rtp' => '96.5%', 'hot' => true],
                    ['id' => 'vs20fruitsweets',  'name' => 'Sweet Bonanza',         'category' => 'slot', 'rtp' => '96.5%', 'hot' => true],
                    ['id' => 'vs20starlight',    'name' => 'Starlight Princess',    'category' => 'slot', 'rtp' => '96.5%', 'hot' => true],
                    ['id' => 'vs40wildwest',     'name' => 'Wild West Gold',        'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'vs10fishin',       'name' => 'Big Bass Bonanza',      'category' => 'slot', 'rtp' => '96.7%', 'hot' => false],
                    ['id' => 'vs25wolfgold',     'name' => 'Wolf Gold',             'category' => 'slot', 'rtp' => '96.0%', 'hot' => false],
                    ['id' => 'vs25madame',       'name' => 'Madame Destiny',        'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'vs5joker',         'name' => 'Joker\'s Jewels',       'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'vs25lion',         'name' => '5 Lions',               'category' => 'slot', 'rtp' => '96.1%', 'hot' => false],
                    ['id' => 'vs10treeofrich',   'name' => 'Tree of Riches',        'category' => 'slot', 'rtp' => '96.0%', 'hot' => false],
                    ['id' => 'vs10superx',       'name' => 'Super X',               'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'vs20chickdrop',    'name' => 'Chicken Drop',          'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'vs20sugarrush',    'name' => 'Sugar Rush',            'category' => 'slot', 'rtp' => '96.5%', 'hot' => true],
                    ['id' => 'vs20rhino',        'name' => 'Great Rhino Mega',      'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'vs50aladdin',      'name' => 'Aladdin and the Sorcerer','category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'vs20doghouse',     'name' => 'The Dog House',         'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'vs25goldparty',    'name' => 'Gold Party',            'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'vs20emptybank',    'name' => 'Robbing the Bank',      'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                ],
            ],
            'pgsoft' => [
                'name' => 'PGSoft',
                'icon' => '🐾',
                'color' => '#4ade80',
                'games' => [
                    ['id' => 'mahjong-ways',     'name' => 'Mahjong Ways',          'category' => 'slot', 'rtp' => '96.9%', 'hot' => true],
                    ['id' => 'mahjong-ways-2',   'name' => 'Mahjong Ways 2',        'category' => 'slot', 'rtp' => '96.9%', 'hot' => true],
                    ['id' => 'fortune-ox',       'name' => 'Fortune Ox',            'category' => 'slot', 'rtp' => '96.8%', 'hot' => false],
                    ['id' => 'fortune-mouse',    'name' => 'Fortune Mouse',         'category' => 'slot', 'rtp' => '96.9%', 'hot' => false],
                    ['id' => 'fortune-tiger',    'name' => 'Fortune Tiger',         'category' => 'slot', 'rtp' => '96.8%', 'hot' => true],
                    ['id' => 'fortune-rabbit',   'name' => 'Fortune Rabbit',        'category' => 'slot', 'rtp' => '96.8%', 'hot' => false],
                    ['id' => 'lucky-neko',       'name' => 'Lucky Neko',            'category' => 'slot', 'rtp' => '96.8%', 'hot' => false],
                    ['id' => 'dragon-tiger-luck','name' => 'Dragon Tiger Luck',     'category' => 'slot', 'rtp' => '96.8%', 'hot' => false],
                    ['id' => 'wild-bandito',     'name' => 'Wild Bandito',          'category' => 'slot', 'rtp' => '96.7%', 'hot' => false],
                    ['id' => 'vampire-charm',    'name' => 'Vampire\'s Charm',      'category' => 'slot', 'rtp' => '96.8%', 'hot' => false],
                    ['id' => 'candy-bonanza',    'name' => 'Candy Bonanza',         'category' => 'slot', 'rtp' => '96.8%', 'hot' => false],
                    ['id' => 'crypto-gold',      'name' => 'Crypto Gold',           'category' => 'slot', 'rtp' => '96.8%', 'hot' => false],
                ],
            ],
            'spadegaming' => [
                'name' => 'SpadeGaming',
                'icon' => '♠️',
                'color' => '#3b82f6',
                'games' => [
                    ['id' => 'fa-cai-shen',      'name' => 'Fa Cai Shen',           'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'space-conquest',   'name' => 'Space Conquest',        'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'book-of-myth',     'name' => 'Book of Myth',          'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'fishing-god',      'name' => 'Fishing God',           'category' => 'fishing', 'rtp' => '96.5%', 'hot' => true],
                    ['id' => 'fishing-war',      'name' => 'Fishing War',           'category' => 'fishing', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'alien-hunter',     'name' => 'Alien Hunter',          'category' => 'fishing', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'magical-lamp',     'name' => 'Magical Lamp',          'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                ],
            ],
            'joker' => [
                'name' => 'Joker Gaming',
                'icon' => '🃏',
                'color' => '#f59e0b',
                'games' => [
                    ['id' => 'roma',             'name' => 'Roma',                  'category' => 'slot', 'rtp' => '96.5%', 'hot' => true],
                    ['id' => 'golden-dragon',    'name' => 'Golden Dragon',         'category' => 'fishing', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'treasure-diver',   'name' => 'Treasure Diver',        'category' => 'fishing', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'wild-circus',      'name' => 'Wild Circus',           'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'ocean-king',       'name' => 'Ocean King',            'category' => 'fishing', 'rtp' => '96.5%', 'hot' => true],
                    ['id' => 'mystery-joker',    'name' => 'Mystery Joker',         'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                ],
            ],
            'fatpanda' => [
                'name' => 'FatPanda',
                'icon' => '🐼',
                'color' => '#8b5cf6',
                'games' => [
                    ['id' => 'panda-gold',       'name' => 'Panda Gold',            'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'lucky-panda',      'name' => 'Lucky Panda',           'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'bamboo-slots',     'name' => 'Bamboo Slots',          'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                    ['id' => 'panda-party',      'name' => 'Panda Party',           'category' => 'slot', 'rtp' => '96.5%', 'hot' => false],
                ],
            ],
            'playtech' => [
                'name' => 'Playtech',
                'icon' => '▶️',
                'color' => '#ec4899',
                'games' => [
                    ['id' => 'age-of-the-gods',  'name' => 'Age of the Gods',       'category' => 'slot', 'rtp' => '95.0%', 'hot' => true],
                    ['id' => 'buffalo-blitz',    'name' => 'Buffalo Blitz',         'category' => 'slot', 'rtp' => '95.9%', 'hot' => false],
                    ['id' => 'sky-queen',        'name' => 'Sky Queen',             'category' => 'slot', 'rtp' => '95.5%', 'hot' => false],
                    ['id' => 'gladiator',        'name' => 'Gladiator',             'category' => 'slot', 'rtp' => '95.0%', 'hot' => false],
                    ['id' => 'halloween-fortune','name' => 'Halloween Fortune',     'category' => 'slot', 'rtp' => '95.0%', 'hot' => false],
                    ['id' => 'white-king',       'name' => 'White King',            'category' => 'slot', 'rtp' => '95.0%', 'hot' => false],
                ],
            ],
        ];
    }

    /**
     * Show all providers or games for a specific provider
     */
    public function lobby(string $provider = null)
    {
        $allGames = self::getGamesData();

        if ($provider && isset($allGames[$provider])) {
            $providerData = $allGames[$provider];
            return view('frontend.game-lobby', [
                'provider'     => $provider,
                'providerData' => $providerData,
                'games'        => $providerData['games'],
                'allProviders' => $allGames,
            ]);
        }

        // Show all providers
        return view('frontend.game-lobby', [
            'provider'     => null,
            'providerData' => null,
            'games'        => null,
            'allProviders' => $allGames,
        ]);
    }

    /**
     * Launch a specific game
     */
    public function play(string $provider, string $gameId)
    {
        $allGames = self::getGamesData();

        if (! isset($allGames[$provider])) {
            abort(404, 'Provider tidak ditemukan');
        }

        $providerData = $allGames[$provider];
        $gameData = collect($providerData['games'])->firstWhere('id', $gameId);

        if (! $gameData) {
            abort(404, 'Game tidak ditemukan');
        }

        // Build the demo URL
        $demoUrl = $this->buildDemoUrl($provider, $gameId);

        return view('frontend.game-play', [
            'provider'     => $provider,
            'providerData' => $providerData,
            'game'         => $gameData,
            'demoUrl'      => $demoUrl,
        ]);
    }

    /**
     * Build the correct demo URL per provider
     */
    private function buildDemoUrl(string $provider, string $gameId): string
    {
        return match ($provider) {
            'pragmaticplay' => "https://demogamesfree.pragmaticplay.net/gs2c/openGame.do?gameSymbol={$gameId}&lang=id&cur=IDR&lobbyUrl=" . urlencode(url('/')),
            'pgsoft'        => "https://m.pgslot.co/api/v1/{$gameId}/index.html?operatorId=1&language=id-ID&currency=IDR&certMode=0",
            default         => null,
        };
    }
}
