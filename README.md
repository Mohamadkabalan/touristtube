# TouristTube

The source of a large travel platform built for a client in the travel industry. It combines hotel, flight and deal booking, corporate travel accounts, 360-degree hotel tours, and an older travel social network. It is a multi-developer production codebase. This repository is a snapshot of it, added in a single commit.

Built on the [Symfony](https://symfony.com) full-stack framework (MIT), in the 2.x/3.x bundle style, plus many third-party PHP and JavaScript libraries. The exact Symfony version cannot be confirmed because `composer.json` is not committed.

## Main parts

| Path | What it contains |
| --- | --- |
| `src/TTBundle` | core site: users, entities, shared repositories, Elasticsearch queries |
| `src/HotelBundle` | hotel search, booking and reviews against external hotel suppliers |
| `src/FlightBundle`, `src/NewFlightBundle`, `src/DefaultFlightBundle` | flight search and booking (Sabre-based) |
| `src/DealBundle` | tours and activity deals from third-party suppliers |
| `src/CorporateBundle` | corporate travel accounts, user profiles, approval flows, admin menus |
| `src/PaymentBundle`, `src/OTPBundle` | payment handling and one-time-password verification |
| `src/RestBundle`, `src/ApiBundle` | REST API (FOSRestBundle with FOSOAuthServerBundle) |
| `src/RestaurantBundle`, `src/Property360Bundle` | restaurants, and 360-degree virtual tours of hotel properties |
| `web/social/` | legacy plain-PHP social and media site: channels, photos, videos, chat |
| `background_jobs/sabre/` | Java Sabre connection-manager background job |
| `Crawlers/` | scripts for collecting and matching points of interest and cities |
| `patches/` | numbered SQL migration patches applied by hand |

## Stack

- PHP, Symfony bundles, Doctrine ORM, Twig, Assetic, JMS DI/Translation, FOSRestBundle and FOSOAuthServerBundle, AWS SDK
- MySQL, Elasticsearch (FOSElasticaBundle)
- jQuery-based front end in `web/assets/`
- Java for the Sabre background job

## Running it

This snapshot cannot be run as committed. `composer.json`, `composer.lock`, `vendor/` and `parameters.yml` are excluded by `.gitignore`, and the app needs the production database plus credentials for the external booking suppliers.
