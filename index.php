<?php
header('Content-Type: application/json');
function curl_get($url){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    return curl_exec($ch);
}
$body = curl_get("https://www.naijatape.com/sitemap_index.xml");
$sitemaps = simplexml_load_string($body);
$posts = [];
foreach($sitemaps->sitemap as $sitemap){
    $loc = (string)$sitemap->loc;
    if(strpos($loc, 'post-sitemap') === false) continue;
    $post_body = curl_get($loc);
    $posts_xml = simplexml_load_string($post_body);
    foreach($posts_xml->url as $url){
        $posts[] = ['link'=>(string)$url->loc, 'date'=>(string)$url->lastmod];
    }
}
usort($posts, function($a,$b){ return strtotime($b['date']) - strtotime($a['date']); });
echo json_encode(array_slice($posts, 0, 10));
