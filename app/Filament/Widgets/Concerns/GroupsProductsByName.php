<?php

namespace App\Filament\Widgets\Concerns;

use Illuminate\Support\Str;

trait GroupsProductsByName
{
    /**
     * @return array<int, string>
     */
    protected function chartColors(int $count): array
    {
        $colors = [
            '#059669',
            '#16a34a',
            '#84cc16',
            '#f59e0b',
            '#dc2626',
            '#0284c7',
            '#7c3aed',
            '#475569',
        ];

        return array_slice(array_pad($colors, $count, '#059669'), 0, $count);
    }

    protected function commodityForProductName(string $productName): string
    {
        return $this->matchProductGroup($productName, [
            'Padi' => ['padi', 'beras', 'gabah'],
            'Jagung' => ['jagung'],
            'Cabai' => ['cabai', 'cabe', 'lombok'],
            'Tomat' => ['tomat'],
            'Bawang' => ['bawang'],
            'Kentang' => ['kentang'],
            'Wortel' => ['wortel'],
            'Sawi' => ['sawi', 'pakcoy', 'pokcoy'],
            'Bayam' => ['bayam'],
            'Kangkung' => ['kangkung'],
            'Kedelai' => ['kedelai'],
            'Kacang' => ['kacang'],
            'Singkong' => ['singkong', 'ubi kayu'],
            'Ubi' => ['ubi'],
            'Pisang' => ['pisang'],
            'Jeruk' => ['jeruk'],
            'Mangga' => ['mangga'],
            'Kopi' => ['kopi'],
            'Kakao' => ['kakao', 'cokelat'],
            'Kelapa' => ['kelapa'],
        ]);
    }

    protected function categoryForProductName(string $productName): string
    {
        return $this->matchProductGroup($productName, [
            'Sayur' => ['cabai', 'cabe', 'lombok', 'tomat', 'sawi', 'pakcoy', 'pokcoy', 'bayam', 'kangkung', 'wortel', 'kentang', 'bawang'],
            'Buah' => ['pisang', 'jeruk', 'mangga', 'apel', 'semangka', 'melon', 'pepaya', 'alpukat'],
            'Biji-bijian' => ['padi', 'beras', 'gabah', 'jagung', 'kedelai', 'kacang'],
            'Umbi' => ['singkong', 'ubi', 'talas'],
            'Rempah' => ['jahe', 'kunyit', 'lengkuas', 'serai', 'ketumbar', 'lada'],
            'Perkebunan' => ['kopi', 'kakao', 'cokelat', 'kelapa', 'teh'],
        ]);
    }

    /**
     * @param  array<string, array<int, string>>  $groups
     */
    private function matchProductGroup(string $productName, array $groups): string
    {
        $normalizedProductName = Str::ascii(Str::lower($productName));

        foreach ($groups as $label => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($normalizedProductName, Str::ascii(Str::lower($keyword)))) {
                    return $label;
                }
            }
        }

        return 'Lainnya';
    }
}
