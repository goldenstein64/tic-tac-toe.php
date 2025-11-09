$splatted_args = $args[1..$args.Length];
php -c ../php.ini vendor/phpunit/phpunit/phpunit ($args[0] ?? "tests") --display-warnings @splatted_args;
