# Packagist Release Checklist

Use this checklist when publishing or updating the package on Packagist.

## 1. Prepare the release locally

Run the package checks from the package root:

```bash
composer install
composer test
vendor/bin/pint --test
```

Verify the GitHub workflows are green:

- `tests`
- `smoke-install`

## 2. Update release metadata

Before tagging a release:

- update `CHANGELOG.md`
- confirm `README.md` reflects the current installation steps
- confirm the package version constraints still match Laravel 12 and Filament v4 support

## 3. Create the Git tag

Example:

```bash
git tag v1.0.1
git push origin v1.0.1
```

## 4. Connect the repository to Packagist

If the package is not connected yet:

1. Open [Packagist](https://packagist.org/packages/submit)
2. Submit the repository URL:
   - `https://github.com/Mohammed-alhosam/filament-media-hub`
3. Confirm the detected package name:
   - `alhosam/filament-media-hub`

## 5. Enable automatic updates

Inside the Packagist package page:

1. open `Settings`
2. copy the Packagist webhook URL
3. add it to the GitHub repository:
   - `Settings`
   - `Webhooks`
   - `Add webhook`

This ensures new tags are synced automatically.

## 6. Create the GitHub release

For each new version:

- create a GitHub release from the tag
- paste the matching `CHANGELOG.md` notes

## 7. Validate public installation

After the package appears on Packagist, verify:

```bash
composer require alhosam/filament-media-hub
php artisan vendor:publish --tag=filament-media-hub-config
php artisan vendor:publish --tag=filament-media-hub-migrations
php artisan migrate
php artisan filament:assets
php artisan media-hub:doctor
```
