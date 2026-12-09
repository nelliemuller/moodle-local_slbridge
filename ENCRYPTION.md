# SLBridge encryption configuration

SLBridge connects Moodle courses with Second Life
and OpenSimulator.

Registered learning station kiosks use individual
credentials protected by authenticated encryption.

## Requirements

PHP must provide the Sodium extension.

The Moodle administrator must configure a persistent
32-byte encryption key before provisioning registered
learning station kiosks.

## Generate a key

Run the following command using your server's PHP CLI:

    php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'

Run this command privately.

Add the generated 64-character hexadecimal value to
the main Moodle config.php file, after $CFG is initialized
and before Moodle setup is loaded:

    $CFG->slbridge_encryption_key = 'YOUR_GENERATED_KEY';

Replace YOUR_GENERATED_KEY with the generated value.

Never publish the actual key, include it in plugin
packages, or share it with teachers or participants.

## Verify configuration

From the Moodle application directory, run:

    php local/slbridge/cli/check_encryption.php

The command checks Sodium availability, validates the
configured key and tests encryption and decryption.

It does not display the key or modify the database.

## Existing installations

Do not replace an existing encryption key.

Changing or losing the key can prevent SLBridge from
decrypting existing registered object credentials.

Maintain a secure backup of the Moodle configuration
alongside your database recovery backups.

## Teacher workflow

1. Open the SLBridge Teacher Dashboard.
2. Create a learning station.
3. Copy the learning station kiosk script.
4. Register the object using the pairing code.
5. Approve the object in Moodle.
6. Prepare its configured kiosk script.
7. Save the configured script in the virtual world.
8. Activate the kiosk and verify its status.

An existing active kiosk can be updated without
repeating registration or activation.

Configured kiosk scripts contain private credentials.
Restrict script access and object modification
permissions to authorized operators.

## Participant workflow

Participants connect their avatars using personal,
temporary linking codes.

Participants do not require access to object
credentials, pairing codes or encryption settings.

Course management pages require the Moodle capability
local/slbridge:manage.

## Compatibility

Existing legacy kiosk configuration is separate from
registered learning station object credentials.

Do not remove or overwrite legacy configuration
when setting up registered learning stations.
