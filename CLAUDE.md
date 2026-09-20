# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

This is a Joomla 4.0+ module (`mod_fbg_testing`) for Falkenbergs kommun that displays user information from the Joomla system and Active Directory synchronization data.

## Architecture

The module follows standard Joomla extension structure:

- **mod_fbg_testing.php**: Entry point that loads the helper, retrieves user data, and loads the template
- **helper.php**: Contains `ModFbgTestingHelper` class with static methods for data access
- **tmpl/default.php**: Display template that renders the user information
- **mod_fbg_testing.xml**: Joomla extension manifest defining the module structure and configuration fields

### Data Flow

1. Main module file calls `ModFbgTestingHelper::getUserData()`
2. Helper uses Joomla's `Factory::getUser()` to get current user
3. Additional profile data is fetched from `#__user_profiles` table using `getUserProfileValue()`
4. Data object is passed to the template for rendering

### Active Directory Integration

User profile fields (mobile number, department, etc.) are stored in the `#__user_profiles` database table and synced from Active Directory via an external synchronization script (not part of this module). Profile keys follow the format `profile.{fieldname}`.

Available AD-synced profile fields:
- `profile.mobil` - Mobile number
- `profile.fastel` - Landline number
- `profile.epost` - Email
- `profile.avdelning` - Department
- `profile.enhet` - Unit
- `profile.titel` - Title
- `profile.forvaltning` - Administration
- `profile.foretag` - Company
- `profile.chef` - Manager
- `profile.anstalld` - Employment category

## Development

### Requirements
- PHP 7.4+
- Joomla 4.0+

### Installation/Testing in Joomla

1. Copy `mod_fbg_testing` directory to Joomla's modules directory
2. Install via Joomla Administrator > Extensions > Manage > Install
3. Activate and assign to desired module position
4. Enable "Debug-läge" in module settings to disable caching during development

### Caching Behavior

The module implements conditional caching in `mod_fbg_testing.php`:
- **Debug mode OFF**: 1800 seconds (30 minutes) cache time
- **Debug mode ON**: 0 seconds (no caching)

This allows for immediate feedback during development while maintaining performance in production.

### Adding Profile Fields

To display additional user profile fields, use the helper method in `helper.php`:

```php
$userData->fieldname = ModFbgTestingHelper::getUserProfileValue($user->id, 'profile.fieldkey');
```

Then add the field to the template in `tmpl/default.php`.

### Database Access

- Use Joomla's `Factory::getDbo()` for database queries
- Always use `#__` table prefix instead of hardcoded prefixes
- Use parameterized queries via `$db->quote()` and type casting for security
