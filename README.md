# SLBridge: Simulator Learning Bridge

Developed by Dr. Nellie Deutsch.

SLBridge connects Moodle learning activities with Second Life
and OpenSimulator virtual worlds.

## Features

* Second Life and OpenSimulator integration.
* Support for multiple independent OpenSimulator grids.
* Course-level virtual world selection.
* Persistent verified avatar connections.
* Multiple avatar identities per Moodle account.
* Teacher-managed learning stations.
* Individual secure kiosk credentials.
* Automatic participation grading.
* Moodle activity assessment.
* Attendance recording.
* Native Moodle Privacy API integration.
* Course configuration backup and restore.
* Shared virtual world kiosk script.

## Requirements

* Moodle 5.3.1 or later. This build was tested on Moodle 5.3.1.
* HTTPS-enabled Moodle installation.
* Compatible Second Life or OpenSimulator scripting engine.
* Outbound HTTPS communication from virtual world objects.
* Support for llHMAC and llJsonGetValue.

Compatibility with earlier Moodle releases has not been verified.

You can install SLBridge and configure its Moodle settings without a virtual world account. Avatar linking and kiosk features require an account in Second Life or on an OpenSimulator grid. The person setting up the kiosk needs permission to place and run the scripted kiosk object there.

## External services and virtual world requirements

SLBridge integrates with independently operated Second Life and
OpenSimulator environments.

Installing and configuring the Moodle plugin does not require a
virtual world account or a subscription to a developer-operated service.

Using avatar linking, attendance and learning station features requires
access to a compatible virtual world and permission to place and run
scripted objects.

Second Life and individual OpenSimulator grid operators may have
their own account requirements, terms, privacy policies and fees.

SLBridge does not control these external platforms.

The virtual world kiosk communicates with the configured Moodle
installation over HTTPS. Requests can contain avatar identifiers,
avatar names, object identifiers, platform and grid information,
linking information and participation data.

Administrators must inform participants about the information
processed by their Moodle installation and selected virtual world.

Kiosk credentials must remain private and must not be included
in publicly distributed configured scripts.

## Installation

1. Install the local_slbridge plugin through Moodle administration.
2. Complete the Moodle plugin upgrade.
3. Open the SLBridge administration settings.
4. Configure credential encryption as described in
   docs/SECURITY-KEY-SETUP.md.
5. Open a Moodle course and select SLBridge.

## Teacher setup

1. Select Second Life, OpenSimulator, or both.
2. Create a learning station.
3. Enter the virtual world location.
4. Select an assessment method.
5. Open the object registration interface.
6. Download the course kiosk script.
7. Create an object in the selected virtual world.
8. Add the downloaded script to the object.
9. Generate a pairing code in Moodle.
10. Touch the object and select Pair Object.
11. Enter the pairing code.
12. Confirm the object registration in Moodle.
13. Generate the individual object credential.
14. Insert the credential into the private object script.
15. Save the script and select Activate.

## Supported location formats

Second Life:

https://maps.secondlife.com/secondlife/Education/128/128/25

OpenSimulator:

hop://grid.example.org:9000/Education/128/128/25

Each learning station determines its platform and grid
from its configured location.

## Assessment methods

### Attendance only

Record verified learning station visits.

### Automatic participation grade

Award the configured participation grade through Moodle.

### Moodle activity assessment

Associate a learning station with an existing Moodle activity.
The activity retains its own assessment workflow.

## Learner instructions

1. Open your SLBridge avatar preferences in Moodle.
2. Generate a temporary avatar linking code.
3. Visit the virtual world learning station.
4. Touch the kiosk and select Link Avatar.
5. Enter the linking code.
6. Return to Moodle and confirm the avatar connection.
7. Touch the kiosk again and select Visit Station.

Avatar connections can be reused across eligible courses.

## Security

SLBridge uses individual object credentials, HMAC-SHA256
request authentication, timestamps and replay protection.

Keep kiosk scripts containing credentials private.
Do not distribute configured scripts containing secrets.

## Privacy

SLBridge stores avatar identifiers, avatar names,
platform and grid identifiers, linking information,
attendance and station participation records.

The Moodle Privacy API supports personal and course contexts.

### Temporary security caches

SLBridge uses temporary Moodle application caches for API
rate limiting and duplicate request prevention.

Rate limiting can use SHA-256 hashes derived from kiosk
identifiers and source IP addresses. These hashes are used
for security purposes and are not treated as anonymous data.

The rate limiting cache has a configured lifetime of 600
seconds. The request replay protection cache has a configured
lifetime of 660 seconds.

Actual cache storage and expiration behavior depend on the
Moodle cache configuration and selected cache store.

These caches are not used for advertising, profiling or
participant analytics.

## Backup and restore

Course configuration backup and restore support includes
platform preferences and learning station definitions.

Restored stations remain disabled pending teacher review.

Private credentials, registered objects, temporary pairing
codes and global avatar connections are not transferred.

Historical SLBridge attendance and participation grades
are not currently included in course restoration.

## Release status

Current release: 0.1.7 Alpha (2026122000).

Alpha development candidate.

PHP syntax validation and independent HMAC verification
have passed.

Full PHPUnit, course restoration and inworld integration
verification remain outstanding.

## License

GNU General Public License version 3 or later.

See LICENSE for the complete license text.

## Developer

Dr. Nellie Deutsch

Integrating Technology and AI in Education

https://integrating-technology.org/




### Temporary request retention

SLBridge provides an hourly Moodle scheduled task that removes
temporary avatar linking challenges and object pairing requests
more than 24 hours after their expiration.

Actual cleanup timing depends on the Moodle cron configuration.

Expired requests cannot be used for linking or pairing.

Verified avatar connections, registered objects, learning stations,
attendance records and grades are not removed by this task.

Learning stations and registered objects are shared course
configuration. They do not store a direct Moodle owner user ID.
Their identifiers and locations may nevertheless be indirectly
associated with people.

Individual privacy deletion requests do not automatically remove
shared course infrastructure. Course deletion removes the associated
stations, objects, pairing requests and participation records.

Authentication credentials and pairing code hashes must not be
included in participant privacy exports.

## Release validation

The preceding Alpha release was tested on Moodle 5.3.1 with MySQL 8.4.

Validation includes fresh installation, XMLDB schema validation,
administration page rendering, Moodle External Services,
JavaScript initialization, kiosk script generation and clipboard
copying for Second Life and OpenSimulator, and individual and
course privacy deletion.

PostgreSQL compatibility, full PHPUnit execution, complete privacy
export content verification, historical version upgrades and live
in-world communication have not been fully verified for this release.
