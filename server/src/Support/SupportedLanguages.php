<?php

namespace Fleetbase\Photon\Support;

use Geocoder\Collection;
use Geocoder\Provider\Provider;
use Geocoder\Query\GeocodeQuery;
use Geocoder\Query\ReverseQuery;

/**
 * A Photon server answers only in the languages it was built with, and
 * refuses a lookup that asks for any other. This sends such a lookup without
 * a language, so the server answers in each place's local language instead.
 * A regional language the server lacks is sent as its base language.
 */
class SupportedLanguages implements Provider
{
    /** @var string[] */
    protected array $languages;

    /**
     * @param string[] $languages
     */
    public function __construct(protected Provider $provider, array $languages)
    {
        $this->languages = array_values(array_filter(array_map(fn ($language) => strtolower(trim((string) $language)), $languages)));
    }

    public function geocodeQuery(GeocodeQuery $query): Collection
    {
        $language = $this->language($query->getLocale());
        if ($language === $query->getLocale()) {
            return $this->provider->geocodeQuery($query);
        }

        $plain = GeocodeQuery::create($query->getText())->withLimit($query->getLimit());
        if ($language !== null) {
            $plain = $plain->withLocale($language);
        }
        if ($query->getBounds()) {
            $plain = $plain->withBounds($query->getBounds());
        }
        foreach ($query->getAllData() as $name => $value) {
            $plain = $plain->withData($name, $value);
        }

        return $this->provider->geocodeQuery($plain);
    }

    public function reverseQuery(ReverseQuery $query): Collection
    {
        $language = $this->language($query->getLocale());
        if ($language === $query->getLocale()) {
            return $this->provider->reverseQuery($query);
        }

        $plain = ReverseQuery::create($query->getCoordinates())->withLimit($query->getLimit());
        if ($language !== null) {
            $plain = $plain->withLocale($language);
        }
        foreach ($query->getAllData() as $name => $value) {
            $plain = $plain->withData($name, $value);
        }

        return $this->provider->reverseQuery($plain);
    }

    public function getName(): string
    {
        return $this->provider->getName();
    }

    /**
     * The language to ask the server for: the lookup's own when the server has
     * it, its base language when the server has that (`en-US` becomes `en`),
     * and none otherwise.
     */
    protected function language(?string $locale): ?string
    {
        if ($locale === null || $locale === '') {
            return $locale;
        }

        $language = strtolower($locale);
        if (in_array($language, $this->languages, true)) {
            return $locale;
        }

        $base = substr($language, 0, 2);

        return in_array($base, $this->languages, true) ? $base : null;
    }
}
