Axioma News Bundle
======================

The Bundle adds fully functional news.

Features
-------------

Adds fully functional section to the SonataAdmin


Installation
-------------

1. Add bundle into composer.json
2. And add axioma repository for all our bundles
3. Download NewsBundle via composer
4. Enable the Bundle
5. Install assets
6. Update database schema
7. Image support
8. (Optionally) Change group, label for sonata dashboard
9. (Optionally) Configure bundle

***

#### 1. Add line to the block "require":

```yaml
"axioma/news-bundle": "dev-master-i18n"
```

#### 2. Add "repositories" block if not exists or add line to existing:

```yaml
{
    "repositories": [
        {
            "type": "composer",
            "url": "http://packages.axioma.lv"
        }
    ]
}
```

#### 3. Run composer

```bash
composer update axioma/news-bundle
```

#### 4. Enable bundle in AppKernel.php

```php
new Axioma\PageBundle\NewsBundle(),
```

#### 5. Install new assets

```bash
php app/console assets:publish web --symlink
```

#### 6. Update your database schema

```bash
php app/console doctrine:schema:update --force
```
#### 7. If you'll use images 
Create in root web directory 2 directories and set write permissions to: /uploads/news

#### 8. (Optionally) Add parameter to your services.yml
```yaml
axioma.news.admin.group: 'Контент'
axioma.news.admin.label: 'Новости'
```

#### 9. Configuration

Bundle has image upload support with 2 thumbs. Default maximal image size to upload is 2 MB. Full configuration in services.yml:
```yaml
axioma.news.image:
    enabled:     1
    required:    1
    max_size:    '2M'
    thumbs:      [ 'thumb', 'bigThumb' ]
    dimensions:  { thumb: {width: 300, height: 200}, bigThumb: {width: 500, height: 300}}
```

If you want to disable image upload in form - set
```yaml
enabled: 0
```
If you want to make image non-required in form - set
```yaml
required: 0 
```
If you want to change maximal image size - set
```yaml
max_size: any_digitM (in megabytes) or any_digitK (in kilobytes) - see http://symfony.com/doc/2.3/reference/constraints/File.html#maxsize
```
If you doens't want to generate thumbs after upload - set
```yaml
thumbs: []
```
If you want to configure thumb sizes - change dimensions config for appropriate thumb:
```yaml
dimensions:  { thumb: {width: 300, height: 200}, 
bigThumb: {width: 500, height: 300}}
```

If you want to change output of date format and locale in the list - add 2 parameters to your services.yml:
```yaml
axioma.news.date.locale: 'ru_RU'
axioma.news.date.format: 'd MMMM y'
```
Format options are listed here: http://userguide.icu-project.org/formatparse/datetime

If you want to change output of date format and locale in the form - add 2 parameters to your services.yml:
```yaml
axioma.news.date.js_locale: 'ru'
axioma.news.date.js_format: 'dd.MM.yyyy'
```
Format options are listed here: http://api.jqueryui.com/datepicker/
