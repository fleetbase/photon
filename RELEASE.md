> v0.1.0 ~ "Photon as a geocoder for Fleet-Ops"

---
## Highlights

- **Photon is a geocoding provider.** Choose it under System admin → Platform → Maps & routing → Geocoder.
- **Any Photon server.** The public Komoot server is the default. Set a Server URL for your own server or a hosted service. A trailing `/api` is removed.
- **Languages the server lacks no longer fail.** A Photon server refuses a lookup in a language it was not built with. Such a lookup is now sent without a language, and a regional language such as `en-US` is sent as `en`. The Languages setting lists what the server has (`en,de,fr` by default).
- **In the Extensions Registry.** Install it from the Extensions page of the console. It is server-only, so installing it never rebuilds the console.
- **Optional API key** for hosted services, sent as a query parameter you can name (`api_key` by default). It is stored encrypted and never sent back to the console.

## Requirements

- Fleetbase v0.10.0 or later with Fleet-Ops. On earlier versions the extension installs but does nothing.
- PHP 8.2 or later.

## Need help?

- [GitHub Discussions](https://github.com/fleetbase/fleetbase/discussions)
- [Discord](https://discord.gg/HnTqQ6zAVn)
