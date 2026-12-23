
# Die Ewigen 2.0 Source Code

Das www.die-ewigen.com Github Repo ist unter https://github.com/dieewigen zu finden.


## Softwarevorraussetzungen 
      Webserver, PHP, MySQL/MariaDB
      alles direkt zusammen installierbar z.B. via     XAMPP(https://www.apachefriends.org/de/index.html)


## Erste Schritte zum Start

### Datenbank aufsetzen 
Voraussetzung: MySQL / MariaDB Datenbanksystem installiert

	- Schritt 1: Datenbank erstellen (eine pro Server) z.B. tde
	- Schritt 2: Datenbankschema / Datenbank durch die.sql files unter https://github.com/dieewigen/de_2.0/tree/master/database erstellen.
	- Schritt 3: de.sql Datei für die Hauptspieldatenbank verwenden

### Parameter setzen und DBs verlinken

Extrem viele der Spiel-Parameter können in den files in https://github.com/dieewigen/de_2.0/tree/master/inc gesetzt werden.

Insbesondere für für eine laufenden Server ist es aber wichtig die Datenbank Zugangsdaten und Adressen zu setzen dies ist in inc/env.inc.php zu machen, eine Beispieldatei findet man unter inc/env.inc.sample.php.


### Generiere Accounts
Im Ordner ki ist das Script: generiereaccounts.php Dort die Anzahl von NPC 1 festlegen, die in Sektor 2 landen sollen. Wichtig ist dabei, dass in der sv.inc.php der Wert $sv_maxsystem groß genug ist um alle Aliens in Sektor 2 unterbringen zu können, sonst landet er in einer Endlosschleife.

### Tickscripts starten
Die Ticks werden über cronjobs gesteuert, die jede Minute die shell scripts (.sh files) in https://github.com/dieewigen/de_2.0/tree/master/tickler/ aufrufen
 
Müssen die cronjobs entsprechend den Ticks getimed werden?
( DE Isso: früher ja, inzwischen einfach minütlich aufrufen und in inc/sv.inc.php die Zeiten setzen)




## Docker Setup

Alternativ zur manuellen Installation läuft jeder Server als Docker-Compose-Projekt (PHP-FPM 8.4 mit nginx fast-cgi, MariaDB, Cronjobs für die Ticks). Die Projekte liegen in `docker/sde`, `docker/rde` und `docker/xde`.

Voraussetzung: Docker mit Docker Compose.

### Schritt 1: Netzwerk anlegen (einmalig)
```bash
docker network create app-network
```

### Schritt 2: Konfiguration anlegen
Die Dateien `.env` (Datenbank-Zugang) und `.web.env` (Umgebungsvariablen des Spiels) sind geheim, stehen in der `.gitignore` und sind nicht im Repository. Als Vorlage dienen die Sample-Dateien im jeweiligen Ordner:
```bash
cd docker/sde
cp .env.sample .env
cp .web.env.sample .web.env
```
Danach die Werte in beiden Dateien setzen. Die Zugangsdaten müssen in `.env` und `.web.env` zusammenpassen. Leere Werte in `.web.env` lassen den Default aus `html/inc/env.inc.php` bzw. `html/inc/sv.inc.php` gelten.

### Schritt 3: Composer-Abhängigkeiten installieren
```bash
cd html
composer install
```

### Schritt 4: Container bauen und starten
```bash
cd docker/sde
docker compose up -d --build
```
Der Server ist danach unter `http://localhost:9081` erreichbar (Port siehe `docker-compose.yaml` des Servers). Die Datenbank ist nur lokal über `127.0.0.1:3311` erreichbar.

### Öffentlicher Zugriff (Reverse Proxy / SSL)
Ein Loadbalancer bzw. Reverse Proxy für den öffentlichen Zugriff mit SSL-Terminierung ist nicht enthalten und muss separat eingerichtet werden. Ohne ihn ist der Server nur über den lokalen Port erreichbar (z. B. `http://localhost:9081`).

In der `.web.env` sollte `SV_SERVER_URL` auf die öffentliche HTTPS-Adresse des Servers zeigen (z. B. `https://sde.die-ewigen.com`).

### Schritt 5: Datenbank einspielen
`database/de.sql` und danach die Dateien aus `database/updates/` in den Datenbank-Container importieren (Werte aus `.env`):
```bash
docker exec -i sde_database_server mariadb -u root -p<DB_ROOT_PASSWORD> <DB_NAME> < database/de.sql
```

### Schritt 6: NPC-Accounts generieren
```bash
docker exec sde_php_app php ki/generiereaccounts.php
```

## Schritt 7: Botschutz einrichten
Wähle 1-10 Schriftarten aus und kopiere sie mit einer leeren index.html nach `html/fonts/`. Die Schriftarten müssen TrueType (`.ttf`) sein.

### Ticks
Im Web-Container laufen die Cronjobs (`docker/<server>/crontab`) und rufen minütlich die Tickscripts auf. 
Die logs liegen im container unter `/var/log/`.

### Nützliche Befehle
```bash
docker compose logs -f          # Logs ansehen
docker compose down             # Container stoppen, MariaDB-Datenbank und Webserver fahren runter, Daten bleiben erhalten
docker compose up -d --build  # Container neu bauen und starten, aktualisiert mariaDB-Image und php-Image, Datenbank bleibt erhalten
docker exec -it sde_php_app bash  # Shell im Web-Container öffnen
docker exec -it sde_database_server mariadb -u root -p<DB_ROOT_PASSWORD <DB_NAME>  # MySQL/MariaDB-Shell im DB-Container öffnen
docker exec -it sde_php_app php tickler/kt_tick.php  # Kampf-Tick manuell ausführen
docker exec -it sde_php_app php tickler/wt_tick.php  # War-Tick manuell ausführen
docker exec -it sde_php_app php tickler/cronjob.php  # Alle Cronjobs manuell ausführen

# docker compose down -v          # Container stoppen und Datenbank löschen, Daten wipe !!!
```

### Weitere Server
`rde` und `xde` werden genauso gestartet, jeweils im eigenen Ordner mit eigener `.env` und `.web.env`. Die Container heißen `<server>_php_app` und `<server>_database_server`.
Um separate Serverversionen zu betreiben, muss das Repository mehrfach geklont werden, z. B. in `de_2.0_sde`, `de_2.0_rde`, `de_2.0_xde`.
Bei gleichen Serverversionen, kann das Repository einmal geklont werden und die Docker-Container in verschiedenen Ordnern gestartet werden, z. B. `docker/sde`, `docker/rde`, `docker/xde`.

Jeder Server muss mit der beschriebenen Prozedur angelegt werden.

## Runden Reset
Man kann sich an tickler/wt_auto_reset.php orientieren



## Verfügbare Repositories
	- Das eigentliche Spiel an sich: https://github.com/dieewigen/de_2.0
	- Techtree Editor für DE: https://github.com/dieewigen/techtree_editor
	- Editor um die initiale Karte des VS - Vergessenen Systeme Spieles zu erstellen 
	https://github.com/dieewigen/vs_starmap_editor


## Nutzung von composer
### Composer Dependencies installieren:###
   ```bash
   composer install
   ```
### Was passiert bei der Installation

- Alle in `html/composer.json` definierten Pakete werden heruntergeladen
- Das `vendor/` Verzeichnis wird erstellt
- Der Autoloader wird generiert (`vendor/autoload.php`)

### Bibliotheken aktualisieren

Um alle Pakete auf die neuesten Versionen zu aktualisieren:
```bash
composer update
```