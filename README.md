# DevDocs

DevDocs is a collaborative technical tutorials platform developed with Symfony 7.4.

## Features
- User registration, login and email verification
- Tutorial creation, editing and deletion
- Categories and tags
- Search and filtering
- Comments
- Role-based security and access control
- Bootstrap 5.3 responsive interface

## Technologies
- PHP 8.5
- Symfony 7.4
- MySQL 8.4
- Doctrine ORM
- Twig
- Bootstrap 5.3
- Symfony Security, Forms and Validator
- Symfony Mailer

## Installation

Clone the repository:

    git clone YOUR_GITHUB_REPOSITORY_URL
    cd DevDocs

Install dependencies:

    composer install

Configure the database connection in .env.local.

Create the database:

    php bin/console doctrine:database:create

Run migrations:

    php bin/console doctrine:migrations:migrate

Load fixtures:

    php bin/console doctrine:fixtures:load

Start the server:

    symfony server:start

Open http://127.0.0.1:8000.

## Test Accounts

- admin@devdocs.com
- sarah@devdocs.com
- ahmed@devdocs.com

Password: password123

## Author

Academic Symfony project.
