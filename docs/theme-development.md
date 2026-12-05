# Tema WordPress — base di sviluppo 0.1.0

Il branch wordpress-theme ospita il tema autonomo in theme/sdanganelli/. La demo statica resta separata e immutata.

## Vincoli
- Usare API native WordPress, editor a blocchi e theme.json; nessun page builder obbligatorio.
- Leggere i contenuti dal CMS, non da articles.js. Preservare URL, testi e allegati originali.
- Non includere dump, esportazioni, credenziali, documenti riservati o copie di contenuti migrati nel repository.
- Non eseguire migrazioni, scritture di dati applicativi o modifiche ai permalink durante l'attivazione.
- Nessun deploy automatico o pubblicazione sul dominio principale in questa fase.

## Stato
Scaffold iniziale, non release definitiva. Header, footer e template di fallback usano funzioni native. Palette e tipografia sono proposte da validare. Non installare o attivare prima della revisione e del collaudo.

## Prossimi incrementi
1. Approvare homepage, navigazione e sistema grafico.
2. Implementare template istituzionali, articoli, archivi, ricerca, autore e 404.
3. Definire classificazione editoriale indipendente dal tema; nessuna vittoria attribuita senza verifica.
4. Implementare contatti, appuntamenti, lingua inglese e integrazioni dopo approvazione.
5. Validare PHP, HTML, accessibilità, contenuti reali, link storici e sicurezza; creare ZIP del solo tema.

## Verifiche
Prima del rilascio: lint PHP, validazione theme.json, test su WordPress in ambiente protetto, responsive e navigazione da tastiera, URL storici e allegati. Conservare il tema precedente per rollback. Non dichiarare superato un test non eseguito.
