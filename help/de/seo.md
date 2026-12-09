---
title: SEO
---
**SEO** zeigt, was Suchmaschinen von jeder Seite sehen: den Titel in
den Suchergebnissen und die Beschreibung. Seiten mit Hinweisen stehen
oben.

## Titel und Beschreibung

Der Titel in Suchergebnissen besteht aus dem Titel der Seite und dem
Namen der Website. Ab etwa 60 Zeichen schneiden Suchmaschinen ihn ab.
Willst Du ihn selbst wählen, z. B. mit einem Suchbegriff, schreib ihn in
den Einstellungen der Seite unter **Titel für Suchmaschinen**. Er
ersetzt dann den ganzen Titel, auch beim Teilen, schreib also den Namen
der Website dazu, wenn Du ihn willst.

Die Beschreibung ist der kurze Text darunter. Du schreibst sie in den
Einstellungen der Seite unter **Beschreibung für Suchmaschinen**. Am
besten passen 50 bis 160 Zeichen. Ohne Beschreibung zeigen
Suchmaschinen irgendeinen Text der Seite. Jede Seite sollte einen
eigenen Titel und eine eigene Beschreibung haben.

Wie jede Änderung an einer Seite geht eine neue Beschreibung online,
wenn Du die Seite veröffentlichst.

## Hinweise

- **Warnung:** lohnt sich zu beheben, z. B. eine fehlende Beschreibung
  oder derselbe Titel wie auf einer anderen Seite.
- **Hinweis:** gut zu wissen, z. B. eine etwas lange Beschreibung oder
  eine Seite, die von Suchmaschinen ausgenommen ist.

## Die Firma

Unter Einstellungen sagt „Firma“ Suchmaschinen, wer hinter der Website
steht: der Typ, z. B. `LocalBusiness` oder genauer
`ProfessionalService`, Adresse, Telefon, Öffnungszeiten und Profile.
Die Startseite trägt diese Angaben dann für Suchmaschinen. Öffnungszeiten
schreibst Du als Tage und Zeiten getrennt durch Semikolon, z. B.
`Mo-Fr 09:00-12:00, 14:00-17:00; Sa 10:00-13:00`. Ohne Laufkundschaft lässt Du die Öffnungszeiten leer und nennst unter
„Einzugsgebiet“ die Orte, in denen Du tätig bist, z. B.
`Meppen, Lingen, Emsland`. Ohne Typ steht nichts zur Firma auf der Seite.

## llms.txt

Sprachmodelle wie ChatGPT oder Claude lesen `/llms.txt`, um die
Website schnell kennenzulernen. Ohne Dein Zutun macht die Website sie
aus den veröffentlichten Seiten: ihr Name, die Beschreibung der
Startseite und jede Seite mit ihrer Beschreibung. Unter
**SEO → llms.txt** schreibst Du einen eigenen Text in Markdown, z. B.
was der Betrieb anbietet und welche Seiten am wichtigsten sind. Ein
leeres Feld bringt die aus den Seiten gemachte Datei zurück. Eine
Änderung geht beim Speichern online.

Eine Sprache mit eigener Domain hat eine eigene Datei.

## Was von selbst passiert

Die Website listet jede veröffentlichte Seite für Suchmaschinen unter
`/sitemap.xml` auf, in jeder Sprache, und verweist in `/robots.txt`
darauf. Gesperrte und von Suchmaschinen ausgenommene
Seiten fehlen dort.

Teilt jemand eine Seite, zeigen Netzwerke ihren Titel, ihre
Beschreibung und das erste Bild der Seite, bei einem News-Artikel
dessen Bild.
