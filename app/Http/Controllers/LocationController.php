<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client;

class LocationController extends Controller
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => env('GEONAMES_API_URL'),
        ]);
    }

    public function getStates()
    {
        $response = $this->client->get('childrenJSON', [
            'query' => [
                'geonameId' => env('GEONAMES_US_ID'),
                'username' => env('GEONAMES_USERNAME'),
            ]
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        if( empty($data['geonames']) ) return [];

        return $data['geonames'];
    }

    public function getCountiesByState($stateGeonameId)
    {
        $response = $this->client->get('childrenJSON', [
            'query' => [
                'geonameId' => $stateGeonameId,
                'username' => env('GEONAMES_USERNAME'),
            ]
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        if( empty($data['geonames']) ) return [];

        return $data['geonames'];
    }

    public function getCitiesByCounty($countyGeonameId)
    {
        $response = $this->client->get('childrenJSON', [
            'query' => [
                'geonameId' => $countyGeonameId,
                'username' => env('GEONAMES_USERNAME'),
            ]
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        if( empty($data['geonames']) ) return [];

        return $data['geonames'];
    }

    public function getZipCodesByCity($cityGeonameId)
    {
        $response = $this->client->get('postalCodeLookupJSON', [
            'query' => [
                'placename' => $cityGeonameId,
                'country' => 'US',
                'username' => env('GEONAMES_USERNAME'),
            ]
        ]);

        return json_decode($response->getBody()->getContents(), true)['postalcodes'];
    }
}
