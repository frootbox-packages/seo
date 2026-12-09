# frootbox/seo

SEO for the [Frootbox CMS](https://github.com/Frootbox/frootbox):

- `/sitemap.xml` with every published address in every language, with
  `hreflang` alternates, without locked pages and pages excluded from
  search engines
- `/robots.txt` that points to the sitemap
- `/llms.txt` for language models after [llmstxt.org](https://llmstxt.org),
  written in the backend (action `frootbox/seo/llms.update`) or made from
  the published pages: the name of the website, the description of the
  start page and every page with its description, one file per address
- Open Graph and Twitter card tags, with the first image of the page or
  the image of an object such as a news article
- Structured data as JSON-LD: `WebSite` on the start page,
  `BreadcrumbList` on the others, and the company on the start page
  once the settings "Company" (`frootbox/seo.organization`) name a
  type of schema.org such as `LocalBusiness`: name, address, phone,
  email, service area, opening hours in the short form (`Mo-Fr 09:00-17:00; Sa
  10:00-13:00`), coordinates, logo, profiles and price range
- The query `frootbox/seo/page.check` and the screen "SEO" in the backend
  with hints for each page: title and description missing, too short,
  too long or the same as on another page

The description of a page and its own title for search engines
(`seoTitle`, which replaces the whole `<title>`) belong to the core, so
they can be written without this module.

MIT licensed.

## Source and issues

This package is developed in the [Frootbox monorepo](https://github.com/Frootbox/frootbox)
and mirrored here read-only. Questions, bugs and ideas go there, see the
[documentation](https://github.com/Frootbox/frootbox/tree/main/documentation).
