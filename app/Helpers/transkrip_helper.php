<?php
//transkrip_helper
// Daftarkan helper ini di autoload (agar bisa langsung dipakai di mana pun):
// app/Config/Autoload.php:

if (!function_exists('formatTranskrip')) {
    function formatTranskrip($text)
    {
        $kalimat = preg_split('/(?<=\.)\s+/', trim($text));
        return '<p>' . implode('</p><p>', array_map('trim', $kalimat)) . '</p>';
    }
}

if (!function_exists('formatTranskripWithTime')) {
    function formatTranskripWithTime(array $segments)
    {
        $output = '';
        foreach ($segments as $seg) {
            $start = gmdate("i:s", intval($seg['start']));
            $text = trim($seg['text']);
            $output .= "<p><strong>[$start]</strong> $text</p>";
        }
        return $output;
    }
}
