# Changelog

All notable changes to this package will be documented in this file.

## Unreleased

- added a clean Laravel installation smoke test workflow
- documented the Packagist release checklist
- finalized public distribution guidance for `alhosam/filament-media-hub`

- Renamed the package for public distribution under `alhosam/filament-media-hub`
- Replaced older project-specific naming with reusable package-safe namespaces
- Added standalone package tests using Orchestra Testbench
- Added GitHub Actions test workflow
- Added `CONTRIBUTING.md`, issue templates, and pull request template
- Added package-local Composer scripts for testing and formatting
- Added installation verification improvements through `media-hub:doctor`

## 1.0.0 - 2026-03-29

- Initial public package structure
- Laravel 12 package bootstrap using `spatie/laravel-package-tools`
- Filament v4 plugin registration
- Central media library resources and browser UI
- Reusable `MediaHubPicker` field component
- RichEditor image insertion from the media library
- Folder management, usage tracking, and soft delete support
- Installation health check command: `media-hub:doctor`
