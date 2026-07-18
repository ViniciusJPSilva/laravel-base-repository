# Laravel Base Repository

[![Latest Version on Packagist](https://img.shields.io/packagist/v/viniciusjpsilva/laravel-base-repository.svg?style=flat-square)](https://packagist.org/packages/viniciusjpsilva/laravel-base-repository)
[![Total Downloads](https://img.shields.io/packagist/dt/viniciusjpsilva/laravel-base-repository.svg?style=flat-square)](https://packagist.org/packages/viniciusjpsilva/laravel-base-repository)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4.svg?style=flat-square&logo=php)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-12%20%7C%2013-FF2D20.svg?style=flat-square&logo=laravel)](https://laravel.com/)
[![License](https://img.shields.io/github/license/viniciusjpsilva/laravel-base-repository.svg?style=flat-square)](LICENSE)

A lightweight base repository implementation for Laravel applications, providing a reusable and consistent API for common Eloquent operations.

## Installation

```bash
composer require viniciusjpsilva/laravel-base-repository
```

## Usage

Create your repository by extending `BaseRepository`.

```php
<?php

namespace App\Repositories;

use App\Models\User;
use ViniciusJPSilva\Repositories\BaseRepository;

class UserRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new User());
    }
}
```

Use the repository as you would any other service.

```php
$user = $repository->find(1);

$users = $repository->get(
    callback: fn ($query) => $query
        ->where('active', true)
        ->orderBy('name')
);

$repository->create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
]);
```

## License

Released under the MIT License.
