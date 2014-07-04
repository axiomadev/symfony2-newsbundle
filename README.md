Axioma News Bundle
======================

The Bundle adds fully functional news.

Features
-------------

    - Adds fully functional section to the SonataAdmin

Installation
-------------

1. Add bundle into composer.json
2. And add axioma repository for all our bundles
3. Download NewsBundle via composer
4. Enable the Bundle
5. Install assets
6. Update your database schema
7. (Optionally) Configure bundle
8. (Optionally) Using image

***

#### 1. Add line to the block "require":

```yaml
"axioma/news-bundle": "dev-master"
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

#### 4. Enable bundles in AppKernel.php

```php
new Axioma\NewsBundle\NewsBundle(),
```

#### 5. Install new assets

```bash
php app/console assets:publish web --symlink
```

#### 6.Update your database schema

```bash
php app/console doctrine:schema:update --force
```

#### 7. (Optionally) Configure bundle

Configuration tree example:

```yaml
axioma_news:
    admin:
        group: admin.News.group_label
        label: admin.News.label
    class:
        entity: Axioma\NewsBundle\Entity\News
        admin: Axioma\NewsBundle\Admin\NewsAdmin
    date:
        locale: ru_RU
        format: dd MMMM y' г.', HH:mm:ss
        js_locale: ru
        js_format: dd.MM.yyyy
```

#### 8. (Optionally) Using image

Bundle has image upload support with 2 thumbs. Default maximal image size to upload is 2 MB.
Available parameters which you can change in services.yml:
```yaml
axioma.news.image:
    enabled:     1
    required:    1
    max_size:    '2M'
    thumbs:      [ 'thumb', 'bigThumb' ]
    dimensions:  { thumb: {width: 300, height: 200}, bigThumb: {width: 500, height: 300}}
```
I18N support
---------

The bundle support I18N functionality for entity and admin classes. By default it is turned off. To turn on, write this configuration:
```yaml
axioma_news:
    i18n: true
    admin:
        translation_field_alias: a2lix_translations_gedmo # Default value. This option is used in admin class when adding fields with the FormMapper object. It is the alias of the translations form type.
```

If you are using a custom entity (which extends NewsBundle\BaseNews), it is required to implement the PageInterface.
If you want to use a custom translation entity (NewsTranslation), the following should do the work:

News entity:
```
/**
 * ... PHPDoc ...
 * @Gedmo\TranslationEntity(class="YourCustom\NewsTranslation")
 */
class News extends BaseNews implements NewsInterface
{
    ....

    /**
     * @ORM\OneToMany(
     *      targetEntity="YourCustom\NewsTranslation",
     *      mappedBy="object",
     *      cascade={"persist", "remove"}
     * )
     */
    protected $translations;

    ....
}
```

Also, if your custom News entity extends NewsBundle\BaseNews MappedSuperclass,
it is required for your custom NewsTranslation entity to implement the NewsTranslationInterface.