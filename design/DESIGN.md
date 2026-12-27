---
name: "Madani Academic"
description: "An editorial, serene, and authoritative design system for Universitas Islam Madani, pairing deep emerald green (#047857) and warm gold (#D97706) on a crisp white canvas."
---

## Overview

**Madani Academic** is crafted for **Universitas Islam Madani (UIM)**, a modern Islamic higher-education portal serving prospective students, academics, congregants, and university administrators. The visual direction blends **Editorial Minimalism** with **Modern Academic Authority**: generous white space, crisp hairline dividers, scholarly serif headlines, and disciplined emerald-and-gold accents that evoke Islamic geometric clarity without visual clutter.

The experience balances two distinct modes of use:
- **Public Portal**: Welcoming, serene, and editorial—highlighting campus life, the Rector's message, latest news, announcements, and an interactive *Agenda Kajian Keagamaan* schedule.
- **Admin Dashboard**: Structured, calm, and scannable—prioritizing tabular clarity, clear CRUD action hierarchy, and effortless navigation across Berita, Pengumuman, Agenda Kajian, and Manajemen User.

## Colors

The palette centers on **Emerald Islami** (`#047857`) as the primary brand and interactive color, paired with **Emas Keemasan** (`#D97706`) for ceremonial highlights, badges, and active indicators, anchored on a **Putih Bersih** (`#FFFFFF`) background.

- **Emerald Primary (`#047857`)**: Used for primary buttons, active navigation states, brand marks, and key structural accents. Meets WCAG AA contrast with `#FFFFFF` text.
- **Warm Gold (`#D97706`)**: Reserved for ceremonial accents, Rector quote ornaments, speaker/category highlights, and subtle borders. For text on white surfaces, use `tertiary` (`#7D4200`) or `on-gold-soft` (`#78350F`) to guarantee >= 4.5:1 contrast.
- **Clean White & Tinted Neutrals**: Pure `#FFFFFF` serves as the primary canvas, stepped outward with subtle sage-tinted surfaces (`#F8FAF9`, `#F0F5F2`) for cards, table headers, and sidebars.

```yaml
colors:
  brand-emerald: "#047857"
  brand-gold: "#D97706"
  gold-soft: "#FEF3C7"
  on-gold-soft: "#78350F"
  success: "#047857"
  on-success: "#FFFFFF"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  light:
    primary: "#047857"
    on-primary: "#FFFFFF"
    primary-container: "#D1FAE5"
    on-primary-container: "#064E3B"
    secondary: "#3F5E51"
    on-secondary: "#FFFFFF"
    secondary-container: "#E2EFE9"
    on-secondary-container: "#1E3A2F"
    tertiary: "#7D4200"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#FFEDE3"
    on-tertiary-container: "#4D2600"
    background: "#FFFFFF"
    on-background: "#141D19"
    surface: "#FFFFFF"
    on-surface: "#141D19"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F7FAF8"
    surface-container: "#EFF4F1"
    surface-container-high: "#E6EDE9"
    on-surface-variant: "#47554E"
    outline: "#728079"
    outline-variant: "#D5E0DA"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
```

## Typography

A classic **editorial serif + humanist sans** pairing gives the portal scholarly dignity while keeping schedules and admin tables effortlessly readable.

- **Headline (`Cormorant Garamond`)**: Used for hero titles, Rector's quote, section headings, and university wordmark.
- **Body & UI (`Lato`)**: Used for navigation, body copy, badges, buttons, and data table cells.
- **Monospace (`Source Code Pro`)**: Used for dates, timestamps, IDs, and tabular metrics.

```yaml
typography:
  display-lg:
    fontFamily: "Cormorant Garamond"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 54px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Cormorant Garamond"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Cormorant Garamond"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Cormorant Garamond"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Cormorant Garamond"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Lato"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Lato"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Lato"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Lato"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Lato"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Lato"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Lato"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Lato"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-sm:
    fontFamily: "Source Code Pro"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0px
```

## Layout & Spacing

The public portal uses a **12-column Fixed-Max-Width Grid** (`max-w-[1240px]`) on desktop (`1366px`) with `32px` outer gutters, collapsing cleanly to a **Fluid Single-Column Grid** with `16px` horizontal padding on mobile (`360px–390px`). The Admin Dashboard uses a persistent `260px` left sidebar on desktop that collapses into a top bar + slide-over drawer on mobile.

Spacing follows a strict `4px` / `8px` base scale.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 56px
  section-mobile: 36px
  page-margin: 32px
  page-margin-mobile: 16px
```

## Elevation & Depth

Hierarchy relies on **tonal surface stepping** (`#FFFFFF` → `#F7FAF8` → `#EFF4F1`) paired with **crisp 1px hairline borders** (`outline-variant: #D5E0DA`). Heavy drop shadows are avoided; interactive cards may use a subtle emerald-tinted ambient lift on hover.

## Shapes

Corners are refined and architectural: `8px` (`DEFAULT`) for buttons and inputs, `12px` (`md`) for cards and table wrappers, `16px` (`lg`) for hero containers, and `9999px` (`full`) for speaker/category badges and pagination pills.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transitions are calm and purposeful: `150ms` `ease-out` for button/link state changes and `250ms` `cubic-bezier(0.2, 0, 0, 1)` for hero slide transitions, tab switches, and modal/drawer reveals. Only `transform`, `opacity`, and color properties animate.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Language & Tone**: Formal, warm, and welcoming **Bahasa Indonesia** (*sopan, akademis, dan mengayomi*), suitable for an Islamic university community.
- **Capitalisation**: Title Case for main headings, navigation items, and button labels (`Masuk Portal`, `Tambah Berita`, `Lihat Semua Agenda`).
- **Action Labels**: Specific verb-noun pairs (`Tambah Data`, `Simpan Perubahan`, `Hapus Item`, `Daftar Kajian`)—never generic `OK` or `Submit`.
- **Dates & Numbers**: Indonesian date format (`28 Des 2026` or `28 Desember 2026`), `tabular-nums` on all table counts, dates, and pagination numbers.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
