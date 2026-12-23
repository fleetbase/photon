Photon is an open-source geocoder built on OpenStreetMap data and made for search as you type. With this extension Fleet-Ops uses it for every address search, address-to-coordinates lookup and coordinates-to-address lookup, instead of Google.

## What it does

- **Any Photon server.** The public Komoot server is filled in for you. Enter another address for your own server or a hosted service.
- **Languages.** A Photon server refuses a language it was not built with. The extension sends such a lookup without a language, so it is still answered. List the languages your server has in the settings.
- **Test lookup.** Try an address with the settings before you save them.
- **API key.** For hosted services that ask for one. It is stored encrypted and never sent back to the console.

## What you need

- Fleetbase 0.10.0 or later, with Fleet-Ops.
- For more than light use, your own Photon server or a hosted one. The public server has no guarantee of availability and may slow down heavy use.

## What is not supported

- Keyword search near a point, such as a business name close to a driver. It is answered as a plain address search. Saved places are searched as always.
- Maps and routing. This extension only looks up addresses and coordinates; the map and the routing engine have their own settings.

OpenStreetMap data is © OpenStreetMap contributors under the ODbL.

The Photon name belongs to the Photon project and is used here only to identify it. This extension is made by Fleetbase and is not affiliated with or endorsed by the Photon project.
