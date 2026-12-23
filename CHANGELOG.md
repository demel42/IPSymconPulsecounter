# Versions-Historie

- 2.0.1 @ 23.12.2026 15:28
  - Änderung: Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_ im neuen Panel „Protokollierung und Debug“ statt im Experten-Bereich
  - interne Änderungen
    - Übersetzungsdateien: eindeutige Gliederungs-Marker (gültiges JSON)
  - update submodule CommonStubs
    - Panel „Protokollierung und Debug“ mit Modul-Informationen/Ressourcenverbrauch, verdeckte Felder mit _einblenden_, Zuordnung des WebHooks prüfbar, Datenfluss-Helfer, Listen im Formular (Referenzen, Ressourcenverbrauch) 5 bis 20 Zeilen hoch

- 2.0 @ 20.12.2026 13:16
  - Änderung: Umstellung auf die Basisklasse `IPSModuleStrict`
    - die Statusvariablen sind schreibgeschützt, `SetValue()` aus eigenen Skripten ist nicht mehr möglich
    - die übergeordnete Instanz wird beim Anlegen über die Konsole vorgeschlagen
  - Änderung: Mindestversion Symcon 8.2
  - interne Änderungen
  - update submodule CommonStubs
    - Unterstützung von `IPSModuleStrict`
    - Hilfsfunktionen für den Datenfluss (HEX-Kodierung bei `IPSModuleStrict`)
    - Fix: Datenfluss mit sehr großen Datenpaketen

- 1.19 @ 18.12.2026 11:39
  - Neu: optional Darstellungen statt Variablenprofilen (ab Symcon 9.0; Voreinstellung bei neuen Instanzen); bei Darstellungen werden keine Variablenprofile mehr angelegt, nicht mehr benutzte lassen sich im Experten-Bereich löschen
  - Änderung: Konfigurationsformular: Modul-Informationen und Ressourcenverbrauch im Experten-Bereich, Version in der Kopfzeile
  - Änderung: Variablenprofile werden erst beim Übernehmen der Konfiguration angelegt
  - Änderung: Mindestversion Symcon 8.0
  - update submodule CommonStubs
    - Darstellungen statt Variablenprofilen
    - Formular: Modul-Informationen als Dialog und auch im Debug
    - CheckVarProfile4Value(): Texte auch ohne angelegtes Variablenprofil (Darstellungen)
    - bestehende Instanzen behalten beim Update die Variablenprofile (über `Migrate()`)

- 1.18.1 @ 07.12.2026 12:53
  - Fix: Schreibfehler in der Dokumentation
  - update submodule CommonStubs
    - Neu: MaskSecrets() zum Ausblenden von Geheimnissen im Debug
    - Neu: GetOAuthState(), CheckOAuthState(), ClearOAuthState()
    - Fix: UnregisterHook(); Tippfehler im Funktionsnamen UnregisterOAuth()

- 1.18 @ 01.12.2026 08:26
  - Fix: fehlende Angaben (Messzeitpunkt, Laufzeit, WLAN-Signal) in den empfangenen Daten setzen die Variablen nicht mehr auf 0
  - Fix: Neuberechnung der Gas-Energie: bei mehr als 10000 archivierten Werten je 30 Tage gingen Werte verloren; die Zielvariable wird erst gelöscht, wenn Quelldaten vorhanden sind; Meldung bei fehlendem Archiv
  - Fix: robustere Auswertung der empfangenen Daten; Daten werden bei inaktiver bzw. fehlerhaft konfigurierter Instanz ignoriert
  - Änderung: Versions-Historie aus README.md in CHANGELOG.md verschoben
  - interne Änderungen
    - GitHub-Action (Style-Check) entfernt
  - update submodule CommonStubs
    - GetArrayElem() korrigiert
    - GitHub-Action und Submodul .style entfernt

- 1.17.1 @ 21.05.2026 17:14
  - Fix: Korrektur zu 1.17 (fehlerhafter Type-Cast)

- 1.17 @ 11.05.2026 15:02
  - Fix: Änderung von deprecated php code
  - update submodule CommonStubs

- 1.16 @ 28.03.2026 10:20
  - Fix: Anpassung für IPS 9
  - update submodule CommonStubs

- 1.15 @ 02.01.2025 14:28
  - interne Änderung
  - update submodule CommonStubs

- 1.14 @ 06.02.2024 09:46
  - Verbesserung: Angleichung interner Bibliotheken anlässlich IPS 7
  - update submodule CommonStubs

- 1.13 @ 05.12.2023 15:09
  - Fix: fehlerhafte Variablenprofile korrigiert

- 1.12 @ 03.11.2023 11:06
  - Neu: Ermittlung von Speicherbedarf und Laufzeit (aktuell und für 31 Tage) und Anzeige im Panel "Information"
  - update submodule CommonStubs

- 1.11 @ 04.07.2023 14:44
  - Vorbereitung auf IPS 7 / PHP 8.2
  - update submodule CommonStubs
    - Absicherung bei Zugriff auf Objekte und Inhalte

- 1.10.1 @ 07.10.2022 13:59
  - update submodule CommonStubs
    Fix: Update-Prüfung wieder funktionsfähig

- 1.10 @ 18.08.2022 12:15
  - Möglichkeit der Eingabe des Gas-Brennwerts und basierend darauf die Berechnung der "Gasenergie"
  - Funktion zum Neu-Aufbau des Archivs der "Gasenergie" aus dem "Gaszähler"
  - update submodule CommonStubs

- 1.9 @ 05.07.2022 15:40
  - Verbesserung: IPS-Status wird nur noch gesetzt, wenn er sich ändert

- 1.8.1 @ 22.06.2022 10:33
  - Fix: Angabe der Kompatibilität auf 6.2 korrigiert

- 1.8 @ 28.05.2022 12:21
  - update submodule CommonStubs
    Fix: Ausgabe des nächsten Timer-Zeitpunkts
  - einige Funktionen (GetFormElements, GetFormActions) waren fehlerhafterweise "protected" und nicht "private"

- 1.7.2 @ 17.05.2022 15:38
  - update submodule CommonStubs
    Fix: Absicherung gegen fehlende Objekte

- 1.7.1 @ 10.05.2022 15:06
  - update submodule CommonStubs

- 1.7 @ 06.05.2022 10:11
  - IPS-Version ist nun minimal 6.0
  - Anzeige der Modul/Bibliotheks-Informationen, Referenzen und Timer
  - Implememtierung einer Update-Logik
  - Überlagerung von Translate und Aufteilung von locale.json in 3 translation.json (Modul, libs und CommonStubs)
  - diverse interne Änderungen

- 1.6.1 @ 13.01.2022 15:51
  - Änderung in neuer Pulscounter-Firmware abgefangen
  - Anzeige der Modul/Bibliotheks-Informationen

- 1.5 @ 18.12.2020 14:57
  - PHP_CS_FIXER_IGNORE_ENV=1 in github/workflows/style.yml eingefügt

- 1.4 @ 12.09.2020 11:40
  - LICENSE.md hinzugefügt
  - lokale Funktionen aus common.php in locale.php verlagert
  - Traits des Moduls haben nun Postfix "Lib"
  - define's durch statische Klassen-Variablen ersetzt

- 1.3 @ 30.12.2019 10:56
  - Fix in ReceiveData()

- 1.2 @ 19.12.2019 14:09
  - Anpassungen an IPS 5.3
    - Formular-Elemente: 'label' in 'caption' geändert

- 1.1 @ 15.12.2019 11:53
  - ReceiveData() umgebaut
  - mehr debug

- 1.0 @ 10.12.2019 09:53
  - Initiale Version
