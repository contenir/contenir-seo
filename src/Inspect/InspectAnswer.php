<?php

declare(strict_types=1);

namespace Contenir\Seo\Inspect;

/**
 * The answer a site gives the CMS's SEO check: what a record's page tells search engines and sharing sites, as JSON.
 *
 * Every adapter answers with this one shape, whatever renders the page, so the check reads every site alike: the
 * page's status, the X-Robots-Tag header it is sent with, and its head as {@see HeadReader} reads it.
 */
final class InspectAnswer
{
    /**
     * @return array{
     *     status: int,
     *     robotsHeader: ?string,
     *     title: ?string,
     *     description: ?string,
     *     image: ?string,
     *     imageAlt: ?string,
     *     canonical: ?string,
     *     robots: ?string,
     *     jsonLd: list<array<array-key, mixed>>
     * }
     */
    public static function of(int $status, ?string $robotsHeader, string $html): array
    {
        return ['status' => $status, 'robotsHeader' => $robotsHeader, ...HeadReader::read($html)];
    }
}
