# Publishing to Packagist

Packagist reads `composer.json` from the root of a public Git repository. Because this SDK currently lives in the `php_sdk/` subdirectory of `tiktok-business-api-sdk`, publish it from a separate repository whose root is the contents of `php_sdk/`.

## Package

- Composer name: `zero-shuai/tiktok-business-api-sdk-php`
- Required PHP: `>=8.0`
- Required extensions: `ext-json`, `ext-curl`

## Verify Locally

Run these from `php_sdk/`:

```bash
composer validate --strict
composer test
find src tests -name '*.php' -print0 | xargs -0 -n 1 php -l
```

## Publish from a Separate GitHub Repository

Create an empty GitHub repository, for example:

```text
git@github.com:Zero-Shuai/tiktok-business-api-sdk-php.git
```

Then copy the package root into that repo:

```bash
mkdir -p /tmp/tiktok-business-api-sdk-php
rsync -a --delete \
  --exclude vendor \
  --exclude scripts/__pycache__ \
  /Volumes/Netac/Workspace/tiktok/tiktok-business-api-sdk/php_sdk/ \
  /tmp/tiktok-business-api-sdk-php/

cd /tmp/tiktok-business-api-sdk-php
git init
git add .
git commit -m "Prepare PHP SDK for Packagist"
git branch -M main
git remote add origin git@github.com:Zero-Shuai/tiktok-business-api-sdk-php.git
git push -u origin main
git tag -a v0.1.0 -m "Release v0.1.0"
git push origin v0.1.0
```

## Submit to Packagist

1. Open `https://packagist.org/packages/submit`.
2. Submit the public GitHub repository URL.
3. After indexing, install with:

```bash
composer require zero-shuai/tiktok-business-api-sdk-php
```
