# Drupal Wayback

This is a showcase of all major Drupal versions from Drupal 1 to 12, plus Drupal CMS 1 and 2.
Drupal 12 is a release candidate and its site is named "Drupal 12-rc".

Legacy versions are no longer supported and it's difficult to get some really ancient versions working properly (e.g. Drupal 1, 2 and 3). However, thanks to [DDEV](https://ddev.com/) we are able to experience (almost) what it was like over 20 years ago. 

## Prerequisites

You must have the following applications:

1. [Docker](https://www.docker.com/)
2. [DDEV](https://ddev.com/) 


## Installation

1. Clone the repository.
2. Change directory to any of the versions e.g. `cd drupal07`
3. Run `ddev build`
4. Run `ddev launch` to view the site in your default browser. 

Note: Username/Password: **admin / Passw0rd**

## Updating Composer-managed Drupal versions

Drupal 8 through 12 and Drupal CMS 1 and 2 use Composer constraints that stay
within each project's major version while allowing future minor and patch
releases. From the repository root, update all seven projects with:

```bash
./update-drupal all
```

To update just one project, pass its directory name, for example:

```bash
./update-drupal drupal-11
```

The command updates Composer dependencies inside DDEV for supported Drupal
versions. Drupal 8 and 9 are end-of-life and already at their final releases,
so the command installs their reproducible locked dependencies instead. If a
site is already installed, it also runs database updates and rebuilds Drupal's
caches. For a fresh checkout, use `ddev build` in the project directory to
install and seed the showcase site after updating dependencies.

Drupal 12 tracks its pre-release (`^12.0@rc`) and Drush 14, which has no
release yet (`^14.0@dev`, currently the 14.x branch). Once Drupal 12.0.0 and Drush 14 are stable, change
those constraints in `drupal-12/composer.json` to `^12.0` and `^14`, set
`minimum-stability` back to `stable`, and run `./update-drupal drupal-12`.
