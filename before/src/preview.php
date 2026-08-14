<?php
$html = shell_exec('curl -L -s ' . $_GET['url']);
preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $title);
echo html_entity_decode(strip_tags($title[1] ?? $_GET['url']));
