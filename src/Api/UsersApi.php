<?php
/**
 * UsersApi
 * PHP version 8.1
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */

/**
 * Lichess.org API reference
 *
 * # Introduction Welcome to the reference for the Lichess API! Lichess is free/libre, open-source chess server powered by volunteers and donations. - Get help in the [Lichess Discord channel](https://discord.gg/lichess) - API demo app with OAuth2 login and gameplay: [source](https://github.com/lichess-org/api-demo) / [demo](https://lichess-org.github.io/api-demo/) - API UI app with OAuth2 login and endpoint forms: [source](https://github.com/lichess-org/api-ui) / [website](https://lichess.org/api/ui) - [Contribute to this documentation on Github](https://github.com/lichess-org/api) - Check out [Lichess widgets to embed in your website](https://lichess.org/developers) - [Download all Lichess rated games](https://database.lichess.org/) - [Download all Lichess puzzles with themes, ratings and votes](https://database.lichess.org/#puzzles) - [Download all evaluated positions](https://database.lichess.org/#evals)  ## Endpoint All requests go to `https://lichess.org` (unless otherwise specified).  ## Clients - [Python general API](https://github.com/lichess-org/berserk) - [MicroPython general API](https://github.com/mkomon/uberserk) - [Python general API - async](https://pypi.org/project/async-lichess-sdk) - [Python Lichess Bot](https://github.com/lichess-bot-devs/lichess-bot) - [Python Board API for Certabo](https://github.com/haklein/certabo-lichess) - [Java general API](https://github.com/tors42/chariot) - [JavaScript & TypeScript general API](https://github.com/devjiwonchoi/equine) - [LichessNET - C# API Wrapper](https://github.com/Rabergsel/LichessNET) - [.NET general API](https://github.com/Dblike/LichessSharp)  ## Rate limiting All requests are rate limited using various strategies, to ensure the API remains responsive for everyone. Only make one request at a time. If you receive an HTTP response with a [429 status](https://en.wikipedia.org/wiki/List_of_HTTP_status_codes#429), please wait a full minute before resuming API usage.  ## Streaming with ND-JSON Some API endpoints stream their responses as [Newline Delimited JSON a.k.a. **nd-json**](https://github.com/ndjson/ndjson-spec), with one JSON object per line.  Here's a [JavaScript utility function](https://gist.github.com/ornicar/a097406810939cf7be1df8ea30e94f3e) to help reading NDJSON streamed responses.  ## Authentication ### Which authentication method is right for me? [Read about the Lichess API authentication methods and code examples](https://github.com/lichess-org/api/blob/master/example/README.md)  ### Personal Access Token Personal API access tokens allow you to quickly interact with Lichess API without going through an OAuth flow. - [Generate a personal access token](https://lichess.org/account/oauth/token) - `curl https://lichess.org/api/account -H \"Authorization: Bearer {token}\"` - [NodeJS example](https://github.com/lichess-org/api/tree/master/example/oauth-personal-token)  ### Token Security - Keep your tokens secret. Do not share them in public repositories or public forums. - Your tokens can be used to make your account perform arbitrary actions (within the limits of the tokens' scope). You remain responsible for all activities on your account. - Do not hardcode tokens in your application's code. Use environment variables or a secure storage and ensure they are not shipped/exposed to users. Be especially careful that they are not included in frontend bundles or apps that are shipped to users. - If you suspect a token has been compromised, revoke it immediately.  To see your active tokens or revoke them, see [your Personal API access tokens](https://lichess.org/account/oauth/token).  ### Authorization Code Flow with PKCE The authorization code flow with PKCE allows your users to **login with Lichess**. Lichess supports unregistered and public clients (no client authentication, choose any unique client id). The only accepted code challenge method is `S256`. Access tokens are long-lived (expect one year), unless they are revoked. Refresh tokens are not supported.  See the [documentation for the OAuth endpoints](#tag/OAuth) or the [PKCE RFC](https://datatracker.ietf.org/doc/html/rfc7636#section-4) for a precise protocol description.  - [Demo app](https://lichess-org.github.io/api-demo/) - [Minimal client-side example](https://github.com/lichess-org/api/tree/master/example/oauth-app) - [Flask/Python example](https://github.com/lakinwecker/lichess-oauth-flask) - [Java example](https://github.com/tors42/lichess-oauth-pkce-app) - [NodeJS Passport strategy to login with Lichess OAuth2](https://www.npmjs.com/package/passport-lichess)  #### Real life examples - [PyChess](https://github.com/gbtami/pychess-variants) ([source code](https://github.com/gbtami/pychess-variants)) - [Lichess4545](https://www.lichess4545.com/) ([source code](https://github.com/cyanfish/heltour)) - [English Chess Federation](https://ecf.octoknight.com/) - [Rotherham Online Chess](https://rotherhamonlinechess.azurewebsites.net/tournaments)  ### Token format Access tokens and authorization codes match `^[A-Za-z0-9_]+$`. The length of tokens can be increased without notice. Make sure your application can handle at least 512 characters. By convention tokens have a recognizable prefix, but do not rely on this.
 *
 * The version of the OpenAPI document: 2.0.110
 * Contact: contact@lichess.org
 * Generated by: https://openapi-generator.tech
 * Generator version: 7.18.0
 */

/**
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */

namespace Lichess\Api;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\MultipartStream;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\RequestOptions;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Lichess\ApiException;
use Lichess\Configuration;
use Lichess\FormDataProcessor;
use Lichess\HeaderSelector;
use Lichess\ObjectSerializer;

/**
 * UsersApi Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class UsersApi
{
    /**
     * @var ClientInterface
     */
    protected $client;

    /**
     * @var Configuration
     */
    protected $config;

    /**
     * @var HeaderSelector
     */
    protected $headerSelector;

    /**
     * @var int Host index
     */
    protected $hostIndex;

    /** @var string[] $contentTypes **/
    public const contentTypes = [
        'apiCrosstable' => [
            'application/json',
        ],
        'apiPlayerAutocomplete' => [
            'application/json',
        ],
        'apiUser' => [
            'application/json',
        ],
        'apiUserActivity' => [
            'application/json',
        ],
        'apiUserPerf' => [
            'application/json',
        ],
        'apiUserRatingHistory' => [
            'application/json',
        ],
        'apiUsers' => [
            'text/plain',
        ],
        'apiUsersStatus' => [
            'application/json',
        ],
        'player' => [
            'application/json',
        ],
        'playerTopNbPerfType' => [
            'application/json',
        ],
        'readNote' => [
            'application/json',
        ],
        'streamerLive' => [
            'application/json',
        ],
        'writeNote' => [
            'application/x-www-form-urlencoded',
        ],
    ];

    /**
     * @param ClientInterface $client
     * @param Configuration   $config
     * @param HeaderSelector  $selector
     * @param int             $hostIndex (Optional) host index to select the list of hosts if defined in the OpenAPI spec
     */
    public function __construct(
        ?ClientInterface $client = null,
        ?Configuration $config = null,
        ?HeaderSelector $selector = null,
        int $hostIndex = 0
    ) {
        $this->client = $client ?: new Client();
        $this->config = $config ?: Configuration::getDefaultConfiguration();
        $this->headerSelector = $selector ?: new HeaderSelector();
        $this->hostIndex = $hostIndex;
    }

    /**
     * Set the host index
     *
     * @param int $hostIndex Host index (required)
     */
    public function setHostIndex($hostIndex): void
    {
        $this->hostIndex = $hostIndex;
    }

    /**
     * Get the host index
     *
     * @return int Host index
     */
    public function getHostIndex()
    {
        return $this->hostIndex;
    }

    /**
     * @return Configuration
     */
    public function getConfig()
    {
        return $this->config;
    }

    /**
     * Operation apiCrosstable
     *
     * Get crosstable
     *
     * @param  string $user1 user1 (required)
     * @param  string $user2 user2 (required)
     * @param  bool|null $matchup Whether to get the current match data, if any (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiCrosstable'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Crosstable
     */
    public function apiCrosstable($user1, $user2, $matchup = null, string $contentType = self::contentTypes['apiCrosstable'][0])
    {
        list($response) = $this->apiCrosstableWithHttpInfo($user1, $user2, $matchup, $contentType);
        return $response;
    }

    /**
     * Operation apiCrosstableWithHttpInfo
     *
     * Get crosstable
     *
     * @param  string $user1 (required)
     * @param  string $user2 (required)
     * @param  bool|null $matchup Whether to get the current match data, if any (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiCrosstable'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Crosstable, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiCrosstableWithHttpInfo($user1, $user2, $matchup = null, string $contentType = self::contentTypes['apiCrosstable'][0])
    {
        $request = $this->apiCrosstableRequest($user1, $user2, $matchup, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\Crosstable',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Lichess\Model\Crosstable',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\Crosstable',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiCrosstableAsync
     *
     * Get crosstable
     *
     * @param  string $user1 (required)
     * @param  string $user2 (required)
     * @param  bool|null $matchup Whether to get the current match data, if any (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiCrosstable'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiCrosstableAsync($user1, $user2, $matchup = null, string $contentType = self::contentTypes['apiCrosstable'][0])
    {
        return $this->apiCrosstableAsyncWithHttpInfo($user1, $user2, $matchup, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiCrosstableAsyncWithHttpInfo
     *
     * Get crosstable
     *
     * @param  string $user1 (required)
     * @param  string $user2 (required)
     * @param  bool|null $matchup Whether to get the current match data, if any (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiCrosstable'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiCrosstableAsyncWithHttpInfo($user1, $user2, $matchup = null, string $contentType = self::contentTypes['apiCrosstable'][0])
    {
        $returnType = '\Lichess\Model\Crosstable';
        $request = $this->apiCrosstableRequest($user1, $user2, $matchup, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiCrosstable'
     *
     * @param  string $user1 (required)
     * @param  string $user2 (required)
     * @param  bool|null $matchup Whether to get the current match data, if any (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiCrosstable'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiCrosstableRequest($user1, $user2, $matchup = null, string $contentType = self::contentTypes['apiCrosstable'][0])
    {

        // verify the required parameter 'user1' is set
        if ($user1 === null || (is_array($user1) && count($user1) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $user1 when calling apiCrosstable'
            );
        }

        // verify the required parameter 'user2' is set
        if ($user2 === null || (is_array($user2) && count($user2) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $user2 when calling apiCrosstable'
            );
        }



        $resourcePath = '/api/crosstable/{user1}/{user2}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $matchup,
            'matchup', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);


        // path params
        if ($user1 !== null) {
            $resourcePath = str_replace(
                '{' . 'user1' . '}',
                ObjectSerializer::toPathValue($user1),
                $resourcePath
            );
        }
        // path params
        if ($user2 !== null) {
            $resourcePath = str_replace(
                '{' . 'user2' . '}',
                ObjectSerializer::toPathValue($user2),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }


        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiPlayerAutocomplete
     *
     * Autocomplete usernames
     *
     * @param  string $term The beginning of a username (required)
     * @param  bool|null $exists If &#x60;true&#x60;, only checks if the user exists. (optional, default to false)
     * @param  bool|null $object - &#x60;false&#x60; returns an array of usernames - &#x60;true&#x60; returns an object with matching users (optional, default to false)
     * @param  bool|null $names - &#x60;false&#x60; returns an array of usernames - &#x60;true&#x60; returns an array of usernames with preferred casing (optional, default to false)
     * @param  bool|null $friend Returns followed players matching &#x60;term&#x60; if any, else returns other players. Requires [OAuth](#tag/OAuth). (optional)
     * @param  string|null $team Search within a team. Use team ID/slug. (optional)
     * @param  string|null $tour Search within a arena tournament. Use tournament ID. (optional)
     * @param  string|null $swiss Search within a Swiss tournament. (optional)
     * @param  bool|null $teacher Only search for players who also have a teacher role. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPlayerAutocomplete'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ApiPlayerAutocomplete200Response
     */
    public function apiPlayerAutocomplete($term, $exists = false, $object = false, $names = false, $friend = null, $team = null, $tour = null, $swiss = null, $teacher = false, string $contentType = self::contentTypes['apiPlayerAutocomplete'][0])
    {
        list($response) = $this->apiPlayerAutocompleteWithHttpInfo($term, $exists, $object, $names, $friend, $team, $tour, $swiss, $teacher, $contentType);
        return $response;
    }

    /**
     * Operation apiPlayerAutocompleteWithHttpInfo
     *
     * Autocomplete usernames
     *
     * @param  string $term The beginning of a username (required)
     * @param  bool|null $exists If &#x60;true&#x60;, only checks if the user exists. (optional, default to false)
     * @param  bool|null $object - &#x60;false&#x60; returns an array of usernames - &#x60;true&#x60; returns an object with matching users (optional, default to false)
     * @param  bool|null $names - &#x60;false&#x60; returns an array of usernames - &#x60;true&#x60; returns an array of usernames with preferred casing (optional, default to false)
     * @param  bool|null $friend Returns followed players matching &#x60;term&#x60; if any, else returns other players. Requires [OAuth](#tag/OAuth). (optional)
     * @param  string|null $team Search within a team. Use team ID/slug. (optional)
     * @param  string|null $tour Search within a arena tournament. Use tournament ID. (optional)
     * @param  string|null $swiss Search within a Swiss tournament. (optional)
     * @param  bool|null $teacher Only search for players who also have a teacher role. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPlayerAutocomplete'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ApiPlayerAutocomplete200Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiPlayerAutocompleteWithHttpInfo($term, $exists = false, $object = false, $names = false, $friend = null, $team = null, $tour = null, $swiss = null, $teacher = false, string $contentType = self::contentTypes['apiPlayerAutocomplete'][0])
    {
        $request = $this->apiPlayerAutocompleteRequest($term, $exists, $object, $names, $friend, $team, $tour, $swiss, $teacher, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\ApiPlayerAutocomplete200Response',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Lichess\Model\ApiPlayerAutocomplete200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ApiPlayerAutocomplete200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiPlayerAutocompleteAsync
     *
     * Autocomplete usernames
     *
     * @param  string $term The beginning of a username (required)
     * @param  bool|null $exists If &#x60;true&#x60;, only checks if the user exists. (optional, default to false)
     * @param  bool|null $object - &#x60;false&#x60; returns an array of usernames - &#x60;true&#x60; returns an object with matching users (optional, default to false)
     * @param  bool|null $names - &#x60;false&#x60; returns an array of usernames - &#x60;true&#x60; returns an array of usernames with preferred casing (optional, default to false)
     * @param  bool|null $friend Returns followed players matching &#x60;term&#x60; if any, else returns other players. Requires [OAuth](#tag/OAuth). (optional)
     * @param  string|null $team Search within a team. Use team ID/slug. (optional)
     * @param  string|null $tour Search within a arena tournament. Use tournament ID. (optional)
     * @param  string|null $swiss Search within a Swiss tournament. (optional)
     * @param  bool|null $teacher Only search for players who also have a teacher role. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPlayerAutocomplete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPlayerAutocompleteAsync($term, $exists = false, $object = false, $names = false, $friend = null, $team = null, $tour = null, $swiss = null, $teacher = false, string $contentType = self::contentTypes['apiPlayerAutocomplete'][0])
    {
        return $this->apiPlayerAutocompleteAsyncWithHttpInfo($term, $exists, $object, $names, $friend, $team, $tour, $swiss, $teacher, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiPlayerAutocompleteAsyncWithHttpInfo
     *
     * Autocomplete usernames
     *
     * @param  string $term The beginning of a username (required)
     * @param  bool|null $exists If &#x60;true&#x60;, only checks if the user exists. (optional, default to false)
     * @param  bool|null $object - &#x60;false&#x60; returns an array of usernames - &#x60;true&#x60; returns an object with matching users (optional, default to false)
     * @param  bool|null $names - &#x60;false&#x60; returns an array of usernames - &#x60;true&#x60; returns an array of usernames with preferred casing (optional, default to false)
     * @param  bool|null $friend Returns followed players matching &#x60;term&#x60; if any, else returns other players. Requires [OAuth](#tag/OAuth). (optional)
     * @param  string|null $team Search within a team. Use team ID/slug. (optional)
     * @param  string|null $tour Search within a arena tournament. Use tournament ID. (optional)
     * @param  string|null $swiss Search within a Swiss tournament. (optional)
     * @param  bool|null $teacher Only search for players who also have a teacher role. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPlayerAutocomplete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPlayerAutocompleteAsyncWithHttpInfo($term, $exists = false, $object = false, $names = false, $friend = null, $team = null, $tour = null, $swiss = null, $teacher = false, string $contentType = self::contentTypes['apiPlayerAutocomplete'][0])
    {
        $returnType = '\Lichess\Model\ApiPlayerAutocomplete200Response';
        $request = $this->apiPlayerAutocompleteRequest($term, $exists, $object, $names, $friend, $team, $tour, $swiss, $teacher, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiPlayerAutocomplete'
     *
     * @param  string $term The beginning of a username (required)
     * @param  bool|null $exists If &#x60;true&#x60;, only checks if the user exists. (optional, default to false)
     * @param  bool|null $object - &#x60;false&#x60; returns an array of usernames - &#x60;true&#x60; returns an object with matching users (optional, default to false)
     * @param  bool|null $names - &#x60;false&#x60; returns an array of usernames - &#x60;true&#x60; returns an array of usernames with preferred casing (optional, default to false)
     * @param  bool|null $friend Returns followed players matching &#x60;term&#x60; if any, else returns other players. Requires [OAuth](#tag/OAuth). (optional)
     * @param  string|null $team Search within a team. Use team ID/slug. (optional)
     * @param  string|null $tour Search within a arena tournament. Use tournament ID. (optional)
     * @param  string|null $swiss Search within a Swiss tournament. (optional)
     * @param  bool|null $teacher Only search for players who also have a teacher role. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPlayerAutocomplete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiPlayerAutocompleteRequest($term, $exists = false, $object = false, $names = false, $friend = null, $team = null, $tour = null, $swiss = null, $teacher = false, string $contentType = self::contentTypes['apiPlayerAutocomplete'][0])
    {

        // verify the required parameter 'term' is set
        if ($term === null || (is_array($term) && count($term) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $term when calling apiPlayerAutocomplete'
            );
        }
        if (strlen($term) < 3) {
            throw new \InvalidArgumentException('invalid length for "$term" when calling UsersApi.apiPlayerAutocomplete, must be bigger than or equal to 3.');
        }
        









        $resourcePath = '/api/player/autocomplete';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $term,
            'term', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            true // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $exists,
            'exists', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $object,
            'object', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $names,
            'names', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $friend,
            'friend', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $team,
            'team', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $tour,
            'tour', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $swiss,
            'swiss', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $teacher,
            'teacher', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);




        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires OAuth (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiUser
     *
     * Get user public data
     *
     * @param  string $username username (required)
     * @param  bool|null $trophies Include user trophies (optional, default to false)
     * @param  bool|null $profile Include user profile data (optional, default to true)
     * @param  bool|null $rank Include global lichess ranking for each perf (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUser'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\UserExtended
     */
    public function apiUser($username, $trophies = false, $profile = true, $rank = false, string $contentType = self::contentTypes['apiUser'][0])
    {
        list($response) = $this->apiUserWithHttpInfo($username, $trophies, $profile, $rank, $contentType);
        return $response;
    }

    /**
     * Operation apiUserWithHttpInfo
     *
     * Get user public data
     *
     * @param  string $username (required)
     * @param  bool|null $trophies Include user trophies (optional, default to false)
     * @param  bool|null $profile Include user profile data (optional, default to true)
     * @param  bool|null $rank Include global lichess ranking for each perf (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUser'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\UserExtended, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiUserWithHttpInfo($username, $trophies = false, $profile = true, $rank = false, string $contentType = self::contentTypes['apiUser'][0])
    {
        $request = $this->apiUserRequest($username, $trophies, $profile, $rank, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\UserExtended',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Lichess\Model\UserExtended',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\UserExtended',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiUserAsync
     *
     * Get user public data
     *
     * @param  string $username (required)
     * @param  bool|null $trophies Include user trophies (optional, default to false)
     * @param  bool|null $profile Include user profile data (optional, default to true)
     * @param  bool|null $rank Include global lichess ranking for each perf (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUser'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUserAsync($username, $trophies = false, $profile = true, $rank = false, string $contentType = self::contentTypes['apiUser'][0])
    {
        return $this->apiUserAsyncWithHttpInfo($username, $trophies, $profile, $rank, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiUserAsyncWithHttpInfo
     *
     * Get user public data
     *
     * @param  string $username (required)
     * @param  bool|null $trophies Include user trophies (optional, default to false)
     * @param  bool|null $profile Include user profile data (optional, default to true)
     * @param  bool|null $rank Include global lichess ranking for each perf (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUser'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUserAsyncWithHttpInfo($username, $trophies = false, $profile = true, $rank = false, string $contentType = self::contentTypes['apiUser'][0])
    {
        $returnType = '\Lichess\Model\UserExtended';
        $request = $this->apiUserRequest($username, $trophies, $profile, $rank, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiUser'
     *
     * @param  string $username (required)
     * @param  bool|null $trophies Include user trophies (optional, default to false)
     * @param  bool|null $profile Include user profile data (optional, default to true)
     * @param  bool|null $rank Include global lichess ranking for each perf (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUser'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiUserRequest($username, $trophies = false, $profile = true, $rank = false, string $contentType = self::contentTypes['apiUser'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling apiUser'
            );
        }





        $resourcePath = '/api/user/{username}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $trophies,
            'trophies', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $profile,
            'profile', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $rank,
            'rank', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);


        // path params
        if ($username !== null) {
            $resourcePath = str_replace(
                '{' . 'username' . '}',
                ObjectSerializer::toPathValue($username),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires OAuth (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiUserActivity
     *
     * Get user activity
     *
     * @param  string $username username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserActivity'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\UserActivity[]
     */
    public function apiUserActivity($username, string $contentType = self::contentTypes['apiUserActivity'][0])
    {
        list($response) = $this->apiUserActivityWithHttpInfo($username, $contentType);
        return $response;
    }

    /**
     * Operation apiUserActivityWithHttpInfo
     *
     * Get user activity
     *
     * @param  string $username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserActivity'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\UserActivity[], HTTP status code, HTTP response headers (array of strings)
     */
    public function apiUserActivityWithHttpInfo($username, string $contentType = self::contentTypes['apiUserActivity'][0])
    {
        $request = $this->apiUserActivityRequest($username, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\UserActivity[]',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Lichess\Model\UserActivity[]',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\UserActivity[]',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiUserActivityAsync
     *
     * Get user activity
     *
     * @param  string $username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserActivity'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUserActivityAsync($username, string $contentType = self::contentTypes['apiUserActivity'][0])
    {
        return $this->apiUserActivityAsyncWithHttpInfo($username, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiUserActivityAsyncWithHttpInfo
     *
     * Get user activity
     *
     * @param  string $username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserActivity'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUserActivityAsyncWithHttpInfo($username, string $contentType = self::contentTypes['apiUserActivity'][0])
    {
        $returnType = '\Lichess\Model\UserActivity[]';
        $request = $this->apiUserActivityRequest($username, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiUserActivity'
     *
     * @param  string $username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserActivity'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiUserActivityRequest($username, string $contentType = self::contentTypes['apiUserActivity'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling apiUserActivity'
            );
        }


        $resourcePath = '/api/user/{username}/activity';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($username !== null) {
            $resourcePath = str_replace(
                '{' . 'username' . '}',
                ObjectSerializer::toPathValue($username),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }


        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiUserPerf
     *
     * Get performance statistics of a user
     *
     * @param  string $username username (required)
     * @param  \Lichess\Model\PerfType $perf perf (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserPerf'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\PerfStat
     */
    public function apiUserPerf($username, $perf, string $contentType = self::contentTypes['apiUserPerf'][0])
    {
        list($response) = $this->apiUserPerfWithHttpInfo($username, $perf, $contentType);
        return $response;
    }

    /**
     * Operation apiUserPerfWithHttpInfo
     *
     * Get performance statistics of a user
     *
     * @param  string $username (required)
     * @param  \Lichess\Model\PerfType $perf (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserPerf'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\PerfStat, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiUserPerfWithHttpInfo($username, $perf, string $contentType = self::contentTypes['apiUserPerf'][0])
    {
        $request = $this->apiUserPerfRequest($username, $perf, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\PerfStat',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Lichess\Model\PerfStat',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\PerfStat',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiUserPerfAsync
     *
     * Get performance statistics of a user
     *
     * @param  string $username (required)
     * @param  \Lichess\Model\PerfType $perf (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserPerf'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUserPerfAsync($username, $perf, string $contentType = self::contentTypes['apiUserPerf'][0])
    {
        return $this->apiUserPerfAsyncWithHttpInfo($username, $perf, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiUserPerfAsyncWithHttpInfo
     *
     * Get performance statistics of a user
     *
     * @param  string $username (required)
     * @param  \Lichess\Model\PerfType $perf (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserPerf'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUserPerfAsyncWithHttpInfo($username, $perf, string $contentType = self::contentTypes['apiUserPerf'][0])
    {
        $returnType = '\Lichess\Model\PerfStat';
        $request = $this->apiUserPerfRequest($username, $perf, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiUserPerf'
     *
     * @param  string $username (required)
     * @param  \Lichess\Model\PerfType $perf (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserPerf'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiUserPerfRequest($username, $perf, string $contentType = self::contentTypes['apiUserPerf'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling apiUserPerf'
            );
        }

        // verify the required parameter 'perf' is set
        if ($perf === null || (is_array($perf) && count($perf) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $perf when calling apiUserPerf'
            );
        }


        $resourcePath = '/api/user/{username}/perf/{perf}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($username !== null) {
            $resourcePath = str_replace(
                '{' . 'username' . '}',
                ObjectSerializer::toPathValue($username),
                $resourcePath
            );
        }
        // path params
        if ($perf !== null) {
            $resourcePath = str_replace(
                '{' . 'perf' . '}',
                ObjectSerializer::toPathValue($perf),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }


        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiUserRatingHistory
     *
     * Get rating history of a user
     *
     * @param  string $username username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserRatingHistory'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\RatingHistoryEntry[]
     */
    public function apiUserRatingHistory($username, string $contentType = self::contentTypes['apiUserRatingHistory'][0])
    {
        list($response) = $this->apiUserRatingHistoryWithHttpInfo($username, $contentType);
        return $response;
    }

    /**
     * Operation apiUserRatingHistoryWithHttpInfo
     *
     * Get rating history of a user
     *
     * @param  string $username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserRatingHistory'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\RatingHistoryEntry[], HTTP status code, HTTP response headers (array of strings)
     */
    public function apiUserRatingHistoryWithHttpInfo($username, string $contentType = self::contentTypes['apiUserRatingHistory'][0])
    {
        $request = $this->apiUserRatingHistoryRequest($username, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\RatingHistoryEntry[]',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Lichess\Model\RatingHistoryEntry[]',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\RatingHistoryEntry[]',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiUserRatingHistoryAsync
     *
     * Get rating history of a user
     *
     * @param  string $username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserRatingHistory'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUserRatingHistoryAsync($username, string $contentType = self::contentTypes['apiUserRatingHistory'][0])
    {
        return $this->apiUserRatingHistoryAsyncWithHttpInfo($username, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiUserRatingHistoryAsyncWithHttpInfo
     *
     * Get rating history of a user
     *
     * @param  string $username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserRatingHistory'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUserRatingHistoryAsyncWithHttpInfo($username, string $contentType = self::contentTypes['apiUserRatingHistory'][0])
    {
        $returnType = '\Lichess\Model\RatingHistoryEntry[]';
        $request = $this->apiUserRatingHistoryRequest($username, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiUserRatingHistory'
     *
     * @param  string $username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserRatingHistory'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiUserRatingHistoryRequest($username, string $contentType = self::contentTypes['apiUserRatingHistory'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling apiUserRatingHistory'
            );
        }


        $resourcePath = '/api/user/{username}/rating-history';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($username !== null) {
            $resourcePath = str_replace(
                '{' . 'username' . '}',
                ObjectSerializer::toPathValue($username),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }


        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiUsers
     *
     * Get users by ID
     *
     * @param  string $body User IDs separated by commas. (required)
     * @param  bool|null $profile Include user profile data (optional, default to true)
     * @param  bool|null $rank Include global lichess ranking for each perf (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUsers'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\User[]
     */
    public function apiUsers($body, $profile = true, $rank = false, string $contentType = self::contentTypes['apiUsers'][0])
    {
        list($response) = $this->apiUsersWithHttpInfo($body, $profile, $rank, $contentType);
        return $response;
    }

    /**
     * Operation apiUsersWithHttpInfo
     *
     * Get users by ID
     *
     * @param  string $body User IDs separated by commas. (required)
     * @param  bool|null $profile Include user profile data (optional, default to true)
     * @param  bool|null $rank Include global lichess ranking for each perf (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUsers'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\User[], HTTP status code, HTTP response headers (array of strings)
     */
    public function apiUsersWithHttpInfo($body, $profile = true, $rank = false, string $contentType = self::contentTypes['apiUsers'][0])
    {
        $request = $this->apiUsersRequest($body, $profile, $rank, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\User[]',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Lichess\Model\User[]',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\User[]',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiUsersAsync
     *
     * Get users by ID
     *
     * @param  string $body User IDs separated by commas. (required)
     * @param  bool|null $profile Include user profile data (optional, default to true)
     * @param  bool|null $rank Include global lichess ranking for each perf (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUsers'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUsersAsync($body, $profile = true, $rank = false, string $contentType = self::contentTypes['apiUsers'][0])
    {
        return $this->apiUsersAsyncWithHttpInfo($body, $profile, $rank, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiUsersAsyncWithHttpInfo
     *
     * Get users by ID
     *
     * @param  string $body User IDs separated by commas. (required)
     * @param  bool|null $profile Include user profile data (optional, default to true)
     * @param  bool|null $rank Include global lichess ranking for each perf (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUsers'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUsersAsyncWithHttpInfo($body, $profile = true, $rank = false, string $contentType = self::contentTypes['apiUsers'][0])
    {
        $returnType = '\Lichess\Model\User[]';
        $request = $this->apiUsersRequest($body, $profile, $rank, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiUsers'
     *
     * @param  string $body User IDs separated by commas. (required)
     * @param  bool|null $profile Include user profile data (optional, default to true)
     * @param  bool|null $rank Include global lichess ranking for each perf (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUsers'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiUsersRequest($body, $profile = true, $rank = false, string $contentType = self::contentTypes['apiUsers'][0])
    {

        // verify the required parameter 'body' is set
        if ($body === null || (is_array($body) && count($body) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $body when calling apiUsers'
            );
        }




        $resourcePath = '/api/users';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $profile,
            'profile', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $rank,
            'rank', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);




        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($body)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($body));
            } else {
                $httpBody = $body;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }


        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiUsersStatus
     *
     * Get real-time users status
     *
     * @param  string $ids User IDs separated by commas. Up to 100 IDs. (required)
     * @param  bool|null $with_signal Also return the network signal of the player, when available. It ranges from 1 (poor connection, lag &gt; 500ms) to 4 (great connection, lag &lt; 150ms) Defaults to &#x60;false&#x60; to preserve server resources. (optional)
     * @param  bool|null $with_game_ids Also return the ID of the game being played, if any, for each player, in a &#x60;playingId&#x60; field. Defaults to &#x60;false&#x60; to preserve server resources. (optional)
     * @param  bool|null $with_game_metas Also return the id, time control and variant of the game being played, if any, for each player, in a &#x60;playing&#x60; field. Defaults to &#x60;false&#x60; to preserve server resources. Disables &#x60;withGameIds&#x60;. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUsersStatus'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ApiUsersStatus200ResponseInner[]
     */
    public function apiUsersStatus($ids, $with_signal = null, $with_game_ids = null, $with_game_metas = null, string $contentType = self::contentTypes['apiUsersStatus'][0])
    {
        list($response) = $this->apiUsersStatusWithHttpInfo($ids, $with_signal, $with_game_ids, $with_game_metas, $contentType);
        return $response;
    }

    /**
     * Operation apiUsersStatusWithHttpInfo
     *
     * Get real-time users status
     *
     * @param  string $ids User IDs separated by commas. Up to 100 IDs. (required)
     * @param  bool|null $with_signal Also return the network signal of the player, when available. It ranges from 1 (poor connection, lag &gt; 500ms) to 4 (great connection, lag &lt; 150ms) Defaults to &#x60;false&#x60; to preserve server resources. (optional)
     * @param  bool|null $with_game_ids Also return the ID of the game being played, if any, for each player, in a &#x60;playingId&#x60; field. Defaults to &#x60;false&#x60; to preserve server resources. (optional)
     * @param  bool|null $with_game_metas Also return the id, time control and variant of the game being played, if any, for each player, in a &#x60;playing&#x60; field. Defaults to &#x60;false&#x60; to preserve server resources. Disables &#x60;withGameIds&#x60;. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUsersStatus'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ApiUsersStatus200ResponseInner[], HTTP status code, HTTP response headers (array of strings)
     */
    public function apiUsersStatusWithHttpInfo($ids, $with_signal = null, $with_game_ids = null, $with_game_metas = null, string $contentType = self::contentTypes['apiUsersStatus'][0])
    {
        $request = $this->apiUsersStatusRequest($ids, $with_signal, $with_game_ids, $with_game_metas, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\ApiUsersStatus200ResponseInner[]',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Lichess\Model\ApiUsersStatus200ResponseInner[]',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ApiUsersStatus200ResponseInner[]',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiUsersStatusAsync
     *
     * Get real-time users status
     *
     * @param  string $ids User IDs separated by commas. Up to 100 IDs. (required)
     * @param  bool|null $with_signal Also return the network signal of the player, when available. It ranges from 1 (poor connection, lag &gt; 500ms) to 4 (great connection, lag &lt; 150ms) Defaults to &#x60;false&#x60; to preserve server resources. (optional)
     * @param  bool|null $with_game_ids Also return the ID of the game being played, if any, for each player, in a &#x60;playingId&#x60; field. Defaults to &#x60;false&#x60; to preserve server resources. (optional)
     * @param  bool|null $with_game_metas Also return the id, time control and variant of the game being played, if any, for each player, in a &#x60;playing&#x60; field. Defaults to &#x60;false&#x60; to preserve server resources. Disables &#x60;withGameIds&#x60;. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUsersStatus'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUsersStatusAsync($ids, $with_signal = null, $with_game_ids = null, $with_game_metas = null, string $contentType = self::contentTypes['apiUsersStatus'][0])
    {
        return $this->apiUsersStatusAsyncWithHttpInfo($ids, $with_signal, $with_game_ids, $with_game_metas, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiUsersStatusAsyncWithHttpInfo
     *
     * Get real-time users status
     *
     * @param  string $ids User IDs separated by commas. Up to 100 IDs. (required)
     * @param  bool|null $with_signal Also return the network signal of the player, when available. It ranges from 1 (poor connection, lag &gt; 500ms) to 4 (great connection, lag &lt; 150ms) Defaults to &#x60;false&#x60; to preserve server resources. (optional)
     * @param  bool|null $with_game_ids Also return the ID of the game being played, if any, for each player, in a &#x60;playingId&#x60; field. Defaults to &#x60;false&#x60; to preserve server resources. (optional)
     * @param  bool|null $with_game_metas Also return the id, time control and variant of the game being played, if any, for each player, in a &#x60;playing&#x60; field. Defaults to &#x60;false&#x60; to preserve server resources. Disables &#x60;withGameIds&#x60;. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUsersStatus'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUsersStatusAsyncWithHttpInfo($ids, $with_signal = null, $with_game_ids = null, $with_game_metas = null, string $contentType = self::contentTypes['apiUsersStatus'][0])
    {
        $returnType = '\Lichess\Model\ApiUsersStatus200ResponseInner[]';
        $request = $this->apiUsersStatusRequest($ids, $with_signal, $with_game_ids, $with_game_metas, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiUsersStatus'
     *
     * @param  string $ids User IDs separated by commas. Up to 100 IDs. (required)
     * @param  bool|null $with_signal Also return the network signal of the player, when available. It ranges from 1 (poor connection, lag &gt; 500ms) to 4 (great connection, lag &lt; 150ms) Defaults to &#x60;false&#x60; to preserve server resources. (optional)
     * @param  bool|null $with_game_ids Also return the ID of the game being played, if any, for each player, in a &#x60;playingId&#x60; field. Defaults to &#x60;false&#x60; to preserve server resources. (optional)
     * @param  bool|null $with_game_metas Also return the id, time control and variant of the game being played, if any, for each player, in a &#x60;playing&#x60; field. Defaults to &#x60;false&#x60; to preserve server resources. Disables &#x60;withGameIds&#x60;. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUsersStatus'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiUsersStatusRequest($ids, $with_signal = null, $with_game_ids = null, $with_game_metas = null, string $contentType = self::contentTypes['apiUsersStatus'][0])
    {

        // verify the required parameter 'ids' is set
        if ($ids === null || (is_array($ids) && count($ids) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $ids when calling apiUsersStatus'
            );
        }





        $resourcePath = '/api/users/status';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $ids,
            'ids', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            true // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $with_signal,
            'withSignal', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $with_game_ids,
            'withGameIds', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $with_game_metas,
            'withGameMetas', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);




        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }


        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation player
     *
     * Get all top 10
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['player'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Top10s
     */
    public function player(string $contentType = self::contentTypes['player'][0])
    {
        list($response) = $this->playerWithHttpInfo($contentType);
        return $response;
    }

    /**
     * Operation playerWithHttpInfo
     *
     * Get all top 10
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['player'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Top10s, HTTP status code, HTTP response headers (array of strings)
     */
    public function playerWithHttpInfo(string $contentType = self::contentTypes['player'][0])
    {
        $request = $this->playerRequest($contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\Top10s',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Lichess\Model\Top10s',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\Top10s',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation playerAsync
     *
     * Get all top 10
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['player'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function playerAsync(string $contentType = self::contentTypes['player'][0])
    {
        return $this->playerAsyncWithHttpInfo($contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation playerAsyncWithHttpInfo
     *
     * Get all top 10
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['player'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function playerAsyncWithHttpInfo(string $contentType = self::contentTypes['player'][0])
    {
        $returnType = '\Lichess\Model\Top10s';
        $request = $this->playerRequest($contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'player'
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['player'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function playerRequest(string $contentType = self::contentTypes['player'][0])
    {


        $resourcePath = '/api/player';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;





        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }


        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation playerTopNbPerfType
     *
     * Get one leaderboard
     *
     * @param  int $nb How many users to fetch (required)
     * @param  string $perf_type The speed or variant (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['playerTopNbPerfType'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Leaderboard
     */
    public function playerTopNbPerfType($nb, $perf_type, string $contentType = self::contentTypes['playerTopNbPerfType'][0])
    {
        list($response) = $this->playerTopNbPerfTypeWithHttpInfo($nb, $perf_type, $contentType);
        return $response;
    }

    /**
     * Operation playerTopNbPerfTypeWithHttpInfo
     *
     * Get one leaderboard
     *
     * @param  int $nb How many users to fetch (required)
     * @param  string $perf_type The speed or variant (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['playerTopNbPerfType'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Leaderboard, HTTP status code, HTTP response headers (array of strings)
     */
    public function playerTopNbPerfTypeWithHttpInfo($nb, $perf_type, string $contentType = self::contentTypes['playerTopNbPerfType'][0])
    {
        $request = $this->playerTopNbPerfTypeRequest($nb, $perf_type, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\Leaderboard',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Lichess\Model\Leaderboard',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\Leaderboard',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation playerTopNbPerfTypeAsync
     *
     * Get one leaderboard
     *
     * @param  int $nb How many users to fetch (required)
     * @param  string $perf_type The speed or variant (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['playerTopNbPerfType'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function playerTopNbPerfTypeAsync($nb, $perf_type, string $contentType = self::contentTypes['playerTopNbPerfType'][0])
    {
        return $this->playerTopNbPerfTypeAsyncWithHttpInfo($nb, $perf_type, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation playerTopNbPerfTypeAsyncWithHttpInfo
     *
     * Get one leaderboard
     *
     * @param  int $nb How many users to fetch (required)
     * @param  string $perf_type The speed or variant (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['playerTopNbPerfType'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function playerTopNbPerfTypeAsyncWithHttpInfo($nb, $perf_type, string $contentType = self::contentTypes['playerTopNbPerfType'][0])
    {
        $returnType = '\Lichess\Model\Leaderboard';
        $request = $this->playerTopNbPerfTypeRequest($nb, $perf_type, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'playerTopNbPerfType'
     *
     * @param  int $nb How many users to fetch (required)
     * @param  string $perf_type The speed or variant (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['playerTopNbPerfType'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function playerTopNbPerfTypeRequest($nb, $perf_type, string $contentType = self::contentTypes['playerTopNbPerfType'][0])
    {

        // verify the required parameter 'nb' is set
        if ($nb === null || (is_array($nb) && count($nb) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $nb when calling playerTopNbPerfType'
            );
        }
        if ($nb > 200) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling UsersApi.playerTopNbPerfType, must be smaller than or equal to 200.');
        }
        if ($nb < 1) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling UsersApi.playerTopNbPerfType, must be bigger than or equal to 1.');
        }
        
        // verify the required parameter 'perf_type' is set
        if ($perf_type === null || (is_array($perf_type) && count($perf_type) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $perf_type when calling playerTopNbPerfType'
            );
        }


        $resourcePath = '/api/player/top/{nb}/{perfType}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($nb !== null) {
            $resourcePath = str_replace(
                '{' . 'nb' . '}',
                ObjectSerializer::toPathValue($nb),
                $resourcePath
            );
        }
        // path params
        if ($perf_type !== null) {
            $resourcePath = str_replace(
                '{' . 'perfType' . '}',
                ObjectSerializer::toPathValue($perf_type),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/vnd.lichess.v3+json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }


        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation readNote
     *
     * Get notes for a user
     *
     * @param  string $username username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['readNote'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\UserNote[]
     */
    public function readNote($username, string $contentType = self::contentTypes['readNote'][0])
    {
        list($response) = $this->readNoteWithHttpInfo($username, $contentType);
        return $response;
    }

    /**
     * Operation readNoteWithHttpInfo
     *
     * Get notes for a user
     *
     * @param  string $username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['readNote'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\UserNote[], HTTP status code, HTTP response headers (array of strings)
     */
    public function readNoteWithHttpInfo($username, string $contentType = self::contentTypes['readNote'][0])
    {
        $request = $this->readNoteRequest($username, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\UserNote[]',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Lichess\Model\UserNote[]',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\UserNote[]',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation readNoteAsync
     *
     * Get notes for a user
     *
     * @param  string $username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['readNote'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function readNoteAsync($username, string $contentType = self::contentTypes['readNote'][0])
    {
        return $this->readNoteAsyncWithHttpInfo($username, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation readNoteAsyncWithHttpInfo
     *
     * Get notes for a user
     *
     * @param  string $username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['readNote'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function readNoteAsyncWithHttpInfo($username, string $contentType = self::contentTypes['readNote'][0])
    {
        $returnType = '\Lichess\Model\UserNote[]';
        $request = $this->readNoteRequest($username, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'readNote'
     *
     * @param  string $username (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['readNote'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function readNoteRequest($username, string $contentType = self::contentTypes['readNote'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling readNote'
            );
        }


        $resourcePath = '/api/user/{username}/note';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($username !== null) {
            $resourcePath = str_replace(
                '{' . 'username' . '}',
                ObjectSerializer::toPathValue($username),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires OAuth (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation streamerLive
     *
     * Get live streamers
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['streamerLive'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\StreamerLive200ResponseInner[]
     */
    public function streamerLive(string $contentType = self::contentTypes['streamerLive'][0])
    {
        list($response) = $this->streamerLiveWithHttpInfo($contentType);
        return $response;
    }

    /**
     * Operation streamerLiveWithHttpInfo
     *
     * Get live streamers
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['streamerLive'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\StreamerLive200ResponseInner[], HTTP status code, HTTP response headers (array of strings)
     */
    public function streamerLiveWithHttpInfo(string $contentType = self::contentTypes['streamerLive'][0])
    {
        $request = $this->streamerLiveRequest($contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\StreamerLive200ResponseInner[]',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Lichess\Model\StreamerLive200ResponseInner[]',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\StreamerLive200ResponseInner[]',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation streamerLiveAsync
     *
     * Get live streamers
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['streamerLive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function streamerLiveAsync(string $contentType = self::contentTypes['streamerLive'][0])
    {
        return $this->streamerLiveAsyncWithHttpInfo($contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation streamerLiveAsyncWithHttpInfo
     *
     * Get live streamers
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['streamerLive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function streamerLiveAsyncWithHttpInfo(string $contentType = self::contentTypes['streamerLive'][0])
    {
        $returnType = '\Lichess\Model\StreamerLive200ResponseInner[]';
        $request = $this->streamerLiveRequest($contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'streamerLive'
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['streamerLive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function streamerLiveRequest(string $contentType = self::contentTypes['streamerLive'][0])
    {


        $resourcePath = '/api/streamer/live';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;





        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }


        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation writeNote
     *
     * Add a note for a user
     *
     * @param  string $username username (required)
     * @param  string $text The contents of the note (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['writeNote'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok
     */
    public function writeNote($username, $text, string $contentType = self::contentTypes['writeNote'][0])
    {
        list($response) = $this->writeNoteWithHttpInfo($username, $text, $contentType);
        return $response;
    }

    /**
     * Operation writeNoteWithHttpInfo
     *
     * Add a note for a user
     *
     * @param  string $username (required)
     * @param  string $text The contents of the note (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['writeNote'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok, HTTP status code, HTTP response headers (array of strings)
     */
    public function writeNoteWithHttpInfo($username, $text, string $contentType = self::contentTypes['writeNote'][0])
    {
        $request = $this->writeNoteRequest($username, $text, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\Ok',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Lichess\Model\Ok',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\Ok',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation writeNoteAsync
     *
     * Add a note for a user
     *
     * @param  string $username (required)
     * @param  string $text The contents of the note (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['writeNote'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function writeNoteAsync($username, $text, string $contentType = self::contentTypes['writeNote'][0])
    {
        return $this->writeNoteAsyncWithHttpInfo($username, $text, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation writeNoteAsyncWithHttpInfo
     *
     * Add a note for a user
     *
     * @param  string $username (required)
     * @param  string $text The contents of the note (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['writeNote'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function writeNoteAsyncWithHttpInfo($username, $text, string $contentType = self::contentTypes['writeNote'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->writeNoteRequest($username, $text, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'writeNote'
     *
     * @param  string $username (required)
     * @param  string $text The contents of the note (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['writeNote'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function writeNoteRequest($username, $text, string $contentType = self::contentTypes['writeNote'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling writeNote'
            );
        }

        // verify the required parameter 'text' is set
        if ($text === null || (is_array($text) && count($text) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $text when calling writeNote'
            );
        }


        $resourcePath = '/api/user/{username}/note';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($username !== null) {
            $resourcePath = str_replace(
                '{' . 'username' . '}',
                ObjectSerializer::toPathValue($username),
                $resourcePath
            );
        }

        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'text' => $text,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires OAuth (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Create http client option
     *
     * @throws \RuntimeException on file opening failure
     * @return array of http client options
     */
    protected function createHttpClientOption()
    {
        $options = [];
        if ($this->config->getDebug()) {
            $options[RequestOptions::DEBUG] = fopen($this->config->getDebugFile(), 'a');
            if (!$options[RequestOptions::DEBUG]) {
                throw new \RuntimeException('Failed to open the debug file: ' . $this->config->getDebugFile());
            }
        }

        if ($this->config->getCertFile()) {
            $options[RequestOptions::CERT] = $this->config->getCertFile();
        }

        if ($this->config->getKeyFile()) {
            $options[RequestOptions::SSL_KEY] = $this->config->getKeyFile();
        }

        return $options;
    }

    private function handleResponseWithDataType(
        string $dataType,
        RequestInterface $request,
        ResponseInterface $response
    ): array {
        if ($dataType === '\SplFileObject') {
            $content = $response->getBody(); //stream goes to serializer
        } else {
            $content = (string) $response->getBody();
            if ($dataType !== 'string') {
                try {
                    $content = json_decode($content, false, 512, JSON_THROW_ON_ERROR);
                } catch (\JsonException $exception) {
                    throw new ApiException(
                        sprintf(
                            'Error JSON decoding server response (%s)',
                            $request->getUri()
                        ),
                        $response->getStatusCode(),
                        $response->getHeaders(),
                        $content
                    );
                }
            }
        }

        return [
            ObjectSerializer::deserialize($content, $dataType, []),
            $response->getStatusCode(),
            $response->getHeaders()
        ];
    }

    private function responseWithinRangeCode(
        string $rangeCode,
        int $statusCode
    ): bool {
        $left = (int) ($rangeCode[0].'00');
        $right = (int) ($rangeCode[0].'99');

        return $statusCode >= $left && $statusCode <= $right;
    }
}
