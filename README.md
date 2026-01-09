# FBG Testverktyg

Joomla-modul för Falkenbergs kommun med olika testfunktioner och användarinformation.

## Beskrivning

Modulen visar aktuell användares uppgifter från Joomla-systemet, inklusive:
- Namn
- E-postadress
- Mobilnummer
- Användarnamn
- Användar-ID

## Installation

1. Kopiera `mod_fbg_testing`-katalogen till Joomlas modulkatalog
2. Installera modulen via Joomla Administrator > Extensions > Manage > Install
3. Aktivera modulen och tilldela den till önskad position

## Struktur

```
testverktyg/
├── mod_fbg_testing/           # Joomla-modulen
│   ├── helper.php             # Hjälpklass för dataåtkomst
│   ├── mod_fbg_testing.php    # Huvudfil för modulen
│   ├── mod_fbg_testing.xml    # Moduldefinition
│   └── tmpl/
│       └── default.php        # Template för modulvisning
├── .git/                      # Git-repository
└── README.md                  # Denna fil
```

## Konfiguration

Modulen har följande inställningar i Joomla Administrator:

- **Debug-läge**: Aktivera för felsökning (stänger av cache)

## Teknisk information

### Dataåtkomst

Modulen använder Joomlas standard-API:er:
- `Factory::getUser()` - för att hämta aktuell användare
- `Factory::getDbo()` - för databasåtkomst
- Tabellprefix `#__` används för att undvika hårdkodning

### Mobilnummer

Mobilnummer hämtas från `#__user_profiles`-tabellen med nyckeln `profile.mobil`, vilket synkroniseras från Active Directory via systemets synkroniseringsskript.

## Utveckling

### Krav
- PHP 7.4+
- Joomla 4.0+

### Lägg till fler profilfält

För att visa fler användarprofilfält, använd hjälpmetoden i `helper.php`:

```php
$userData->fasttel = ModFbgTestingHelper::getUserProfileValue($user->id, 'profile.fastel');
```

Tillgängliga profilnycklar (från AD-synk):
- `profile.mobil` - Mobilnummer
- `profile.fastel` - Fastnätsnummer
- `profile.epost` - E-post
- `profile.avdelning` - Avdelning
- `profile.enhet` - Enhet
- `profile.titel` - Titel
- `profile.forvaltning` - Förvaltning
- `profile.foretag` - Företag
- `profile.chef` - Chef
- `profile.anstalld` - Anställningskategori

## Version

1.0.0 - Initial version

## Författare

Falkenbergs kommun
