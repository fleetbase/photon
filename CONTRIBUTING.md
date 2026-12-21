# How to contribute

Thanks for helping with Photon for Fleetbase.

## Setup

* `git clone https://github.com/fleetbase/photon.git`
* `cd photon`
* `composer install`

## Before you open a pull request

* `composer lint` fixes code style.
* `composer test` runs the code style check, static analysis and the unit tests. All three must pass.
* Add or change a test for any change in behaviour. Lookups are tested against recorded responses in `server/tests/fixtures`, so no geocoding server is needed.

## Reporting a problem

Open an issue with the Fleetbase version, the server you geocode with (public, self-hosted or a hosted service), and the address or coordinates that gave the wrong result. Leave out API keys.

## Releases

A release branch named `release/vX.Y.Z` is merged into `main`. The version in `composer.json` and `extension.json` and the first line of `RELEASE.md` must already match it.
