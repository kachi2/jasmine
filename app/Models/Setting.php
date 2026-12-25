<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['logo', 'site_name', 'site_phone', 'site_email', 'site_copyright', 'footer_menu', 'opening_hours', 'facebook', 'twitter', 'linkedIn', 'instagram', 'address', 'about'];

    /**
     * The plain lines of the "about" text, without the company name and the numbered list.
     *
     * @return list<string>
     */
    public function aboutLines(): array
    {
        $name = $this->withoutSpaces((string) $this->site_name);

        return array_values(array_filter(
            $this->splitAbout(),
            fn (string $line) => ! preg_match('/^\d+\./', $line) && $this->withoutSpaces($line) !== $name,
        ));
    }

    /**
     * The numbered list in the "about" text, written as "1. Name — description".
     *
     * @return list<array{name: string, description: string}>
     */
    public function divisions(): array
    {
        $divisions = [];

        foreach ($this->splitAbout() as $line) {
            if (preg_match('/^\d+\.\s*(.+)$/u', $line, $match)) {
                $parts = preg_split('/\s+[—–-]\s+/u', $match[1], 2);
                $divisions[] = ['name' => $parts[0], 'description' => $parts[1] ?? ''];
            }
        }

        return $divisions;
    }

    /**
     * @return list<string>
     */
    private function splitAbout(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->about))));
    }

    private function withoutSpaces(string $text): string
    {
        return strtolower((string) preg_replace('/\s+/', '', $text));
    }
}
