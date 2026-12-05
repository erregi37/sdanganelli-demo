# Editorial collections v0.12.0 — 2026-12-05

Base: v0.11.0 d308dafa4b723824c0b5582809ee082ee056d508; user confirmed 10/10 archive checks.
Two assignable WordPress page templates, no DB writes, no automatic page creation.
- Massime e note a sentenza: only explicit massime or note-a-sentenza terms, expected 8 based on completed classification, not all general jurisprudence. General archive stays independently available from home and menu. Future assignments appear automatically.
- Sentenze e vittorie dello Studio: only published, non-password-protected posts in diritto tree with explicitly assigned vittorie-dello-studio tag. No automatic claims or new tag assignments. Keep page draft until client confirms selection; verify publication rights, anonymization and professional communication before making public.
- Both use existing post cards, 12 posts/page and stable chronological order. Missing taxonomy or tag fails closed. No DB updates. No external service.
- Staging only: backup; install ZIP; create pages as drafts first, assign templates and preview; notes expected 8, wins empty. Publish notes on protected staging only after preview; homepage Customizer maps sd_home_archive_page to notes, sd_home_cases_page left empty until verified wins. Existing archive retains its original menu link. Add notes menu item only after review. Do not publish wins or add to navigation before selection.
- Test missing plugin, empty collections, existing permalink, published/password exclusion, mobile, keyboard, pagination after >12 posts, homepage links, previous archive filters. No compliance certification. Rollback: reinstall v0.11.0 and revert page template/menu settings if necessary. Restore test and legal review remain open.
