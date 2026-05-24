# EVENTPASS AI
Piattaforma SaaS PHP 8+ per gestione eventi, iscrizioni, QR check-in, sponsor, documenti e dashboard.

## Installazione
1. Copia `.env.example` in `.env`.
2. Configura database MySQL/MariaDB.
3. Esegui `composer install`.
4. Importa `database/schema.sql`.
5. Punta il virtual host su `/public`.

## Account demo
- admin@eventpass.ai / admin123
- organizer@test.com / organizer123
- hostess@test.com / hostess123

## API REST
Implementati endpoint in `/api` (auth, events, participants, qr, checkin, sponsors, documents, dashboard).

## Sicurezza
- Password hash (`password_hash`/`password_verify`)
- PDO prepared statements
- Sessione + CSRF helper
- Sanitizzazione base input/output

## Deploy shared hosting
- cPanel/Aruba/Altervista: carica cartella `eventpass-ai` via FTP.
- Importa SQL da phpMyAdmin.
- Imposta document root su `public` (o usa `index.php` root come redirect).
- Verifica permessi scrittura su `storage` e `assets/uploads`.

## Capacitor readiness
Architettura mobile-first, PWA con manifest e service worker, percorsi web compatibili per wrapper Capacitor.
