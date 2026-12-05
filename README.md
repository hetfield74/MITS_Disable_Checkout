
# MITS Disable Checkout für modified eCommerce Shopsoftware
(c) Copyright 2020 by Hetfield - MerZ IT-SerVice

- Author: 	Hetfield - https://www.merz-it-service.de
- Version: 	modified eCommerce Shopsoftware ab der Version 2.x

<hr />

Mit diesem Modul kann man den Checkout der modified eCommerce Shopsoftware ab Version 2.x deaktivieren. Kunden können weiterhin Artikel in den Warenkorb legen, aber das Durchführen einer Bestellung ist nicht mehr möglich. Es erscheint ein entsprechnder Hinweis im Warenkorb.

<hr />

## Lizenzinformationen:

Diese Erweiterung ist unter der GNU/GPL lizensiert. Eine Kopie der Lizenz liegt diesem Modul bei
oder kann unter der URL http://www.gnu.org/licenses/gpl-2.0.txt heruntergeladen werden. Die
Copyrighthinweise müssen erhalten bleiben, bzw. mit eingebaut werden. Zuwiderhandlungen verstoßen
gegen das Urheberrecht und die GPL und werden zivil- und strafrechtlich verfolgt!

<hr />

## Anleitung für das Modul MITS Disable Checkout

### Installation

Systemvoraussetzung: Funktionsfähige modified eCommerce Shopsoftware ab der Version 2.0.0.0 rev 9678

Vor der Installation des Moduls sichern sie bitte komplett ihre aktuelle Shopinstallation (Dateien und Datenbank)!
Für eventuelle Schäden übernehmen wir keine Haftung!
Die Installation und Nutzung des Moduls ***MITS Disable Checkout*** erfolgt auf eigene Gefahr!

Die Installation des Moduls ***MITS Disable Checkout*** ist in der aktuellen Shopversion ab 2.x ziemlich einfach.

    1. Falls der admin-Order des Shops unbenannt wurde, dann entsprechnd auch den Ordner admin 
       im Verzeichns shoproot des Moduls vor dem Hochladen ebenfalls entsprechend umbenennen!

    2. Kopieren Sie anschließend einfach alle Dateien in dem Verzeichnis shoproot aus dem Modulpaket 
       MITS Disable Checkout in das Hauptverzeichnis ihrer bestehenden modified eCommerce Shopsoftware 2.x Installation. 
       Es werden dabei keine Dateien überschrieben!

    3. Wechseln sie in den Administrationsbereich und rufen sie den Menüpunkt Module -> System-Module auf.

    4. Markieren sie dort den Eintrag 
       MITS Disable Checkout © by Hetfield (MerZ IT-SerVice)
       und klicken sie dann auf der rechten Seite auf den Button Installieren. Das Modul wird nun komplett installiert. 
       
    5. Konfigurieren sie nun das Modul nach ihren Wünschen. Die verschiedenen Einstellmöglichkeiten sind im Modul erklärt.

    6. FERTIG!

<hr />

Wir hoffen, das Modul ***MITS Disable Checkout*** für die modified eCommerce Shopsoftware 2.x gefällt ihnen!
Benötigen sie Unterstützung bei der individuellen Anpassung des Moduls oder haben sie eventuell doch Probleme beim Einbau?
Gerne können sie unseren kostenpflichtigen Support in Anspruch nehmen.
Kontaktieren sie uns einfach unter <a href="https://www.merz-it-service.de/Kontakt.html">info(at)merz-it-service.de</a>

<hr />

<img src="https://www.merz-it-service.de/images/logo.png" alt="MerZ IT-SerVice" title="MerZ IT-SerVice" />

**MerZ IT-SerVice** Nicole Grewe - Am Berndebach 35a - D-57439 Attendorn
Telefon: 0 27 22 - 63 13 63 - Telefax: 0 27 22 - 63 14 00
E-Mail: <a href="https://www.merz-it-service.de/Kontakt.html">Info(at)MerZ-IT-SerVice.de</a> - Internet: <a href="https://www.merz-it-service.de">www.MerZ-IT-SerVice.de</a>

<hr />

## Checkout-Sperre und laufende Zahlungen

Bei aktivierter Sperre bleiben Warenkorb und Artikelzugang erhalten. Neue PayPal-Zahlungsanforderungen (einschließlich Apple Pay und Google Pay), der alte PayPal-Warenkorb-Einstieg und die Klarna-Express-Payload werden serverseitig unterbunden. Die reguläre Checkout-Sperre bleibt wirksam. Zahlungsrückläufe zu bereits in der Shopdatenbank vorhandenen Bestellungen dürfen nur über die vorgesehenen Rückkehrseiten weiterlaufen, wenn die temporäre Bestellnummer der Kundensitzung tatsächlich dem Kunden und seiner ausgewählten Zahlungsart zugeordnet ist. Es werden keine Zahlungsrückläufe oder Betragsaktualisierungen pauschal gelöscht oder umgeleitet.

Ein vor Aktivierung der Sperre beim Zahlungsdienstleister begonnener Versuch ohne bereits gespeicherte Shopbestellung gilt weiterhin als neue Bestellung. Offene Autorisierungen beim Zahlungsdienstleister vor einer geplanten Sperre kontrollieren; bereits autorisierte oder bezahlte Vorgänge ohne lokale Bestellung müssen separat abgeglichen werden. Individuelle Zahlungsanbieter mit eigenen, den Standard-Checkout umgehenden Bestellendpunkten sind gesondert zu prüfen. Die automatisierten Regressionstests verwenden nachgebildete Bestelldaten und keine echten Zahlungen.

## Systemmodul und Versionspruefung

Die bisherige automatische Versionsspeicherung beim Laden der Modulklasse entfaellt. Ein notwendiges lokales Update wird angezeigt und ueber das geschuetzte POST-Formular ausgefuehrt. Bestehende Werte fuer STATUS und ENABLE bleiben erhalten. Die neue Option UPDATE_CHECK ist unabhaengig von der Checkout-Sperre; bei der Migration ist sie standardmaessig aktiv. Bei deaktivierter Online-Pruefung wird der gemeinsame Client nicht fuer dieses Modul eingebunden. Die gemeinsame automatische Client-Aktualisierung ist eine separate Einstellung des Update Centers. Mitgeliefert wird der gemeinsame Client 0.2.10, byteidentisch mit dem Update Center.

Die eigene Aktualisierung, normale Deinstallation und vollstaendige Dateientfernung sind mit dem Modul-Token sowie bei aktivierter Core-CSRF-Funktion mit dem Core-Token geschuetzt. Die vollstaendige Entfernung setzt einen deaktivierten oder nicht installierten Modulstatus voraus; sie entfernt nur die konkret aufgefuehrten Moduleinzeldateien und laesst das gemeinsame Logo, den Update-Client und Verzeichnisse bestehen. Bei Dateifehlern kann eine teilweise Entfernung verbleiben; die Fehlermeldung erfordert eine Kontrolle. Native Installation und Konfigurationsspeicherung bleiben Core-Funktionen; im Original-Core 3.3.0 schreibt die native Speicherung vor der Instanziierung der Modulklasse. Eine vollstaendige Absicherung dieses Core-Pfads kann das Modul allein nicht leisten. Auf neueren Core-Staenden mit validate_configuration werden eigene Konfigurationswerte vor dem Speichern validiert.
