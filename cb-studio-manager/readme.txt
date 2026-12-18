=== CB Studio Manager ===
Version: 1.4.16

NOVITÀ 1.4.16
- Ripristinato il clic sul logo nei progetti aperti tramite la transizione dalla homepage.

NOVITÀ 1.4.15
- Testi ALT per le immagini del portfolio, associati ai rispettivi URL.
- Correzione delle liste di media con URL concatenati.
- Collegamenti e titolo del primo progetto corretti già nel markup iniziale della homepage.

INSTALLAZIONE SICURA (solo /dev/)
1. Installare lo ZIP da Plugin > Aggiungi plugin > Carica plugin. Attivare il plugin.
2. Aprire CB Studio. Il motore è disattivato per impostazione predefinita: non sostituisce gli snippet, non tocca il sito principale, non cancella i progetti.
3. Prima della migrazione, conservare un backup del sito dev. Disattivare (non cancellare) esclusivamente gli snippet WPCode del portfolio: 01 Stile Globale, 02 Homepage, 02 Cursore Stile e Javascript, 04 Navigazione, Scroll Indicator, 06 Film Grain, 07 Portfolio CMS, 08 Portfolio Fields, 09 Project Slider Data, 10 Project Slider. Quindi in CB Studio > Generali attivare il motore e salvare. I post cb_project e i metadati cb_* sono riutilizzati. In caso di problemi, spegnere il motore e riattivare gli snippet precedenti.
4. L'homepage continua a usare il blocco Gutenberg esistente .cb-home con .cb-video, .cb-logo, .cb-contact, .cb-project, .cb-title, .cb-year, .cb-domain e .cb-copyright. Il font Space Grotesk deve restare installato nel tema. Nessun video viene copiato da Cloudflare R2.
5. Anteprima: le modifiche visive sono trasmesse alla pagina incorporata, senza scrivere nel database. Per salvare, usare Salva impostazioni. Esporta JSON / Importa JSON trasferiscono i valori visivi, non i post né le impostazioni di distribuzione. La preview richiede l'accesso amministratore e stesso origin.
6. Aggiornamenti: è predisposta l'integrazione con le release pubbliche GitHub; nessun repository configurato. Creare un repository pubblico controllato dal proprietario, pubblicare tag semver (es. v1.0.1) con asset cb-studio-manager.zip contenente la cartella cb-studio-manager. Inserire proprietario/repository in CB Studio > Aggiornamenti. Abilitare aggiornamenti automatici nella schermata Plugin di WordPress solo per un repository fidato. Non è stato pubblicato alcun repository e il flusso non è stato provato su Aruba. Le impostazioni rimangono nel database durante gli aggiornamenti. Non sono inclusi token o credenziali.

Stato: prima versione, verifiche sintattiche locali; test funzionale su WordPress / Aruba da effettuare. Le impostazioni sono specifiche per homepage e portfolio, non un page builder universale.
