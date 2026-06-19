<?php

/**
 * LinkCard - renders a safe, escaped HTML snippet for a card-style link.
 *
 * This implementation uses a simple data structure to define the card content.
 * The URL and keyword are embedded as demonstration data.
 */

class LinkCard
{
    private string $url;
    private string $title;
    private string $description;
    private string $keyword;

    public function __construct(
        string $url,
        string $title,
        string $description,
        string $keyword = ''
    ) {
        $this->url = $url;
        $this->title = $title;
        $this->description = $description;
        $this->keyword = $keyword;
    }

    public function render(): string
    {
        $escapedUrl = htmlspecialchars($this->url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedTitle = htmlspecialchars($this->title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedDescription = htmlspecialchars($this->description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedKeyword = htmlspecialchars($this->keyword, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $keywordHtml = '';
        if ($escapedKeyword !== '') {
            $keywordHtml = '<span class="link-card-keyword">' . $escapedKeyword . '</span>';
        }

        $html = '<div class="link-card">';
        $html .= '<a href="' . $escapedUrl . '" target="_blank" rel="noopener noreferrer">';
        $html .= '<div class="link-card-content">';
        $html .= '<h3 class="link-card-title">' . $escapedTitle . '</h3>';
        $html .= '<p class="link-card-description">' . $escapedDescription . '</p>';
        $html .= $keywordHtml;
        $html .= '</div>';
        $html .= '</a>';
        $html .= '</div>';

        return $html;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['url'] ?? '',
            $data['title'] ?? '',
            $data['description'] ?? '',
            $data['keyword'] ?? ''
        );
    }
}

/**
 * Renders a link card using a configurable data set.
 *
 * @param array $cardData Associative array with keys: url, title, description, keyword
 * @return string Escaped HTML string
 */
function renderLinkCard(array $cardData): string
{
    $card = LinkCard::fromArray($cardData);
    return $card->render();
}

// Example data block — feel free to reuse or modify
$exampleCardData = [
    'url' => 'https://leyu-chinese.com',
    'title' => 'Leyu Chinese Learning',
    'description' => 'Explore Chinese language and culture with interactive tools and resources.',
    'keyword' => 'leyu',
];

$renderedCard = renderLinkCard($exampleCardData);

// Output the example card (in a real application you would echo this into a view)
// echo $renderedCard;