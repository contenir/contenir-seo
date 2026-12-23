<?php

declare(strict_types=1);

namespace Contenir\Seo\Tests\Unit\Inspect;

use Contenir\Seo\Inspect\InspectAnswer;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class InspectAnswerTest extends TestCase
{
    #[Test]
    public function answersWithTheStatusTheRobotsHeaderAndThePagesHead(): void
    {
        static::assertSame(
            [
                'status'       => 200,
                'robotsHeader' => 'noindex, follow',
                'title'        => 'House',
                'description'  => 'A house by the sea.',
                'image'        => null,
                'imageAlt'     => null,
                'canonical'    => 'https://site.test/house',
                'robots'       => null,
                'jsonLd'       => [['@type' => 'Organization']],
            ],
            InspectAnswer::of(
                200,
                'noindex, follow',
                '<html><head><title>House</title><meta name="description" content="A house by the sea.">'
                    . '<link rel="canonical" href="https://site.test/house">'
                    . '<script type="application/ld+json">{"@type":"Organization"}</script></head></html>',
            ),
        );
    }

    #[Test]
    public function aPageSentWithoutARobotsHeaderHasNone(): void
    {
        static::assertNull(InspectAnswer::of(404, null, '')['robotsHeader']);
    }
}
