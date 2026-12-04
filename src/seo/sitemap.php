<?php
	use \App\Classes\Sitemap\Sitemap;
	use \App\Classes\Sitemap\Url;

	$sitemap = new Sitemap();

	//home
	$url = new Url();
	$url->loc = \Domain::getOrigin() . url("home");
	$url->lastmod = new \DateTime("2026-12-04", new \DateTimeZone("Europe/Rome"));
	$url->changefreq = "monthly";
	$url->priority = "1.0";
	$sitemap->addUrl($url);

	//entries of the modules
	\App\System\Events\Manager::getEvent("sitemap.onGenerate")->dispatch($sitemap);

	return $sitemap->render();
