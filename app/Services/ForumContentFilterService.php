<?php

namespace App\Services;

class ForumContentFilterService
{
    /**
     * Words/phrases that should be automatically censored
     * from forum content.
     *
     * Add or remove entries here as needed.
     */
    protected array $blockedWords = [
        /*
    |--------------------------------------------------------------------------
    | English Profanity
    |--------------------------------------------------------------------------
    */

        'fuck',
        'fucking',
        'fucked',
        'fucker',
        'fuckers',
        'motherfucker',
        'motherfuckers',
        'fuckhead',
        'fuckface',
        'fuckwit',
        'fuck you',

        'shit',
        'shits',
        'shitty',
        'bullshit',
        'shithead',
        'shitface',

        'bitch',
        'bitches',
        'bitchy',
        'son of a bitch',

        'asshole',
        'assholes',
        'dumbass',
        'jackass',
        'smartass',
        'badass',

        'bastard',
        'bastards',

        'dick',
        'dicks',
        'dickhead',
        'dickheads',

        'piss',
        'pissed',

        'cunt',
        'cunts',

        'whore',
        'whores',

        'slut',
        'sluts',
        'slutty',

        'fag',
        'fags',
        'faggot',
        'faggots',

        'retard',
        'retarded',

        /*
    |--------------------------------------------------------------------------
    | Filipino / Tagalog Profanity
    |--------------------------------------------------------------------------
    */

        'gago',
        'gaga',
        'gagi',
        'gagu',
        'gago ka',
        'gaga ka',
        'gagi ka',

        'tanga',
        'tanga ka',
        'tanga mo',
        'tangahan',

        'bobo',
        'bobo ka',
        'bobo mo',

        'ulol',
        'ulol ka',

        'tarantado',
        'tarantada',
        'tarantado ka',
        'tarantadong',

        'kupal',
        'kupal ka',
        'kupal mo',

        'ungas',
        'ungas ka',

        'gunggong',
        'gunggong ka',
        'gung-gong',

        'inutil',
        'inutil ka',

        'siraulo',
        'sira ulo',
        'sira ang ulo',

        'baliw',
        'baliw ka',

        'buang',
        'buang ka',

        'loko',
        'loka',
        'lokong',
        'lokaret',

        'salot',
        'salot ka',

        'hayop',
        'hayop ka',
        'hayup',
        'hayup ka',

        'hinayupak',
        'hinayupak ka',

        'walanghiya',
        'walang hiya',
        'walanghiya ka',

        'putangina',
        'putang ina',
        'putang ina mo',
        'putanginamo',
        'putang ina mo',
        'putang ina nyo',
        'putangina nyo',

        'tangina',
        'tang ina',
        'tangina mo',
        'tang ina mo',
        'tanginamo',
        'tangina nyo',
        'tang ina nyo',

        'puta',
        'puta ka',
        'puta mo',

        'pota',
        'pota ka',
        'pota mo',

        'pucha',
        'pucha ka',
        'puchangina',
        'puchang ina',

        'punyeta',
        'punyeta ka',
        'punyeta mo',

        'pakyu',
        'pakyu ka',
        'pakyu mo',
        'pak you',
        'pakyou',

        'pakshet',
        'pakshet ka',
        'pakingshet',
        'pakingshit',

        'syet',
        'shet',
        'shyet',
        'sheyt',

        'bwisit',
        'bwis*t',
        'bwesit',
        'bwes*t',
        'buset',
        'bosit',
        'boset',
        'boshet',

        'leche',
        'letse',
        'lechugas',

        'lintik',
        'lintek',
        'lintian',
        'lintian ka',

        'putik',
        'potek',
        'potek ka',
        'putragis',
        'putragis ka',

        'deputa',
        'diputa',
        'di puta',
        'diputa ka',

        'amputa',
        'ampota',
        'ampucha',

        'anak ng puta',
        'anak ng putang ina',
        'anak ng tokwa',

        /*
    |--------------------------------------------------------------------------
    | Filipino Sexual / Vulgar Terms
    |--------------------------------------------------------------------------
    */

        'kantot',
        'kantutan',
        'kantutan mo',
        'kantot mo',
        'kantutan kayo',

        'kantutero',
        'kantutera',

        'jakol',
        'jakulin',

        'iyot',
        'iyutan',
        'iyutan mo',
        'iyut',
        'iyutan',

        'hindot',
        'hindutan',

        'chupa',
        'chupahin',
        'chupaan',

        'pokpok',

        'burat',
        'burat ka',

        'bilat',

        'puki',
        'puke',

        'titi',
        'tite',

        'kiki',

        'bayag',

        'betlog',

        'suso',

        'tumbong',

        'tae',
        'taeng',

        /*
    |--------------------------------------------------------------------------
    | Filipino Insults / Offensive Expressions
    |--------------------------------------------------------------------------
    */

        'walang kwenta',
        'walang kuwenta',
        'wala kang kwenta',
        'wala kang kuwenta',

        'pangit ka',
        'pangit mo',

        'bulok',
        'bulok ka',

        'bugok',
        'bugok ka',

        'bano',
        'bano ka',

        'engot',
        'engot ka',

        'tanga-tanga',
        'tangatanga',

        'sutil',

        'pasaway',

        'epal',
        'epal ka',

        'peste',
        'pisti',
        'piste',

        /*
    |--------------------------------------------------------------------------
    | Cebuano / Visayan Profanity
    |--------------------------------------------------------------------------
    */

        'yawa',
        'yawaa',
        'yawa ka',
        'yawa mo',
        'yawa nimo',

        'pisting yawa',
        'pesteng yawa',

        'giatay',
        'giyatay',
        'gi atay',
        'atay',

        'yati',
        'yati ka',
        'yati mo',

        'piste',
        'pisti',
        'pisti ka',
        'piste ka',

        'buang',
        'buang ka',

        'boang',
        'boang ka',

        'gagoha',
        'gagohon',

        'linti',
        'linte',
        'lintian',

        'pastilan',

        'yudipota',
        'yudiputa',
        'yudip*ta',

        /*
    |--------------------------------------------------------------------------
    | Common Online / Deliberately Altered Spellings
    |--------------------------------------------------------------------------
    */

        'fck',
        'fcking',
        'fcked',
        'fcker',
        'fcku',

        'fuk',
        'fuking',
        'fuked',

        'fxck',
        'fxcking',

        'sh1t',
        'sh1tty',
        '5hit',

        'b1tch',
        'bi7ch',

        'a55hole',
        'd1ck',

        'p0ta',
        'p0tangina',
        'p0tang ina',

        'p*tangina',
        'p*ta',
        'p*nyeta',

        't*ngina',
        'tang1na',
        'tang1namo',

        'g4go',
        'g4gi',

        'b0bo',
        't4nga',

        'y4wa',
        'y4waa',

        /*
    |--------------------------------------------------------------------------
    | Common Spacing / Compound Variants
    |--------------------------------------------------------------------------
    */

        'tang-ina',
        'tang-inamo',
        'tang ina mo',

        'putang-ina',
        'putang-inamo',
        'putang ina mo',

        'puchangina',
        'puchang-ina',

        'pak-yu',
        'pak-yu ka',

        'paks-het',
        'pak-shet',

        'walang-hiya',

        'sira-ulo',
        'sira-ulo ka',

        'anak-ng-puta',
    ];

    /**
     * Censor blocked words while preserving the original
     * capitalization and approximately preserving the word length.
     */
    public function censor(?string $content): ?string
    {
        if ($content === null || $content === '') {
            return $content;
        }

        foreach ($this->blockedWords as $word) {

            $pattern = '/(?<![\p{L}\p{N}_])'
                .preg_quote($word, '/')
                .'(?![\p{L}\p{N}_])/iu';

            $content = preg_replace_callback(
                $pattern,
                function (array $matches): string {
                    return str_repeat('*', mb_strlen($matches[0]));
                },
                $content
            );
        }

        return $content;
    }

    /**
     * Censor multiple values at once.
     */
    public function censorMany(array $values): array
    {
        foreach ($values as $key => $value) {

            if (is_string($value)) {
                $values[$key] = $this->censor($value);
            }
        }

        return $values;
    }
}
