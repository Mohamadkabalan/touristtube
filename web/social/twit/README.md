## TwitterOAuth ##

PHP library to communicate with Twitter OAuth API version 1.1.

- Namespaced
- PHP 5.3
- [PSR-0](http://www.php-fig.org/psr/psr-0/ "PHP Framework Interop Group")
- [PSR-2](http://www.php-fig.org/psr/psr-2/ "PHP Framework Interop Group")
- OOP

## Requirements ##

- PHP Version >= 5.3
- PHP cURL extension

## Installation ##

The recommended way to install TwitterOAuth is through [Composer](http://getcomposer.org/):

```json
{
    "require": {
        "ricardoper/twitteroauth": "dev-master"
    }
}
```

## Example ##

```php
<?php

	use TwitterOAuth\TwitterOAuth;

	date_default_timezone_set('UTC');

	require_once __DIR__ . '/vendor/autoload.php';

	/**
	 * Array with the OAuth tokens provided by Twitter when you create application
	 *
	 * output_format - Optional - Values: text|json|array|object - Default: object
	 */
    $config = array(
        'consumer_key' => '__REMOVED_TWITTER_EXAMPLE_TOKEN__',
        'consumer_secret' => '__REMOVED_TWITTER_EXAMPLE_TOKEN__',
        'oauth_token' => '__REMOVED_TWITTER_EXAMPLE_TOKEN__',
        'oauth_token_secret' => '__REMOVED_TWITTER_EXAMPLE_TOKEN__',
        'output_format' => 'object'
    );

	/**
	 * Instantiate TwitterOAuth class with set tokens
	 */
	$tw = new TwitterOAuth($config);


	/**
	 * Returns a collection of the most recent Tweets posted by the user
	 * https://dev.twitter.com/docs/api/1.1/get/statuses/user_timeline
	 */
	$params = array(
	    'screen_name' => 'ricard0per',
	    'count' => 5,
	    'exclude_replies' => true
	);

	/**
	 * Send a GET call with set parameters
	 */
	$response = $tw->get('statuses/user_timeline', $params);

	var_dump($response);


	/**
	 * Creates a new list for the authenticated user
	 * https://dev.twitter.com/docs/api/1.1/post/lists/create
	 */
	$params = array(
	    'name' => 'TwOAuth',
	    'mode' => 'private',
	    'description' => 'Test List',
	);

	/**
	 * Send a POST call with set parameters
	 */
	$response = $tw->post('lists/create', $params);

	var_dump($response);
```

## License ##

Released under the MIT License.
