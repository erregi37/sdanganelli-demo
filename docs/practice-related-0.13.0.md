# Practice-related publications v0.13.0

Base v0.12.0 ceab9e69b037738d1d7505804901a9c89fe38793. User approved related publications and confirmed client only needs full legal archive and wins section. Wins page remains draft. No activation of separate notes page.

Mapping existing pages beneath le-attivita:
- diritto-amministrativo -> diritto-amministrativo (includes descendants)
- appalti-pubblici -> appalti-pubblici
- urbanistica-edilizia -> urbanistica-edilizia
- concorsi-pubblici -> concorsi-pubblici
- pubblico-impiego -> pubblico-impiego
- diritto-del-lavoro -> diritto-del-lavoro (includes descendants)
- contenzioso-lavoro -> diritto-del-lavoro (broader scope, explicitly labeled; no dedicated litigation category)
- ricorsi-tar-consiglio-stato -> giustizia-amministrativa (broader scope, explicitly labeled)

Three most recent published, non-password-protected posts in matching category tree and legal archive; stable date/ID sort. No excerpt, no duplicated body, no database writes, no external calls, no postdata mutation. The archive link uses the v0.11.0 validated sd_materia GET parameter. Missing parent, mapping, category or posts: no block. No effect on other templates. Existing v0.12.0 unused notes template left inactive.

Test gate: backup staging; install ZIP only on nuovo.sdanganelli.it; inspect all eight pages and click corresponding filtered archive link; confirm cards correspond to expected matter, no fake wins, max three posts, article permalinks, mobile/keyboard, homepage and archive regression. Verify no public launch and wins draft. Rollback by reinstalling v0.12.0. Backup restore and full legal/media/accessibility/SEO review remain open.
