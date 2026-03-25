# Yourls CakePHP Plugin

This CakePHP 5 plugin integrates with YOURLS (Your Own URL Shortener) to provide a small sample plugin with a controller/service for URL shortening.

## Features
- Basic integration scaffold for YOURLS in CakePHP 4
- Shorten URLs via a service
- Includes an example controller and view for testing

## Installation
1. Copy this plugin into `plugins/Yourls` inside your CakePHP application.
2. Load the plugin in `config/bootstrap.php`:

```php
$this->addPlugin('Yourls');
```

3. Ensure your CakePHP routes allow plugin URLs (default does).

## Usage
- `Yourls\Controller\TestController`: example actions (e.g., `shorten`) to invoke the service.
- `Yourls\Service\YourlsService`: service class where API calls to YOURLS should be implemented.

Example in controller:

```php
$service = new \Yourls\Service\YourlsService();
$result = $service->shorten('https://example.com');
```

Adjust service methods and endpoints as needed for your YOURLS deployment.

## Credits
- Massimo Infunti @impronta48
- Built for MobilitySquare and Contrasporto

## License
This plugin is licensed under the European Union Public Licence (EUPL) v1.2.
See [LICENSE](LICENSE) for full text.
