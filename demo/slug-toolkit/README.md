# Slug Toolkit

একটা ছোট Laravel প্যাকেজ যা যেকোনো টেক্সট (বাংলা/ইংরেজি) থেকে slug বানায়।

## Folder Structure

```
slug-toolkit/
├── src/
│   ├── SlugToolkitServiceProvider.php   ← register() + boot()
│   └── SlugGenerator.php                ← আসল লজিক
├── config/
│   └── slug-toolkit.php                 ← কনফিগারেশন (separator)
├── composer.json                        ← auto-discovery সহ
└── README.md
```

## লোকালি ইন্সটল করা (path repository দিয়ে)

আপনার মূল Laravel প্রজেক্টের `composer.json`-এ যোগ করুন:

```json
"repositories": [
    {
        "type": "path",
        "url": "../slug-toolkit"
    }
]
```

তারপর টার্মিনালে:

```bash
composer require vendor/slug-toolkit:@dev
```

## ব্যবহার

```php
use Vendor\SlugToolkit\SlugGenerator;

$slugger = app(SlugGenerator::class);

echo $slugger->generate('আমার প্রথম পোস্ট!');
// আউটপুট: আমার-প্রথম-পোস্ট
```

## Config Publish করা (ঐচ্ছিক)

```bash
php artisan vendor:publish --tag=slug-toolkit-config
```

এটা `config/slug-toolkit.php` ফাইলটা আপনার মূল প্রজেক্টে কপি করে দেবে, যাতে আপনি `separator` পরিবর্তন করতে পারেন।

## কীভাবে কাজ করে (Service Provider লাইফসাইকেল)

| ধাপ | কী হয় |
|---|---|
| `register()` | `SlugGenerator` ক্লাসটা container-এ singleton হিসেবে bind হয়, এবং config merge হয় |
| `boot()` | শুধু console-এ চললে config publish-এর সুযোগ দেওয়া হয় |

`register()`-এ শুধু bind করা হয়েছে, অন্য কোনো service resolve করা হয়নি — এটাই নিয়ম। `boot()` সব provider-এর `register()` শেষ হওয়ার পর চলে।
