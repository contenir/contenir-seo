# Changelog

All notable changes to this project are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the project
adheres to [Semantic Versioning](https://semver.org/).

## [Unreleased]

## [0.12.0] - 2026-12-23

### Added

- `Inspect\HeadReader` and `Inspect\InspectAnswer`: what a rendered page's head tells search engines and sharing sites, and the one JSON answer
  every adapter gives the CMS's SEO check (`status`, `robotsHeader`, and the head's `title`, `description`, `image`,
  `imageAlt`, `canonical`, `robots` and `jsonLd`). They moved here from contenir-seo-mezzio, so the Laminas MVC adapter
  answers the check as the Mezzio one does.

## [0.11.0] - 2026-11-20

### Added

- `Article::$authorUrl` and `$authorProfiles`: the author's own page, such as their website, and their other profiles,
  such as Instagram. The author's `Person` has them as its `url` and `sameAs`, when it has a name.

## [0.10.0] - 2026-11-20

### Added

- `Article::$author`, who wrote the page, by name. Its JSON-LD node, of any type, has an `author`, a `Person` with
  that name, before its `publisher`. An article without one has no `author`, as before.

## [0.9.1] - 2026-11-16

### Fixed

- A page held two `twitter:card` tags when the site had a default share image and the page had none of its own: the
  page's tags wrote `summary` and the head wrote `summary_large_image` with the default image. The head now writes the
  card for every page without an image of its own, `summary_large_image` with the default image and `summary` without
  one, and `contenir-resource` 2.0.0-RC9 no longer writes one for a page without an image. A page with an image has the
  card from its own tags, as before.

## [0.9.0] - 2026-11-06

### Added

- `ContentBlocks`, what a record's Section field gives a page where its own columns give nothing: a description from
  the first text block that has words, and the images of the first media or carousel block. A block switched off is left
  out. A `<seo>` block uses it for a record's description and, through the key `@content.image`, its image, after the
  columns the block names.

## [0.8.0] - 2026-11-06

### Added

- `SeoConfig::$records`, the master switch for what a site's `<seo>` blocks drive (page defaults, per-record
  overrides, the main JSON-LD node, breadcrumb names and sitemap images). It is read from `extensions.seo.records`
  (`SettingKeys::RECORDS`), through the new `$records` argument of `fromSettings()` and `fromCoreSettings()` where the
  settings don't have it, and is off unless a site turns it on.

## [0.7.1] - 2026-11-05

### Added

- A `<seo>` block can read a value from a linked record, as `hero.path`, or `assets[type=hero].path` for the first
  whose `type` column is `hero`. `Sections\LinkedValue` parses these, and `SeoBlock::linked()` lists a block's for the
  site to fill in.

## [0.7.0] - 2026-11-05

### Added

- `Head\PageContext::$pages`: the site's pages' names by path. Given them, a page's breadcrumb trail names each
  step as the site does, and leaves out a step that is no page of the site, as `/project` is where projects at
  `/project/a-house` have no index. Without them, each step is named from its path, as before.

## [0.6.0] - 2026-11-04

### Added

- A page's main JSON-LD node takes any schema.org type its `Head\Article` names. Article, NewsArticle and
  BlogPosting are described as before; any other type, such as WebPage or CreativeWork, by its name, the dates it
  was created and modified, and the website it is part of, with the site's owner as its publisher.

## [0.5.0] - 2026-11-04

### Added

- `Sections\RecordOverrides`: a record's own share title, description, image and alt text, from its advanced
  column's `title`, `description`, `image` and `image_alt`. `MappedPage` carries them as `overrides`; each wins over
  what the page would otherwise show.

## [0.4.0] - 2026-11-04

### Added

- `Sections\SectionMap::fromAdminXml()`: the `<seo type="…">` blocks a site's admin.xml declares inside its
  sections' `<extensions>`, by the record type each names. A block without a type, or a second for a type already
  mapped, is left out and named in `problems`; a file that can't be read maps nothing.
- `Sections\SeoBlock`: the columns each SEO role reads, first non-empty value winning, with the conventions for a
  role a block leaves out (meta_title then title, meta_description then description, the title as the image's alt
  text), the roles a record must fill and the column holding a record's own overrides. `page()` makes a
  `Sections\MappedPage` of a record's row; `columns()` lists everything the block reads.
- `Sections\Overrides`: a record's canonical address, robots directive and schema type from its advanced column's
  JSON.

### Changed

- Requires `ext-dom`.

## [0.3.0] - 2026-10-30

### Added

- `JsonLd\Graph`: a page's structured data gathered as `headMeta()` gathers its tags. The SEO head, other packages
  and the page's template append nodes; the layout writes them once, as one graph in one script element.
- JSON-LD on pages other than the home page: an `Article` (give `PageContext` an `Article`) published by the site's
  owner, and a `BreadcrumbList` from the page's `path`, each step named from its segment and the last from the
  page's title.
- `HtmlRenderer::tags()`: the title and meta tags without the script, for a template that writes its own `Graph`.
- `JsonLd::nodes()`: the home page's nodes, for a `Graph`.

### Changed

- `Head::$jsonLd` is the page's list of JSON-LD nodes, in place of a `JsonLd` or null. `HtmlRenderer::render()`
  writes them as before.

## [0.2.0] - 2026-10-23

### Changed

- `Organisation` holds the `Business` from Office details, read by contenir/contenir-contact, with the logo and
  profiles, in place of its `name` and `type`. Code that built an `Organisation` passes a `Business`, or null.
  contenir/contenir-contact `^0.1` is required.

### Deprecated

- `SettingKeys::ORGANISATION_NAME`, `SettingKeys::ORGANISATION_TYPE` and `OrganisationType`: no longer read; the
  business's name and type are Office details'. They stay for the SEO add-on's settings form until it drops them.

### Added

- The home page's JSON-LD describes the business from Office details: its business type and additional types, legal
  name and ABN, and, at its primary office, its address, telephone, email, ContactPoint, position, opening hours and
  type-specific values, as far as its type takes them. With more than one office shown to search engines, each is
  listed under `location` with an `@id` of its own.

## [0.1.0] - 2026-10-21

### Changed

- The package is named `contenir/contenir-seo`, after its repository, as Contenir's other libraries are. Require it
  as `contenir/contenir-seo`. Namespaces are unchanged.

### Added

- `SeoConfig::fromSettings()`, which reads a site's SEO settings under the keys in `SettingKeys`. Values the CMS
  already had keep their keys (`site.title`, `site.url`, `site.sitemap.enabled`, `google.site_verification`); the
  rest sit under `extensions.seo`. `SeoConfig::fromCoreSettings()` reads only the core keys, for sites without the
  SEO add-on.
- Title templates (`Title\TitleTemplate`): the site's name after, before or left out of each page's title, with a
  chosen separator and an optional home page title.
- Robots directives (`Robots\RobotsDirective`) and robots.txt (`Robots\RobotsTxt`): everything allowed, the site's
  extra rules (`Robots\RobotsRules`, checked line by line), and the sitemap on the configured site URL.
  `/.well-known/` is never blocked.
- Hiding a copy of the site from search engines (`Visibility\Visibility`, SEO-3): Automatic, the default, hides every
  host that isn't the configured site URL's, so a staging or local copy is hidden without anyone saving anything and
  production never is by accident. Without a host to compare, such as in a console script, nothing is hidden.
- Site verification tokens for Google, Bing, Pinterest and Meta (`Verification\*`). A pasted meta tag is reduced to
  its token.
- JSON-LD for the home page (`JsonLd\JsonLd`): the site's owner as an Organization or LocalBusiness, with its logo
  and its profiles from the Social add-on's keys as `sameAs`, and the site as a WebSite it publishes. Handles stored
  before the Social add-on become profile URLs.
- Head tags (`Head\HeadBuilder`, `Head\HtmlRenderer`): the templated title, `og:site_name`, a robots meta tag, the
  verification tags, and the default description and share image (with its alt text and size) for pages without
  their own.
- An XML sitemap (`Sitemap\*`): pages hidden from the menu are listed, chosen workflows and noindex pages are left
  out, only the site's own host is listed, images use Google's image extension, `lastmod` comes from the record, and
  past 50,000 URLs `/sitemap.xml` becomes an index of numbered pages. There is no `changefreq`, `priority` or ping.
