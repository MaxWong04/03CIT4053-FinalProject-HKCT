<?php
/* =========================================================================
   Group Number: Group 7
   Group Members: S24810493 WONG Lai Man (Max), YULIN LIAO, JIEYI WANG
   Date: 2026-11-27
   Assignment Title: Final Project Part II - HKCS Dynamic Website (PHP + XML)
   File Description: XML data-access helpers shared by every page.
                     All reads/writes of data/*.xml go through this file so the
                     SimpleXML logic is never copy-pasted into individual pages.
   ========================================================================= */

require_once __DIR__ . '/config.php';

/**
 * Build the absolute path of a data file inside data/.
 *
 * Input : $file - file name only, e.g. 'events.xml'
 * Output: string - absolute path
 */
function xml_path(string $file): string
{
    // basename() blocks values such as '../config.php' from escaping data/
    return DATA_DIR . '/' . basename($file);
}

/**
 * Open an XML data file and return its root SimpleXMLElement.
 * If the file does not exist yet, a minimal well-formed document is created.
 *
 * Input : $file - file name in data/; $root - root element name used when creating
 * Output: SimpleXMLElement
 */
function xml_load(string $file, string $root = 'records'): SimpleXMLElement
{
    $path = xml_path($file);
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0775, true);
    }
    if (!file_exists($path)) {
        file_put_contents(
            $path,
            "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<{$root}></{$root}>\n",
            LOCK_EX
        );
    }
    $xml = simplexml_load_file($path, 'SimpleXMLElement', LIBXML_NOCDATA);
    if ($xml === false) {
        // A malformed file must not take the whole site down.
        $xml = simplexml_load_string("<?xml version=\"1.0\" encoding=\"UTF-8\"?><{$root}></{$root}>");
    }
    return $xml;
}

/**
 * Write a SimpleXMLElement back to disk with an exclusive lock, pretty printed.
 *
 * Input : $xml - the document; $file - target file in data/
 * Output: bool - true on success
 */
function xml_save(SimpleXMLElement $xml, string $file): bool
{
    $path  = xml_path($file);
    $dom   = new DOMDocument('1.0', 'UTF-8');
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $dom->loadXML($xml->asXML());

    $handle = fopen($path, 'c');
    if ($handle === false) {
        return false;
    }
    flock($handle, LOCK_EX);        // two simultaneous requests must not interleave
    ftruncate($handle, 0);
    fwrite($handle, $dom->saveXML());
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);
    return true;
}

/**
 * Escape a value so that it is safe both as XML text and as HTML output.
 *
 * Input : $value - raw user input
 * Output: string - trimmed, escaped text ('&', '<', '>', quotes are encoded)
 */
function x_clean($value): string
{
    return htmlspecialchars(trim((string)$value), ENT_QUOTES | ENT_XML1, 'UTF-8');
}

/**
 * Read a node's text safely (missing node yields an empty string).
 */
function x_text($node, string $child = ''): string
{
    if ($node === null) {
        return '';
    }
    $target = $child === '' ? $node : ($node->{$child} ?? null);
    return $target === null ? '' : trim((string)$target);
}

/**
 * Return the next integer id for a child tag (1 when the document is empty).
 *
 * Input : $xml - document; $tag - record tag, e.g. 'event'
 * Output: int
 */
function xml_next_id(SimpleXMLElement $xml, string $tag): int
{
    $max = 0;
    foreach ($xml->{$tag} as $node) {
        $id = (int)$node->id;
        if ($id > $max) {
            $max = $id;
        }
    }
    return $max + 1;
}

/**
 * Convert an <event> node into the associative array shape used by the views.
 * Keeping this mapping in one place means the HTML never touches SimpleXML.
 *
 * Input : $node - SimpleXMLElement of one <event>
 * Output: array
 */
function xml_event_to_array(SimpleXMLElement $node): array
{
    return [
        'id'       => (int)$node->id,
        'badge'    => x_text($node, 'badge'),
        'category' => x_text($node, 'category'),
        'title'    => x_text($node, 'title'),
        'date'     => x_text($node, 'date'),
        'venue'    => x_text($node, 'venue'),
        'cpd'      => x_text($node, 'cpd'),
        'fee'      => x_text($node, 'fee'),
        'image'    => x_text($node, 'image'),
        'desc'     => x_text($node, 'desc'),
        'link'     => 'event-detail.php?id=' . (int)$node->id,
    ];
}
