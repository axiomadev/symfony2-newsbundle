Axioma News Bundle
======================

The Bundle adds fully functional news.

Features
-------------

    - Adds fully functional section to the SonataAdmin
    - ...............

Installation
-------------
    1. Download NewsBundle using composer
    2. Enable the Bundle
    3. Install assets
    4. Update database schema
    5. For image support - create directories with write permissions in root web directory
    6. (Optionally) Configure bundle


    - Add line to the block "require":
        "axioma/news-bundle": "dev-master"

    - Add block "repositories" if not exists or add line to existing:
        "repositories":{
            "axioma/news-bundle":{ "type":"git", "url":"http://lab.axioma.lv/symfony2/newsbundle.git" }
        },

    - Run composer install

    - Enable bundle in AppKernel.php:
        "new Axioma\NewsBundle\NewsBundle(),"

    - Install new assets:
        php app/console assets:install web --symlink

    - Update your database schema:
        php app/console doctrine:schema:update --force

    - If you'll use images - create in root web directory 2 directories and set write permissions to:
        /uploads/news

    - (Optionally) Configuration
        Bundle has image upload support with 2 thumbs. Default maximal image size to upload is 2 MB.
        Full configuration in services.yml:
            axioma.news.image:
                enabled:     1
                required:    1
                max_size:    '2M'
                thumbs:      [ 'thumb', 'bigThumb' ]
                dimensions:  { thumb: {width: 300, height: 200}, bigThumb: {width: 500, height: 300}}

        If you want to disable image upload in form - set
            enabled: 0
        If you want to make image non-required in form - set
            required: 0
        If you want to change maximal image size - set
            max_size: any_digitM (in megabytes) or any_digitK (in kilobytes) - see http://symfony.com/doc/2.3/reference/constraints/File.html#maxsize
        If you doens't want to generate thumbs after upload - set
            thumbs: []
        If you want to configure thumb sizes - change dimensions config for appropriate thumb:
            dimensions:  { thumb: {width: 300, height: 200}, bigThumb: {width: 500, height: 300}}

        If you want to change category group and label - add 2 parameters to your services.yml:
            axioma.news.admin.group: 'Контент'
            axioma.news.admin.label: 'Новости'

        If you want to change output of date format and locale in the list - add 2 parameters to your services.yml:
            axioma.news.date.locale: 'ru_RU'
            axioma.news.date.format: 'd MMMM y'
        Format options are listed here: http://userguide.icu-project.org/formatparse/datetime

        If you want to change output of date format and locale in the form - add 2 parameters to your services.yml:
            axioma.news.date.js_locale: 'ru'
            axioma.news.date.js_format: 'dd.MM.yyyy'
        Format options are listed here: http://api.jqueryui.com/datepicker/
