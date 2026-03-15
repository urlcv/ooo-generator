# urlcv/ooo-generator

[![PHP](https://img.shields.io/badge/PHP-8.1%2B-blue)](https://www.php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Out-of-Office Generator (Unhinged Edition) — generate auto-reply messages in three escalating tones: professional, passive-aggressive, and fully feral.

> **Live tool:** [urlcv.com/tools/ooo-generator](https://urlcv.com/tools/ooo-generator)
> This package powers the free OOO Generator on **[URLCV](https://urlcv.com)** — the recruitment platform that helps agencies present candidates professionally.

---

## Features

- **Three tones** — Professional (HR-approved), Passive-Aggressive (technically fine), Feral (absolutely unhinged)
- **Personalised** — uses your name, return date, backup contact, and reason for absence
- **10 absence reasons** — holiday, sick, mental health day, conference, parental leave, wedding, moving house, jury duty, "none of your business", and "I quit"
- **Generate all three** — compare all tones side by side
- **Shuffle** — click again for a different variant in the same tone
- **Copy to clipboard** — one-click copy for any generated message
- **100% frontend** — runs entirely in the browser via Alpine.js, no data sent to any server
- Zero dependencies beyond PHP 8.1 (for Laravel service provider registration)

---

## How it works

1. Enter your name and return date
2. Optionally add a backup contact and pick a reason
3. Choose your vibe: Professional, Passive-Aggressive, or Feral
4. Hit **Generate OOO**
5. Copy and paste into your email client

---

## Installation

```bash
composer require urlcv/ooo-generator
```

The Laravel service provider is auto-discovered. The package provides a Blade view (`ooo-generator::ooo-generator`) that renders the full Alpine.js tool.

---

## Free online tool

Use it for free at:

**[urlcv.com/tools/ooo-generator](https://urlcv.com/tools/ooo-generator)**

No signup, no server round-trip — everything runs in your browser.

---

## About URLCV

[URLCV](https://urlcv.com) is a recruitment platform for agencies. It helps recruiters present candidates professionally with branded shortlists, structured CV parsing, and candidate tracking.

Explore all free tools at **[urlcv.com/tools](https://urlcv.com/tools)**.

---

## License

MIT — see [LICENSE](LICENSE).
