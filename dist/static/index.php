<?php
function str_replace_first($from, $to, $content)
{
    $from = '/'.preg_quote($from, '/').'/';

    return preg_replace($from, $to, $content, 1);
}

// Maps file extensions to the Content-Type the browser needs. Stylesheets and
// scripts are refused by the browser unless they are served with the right type.
function content_type_for($path)
{
    $types = array(
        ''      => 'text/html',
        'html'  => 'text/html',
        'css'   => 'text/css',
        'js'    => 'text/javascript',
        'mjs'   => 'text/javascript',
        'json'  => 'application/json',
        'map'   => 'application/json',
        'txt'   => 'text/plain',
        'svg'   => 'image/svg+xml',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'gif'   => 'image/gif',
        'webp'  => 'image/webp',
        'ico'   => 'image/x-icon',
        'pdf'   => 'application/pdf',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
        'otf'   => 'font/otf',
        'mp4'   => 'video/mp4',
    );
    $extension = strtolower(pathinfo(parse_url($path, PHP_URL_PATH), PATHINFO_EXTENSION));

    return isset($types[$extension]) ? $types[$extension] : 'application/octet-stream';
}

	// Get the domain
    $domain = $_SERVER['SERVER_NAME'];

	// Get the file path
  $requestUri = $_SERVER['REQUEST_URI'];
  $filePath = ltrim(str_replace_first('static/', '', $requestUri), '/');

	// Grab the relevant file from  stati.kitepaint.com
	if ($domain === 'kitepaint.com') {
		$environment = 'production';
	} else {
    	$environment = 'development';
	}

	$baseUrl = $environment === 'production' ? 'https://static.kitepaint.com/' : 'https://static.beta.kitepaint.com/';

	// The @ hides the PHP warning for a missing file so it can be turned into a 404.
	$contents = @file_get_contents($baseUrl . $filePath);

	if ($contents === false) {
		http_response_code(404);
		exit;
	}

	header('Content-Type: ' . content_type_for($filePath));
	echo $contents;
