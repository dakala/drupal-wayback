#!/usr/bin/env sh

## Description: [CUSTOM] Install Drupal 12 and create demo content.
## Usage: build
## Example: "ddev build"

set -eu

ddev start
ddev auth ssh
ddev composer install

# Install Drupal.
ddev drush site:install standard --yes \
  --db-url=mysql://db:db@db/db \
  --site-name="Drupal 12-rc" \
  --account-name=admin \
  --account-pass="Passw0rd" \
  --account-mail=admin@example.com

# Drupal 12's Standard recipe creates no content types and starts at an admin
# welcome page, so apply a local recipe for the Basic page type and front page.
ddev drush recipe /var/www/html/recipes/showcase_content --yes

# Create demo content.
ddev drush pm:enable showcase_teasers --yes
ddev drush php-script data --script-path=/var/www/html/database/
