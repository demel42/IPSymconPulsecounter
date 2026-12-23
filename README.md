# IPSymconPulsecounter

[![IPS-Version](https://img.shields.io/badge/Symcon_Version-8.2+-red.svg)](https://www.symcon.de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/)
![Code](https://img.shields.io/badge/Code-PHP-blue.svg)
[![License](https://img.shields.io/badge/License-CC%20BY--NC--SA%204.0-green.svg)](https://creativecommons.org/licenses/by-nc-sa/4.0/)

## Dokumentation

**Inhaltsverzeichnis**

1. [Funktionsumfang](#1-funktionsumfang)
2. [Voraussetzungen](#2-voraussetzungen)
3. [Installation](#3-installation)
4. [Funktionsreferenz](#4-funktionsreferenz)
5. [Konfiguration](#5-konfiguration)
6. [Anhang](#6-anhang)
7. [Versions-Historie](#7-versions-historie)

## 1. Funktionsumfang

Übernahme der Zählerdaten von dem "do it yourself" 4-fach Zählermodul _Pulsecounter_ von ([stall.biz](https://www.stall.biz/project/wiffi-count-2fach-zaehler-fuer-strom-gas-wasser-und-solar)).

Getestet mit der Pulsecounter-Version **34**.

## 2. Voraussetzungen

 - Symcon ab Version 8.2
 - ein Pulsecounter-Zählermodul

Hinweis: Die Statusvariablen werden ausschließlich vom Modul beschrieben; ein `SetValue()` aus eigenen Skripten auf diese Variablen ist nicht möglich (ab Version 2.0).

## 3. Installation

### a. Laden des Moduls

Die Webconsole von IP-Symcon mit _http://\<IP-Symcon IP\>:3777/console/_ öffnen.

Anschließend oben rechts auf das Symbol für den Modulstore (IP-Symcon > 5.1) klicken

![Store](docs/de/img/store_icon.png?raw=true "open store")

Im Suchfeld nun _Pulsecounter_ eingeben, das Modul auswählen und auf _Installieren_ drücken.

#### Alternatives Installieren über Modules Instanz (IP-Symcon < 5.1)

Die Webconsole von IP-Symcon mit _http://\<IP-Symcon IP\>:3777/console/_ aufrufen.

Anschließend den Objektbaum _öffnen_.

![Objektbaum](docs/de/img/objektbaum.png?raw=true "Objektbaum")

Die Instanz _Modules_ unterhalb von Kerninstanzen im Objektbaum von IP-Symcon mit einem Doppelklick öffnen und das  _Plus_ Zeichen drücken.

![Modules](docs/de/img/Modules.png?raw=true "Modules")

![Plus](docs/de/img/plus.png?raw=true "Plus")

![ModulURL](docs/de/img/add_module.png?raw=true "Add Module")

Im Feld die folgende URL eintragen und mit _OK_ bestätigen:

```
https://github.com/demel42/IPSymconPulsecounter.git
```

Anschließend erscheint ein Eintrag für das Modul in der Liste der Instanz _Modules_.

### b. Einrichtung des Geräte-Moduls

In IP-Symcon nun unterhalb des Wurzelverzeichnisses die Funktion _Instanz hinzufügen_ (_CTRL+1_) auswählen, als Hersteller _stall.biz_ und als Gerät _Pulsecounter_ auswählen.
Es wird automatisch eine I/O-Instanz vom Type Server-Socket angelegt und das Konfigurationsformular dieser Instanz geöffnet.

Hier die Portnummer eintragen, an die der Pulsecounter Daten schicken soll und die Instanz aktiv schalten.

In dem Konfigurationsformular der Pulsecounter-Instanz kann man konfigurieren, welche Variablen übernommen werden sollen.

### c. Anpassung des Pulsecounter

Der Pulsecounter muss in zwei Punkten angepaast werden

- Einrichten der IP von IP-Symcon
```
http://<ip des Pulsecounter>/?ccu:<ip von IPS>:
```
- aktivieren der automatischen Übertragung
```
http://<ip des Pulsecounter>/?param:12:<port von IPS>:
```
damit schickt der Pulsecounter zyklisch die Daten.

Gemäß der Dokumentation sind die 4 Zähler im Pulsecounter zu konfigurieren (_Modus_ und _Impuls/Einheit_) sowie ggfs der aktuelle Wert des Zählers einzustellen.

## 4. Funktionsreferenz

## 5. Konfiguration

#### Properties

| Eigenschaft                           | Typ      | Standardwert | Beschreibung |
| :------------------------------------ | :------  | :----------- | :----------- |
| Zähler 1                              | integer  | -1           | Typ des 1. Zählers |
| Zähler 2                              | integer  | -1           | Typ des 2. Zählers |
| Zähler 3                              | integer  | -1           | Typ des 3. Zählers |
| Zähler 4                              | integer  | -1           | Typ des 4. Zählers |
|                                       |          |              | |
| Darstellungen statt Variablenprofilen | boolean  | _[1]_        | Darstellungen statt Variablenprofilen verwenden (ab Symcon 9.0) _[1]_ |

_[1]_: Darstellungen statt Variablenprofilen<br>
Die Variablen erhalten statt der Variablenprofile des Moduls (`Pulsecounter.*`) Darstellungen (_Wertanzeige_ mit Einheit und Nachkommastellen).
Bei Darstellungen legt das Modul keine Variablenprofile an; vorhandene bleiben erhalten und lassen sich im Experten-Bereich mit „Nicht mehr benutzte Variablenprofile löschen“ entfernen (nur Profile, die keine Variable mehr verwendet; Verwendung z. B. in Skripten wird nicht geprüft).
Voreinstellung: bei einer neu angelegten Instanz Darstellungen, bei bestehenden Instanzen weiterhin Variablenprofile. Eine eigene Darstellung bzw. ein eigenes Profil an einer Variable hat Vorrang. Unter Symcon < 9.0 ist die Einstellung nicht sichtbar.

| Typ          | Wert |
| :----------- | :--- |
| undefiniert  | -1 |
| Elektrizität | 0 |
| Gas          | 1 |
| Wasser       | 2 |

In Abhängigkeit von dem _Typ_ werden jeweils 2 Variablen angelegt mit dem entsprechenden Datentyp, jeweils ein Zähler und eine Angabe der aktuellen Leistung/Verbrauch.
Falls man die Werte archivieren möchte, ist sinnvollerweise die _Aggregation_ auf _Zähler_ einzustellen.

Im Panel _Protokollierung und Debug_ stehen die Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_.

#### Variablenprofile

Es werden folgende Variablenprofile angelegt (nur ohne Darstellungen, siehe _[1]_):
* Integer<br>
Pulsecounter.sec,
Pulsecounter.Wifi

* Float<br>
Pulsecounter.kW,
Pulsecounter.kWh,
Pulsecounter.m3,
Pulsecounter.m3_h

## 6. Anhang

GUIDs
- Modul: `{C458E2BB-1B72-FE9B-B14D-929415F92B39}`
- Instanzen:
  - Pulsecounter: `{2E598E2C-32FD-0407-3EE0-496B33854129}`

## 7. Versions-Historie

Siehe [CHANGELOG.md](CHANGELOG.md).
