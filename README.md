# Austral recipes

Symfony Flex recipes of the [Austral](https://github.com/austral-project) bundles: on `composer require`,
Flex registers the bundle and copies its configuration and the entities of the application into the project.

Every bundle works without its recipe: a recipe only copies what the project owns (entities, configuration to
adapt, routes, environment variables). The default values stay in the bundles.

## Use the recipes in a project

Add the endpoint to the `composer.json` of the project:

```json
"extra": {
  "symfony": {
    "endpoint": [
      "https://raw.githubusercontent.com/austral-project/recipes/flex/master/index.json",
      "flex://defaults"
    ]
  }
}
```

Then `composer require austral/security-bundle`. For a bundle already installed:
`composer recipes:install austral/security-bundle --force`, and `composer recipes:update` after a change of its
recipe.

## Recipes

| Package | Copies |
|---|---|
| `austral/admin-bundle` | `config/packages/austral_admin.yaml`, `config/routes/austral_admin.yaml` (firewall to add by hand), `package.json` and `webpack.config.mjs` to build the admin (`npm install`, `npm run build`) |
| `austral/design-bundle` | `config/packages/austral_design.yaml` (folder of pictos of the project, `assets/svg`) |
| `austral/entity-file-bundle` | `config/packages/austral_entity_file.yaml`, `config/routes/austral_entity_file.yaml`; `public/uploads/`, `public/thumbnail/` and `storage/` in `.gitignore` |
| `austral/form-bundle` | `config/packages/austral_form.yaml` (antispam protection of the forms), `config/routes/austral_form.yaml` (its challenge) |
| `austral/http-bundle` | `config/packages/austral_http.yaml` |
| `austral/cache-bundle` | `config/packages/austral_cache.yaml` |
| `austral/email-bundle` | `config/packages/austral_email.yaml`, the entities `EmailTemplate`, `EmailTemplateTranslate`, `EmailHistory` |
| `austral/log-bundle` | `config/packages/austral_log.yaml`, the entities `ErrorLog`, `ErrorOccurrence`, `AntispamRejection` |
| `austral/trash-bundle` | `config/packages/austral_trash.yaml`, the entity `TrashItem` |
| `austral/activity-bundle` | `config/packages/austral_activity.yaml`, the entity `Activity` |
| `austral/domain-bundle` | `config/packages/austral_domain.yaml`, the entity `Domain` |
| `austral/seo-bundle` | `config/packages/austral_seo.yaml`, `config/routes/austral_seo.yaml` (sitemaps, robots.txt, password form of the protected URLs), the entities `UrlParameter`, `Redirection`, `PasswordList`, `Password` |
| `austral/content-block-bundle` | `config/packages/austral_content_block.yaml` (channels, breakpoints, style axes, cache), the entities `Component`, `ComponentValue`, `EditorComponent`, `EditorComponentType`, `Library`, `LibraryTranslate`, `Navigation`, `NavigationTranslate` |
| `austral/graphic-items-bundle` | `config/packages/austral_graphic_items.yaml` (libraries of pictos of the project), `config/routes/austral_graphic_items.yaml`, the entities `Item`, `ItemCategory` |
| `austral/elastic-search-bundle` | `config/packages/austral_elastic_search.yaml`, `ELASTICSEARCH_URL` in `.env` |
| `austral/security-bundle` | `config/packages/austral_security.yaml`, the entities `User`, `Role`, `Group`, `ObjectRight` (optional: rights by object of the admin), `Passkey` (optional: login with a passkey) |
| `austral/notify-bundle` | `config/packages/austral_notify.yaml`, `config/routes/austral_notify.yaml`, `AUSTRAL_NOTIFY_DEPLOYMENT_KEY` |

The firewalls stay in `config/packages/security.yaml`: Symfony refuses new firewalls in a second file, so
the recipes of security-bundle and admin-bundle display the firewall to add after the installation.

The bundles that have nothing to copy (tools, entity, entity-translate, list, filter) have no recipe: Flex
registers a Symfony bundle without a recipe by itself, and recipes-checker refuses a recipe that only does that.

## Structure

```
austral/
  security-bundle/
    4.0/
      manifest.json         # configurators: bundles, copy-from-recipe, env...
      post-install.txt      # message displayed after the installation
      config/               # copied into config/
      src/                  # copied into src/
```

A file of the recipe is not copied when the project already has it.

## Publish

The `master` branch holds the sources; the `flex/master` branch holds the files read by Flex (`index.json`, one
JSON file per recipe and `archived/`), generated with [recipes-checker](https://github.com/symfony-tools/recipes-checker).
Nobody edits `flex/master` by hand.

The workflow `.github/workflows/flex-endpoint.yml` does it: on a pull request it checks the recipes
(`lint:manifests`, `lint:yaml`); after a push on `master` it checks them again, regenerates `flex/master` from its
current content (the files of `archived/` are kept) and pushes it when something changed. It can also be started
by hand from the Actions tab ("Run workflow"). The commit of recipes-checker it uses is `RECIPES_CHECKER_REF` in
the workflow.

### By hand

Only when the workflow cannot run. Once, install recipes-checker in `/tmp/recipes-checker`:

```bash
git clone https://github.com/symfony-tools/recipes-checker /tmp/recipes-checker
composer install --working-dir=/tmp/recipes-checker --no-dev
```

After a push on `master`, from the clone of this repository (on `master`, nothing to commit):

```bash
# 1. open flex/master in a separate folder (the clone stays on master)
git fetch origin
git worktree add /tmp/austral-flex flex/master

# 2. generate into it: the previous files of archived/ are kept, "composer recipes:update" needs them
git ls-tree HEAD */*/* | /tmp/recipes-checker/run generate:flex-endpoint austral-project/recipes master flex/master /tmp/austral-flex/

# 3. check, commit and push flex/master
cd /tmp/austral-flex
git status    # index.json, the JSON file of the changed recipes, new files in archived/
git add -A && git commit -m "chore: generate the Flex endpoint" && git push origin flex/master

# 4. remove the folder
cd - && git worktree remove /tmp/austral-flex
```

Without PHP, the installation and step 2 in Docker:

```bash
git clone https://github.com/symfony-tools/recipes-checker /tmp/recipes-checker
docker run --rm -u "$(id -u):$(id -g)" -e HOME=/tmp -v /tmp/recipes-checker:/checker \
  composer:2 install --working-dir=/checker --no-dev --ignore-platform-req=ext-intl

docker run --rm -u "$(id -u):$(id -g)" -e HOME=/tmp \
  -v "$PWD":/recipes -v /tmp/recipes-checker:/checker -v /tmp/austral-flex:/out \
  -w /recipes --entrypoint sh composer:2 -c '
    git config --global --add safe.directory /recipes &&
    git ls-tree HEAD */*/* | php -d error_reporting="E_ALL & ~E_DEPRECATED" -d zend.assertions=-1 /checker/run generate:flex-endpoint austral-project/recipes master flex/master /out/'
```

- Clone before the first `docker run`: Docker creates a missing volume as an empty folder owned by root, and the
  clone then fails with "Permission denied" (`sudo rm -rf /tmp/recipes-checker`, then clone again).
- The `composer:2` image has no `intl` extension: recipes-checker requires it in its `composer.json`, but the
  generation of the endpoint does not use it, hence `--ignore-platform-req=ext-intl`.
- The dependencies of recipes-checker are older than the PHP of the image: `error_reporting` hides their
  deprecation notices, and `zend.assertions=-1` stops symfony/runtime from changing the deprecated
  `assert.*` settings. The generation prints nothing else when it succeeds; check the result with `git status`
  in `/tmp/austral-flex` (step 3).

Check in a project: `composer recipes austral/<bundle>`.

## Versions

One branch holds every version: the version of a recipe is a folder (`4.0/`, then `4.1/` when the files to copy
change). Flex uses the folder of the highest version lower than or equal to the installed version of the
bundle.
