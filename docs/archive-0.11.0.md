# Archivio giuridico — 0.11.0

- Branch wordpress-theme; no deployment. Existing native diritto category URL remains entry point.
- Main query only on diritto category, published public posts, 12 per page. Descendant subject filters include child categories; Solo Diritto excludes descendants. GET filters combine text, topic, type, publication year and date order. No JS or extra plugin except existing optional editorial taxonomy. No database writes; no actual post content in repository.
- Filtered URLs noindex via wp_robots; unfiltered archive and original post URLs unchanged. Existing staging indexing protection must remain on. Filtered URL canonical/pagination behavior requires live verification.
- Release gate: staging backup after classification; install ZIP only on nuovo.sdanganelli.it, keep plugin active; verify no filter => 710 (if no password-protected posts), appalti 166, Solo Diritto 26, non classificata 3, combined searches, invalid query array, no results, page 2 preserving filters, chronological order, mobile widths 320/390, keyboard, historical article link and PDF, other pages and native category/tag/search archives. Review actual year labels. Do not claim WCAG or SEO certification. Rollback by reinstalling v0.10.0; taxonomy plugin remains active.
- Separate wins and massime/note pages deferred. Legal editorial audit and backup restore test remain open.
