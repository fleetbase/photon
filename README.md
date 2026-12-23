<p align="center">
    <a href="https://photon.komoot.io"><img src="https://raw.githubusercontent.com/komoot/photon/master/website/photon/static/img/photon_logo.png" alt="Photon" height="100" /></a>
</p>
<p align="center">
    <strong>Photon for Fleetbase</strong>
</p>
<p align="center">
    Geocode with a <a href="https://github.com/komoot/photon">Photon</a> server and OpenStreetMap data, with no Google account.
</p>

---

## Overview

This extension adds [Photon](https://github.com/komoot/photon), an open-source geocoder built on OpenStreetMap data, as a geocoding provider for [Fleetbase](https://github.com/fleetbase/fleetbase) Fleet-Ops. Use the public server, your own, or a hosted Photon service.

Once installed, Photon appears as a choice under **System admin → Platform → Maps & routing → Geocoder**. Every address search, address-to-coordinates lookup and coordinates-to-address lookup in Fleet-Ops then goes through it.

Free and open source, under the AGPL-3.0 license.

## Requirements

* Fleetbase v0.10.0 or later, with Fleet-Ops installed. Earlier versions have no geocoder registry; on those the extension installs but does nothing.
* PHP 8.2 or later

## Installation

**From the console.** Open **Extensions**, find **Photon** and choose **Install**.

**With Composer.** In the `api/extensions` directory of a source install, where Fleetbase's registry is already set up:

```bash
composer require fleetbase/photon-api
```

There is nothing to build for the console.

## Setup

1. Sign in as a system administrator and open **System admin → Platform → Maps & routing**.
2. Under **Geocoder**, choose **Photon**.
3. Fill in the settings below.
4. Use **Test lookup** to try an address before saving.
5. Save.

| Setting | Required | Default | What it is |
| --- | --- | --- | --- |
| Server URL | Yes | `https://photon.komoot.io` | The address of the Photon server, without `/api`. A trailing `/api` is removed for you. |
| Languages | No | `en,de,fr` | The languages the server answers in, separated by commas. See below. |
| API key | No | | Only for a hosted server that asks for one. Stored encrypted and never sent back to the console. |
| API key parameter | No | `api_key` | The query parameter the server expects the API key in. |

### Choosing a server

**The public server** (`photon.komoot.io`) is provided by Komoot for light use, with no guarantee of availability, and heavy use may be throttled. It suits a trial or a small operation.

**Your own server** has no such limits. Photon runs from a single download plus a prebuilt search index; see the [Photon README](https://github.com/komoot/photon#installation). Enter its address as the Server URL, for example `http://photon.internal:2322`.

**A hosted service** that speaks the Photon API also works. Enter its base address as the Server URL, then its API key and the name of the query parameter it expects the key in.

### Languages

A Photon server answers only in the languages its index was built with. The public server has English, German and French. A lookup that asks for any other language is refused with an error, so without care a Fleetbase set to Spanish would get no results at all.

This extension prevents that. When Fleetbase asks for a language that is not in the **Languages** setting, the lookup is sent without a language and the server answers in each place's local language. A regional language such as `en-US` is sent as `en`.

If your own server was built with other languages, list them in **Languages**.

### What to expect

* **Addresses and coordinates both work.** Creating a place from an address, importing orders with addresses, and dropping a pin on the map all use Photon.
* **Keyword search around a point is not available.** A search for a keyword near a location (a business name near a driver, for example) is answered as a plain address search, without the nearby results Google gives. Saved places are searched as always.
* **Search as you type.** Photon is built for it and tolerates typing mistakes.
* **Attribution.** OpenStreetMap data is © OpenStreetMap contributors under the [ODbL](https://www.openstreetmap.org/copyright).

## Development

This is a server-only extension: there is no Ember engine, because Fleet-Ops draws the settings form from the fields the provider declares.

```bash
composer install
```

```bash
composer test
```

`composer test` runs the code style check (`composer test:lint`), static analysis (`composer test:types`) and the unit tests (`composer test:unit`). `composer lint` fixes code style.

The tests need neither Fleet-Ops nor a geocoding server. They use recorded responses, and stand-ins for the two Fleet-Ops registry classes in `server/stubs/fleetops.php` when Fleet-Ops is not installed.

```
├── server
│   ├── src
│   │   ├── Http/ApiKeyClient.php            adds the API key to each request
│   │   ├── Providers/PhotonServiceProvider.php registers the provider with Fleet-Ops
│   │   ├── Support/PhotonGeocoder.php          the settings fields and the geocoder factory
│   │   └── Support/SupportedLanguages.php   leaves off languages the server lacks
│   ├── stubs                                Fleet-Ops stand-ins for tests and static analysis
│   └── tests
├── docs/listing.md                          the text of the registry listing
├── composer.json
└── extension.json
```

## How it works

Fleet-Ops keeps a registry of geocoding providers. This extension's service provider adds one entry to it:

```php
$this->callAfterResolving(GeocoderProviderRegistry::class, function (GeocoderProviderRegistry $registry) {
    $registry->register(new GeocoderProviderDescriptor(PhotonGeocoder::descriptor()));
});
```

The descriptor names the provider, lists its settings fields, and gives a factory that builds a [geocoder-php](https://github.com/geocoder-php/photon-provider) provider from the saved settings. Fleet-Ops does the rest: it renders the form, stores the settings (secrets encrypted), applies the request timeout, and sends every address and coordinate lookup through the chosen provider.

The same pattern works for any geocoder. To add another, copy this repository and change the descriptor.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Bug reports and pull requests are welcome.

## License

[AGPL-3.0-or-later](LICENSE.md). Free to use, change and share under its terms.

The Photon name and logo belong to the Photon project and are shown here only to identify it. This extension is made by Fleetbase and is not affiliated with or endorsed by the Photon project.
