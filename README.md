# Inch and Millimetre for Nextcloud

Convert workshop sizes between inch fractions and millimetres, and see which metric tool is closest to an inch size.

![Inch and Millimetre](screenshots/app.png)

## What it does

- **Search**: type 3/8 in or 13 mm in the search at the top of any page and see the answer.
- **Closest size**: the closest whole millimetre or inch fraction, and how far it is from the exact size.
- **Table**: common inch sizes with the closest metric spanner.

The app is available in English and Lithuanian.

## Privacy

The app stores nothing and sends nothing to other servers.

## Installation

Nextcloud 33 to 35. Copy this folder to `apps/inchmm` on your server and enable it:

```
php occ app:enable inchmm
```

There is no build step.

## Tests

```
php tests/run.php
```

## AI assistance

The code and texts were written with the help of an AI assistant (Claude Code).

## License

[AGPL-3.0-or-later](LICENSE). More about the topic: [dirbtuvems.lt](https://dirbtuvems.lt/coliniu-ir-metriniu-raktu-atitikmenys/).
