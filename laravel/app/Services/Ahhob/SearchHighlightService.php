<?php

namespace App\Services\Ahhob;

class SearchHighlightService
{
    private string $highlightTag = 'mark';
    private string $highlightClass = 'search-highlight';

    public function highlight(string $text, string $query, int $contextLength = 150): string
    {
        if (empty($query) || empty($text)) {
            return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        }

        $keywords = $this->extractKeywords($query);
        if (empty($keywords)) {
            return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        }

        $bestMatch = $this->findBestMatch($text, $keywords, $contextLength);
        return $this->applyHighlight($bestMatch, $keywords);
    }

    public function highlightTitle(string $title, string $query): string
    {
        if (empty($query) || empty($title)) {
            return htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        }

        $keywords = $this->extractKeywords($query);
        if (empty($keywords)) {
            return htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        }

        return $this->applyHighlight($title, $keywords);
    }

    public function generateSummary(string $text, string $query, int $length = 200): string
    {
        if (empty($query) || empty($text)) {
            return $this->truncateText($text, $length);
        }

        $keywords = $this->extractKeywords($query);
        if (empty($keywords)) {
            return $this->truncateText($text, $length);
        }

        $bestMatch = $this->findBestMatch($text, $keywords, $length);
        $highlighted = $this->applyHighlight($bestMatch, $keywords);

        if (strlen(strip_tags($highlighted)) > $length) {
            $highlighted .= '...';
        }

        return $highlighted;
    }

    private function extractKeywords(string $query): array
    {
        $query = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $query);
        $words = preg_split('/\s+/', trim($query), -1, PREG_SPLIT_NO_EMPTY);

        $keywords = array_filter($words, function($word) {
            return mb_strlen($word, 'UTF-8') >= 2;
        });

        $keywords = array_unique($keywords);
        usort($keywords, function($a, $b) {
            return mb_strlen($b, 'UTF-8') - mb_strlen($a, 'UTF-8');
        });

        return array_values($keywords);
    }

    private function findBestMatch(string $text, array $keywords, int $contextLength): string
    {
        if (empty($keywords)) {
            return $this->truncateText($text, $contextLength);
        }

        $bestScore = 0;
        $bestMatch = '';

        foreach ($keywords as $keyword) {
            $position = mb_stripos($text, $keyword, 0, 'UTF-8');
            if ($position !== false) {
                $windowStart = max(0, $position - $contextLength / 2);
                $windowText = mb_substr($text, $windowStart, $contextLength, 'UTF-8');
                $score = $this->calculateMatchScore($windowText, $keywords);

                if ($score > $bestScore) {
                    $bestScore = $score;
                    $bestMatch = $windowText;
                }
            }
        }

        return empty($bestMatch) ? $this->truncateText($text, $contextLength) : $bestMatch;
    }

    private function calculateMatchScore(string $text, array $keywords): int
    {
        $score = 0;
        foreach ($keywords as $keyword) {
            $matches = mb_substr_count(mb_strtolower($text, 'UTF-8'), mb_strtolower($keyword, 'UTF-8'), 'UTF-8');
            $score += $matches * mb_strlen($keyword, 'UTF-8');
        }
        return $score;
    }

    private function applyHighlight(string $text, array $keywords): string
    {
        $escapedText = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

        foreach ($keywords as $keyword) {
            $escapedKeyword = preg_quote($keyword, '/');
            $pattern = '/(' . $escapedKeyword . ')/iu';
            $replacement = '<' . $this->highlightTag . ' class="' . $this->highlightClass . '">$1</' . $this->highlightTag . '>';
            $escapedText = preg_replace($pattern, $replacement, $escapedText);
        }

        return $escapedText;
    }

    private function truncateText(string $text, int $length): string
    {
        if (mb_strlen($text, 'UTF-8') <= $length) {
            return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        }

        $truncated = mb_substr($text, 0, $length, 'UTF-8');
        $lastSpace = mb_strrpos($truncated, ' ', 0, 'UTF-8');

        if ($lastSpace !== false && $lastSpace > $length * 0.8) {
            $truncated = mb_substr($truncated, 0, $lastSpace, 'UTF-8');
        }

        return htmlspecialchars($truncated, ENT_QUOTES, 'UTF-8') . '...';
    }
}