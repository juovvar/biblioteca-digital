<?php
// SERVER_ADDR lo define el servidor, no el cliente: no se puede falsear con la cabecera Host
define('ES_LOCAL', in_array($_SERVER['SERVER_ADDR'] ?? '', ['127.0.0.1', '::1'], true));
define('base_url', ES_LOCAL ? 'http://localhost/biblioteca/' : '');