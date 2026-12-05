<?php

declare(strict_types=1);

namespace MauticPlugin\MauticPolishDeclensionBundle\Service;

/**
 * Odmiana polskich imion przez przypadki, w całości lokalnie (bez zewnętrznych API).
 *
 * Nigdy nie rzuca wyjątku: dla pustej albo niepoprawnej wartości zwraca pusty ciąg,
 * a imię, którego nie umie odmienić, zwraca w mianowniku.
 */
final class PolishNameDeclensionService
{
    public const NOMINATIVE   = 'nominative';
    public const GENITIVE     = 'genitive';
    public const DATIVE       = 'dative';
    public const ACCUSATIVE   = 'accusative';
    public const INSTRUMENTAL = 'instrumental';
    public const LOCATIVE     = 'locative';
    public const VOCATIVE     = 'vocative';

    public const CASES = [self::NOMINATIVE, self::GENITIVE, self::DATIVE, self::ACCUSATIVE, self::INSTRUMENTAL, self::LOCATIVE, self::VOCATIVE];

    /** Kolejność form w słowniku wyjątków podanym jako lista. */
    public const LIST_ORDER = [self::GENITIVE, self::DATIVE, self::ACCUSATIVE, self::INSTRUMENTAL, self::LOCATIVE, self::VOCATIVE];

    /** Polskie nazwy przypadków akceptowane w słowniku wyjątków. */
    public const CASE_ALIASES = [
        'mianownik' => self::NOMINATIVE, 'dopelniacz' => self::GENITIVE, 'dopełniacz' => self::GENITIVE,
        'celownik' => self::DATIVE, 'biernik' => self::ACCUSATIVE, 'narzednik' => self::INSTRUMENTAL,
        'narzędnik' => self::INSTRUMENTAL, 'miejscownik' => self::LOCATIVE, 'wolacz' => self::VOCATIVE, 'wołacz' => self::VOCATIVE,
    ];

    public const MALE   = 'm';
    public const FEMALE = 'f';

    public const APOSTROPHE = '’';

    /** Imiona męskie zakończone na -a (odmiana jak żeńska). */
    private const MALE_A = [
        'kuba', 'barnaba', 'bonawentura', 'kosma', 'jarema', 'zawisza', 'sasza', 'misza', 'grisza', 'nikita',
        'dyzma', 'juda', 'ezra', 'luca', 'mustafa', 'ilja', 'kostia', 'wania', 'jona', 'jeremiasza',
    ];

    /** Imiona żeńskie bez końcówki -a — nieodmienne. */
    private const FEMALE_INDECLINABLE = [
        'ines', 'inez', 'carmen', 'miriam', 'mirjam', 'rut', 'ruth', 'agnes', 'dolores', 'mercedes', 'esther', 'ester',
        'abigail', 'karen', 'megan', 'ann', 'jasmin', 'yasmin', 'jasmine', 'lilian', 'vivian', 'elizabeth', 'sharon',
        'doris', 'iris', 'gwen', 'kim', 'lynn', 'beth', 'alison', 'allison', 'madison', 'ingrid', 'astrid', 'sigrid',
        'margit', 'nel', 'noemi', 'naomi', 'heidi', 'mari', 'mimi', 'lori', 'kelly', 'sally', 'mary', 'emily', 'lucy',
        'amy', 'molly', 'holly', 'daisy', 'tiffany', 'britney', 'whitney', 'cindy', 'mandy', 'wendy', 'judy', 'nancy',
        'betty', 'dolly', 'peggy', 'kitty', 'jenny', 'penny', 'ivy', 'abby', 'lily', 'lili', 'vicky', 'becky', 'joy',
        'kay', 'faye', 'skye', 'nicole', 'michelle', 'jane', 'kate', 'rose', 'grace', 'claire', 'sophie', 'alice',
        'elise', 'louise', 'simone', 'yvonne', 'irene', 'caroline', 'jacqueline', 'charlotte', 'danielle', 'gabrielle',
        'chloe', 'zoe', 'marie', 'anne', 'jade', 'brooke', 'paige', 'hope', 'joanne', 'josephine', 'madeleine',
        'emilie', 'amelie', 'julie', 'annie', 'katie', 'natalie', 'leslie', 'stephanie', 'melanie', 'valerie',
        'rosalie', 'maggie', 'lucie', 'sadie', 'ellie', 'millie', 'nellie', 'margo', 'cleo', 'beatrice', 'bernadette',
        'juliette', 'odette', 'colette', 'annette', 'yvette', 'brigitte', 'liv', 'maud', 'edith', 'judith', 'rachel',
        'sarah', 'deborah', 'hannah', 'leah', 'noor', 'nur', 'aylin', 'yasemin', 'elif', 'zeynep', 'nour',
    ];

    /** Angielskie imiona męskie na -y/-ie czytane jak „i” — apostrof przed końcówką. */
    private const ENGLISH_Y = [
        'harry', 'johnny', 'tony', 'andy', 'gary', 'henry', 'jimmy', 'billy', 'bobby', 'larry', 'terry', 'jerry',
        'danny', 'timmy', 'tommy', 'sammy', 'kenny', 'ricky', 'rocky', 'teddy', 'freddy', 'eddy', 'barry', 'garry',
        'randy', 'jeremy', 'rory', 'stanley', 'bradley', 'wesley', 'dudley', 'murphy', 'toby',
    ];

    /** Imiona z niemym -e, których nie łapie reguła samogłoska–spółgłoska–e. */
    private const SILENT_E = ['george', 'lance', 'bruce', 'mike', 'steve', 'dave', 'jake', 'shane', 'wayne', 'kyle', 'pete', 'joe'];

    /** Męskie na -o z rozszerzeniem tematu o -n- (Bruno → Brunona). */
    private const O_EXTENDED = ['bruno', 'hugo', 'leo', 'iwo', 'otto', 'nero', 'nemo', 'pluto', 'plato', 'kato', 'scypio'];

    /** Męskie z ruchomym -e- przed końcowym -r. */
    private const MOVABLE_ER = ['kacper', 'aleksander', 'sylwester', 'lisander', 'lysander'];

    /** Obce imiona żeńskie, w których -c- czytamy jak „k” (Jessica → Jessiki). */
    private const FOREIGN_CA = ['jessica', 'rebecca', 'rebeca', 'erica', 'veronica', 'angelica', 'monica'];

    /** Wbudowane wyjątki: imię => [dopełniacz, celownik, biernik, narzędnik, miejscownik, wołacz]. */
    private const BUILTIN = [
        'lew'     => ['Lwa', 'Lwu', 'Lwa', 'Lwem', 'Lwie', 'Lwie'],
        'roy'     => ['Roya', 'Royowi', 'Roya', 'Royem', 'Royu', 'Royu'],
        'czesiek' => ['Cześka', 'Cześkowi', 'Cześka', 'Cześkiem', 'Cześku', 'Cześku'],
        'zdzisiek' => ['Zdziśka', 'Zdziśkowi', 'Zdziśka', 'Zdziśkiem', 'Zdziśku', 'Zdziśku'],
        'joe'     => ['Joego', 'Joemu', 'Joego', 'Joem', 'Joem', 'Joe'],
    ];

    /** Oboczności w miejscowniku (i wołaczu męskim) — najdłuższe zakończenia najpierw. */
    private const HARD_LOCATIVE = [
        'st' => 'ście', 'zd' => 'ździe', 'sł' => 'śle', 'zł' => 'źle', 'sn' => 'śnie', 'zn' => 'źnie',
        't' => 'cie', 'd' => 'dzie', 'r' => 'rze', 'n' => 'nie', 'm' => 'mie', 'b' => 'bie', 'p' => 'pie',
        'w' => 'wie', 'f' => 'fie', 's' => 'sie', 'z' => 'zie', 'ł' => 'le', 'v' => 'vie',
    ];

    private const HARDENED = ['cz', 'sz', 'rz', 'ż', 'dż', 'c', 'dz'];

    private const SOFT_MAP = ['dź' => 'dzi', 'ś' => 'si', 'ć' => 'ci', 'ź' => 'zi', 'ń' => 'ni'];

    /** @var array<string, array<string, string>> */
    private array $exceptions = [];

    /**
     * @param array<string, array<int|string, string>>|null $exceptions imię => formy (lista w kolejności LIST_ORDER albo przypadek => forma)
     */
    public function __construct(?array $exceptions = [])
    {
        $exceptions ??= []; // Mautic podaje pusty parametr jako null
        foreach (self::BUILTIN as $name => $forms) {
            $this->exceptions[$name] = array_combine(self::LIST_ORDER, $forms);
        }
        foreach ($exceptions as $name => $forms) {
            if (!is_string($name) || !is_array($forms)) {
                continue;
            }
            $key = mb_strtolower(trim($name));
            $out = [];
            foreach ($forms as $case => $form) {
                $case = is_int($case) ? (self::LIST_ORDER[$case] ?? null) : (self::CASE_ALIASES[mb_strtolower($case)] ?? mb_strtolower($case));
                if (null !== $case && in_array($case, self::CASES, true) && is_string($form) && '' !== trim($form)) {
                    $out[$case] = trim($form);
                }
            }
            if ('' !== $key && [] !== $out) {
                $this->exceptions[$key] = $out + ($this->exceptions[$key] ?? []);
            }
        }
    }

    public function decline(?string $name, string $case): string
    {
        try {
            if (!in_array($case, self::CASES, true)) {
                return '';
            }
            $name = trim((string) preg_replace('/\s+/u', ' ', (string) $name));
            if ('' === $name || !preg_match("/^\\p{L}+(?:[ \\-'’]\\p{L}+)*$/u", $name)) {
                return '';
            }
            $parts = preg_split('/([ \-])/u', $name, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$name];
            $out   = '';
            foreach ($parts as $part) {
                $out .= (' ' === $part || '-' === $part) ? $part : $this->declineWord(self::normalizeCase($part), $case);
            }

            return $out;
        } catch (\Throwable) {
            return '';
        }
    }

    /**
     * @return array<string, string> przypadek => forma
     */
    public function declineAll(?string $name): array
    {
        $out = [];
        foreach (self::CASES as $case) {
            $out[$case] = $this->decline($name, $case);
        }

        return $out;
    }

    public function gender(string $name): string
    {
        $l = mb_strtolower(trim($name));
        if (in_array($l, self::MALE_A, true)) {
            return self::MALE;
        }
        if (str_ends_with($l, 'a') || in_array($l, self::FEMALE_INDECLINABLE, true)) {
            return self::FEMALE;
        }

        return self::MALE;
    }

    private static function normalizeCase(string $w): string
    {
        if ($w === mb_strtoupper($w) || $w === mb_strtolower($w)) {
            return mb_strtoupper(mb_substr($w, 0, 1)).mb_strtolower(mb_substr($w, 1));
        }

        return $w;
    }

    private function declineWord(string $w, string $case): string
    {
        if (self::NOMINATIVE === $case) {
            return $w;
        }
        $l = mb_strtolower($w);
        if (isset($this->exceptions[$l][$case])) {
            $form = $this->exceptions[$l][$case];

            return mb_strtoupper(mb_substr($form, 0, 1)).mb_substr($form, 1);
        }
        $forms = $this->forms($w);

        return $forms[$case] ?? $w;
    }

    /**
     * @return array<string, string>|null null = imię nieodmienne
     */
    private function forms(string $w): ?array
    {
        $l    = mb_strtolower($w);
        $last = mb_substr($l, -1);

        if ('a' === $last && mb_strlen($l) > 1) {
            return $this->aForms($w);
        }
        if (self::FEMALE === $this->gender($w)) {
            return null;
        }
        if ('o' === $last) {
            return $this->fromStem(in_array($l, self::O_EXTENDED, true) ? $w.'n' : mb_substr($w, 0, -1));
        }
        if ('y' === $last || 'i' === $last) {
            if (in_array($l, self::ENGLISH_Y, true)) {
                return $this->apostropheY($w);
            }

            return $this->adjectival($w);
        }
        if ('e' === $last) {
            if (in_array($l, self::SILENT_E, true) || preg_match('/[aeiouy][bcdfgklmnprstvz]e$/u', $l)) {
                return $this->apostropheE($w);
            }

            return $this->adjectival($w);
        }
        if (preg_match('/[aeiouyąęó]$/u', $last)) {
            return null;
        }

        return $this->maleConsonant($w);
    }

    /**
     * Wzorzec żeński na -a (także Kuba, Barnaba).
     *
     * @return array<string, string>
     */
    private function aForms(string $w): array
    {
        $l    = mb_strtolower($w);
        $stem = mb_substr($w, 0, -1);
        $sl   = mb_strtolower($stem);
        $acc  = $stem.'ę';
        $ins  = $stem.'ą';
        $voc  = $stem.'o';

        if (str_ends_with($sl, 'i')) {
            $before = mb_substr($sl, -2, 1);
            $soft   = in_array($before, ['s', 'z', 'c'], true) || ('n' === $before && mb_strlen($l) <= 5);
            if ($soft) {
                return $this->six($stem, $stem, $acc, $ins, $stem, $stem.'u');
            }

            return $this->six($stem.'i', $stem.'i', $acc, $ins, $stem.'i', $voc);
        }
        if (str_ends_with($sl, 'j')) {
            $gdl = preg_match('/[aeiouyó]j$/u', $sl) ? mb_substr($stem, 0, -1).'i' : $stem.'i';

            return $this->six($gdl, $gdl, $acc, $ins, $gdl, $voc);
        }
        if (in_array($l, self::FOREIGN_CA, true)) {
            $base = rtrim($stem, 'cC');

            return $this->six($base.'ki', $stem.'e', $acc, $ins, $stem.'e', $voc);
        }
        if (str_ends_with($sl, 'k')) {
            $dl = mb_substr($stem, 0, -1).'ce';

            return $this->six($stem.'i', $dl, $acc, $ins, $dl, $voc);
        }
        if (str_ends_with($sl, 'g')) {
            $dl = mb_substr($stem, 0, -1).'dze';

            return $this->six($stem.'i', $dl, $acc, $ins, $dl, $voc);
        }
        if (str_ends_with($sl, 'ch')) {
            $dl = mb_substr($stem, 0, -2).'sze';

            return $this->six($stem.'y', $dl, $acc, $ins, $dl, $voc);
        }
        if (str_ends_with($sl, 'l')) {
            return $this->six($stem.'i', $stem.'i', $acc, $ins, $stem.'i', mb_strlen($l) <= 4 ? $stem.'u' : $voc);
        }
        foreach (self::HARDENED as $end) {
            if (str_ends_with($sl, $end)) {
                return $this->six($stem.'y', $stem.'y', $acc, $ins, $stem.'y', $voc);
            }
        }
        if (null !== $dl = self::hardLocative($stem)) {
            return $this->six($stem.'y', $dl, $acc, $ins, $dl, $voc);
        }

        // temat na samogłoskę (Noa → Noi) albo nietypowa spółgłoska
        return $this->six($stem.'i', $stem.'i', $acc, $ins, $stem.'i', $voc);
    }

    /**
     * @return array<string, string>
     */
    private function maleConsonant(string $w): array
    {
        $l = mb_strtolower($w);
        if (str_ends_with($l, 'x')) {
            return $this->fromStem(mb_substr($w, 0, -1).'ks');
        }
        if (in_array($l, self::MOVABLE_ER, true)) {
            return $this->fromStem(mb_substr($w, 0, -2).mb_substr($w, -1));
        }
        if ('paweł' === $l) {
            return $this->fromStem(mb_substr($w, 0, -2).'ł');
        }
        if (str_ends_with($l, 'ek') && mb_strlen($l) > 3) {
            return $this->fromStem(mb_substr($w, 0, -2).'k');
        }

        return $this->fromStem($w);
    }

    /**
     * Odmiana męska od tematu (Piotr, Mark, Brunon, Józi, Aleks).
     *
     * @return array<string, string>
     */
    private function fromStem(string $stem): array
    {
        foreach (self::SOFT_MAP as $from => $to) {
            if (str_ends_with(mb_strtolower($stem), $from)) {
                $stem = mb_substr($stem, 0, -mb_strlen($from)).$to;
                break;
            }
        }
        $sl  = mb_strtolower($stem);
        $gen = $stem.'a';
        $dat = $stem.'owi';

        if (str_ends_with($sl, 'k') || str_ends_with($sl, 'g')) {
            return $this->six($gen, $dat, $gen, $stem.'iem', $stem.'u', $stem.'u');
        }
        if (str_ends_with($sl, 'h') || preg_match('/[jli]$/u', $sl)) {
            return $this->six($gen, $dat, $gen, $stem.'em', $stem.'u', $stem.'u');
        }
        foreach (self::HARDENED as $end) {
            if (str_ends_with($sl, $end)) {
                return $this->six($gen, $dat, $gen, $stem.'em', $stem.'u', $stem.'u');
            }
        }
        if (null !== $loc = self::hardLocative($stem)) {
            return $this->six($gen, $dat, $gen, $stem.'em', $loc, $loc);
        }

        return $this->six($gen, $dat, $gen, $stem.'em', $stem.'u', $stem.'u');
    }

    /**
     * Odmiana przymiotnikowa: Jerzy, Antoni, Dante, Charlie.
     *
     * @return array<string, string>
     */
    private function adjectival(string $w): array
    {
        $last = mb_strtolower(mb_substr($w, -1));
        if ('i' === $last) {
            return $this->six($w.'ego', $w.'emu', $w.'ego', $w.'m', $w.'m', $w);
        }
        $stem = mb_substr($w, 0, -1);
        if ('y' === $last) {
            return $this->six($stem.'ego', $stem.'emu', $stem.'ego', $w.'m', $w.'m', $w);
        }

        return $this->six($stem.'ego', $stem.'emu', $stem.'ego', $stem.'em', $stem.'em', $w);
    }

    /**
     * @return array<string, string>
     */
    private function apostropheY(string $w): array
    {
        $a = self::APOSTROPHE;

        return $this->six($w.$a.'ego', $w.$a.'emu', $w.$a.'ego', $w.'m', $w.'m', $w);
    }

    /**
     * Nieme -e w piśmie: Mike → Mike’a, George → George’a.
     *
     * @return array<string, string>
     */
    private function apostropheE(string $w): array
    {
        $a      = self::APOSTROPHE;
        $before = mb_strtolower(mb_substr($w, -2, 1));
        $ins    = 'k' === $before ? $a.'iem' : $a.'em';
        $loc    = in_array($before, ['k', 'g', 'l'], true) ? $a.'u' : $a.'ie';

        return $this->six($w.$a.'a', $w.$a.'owi', $w.$a.'a', $w.$ins, $w.$loc, $w.$loc);
    }

    private static function hardLocative(string $stem): ?string
    {
        $sl = mb_strtolower($stem);
        foreach (self::HARD_LOCATIVE as $end => $repl) {
            if (str_ends_with($sl, $end)) {
                return mb_substr($stem, 0, -mb_strlen($end)).$repl;
            }
        }

        return null;
    }

    /**
     * @return array<string, string>
     */
    private function six(string $gen, string $dat, string $acc, string $ins, string $loc, string $voc): array
    {
        return [
            self::GENITIVE     => $gen,
            self::DATIVE       => $dat,
            self::ACCUSATIVE   => $acc,
            self::INSTRUMENTAL => $ins,
            self::LOCATIVE     => $loc,
            self::VOCATIVE     => $voc,
        ];
    }
}
