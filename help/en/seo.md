---
title: SEO
about: [screen:frootbox.seo.seo]
permission: frootbox/seo/page.check
order: 70
---
**SEO** shows what search engines see of each page: its title in the
search results and its description. Pages with hints come first.

## Title and description

The title in search results is the title of the page and the name of
the website. From about 60 characters, search engines cut it. To choose
it yourself, e.g. with a search term, write it in the settings of the
page under **Title for search engines**. It then replaces the whole
title, also when sharing, so add the name of the website if you want it.

The description is the short text below it. Write it in the settings
of the page, under **Description for search engines**. 50 to 160
characters fit best. Without one, search engines show some text of the
page. Every page should have its own title and description.

Like every change to a page, a new description goes online when you
publish the page.

## Hints

- **Warning:** worth fixing, e.g. a missing description or the same
  title as another page.
- **Notice:** good to know, e.g. a description that is a bit long, or
  a page that is excluded from search engines.

## The company

Under Settings, "Company" tells search engines who is behind the
website: the type of the company, e.g. `LocalBusiness` or the more
exact `ProfessionalService`, its address, phone, opening hours and
profiles. The start page then carries these details for search
engines. Write opening hours as days and times separated by
semicolons, e.g. `Mo-Fr 09:00-12:00, 14:00-17:00; Sa 10:00-13:00`.
Without walk-in customers leave the opening hours empty and name the
places you work in under "Service area", e.g. `Meppen, Lingen, Emsland`.
Without a type nothing is said about the company.

## llms.txt

Language models such as ChatGPT or Claude read `/llms.txt` to learn
about the website quickly. Without you doing anything, the website makes
it from the published pages: its name, the description of the start
page and every page with its description. Under **SEO → llms.txt** you
write your own text in Markdown, e.g. what the business offers and
which pages matter most. An empty field brings back the file made from
the pages. A change goes online as soon as you save.

A language with a domain of its own has its own file.

## What happens by itself

The website lists every published page for search engines at
`/sitemap.xml`, in every language, and points to it in `/robots.txt`. Locked pages and pages excluded from search engines are
left out.

When someone shares a page, networks show its title, its description
and the first image on the page; for a news article its image.
