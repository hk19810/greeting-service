# php-composer-sca-test

Test project with known vulnerable Composer packages, for SCA scanning and fixing. `composer.lock` is committed;
`vendor/` is not.

| Package (locked) | Example CVE | Fixed in | Case |
|---|---|---|---|
| guzzlehttp/guzzle 7.4.4 | CVE-2022-31090, CVE-2022-31091 | 7.4.5 | direct, small upgrade |
| twig/twig v3.4.2 | CVE-2022-39261 | 3.4.3 | direct, small upgrade |
| firebase/php-jwt v5.5.1 | CVE-2021-46743 | 6.0.0 | direct, major upgrade |
| guzzlehttp/psr7 2.1.0 | CVE-2022-24775 | 2.1.1 | indirect (through guzzle) |
