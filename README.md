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