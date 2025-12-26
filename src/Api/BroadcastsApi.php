<?php
/**
 * BroadcastsApi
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
 * BroadcastsApi Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class BroadcastsApi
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
        'broadcastAllRoundsPgn' => [
            'application/json',
        ],
        'broadcastMyRoundsGet' => [
            'application/json',
        ],
        'broadcastPlayerGet' => [
            'application/json',
        ],
        'broadcastPlayersGet' => [
            'application/json',
        ],
        'broadcastPush' => [
            'text/plain',
        ],
        'broadcastRoundCreate' => [
            'application/x-www-form-urlencoded',
        ],
        'broadcastRoundGet' => [
            'application/json',
        ],
        'broadcastRoundPgn' => [
            'application/json',
        ],
        'broadcastRoundReset' => [
            'application/json',
        ],
        'broadcastRoundUpdate' => [
            'application/x-www-form-urlencoded',
        ],
        'broadcastStreamRoundPgn' => [
            'application/json',
        ],
        'broadcastTourCreate' => [
            'application/x-www-form-urlencoded',
        ],
        'broadcastTourGet' => [
            'application/json',
        ],
        'broadcastTourUpdate' => [
            'application/x-www-form-urlencoded',
        ],
        'broadcastsByUser' => [
            'application/json',
        ],
        'broadcastsOfficial' => [
            'application/json',
        ],
        'broadcastsSearch' => [
            'application/json',
        ],
        'broadcastsTop' => [
            'application/json',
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
     * Operation broadcastAllRoundsPgn
     *
     * Export all rounds as PGN
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastAllRoundsPgn'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function broadcastAllRoundsPgn($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastAllRoundsPgn'][0])
    {
        list($response) = $this->broadcastAllRoundsPgnWithHttpInfo($broadcast_tournament_id, $contentType);
        return $response;
    }

    /**
     * Operation broadcastAllRoundsPgnWithHttpInfo
     *
     * Export all rounds as PGN
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastAllRoundsPgn'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastAllRoundsPgnWithHttpInfo($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastAllRoundsPgn'][0])
    {
        $request = $this->broadcastAllRoundsPgnRequest($broadcast_tournament_id, $contentType);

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
                        'string',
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
                'string',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'string',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastAllRoundsPgnAsync
     *
     * Export all rounds as PGN
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastAllRoundsPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastAllRoundsPgnAsync($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastAllRoundsPgn'][0])
    {
        return $this->broadcastAllRoundsPgnAsyncWithHttpInfo($broadcast_tournament_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastAllRoundsPgnAsyncWithHttpInfo
     *
     * Export all rounds as PGN
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastAllRoundsPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastAllRoundsPgnAsyncWithHttpInfo($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastAllRoundsPgn'][0])
    {
        $returnType = 'string';
        $request = $this->broadcastAllRoundsPgnRequest($broadcast_tournament_id, $contentType);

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
     * Create request for operation 'broadcastAllRoundsPgn'
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastAllRoundsPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastAllRoundsPgnRequest($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastAllRoundsPgn'][0])
    {

        // verify the required parameter 'broadcast_tournament_id' is set
        if ($broadcast_tournament_id === null || (is_array($broadcast_tournament_id) && count($broadcast_tournament_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $broadcast_tournament_id when calling broadcastAllRoundsPgn'
            );
        }
        if (strlen($broadcast_tournament_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_tournament_id" when calling BroadcastsApi.broadcastAllRoundsPgn, must be smaller than or equal to 8.');
        }
        if (strlen($broadcast_tournament_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_tournament_id" when calling BroadcastsApi.broadcastAllRoundsPgn, must be bigger than or equal to 8.');
        }
        

        $resourcePath = '/api/broadcast/{broadcastTournamentId}.pgn';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($broadcast_tournament_id !== null) {
            $resourcePath = str_replace(
                '{' . 'broadcastTournamentId' . '}',
                ObjectSerializer::toPathValue($broadcast_tournament_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/x-chess-pgn', ],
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
     * Operation broadcastMyRoundsGet
     *
     * Get your broadcast rounds
     *
     * @param  int|null $nb How many rounds to get (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastMyRoundsGet'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\BroadcastMyRound
     */
    public function broadcastMyRoundsGet($nb = null, string $contentType = self::contentTypes['broadcastMyRoundsGet'][0])
    {
        list($response) = $this->broadcastMyRoundsGetWithHttpInfo($nb, $contentType);
        return $response;
    }

    /**
     * Operation broadcastMyRoundsGetWithHttpInfo
     *
     * Get your broadcast rounds
     *
     * @param  int|null $nb How many rounds to get (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastMyRoundsGet'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\BroadcastMyRound, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastMyRoundsGetWithHttpInfo($nb = null, string $contentType = self::contentTypes['broadcastMyRoundsGet'][0])
    {
        $request = $this->broadcastMyRoundsGetRequest($nb, $contentType);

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
                        '\Lichess\Model\BroadcastMyRound',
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
                '\Lichess\Model\BroadcastMyRound',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\BroadcastMyRound',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastMyRoundsGetAsync
     *
     * Get your broadcast rounds
     *
     * @param  int|null $nb How many rounds to get (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastMyRoundsGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastMyRoundsGetAsync($nb = null, string $contentType = self::contentTypes['broadcastMyRoundsGet'][0])
    {
        return $this->broadcastMyRoundsGetAsyncWithHttpInfo($nb, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastMyRoundsGetAsyncWithHttpInfo
     *
     * Get your broadcast rounds
     *
     * @param  int|null $nb How many rounds to get (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastMyRoundsGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastMyRoundsGetAsyncWithHttpInfo($nb = null, string $contentType = self::contentTypes['broadcastMyRoundsGet'][0])
    {
        $returnType = '\Lichess\Model\BroadcastMyRound';
        $request = $this->broadcastMyRoundsGetRequest($nb, $contentType);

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
     * Create request for operation 'broadcastMyRoundsGet'
     *
     * @param  int|null $nb How many rounds to get (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastMyRoundsGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastMyRoundsGetRequest($nb = null, string $contentType = self::contentTypes['broadcastMyRoundsGet'][0])
    {

        if ($nb !== null && $nb < 1) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling BroadcastsApi.broadcastMyRoundsGet, must be bigger than or equal to 1.');
        }
        

        $resourcePath = '/api/broadcast/my-rounds';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $nb,
            'nb', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);




        $headers = $this->headerSelector->selectHeaders(
            ['application/x-ndjson', ],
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
     * Operation broadcastPlayerGet
     *
     * Get a player of a broadcast
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $player_id The unique player ID within the broadcast. This is usually their fideId.  If the player does not have a fideId, it is their name. Consult the [list of players for the broadcast](#tag/Broadcasts/operation/broadcastPlayersGet) for which ID to use. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPlayerGet'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\BroadcastPlayerEntryWithFideAndGames|\Lichess\Model\NotFound
     */
    public function broadcastPlayerGet($broadcast_tournament_id, $player_id, string $contentType = self::contentTypes['broadcastPlayerGet'][0])
    {
        list($response) = $this->broadcastPlayerGetWithHttpInfo($broadcast_tournament_id, $player_id, $contentType);
        return $response;
    }

    /**
     * Operation broadcastPlayerGetWithHttpInfo
     *
     * Get a player of a broadcast
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $player_id The unique player ID within the broadcast. This is usually their fideId.  If the player does not have a fideId, it is their name. Consult the [list of players for the broadcast](#tag/Broadcasts/operation/broadcastPlayersGet) for which ID to use. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPlayerGet'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\BroadcastPlayerEntryWithFideAndGames|\Lichess\Model\NotFound, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastPlayerGetWithHttpInfo($broadcast_tournament_id, $player_id, string $contentType = self::contentTypes['broadcastPlayerGet'][0])
    {
        $request = $this->broadcastPlayerGetRequest($broadcast_tournament_id, $player_id, $contentType);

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
                        '\Lichess\Model\BroadcastPlayerEntryWithFideAndGames',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\NotFound',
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
                '\Lichess\Model\BroadcastPlayerEntryWithFideAndGames',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\BroadcastPlayerEntryWithFideAndGames',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\NotFound',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastPlayerGetAsync
     *
     * Get a player of a broadcast
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $player_id The unique player ID within the broadcast. This is usually their fideId.  If the player does not have a fideId, it is their name. Consult the [list of players for the broadcast](#tag/Broadcasts/operation/broadcastPlayersGet) for which ID to use. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPlayerGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastPlayerGetAsync($broadcast_tournament_id, $player_id, string $contentType = self::contentTypes['broadcastPlayerGet'][0])
    {
        return $this->broadcastPlayerGetAsyncWithHttpInfo($broadcast_tournament_id, $player_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastPlayerGetAsyncWithHttpInfo
     *
     * Get a player of a broadcast
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $player_id The unique player ID within the broadcast. This is usually their fideId.  If the player does not have a fideId, it is their name. Consult the [list of players for the broadcast](#tag/Broadcasts/operation/broadcastPlayersGet) for which ID to use. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPlayerGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastPlayerGetAsyncWithHttpInfo($broadcast_tournament_id, $player_id, string $contentType = self::contentTypes['broadcastPlayerGet'][0])
    {
        $returnType = '\Lichess\Model\BroadcastPlayerEntryWithFideAndGames';
        $request = $this->broadcastPlayerGetRequest($broadcast_tournament_id, $player_id, $contentType);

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
     * Create request for operation 'broadcastPlayerGet'
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $player_id The unique player ID within the broadcast. This is usually their fideId.  If the player does not have a fideId, it is their name. Consult the [list of players for the broadcast](#tag/Broadcasts/operation/broadcastPlayersGet) for which ID to use. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPlayerGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastPlayerGetRequest($broadcast_tournament_id, $player_id, string $contentType = self::contentTypes['broadcastPlayerGet'][0])
    {

        // verify the required parameter 'broadcast_tournament_id' is set
        if ($broadcast_tournament_id === null || (is_array($broadcast_tournament_id) && count($broadcast_tournament_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $broadcast_tournament_id when calling broadcastPlayerGet'
            );
        }
        if (strlen($broadcast_tournament_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_tournament_id" when calling BroadcastsApi.broadcastPlayerGet, must be smaller than or equal to 8.');
        }
        if (strlen($broadcast_tournament_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_tournament_id" when calling BroadcastsApi.broadcastPlayerGet, must be bigger than or equal to 8.');
        }
        
        // verify the required parameter 'player_id' is set
        if ($player_id === null || (is_array($player_id) && count($player_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $player_id when calling broadcastPlayerGet'
            );
        }


        $resourcePath = '/broadcast/{broadcastTournamentId}/players/{playerId}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($broadcast_tournament_id !== null) {
            $resourcePath = str_replace(
                '{' . 'broadcastTournamentId' . '}',
                ObjectSerializer::toPathValue($broadcast_tournament_id),
                $resourcePath
            );
        }
        // path params
        if ($player_id !== null) {
            $resourcePath = str_replace(
                '{' . 'playerId' . '}',
                ObjectSerializer::toPathValue($player_id),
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
     * Operation broadcastPlayersGet
     *
     * Get players of a broadcast
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPlayersGet'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\BroadcastPlayerEntry[]
     */
    public function broadcastPlayersGet($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastPlayersGet'][0])
    {
        list($response) = $this->broadcastPlayersGetWithHttpInfo($broadcast_tournament_id, $contentType);
        return $response;
    }

    /**
     * Operation broadcastPlayersGetWithHttpInfo
     *
     * Get players of a broadcast
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPlayersGet'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\BroadcastPlayerEntry[], HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastPlayersGetWithHttpInfo($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastPlayersGet'][0])
    {
        $request = $this->broadcastPlayersGetRequest($broadcast_tournament_id, $contentType);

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
                        '\Lichess\Model\BroadcastPlayerEntry[]',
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
                '\Lichess\Model\BroadcastPlayerEntry[]',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\BroadcastPlayerEntry[]',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastPlayersGetAsync
     *
     * Get players of a broadcast
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPlayersGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastPlayersGetAsync($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastPlayersGet'][0])
    {
        return $this->broadcastPlayersGetAsyncWithHttpInfo($broadcast_tournament_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastPlayersGetAsyncWithHttpInfo
     *
     * Get players of a broadcast
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPlayersGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastPlayersGetAsyncWithHttpInfo($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastPlayersGet'][0])
    {
        $returnType = '\Lichess\Model\BroadcastPlayerEntry[]';
        $request = $this->broadcastPlayersGetRequest($broadcast_tournament_id, $contentType);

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
     * Create request for operation 'broadcastPlayersGet'
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPlayersGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastPlayersGetRequest($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastPlayersGet'][0])
    {

        // verify the required parameter 'broadcast_tournament_id' is set
        if ($broadcast_tournament_id === null || (is_array($broadcast_tournament_id) && count($broadcast_tournament_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $broadcast_tournament_id when calling broadcastPlayersGet'
            );
        }
        if (strlen($broadcast_tournament_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_tournament_id" when calling BroadcastsApi.broadcastPlayersGet, must be smaller than or equal to 8.');
        }
        if (strlen($broadcast_tournament_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_tournament_id" when calling BroadcastsApi.broadcastPlayersGet, must be bigger than or equal to 8.');
        }
        

        $resourcePath = '/broadcast/{broadcastTournamentId}/players';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($broadcast_tournament_id !== null) {
            $resourcePath = str_replace(
                '{' . 'broadcastTournamentId' . '}',
                ObjectSerializer::toPathValue($broadcast_tournament_id),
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
     * Operation broadcastPush
     *
     * Push PGN to a broadcast round
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $body The PGN. It can contain up to 100 games, separated by a double new line. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPush'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\BroadcastPgnPush|\Lichess\Model\BroadcastPush400Response
     */
    public function broadcastPush($broadcast_round_id, $body, string $contentType = self::contentTypes['broadcastPush'][0])
    {
        list($response) = $this->broadcastPushWithHttpInfo($broadcast_round_id, $body, $contentType);
        return $response;
    }

    /**
     * Operation broadcastPushWithHttpInfo
     *
     * Push PGN to a broadcast round
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $body The PGN. It can contain up to 100 games, separated by a double new line. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPush'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\BroadcastPgnPush|\Lichess\Model\BroadcastPush400Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastPushWithHttpInfo($broadcast_round_id, $body, string $contentType = self::contentTypes['broadcastPush'][0])
    {
        $request = $this->broadcastPushRequest($broadcast_round_id, $body, $contentType);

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
                        '\Lichess\Model\BroadcastPgnPush',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\BroadcastPush400Response',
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
                '\Lichess\Model\BroadcastPgnPush',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\BroadcastPgnPush',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\BroadcastPush400Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastPushAsync
     *
     * Push PGN to a broadcast round
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $body The PGN. It can contain up to 100 games, separated by a double new line. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPush'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastPushAsync($broadcast_round_id, $body, string $contentType = self::contentTypes['broadcastPush'][0])
    {
        return $this->broadcastPushAsyncWithHttpInfo($broadcast_round_id, $body, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastPushAsyncWithHttpInfo
     *
     * Push PGN to a broadcast round
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $body The PGN. It can contain up to 100 games, separated by a double new line. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPush'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastPushAsyncWithHttpInfo($broadcast_round_id, $body, string $contentType = self::contentTypes['broadcastPush'][0])
    {
        $returnType = '\Lichess\Model\BroadcastPgnPush';
        $request = $this->broadcastPushRequest($broadcast_round_id, $body, $contentType);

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
     * Create request for operation 'broadcastPush'
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $body The PGN. It can contain up to 100 games, separated by a double new line. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastPush'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastPushRequest($broadcast_round_id, $body, string $contentType = self::contentTypes['broadcastPush'][0])
    {

        // verify the required parameter 'broadcast_round_id' is set
        if ($broadcast_round_id === null || (is_array($broadcast_round_id) && count($broadcast_round_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $broadcast_round_id when calling broadcastPush'
            );
        }
        if (strlen($broadcast_round_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_round_id" when calling BroadcastsApi.broadcastPush, must be smaller than or equal to 8.');
        }
        if (strlen($broadcast_round_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_round_id" when calling BroadcastsApi.broadcastPush, must be bigger than or equal to 8.');
        }
        
        // verify the required parameter 'body' is set
        if ($body === null || (is_array($body) && count($body) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $body when calling broadcastPush'
            );
        }


        $resourcePath = '/api/broadcast/round/{broadcastRoundId}/push';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($broadcast_round_id !== null) {
            $resourcePath = str_replace(
                '{' . 'broadcastRoundId' . '}',
                ObjectSerializer::toPathValue($broadcast_round_id),
                $resourcePath
            );
        }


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
     * Operation broadcastRoundCreate
     *
     * Create a broadcast round
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $name Name of the broadcast round. Example: &#x60;Round 1&#x60; (required)
     * @param  string|null $sync_url URL that Lichess will poll to get updates about the games. It must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/games.pgn &#x60;&#x60;&#x60; (optional)
     * @param  int|null $only_round Filter games by round number  Optional, only keep games from the source that match a round number. It uses the PGN **Round** tag. These would match round 3: &#x60;&#x60;&#x60;txt [Round \\\&quot;3\\\&quot;] [Round \\\&quot;3.1\\\&quot;] &#x60;&#x60;&#x60; If you set a round number, then games without a **Round** tag are dropped.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $slices Select slices of the games  Optional. Select games based on their position in the source. &#x60;&#x60;&#x60;txt 1           only select the first board 1-4         only select the first 4 boards 1,2,3,4     same as above, first 4 boards 11-15,21-25 boards 11 to 15, and boards 21 to 25 2,3,7-9     boards 2, 3, 7, 8, and 9 &#x60;&#x60;&#x60; Slicing is done after filtering by round number.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $sync_urls URLs that Lichess will poll to get updates about the games, separated by newlines. They must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/game-1.pgn https://myserver.org/myevent/round-10/game-2.pgn &#x60;&#x60;&#x60; (optional)
     * @param  string|null $sync_ids Lichess game IDs - Up to 100 Lichess game IDs, separated by spaces. (optional)
     * @param  string|null $sync_users Up to 100 Lichess usernames, separated by spaces (optional)
     * @param  string|null $sync_source Where the games come from. (optional, default to 'push')
     * @param  int|null $starts_at Timestamp in milliseconds of broadcast round start. Leave empty to manually start the broadcast round. Example: &#x60;1356998400070&#x60; (optional)
     * @param  bool|null $starts_after_previous The start date is unknown, and the round will start automatically when the previous round completes. (optional, default to false)
     * @param  int|null $delay Delay in seconds for movements to appear on the broadcast. Leave it empty if you don&#39;t need it. Example: &#x60;900&#x60; (15 min) (optional)
     * @param  string|null $status Lichess can usually detect the round status, but you can also set it manually if needed. (optional, default to 'new')
     * @param  bool|null $rated Whether the round is used when calculating players&#39; rating changes. (optional, default to true)
     * @param  float|null $custom_scoring_white_win custom_scoring_white_win (optional)
     * @param  float|null $custom_scoring_white_draw custom_scoring_white_draw (optional)
     * @param  float|null $custom_scoring_black_win custom_scoring_black_win (optional)
     * @param  float|null $custom_scoring_black_draw custom_scoring_black_draw (optional)
     * @param  int|null $period (Only for Admins) Waiting time for each poll. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundCreate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\BroadcastRoundNew|\Lichess\Model\Error
     */
    public function broadcastRoundCreate($broadcast_tournament_id, $name, $sync_url = null, $only_round = null, $slices = null, $sync_urls = null, $sync_ids = null, $sync_users = null, $sync_source = 'push', $starts_at = null, $starts_after_previous = false, $delay = null, $status = 'new', $rated = true, $custom_scoring_white_win = null, $custom_scoring_white_draw = null, $custom_scoring_black_win = null, $custom_scoring_black_draw = null, $period = null, string $contentType = self::contentTypes['broadcastRoundCreate'][0])
    {
        list($response) = $this->broadcastRoundCreateWithHttpInfo($broadcast_tournament_id, $name, $sync_url, $only_round, $slices, $sync_urls, $sync_ids, $sync_users, $sync_source, $starts_at, $starts_after_previous, $delay, $status, $rated, $custom_scoring_white_win, $custom_scoring_white_draw, $custom_scoring_black_win, $custom_scoring_black_draw, $period, $contentType);
        return $response;
    }

    /**
     * Operation broadcastRoundCreateWithHttpInfo
     *
     * Create a broadcast round
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $name Name of the broadcast round. Example: &#x60;Round 1&#x60; (required)
     * @param  string|null $sync_url URL that Lichess will poll to get updates about the games. It must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/games.pgn &#x60;&#x60;&#x60; (optional)
     * @param  int|null $only_round Filter games by round number  Optional, only keep games from the source that match a round number. It uses the PGN **Round** tag. These would match round 3: &#x60;&#x60;&#x60;txt [Round \\\&quot;3\\\&quot;] [Round \\\&quot;3.1\\\&quot;] &#x60;&#x60;&#x60; If you set a round number, then games without a **Round** tag are dropped.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $slices Select slices of the games  Optional. Select games based on their position in the source. &#x60;&#x60;&#x60;txt 1           only select the first board 1-4         only select the first 4 boards 1,2,3,4     same as above, first 4 boards 11-15,21-25 boards 11 to 15, and boards 21 to 25 2,3,7-9     boards 2, 3, 7, 8, and 9 &#x60;&#x60;&#x60; Slicing is done after filtering by round number.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $sync_urls URLs that Lichess will poll to get updates about the games, separated by newlines. They must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/game-1.pgn https://myserver.org/myevent/round-10/game-2.pgn &#x60;&#x60;&#x60; (optional)
     * @param  string|null $sync_ids Lichess game IDs - Up to 100 Lichess game IDs, separated by spaces. (optional)
     * @param  string|null $sync_users Up to 100 Lichess usernames, separated by spaces (optional)
     * @param  string|null $sync_source Where the games come from. (optional, default to 'push')
     * @param  int|null $starts_at Timestamp in milliseconds of broadcast round start. Leave empty to manually start the broadcast round. Example: &#x60;1356998400070&#x60; (optional)
     * @param  bool|null $starts_after_previous The start date is unknown, and the round will start automatically when the previous round completes. (optional, default to false)
     * @param  int|null $delay Delay in seconds for movements to appear on the broadcast. Leave it empty if you don&#39;t need it. Example: &#x60;900&#x60; (15 min) (optional)
     * @param  string|null $status Lichess can usually detect the round status, but you can also set it manually if needed. (optional, default to 'new')
     * @param  bool|null $rated Whether the round is used when calculating players&#39; rating changes. (optional, default to true)
     * @param  float|null $custom_scoring_white_win (optional)
     * @param  float|null $custom_scoring_white_draw (optional)
     * @param  float|null $custom_scoring_black_win (optional)
     * @param  float|null $custom_scoring_black_draw (optional)
     * @param  int|null $period (Only for Admins) Waiting time for each poll. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundCreate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\BroadcastRoundNew|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastRoundCreateWithHttpInfo($broadcast_tournament_id, $name, $sync_url = null, $only_round = null, $slices = null, $sync_urls = null, $sync_ids = null, $sync_users = null, $sync_source = 'push', $starts_at = null, $starts_after_previous = false, $delay = null, $status = 'new', $rated = true, $custom_scoring_white_win = null, $custom_scoring_white_draw = null, $custom_scoring_black_win = null, $custom_scoring_black_draw = null, $period = null, string $contentType = self::contentTypes['broadcastRoundCreate'][0])
    {
        $request = $this->broadcastRoundCreateRequest($broadcast_tournament_id, $name, $sync_url, $only_round, $slices, $sync_urls, $sync_ids, $sync_users, $sync_source, $starts_at, $starts_after_previous, $delay, $status, $rated, $custom_scoring_white_win, $custom_scoring_white_draw, $custom_scoring_black_win, $custom_scoring_black_draw, $period, $contentType);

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
                        '\Lichess\Model\BroadcastRoundNew',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\Error',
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
                '\Lichess\Model\BroadcastRoundNew',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\BroadcastRoundNew',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\Error',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastRoundCreateAsync
     *
     * Create a broadcast round
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $name Name of the broadcast round. Example: &#x60;Round 1&#x60; (required)
     * @param  string|null $sync_url URL that Lichess will poll to get updates about the games. It must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/games.pgn &#x60;&#x60;&#x60; (optional)
     * @param  int|null $only_round Filter games by round number  Optional, only keep games from the source that match a round number. It uses the PGN **Round** tag. These would match round 3: &#x60;&#x60;&#x60;txt [Round \\\&quot;3\\\&quot;] [Round \\\&quot;3.1\\\&quot;] &#x60;&#x60;&#x60; If you set a round number, then games without a **Round** tag are dropped.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $slices Select slices of the games  Optional. Select games based on their position in the source. &#x60;&#x60;&#x60;txt 1           only select the first board 1-4         only select the first 4 boards 1,2,3,4     same as above, first 4 boards 11-15,21-25 boards 11 to 15, and boards 21 to 25 2,3,7-9     boards 2, 3, 7, 8, and 9 &#x60;&#x60;&#x60; Slicing is done after filtering by round number.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $sync_urls URLs that Lichess will poll to get updates about the games, separated by newlines. They must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/game-1.pgn https://myserver.org/myevent/round-10/game-2.pgn &#x60;&#x60;&#x60; (optional)
     * @param  string|null $sync_ids Lichess game IDs - Up to 100 Lichess game IDs, separated by spaces. (optional)
     * @param  string|null $sync_users Up to 100 Lichess usernames, separated by spaces (optional)
     * @param  string|null $sync_source Where the games come from. (optional, default to 'push')
     * @param  int|null $starts_at Timestamp in milliseconds of broadcast round start. Leave empty to manually start the broadcast round. Example: &#x60;1356998400070&#x60; (optional)
     * @param  bool|null $starts_after_previous The start date is unknown, and the round will start automatically when the previous round completes. (optional, default to false)
     * @param  int|null $delay Delay in seconds for movements to appear on the broadcast. Leave it empty if you don&#39;t need it. Example: &#x60;900&#x60; (15 min) (optional)
     * @param  string|null $status Lichess can usually detect the round status, but you can also set it manually if needed. (optional, default to 'new')
     * @param  bool|null $rated Whether the round is used when calculating players&#39; rating changes. (optional, default to true)
     * @param  float|null $custom_scoring_white_win (optional)
     * @param  float|null $custom_scoring_white_draw (optional)
     * @param  float|null $custom_scoring_black_win (optional)
     * @param  float|null $custom_scoring_black_draw (optional)
     * @param  int|null $period (Only for Admins) Waiting time for each poll. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundCreate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastRoundCreateAsync($broadcast_tournament_id, $name, $sync_url = null, $only_round = null, $slices = null, $sync_urls = null, $sync_ids = null, $sync_users = null, $sync_source = 'push', $starts_at = null, $starts_after_previous = false, $delay = null, $status = 'new', $rated = true, $custom_scoring_white_win = null, $custom_scoring_white_draw = null, $custom_scoring_black_win = null, $custom_scoring_black_draw = null, $period = null, string $contentType = self::contentTypes['broadcastRoundCreate'][0])
    {
        return $this->broadcastRoundCreateAsyncWithHttpInfo($broadcast_tournament_id, $name, $sync_url, $only_round, $slices, $sync_urls, $sync_ids, $sync_users, $sync_source, $starts_at, $starts_after_previous, $delay, $status, $rated, $custom_scoring_white_win, $custom_scoring_white_draw, $custom_scoring_black_win, $custom_scoring_black_draw, $period, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastRoundCreateAsyncWithHttpInfo
     *
     * Create a broadcast round
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $name Name of the broadcast round. Example: &#x60;Round 1&#x60; (required)
     * @param  string|null $sync_url URL that Lichess will poll to get updates about the games. It must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/games.pgn &#x60;&#x60;&#x60; (optional)
     * @param  int|null $only_round Filter games by round number  Optional, only keep games from the source that match a round number. It uses the PGN **Round** tag. These would match round 3: &#x60;&#x60;&#x60;txt [Round \\\&quot;3\\\&quot;] [Round \\\&quot;3.1\\\&quot;] &#x60;&#x60;&#x60; If you set a round number, then games without a **Round** tag are dropped.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $slices Select slices of the games  Optional. Select games based on their position in the source. &#x60;&#x60;&#x60;txt 1           only select the first board 1-4         only select the first 4 boards 1,2,3,4     same as above, first 4 boards 11-15,21-25 boards 11 to 15, and boards 21 to 25 2,3,7-9     boards 2, 3, 7, 8, and 9 &#x60;&#x60;&#x60; Slicing is done after filtering by round number.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $sync_urls URLs that Lichess will poll to get updates about the games, separated by newlines. They must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/game-1.pgn https://myserver.org/myevent/round-10/game-2.pgn &#x60;&#x60;&#x60; (optional)
     * @param  string|null $sync_ids Lichess game IDs - Up to 100 Lichess game IDs, separated by spaces. (optional)
     * @param  string|null $sync_users Up to 100 Lichess usernames, separated by spaces (optional)
     * @param  string|null $sync_source Where the games come from. (optional, default to 'push')
     * @param  int|null $starts_at Timestamp in milliseconds of broadcast round start. Leave empty to manually start the broadcast round. Example: &#x60;1356998400070&#x60; (optional)
     * @param  bool|null $starts_after_previous The start date is unknown, and the round will start automatically when the previous round completes. (optional, default to false)
     * @param  int|null $delay Delay in seconds for movements to appear on the broadcast. Leave it empty if you don&#39;t need it. Example: &#x60;900&#x60; (15 min) (optional)
     * @param  string|null $status Lichess can usually detect the round status, but you can also set it manually if needed. (optional, default to 'new')
     * @param  bool|null $rated Whether the round is used when calculating players&#39; rating changes. (optional, default to true)
     * @param  float|null $custom_scoring_white_win (optional)
     * @param  float|null $custom_scoring_white_draw (optional)
     * @param  float|null $custom_scoring_black_win (optional)
     * @param  float|null $custom_scoring_black_draw (optional)
     * @param  int|null $period (Only for Admins) Waiting time for each poll. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundCreate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastRoundCreateAsyncWithHttpInfo($broadcast_tournament_id, $name, $sync_url = null, $only_round = null, $slices = null, $sync_urls = null, $sync_ids = null, $sync_users = null, $sync_source = 'push', $starts_at = null, $starts_after_previous = false, $delay = null, $status = 'new', $rated = true, $custom_scoring_white_win = null, $custom_scoring_white_draw = null, $custom_scoring_black_win = null, $custom_scoring_black_draw = null, $period = null, string $contentType = self::contentTypes['broadcastRoundCreate'][0])
    {
        $returnType = '\Lichess\Model\BroadcastRoundNew';
        $request = $this->broadcastRoundCreateRequest($broadcast_tournament_id, $name, $sync_url, $only_round, $slices, $sync_urls, $sync_ids, $sync_users, $sync_source, $starts_at, $starts_after_previous, $delay, $status, $rated, $custom_scoring_white_win, $custom_scoring_white_draw, $custom_scoring_black_win, $custom_scoring_black_draw, $period, $contentType);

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
     * Create request for operation 'broadcastRoundCreate'
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $name Name of the broadcast round. Example: &#x60;Round 1&#x60; (required)
     * @param  string|null $sync_url URL that Lichess will poll to get updates about the games. It must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/games.pgn &#x60;&#x60;&#x60; (optional)
     * @param  int|null $only_round Filter games by round number  Optional, only keep games from the source that match a round number. It uses the PGN **Round** tag. These would match round 3: &#x60;&#x60;&#x60;txt [Round \\\&quot;3\\\&quot;] [Round \\\&quot;3.1\\\&quot;] &#x60;&#x60;&#x60; If you set a round number, then games without a **Round** tag are dropped.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $slices Select slices of the games  Optional. Select games based on their position in the source. &#x60;&#x60;&#x60;txt 1           only select the first board 1-4         only select the first 4 boards 1,2,3,4     same as above, first 4 boards 11-15,21-25 boards 11 to 15, and boards 21 to 25 2,3,7-9     boards 2, 3, 7, 8, and 9 &#x60;&#x60;&#x60; Slicing is done after filtering by round number.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $sync_urls URLs that Lichess will poll to get updates about the games, separated by newlines. They must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/game-1.pgn https://myserver.org/myevent/round-10/game-2.pgn &#x60;&#x60;&#x60; (optional)
     * @param  string|null $sync_ids Lichess game IDs - Up to 100 Lichess game IDs, separated by spaces. (optional)
     * @param  string|null $sync_users Up to 100 Lichess usernames, separated by spaces (optional)
     * @param  string|null $sync_source Where the games come from. (optional, default to 'push')
     * @param  int|null $starts_at Timestamp in milliseconds of broadcast round start. Leave empty to manually start the broadcast round. Example: &#x60;1356998400070&#x60; (optional)
     * @param  bool|null $starts_after_previous The start date is unknown, and the round will start automatically when the previous round completes. (optional, default to false)
     * @param  int|null $delay Delay in seconds for movements to appear on the broadcast. Leave it empty if you don&#39;t need it. Example: &#x60;900&#x60; (15 min) (optional)
     * @param  string|null $status Lichess can usually detect the round status, but you can also set it manually if needed. (optional, default to 'new')
     * @param  bool|null $rated Whether the round is used when calculating players&#39; rating changes. (optional, default to true)
     * @param  float|null $custom_scoring_white_win (optional)
     * @param  float|null $custom_scoring_white_draw (optional)
     * @param  float|null $custom_scoring_black_win (optional)
     * @param  float|null $custom_scoring_black_draw (optional)
     * @param  int|null $period (Only for Admins) Waiting time for each poll. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundCreate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastRoundCreateRequest($broadcast_tournament_id, $name, $sync_url = null, $only_round = null, $slices = null, $sync_urls = null, $sync_ids = null, $sync_users = null, $sync_source = 'push', $starts_at = null, $starts_after_previous = false, $delay = null, $status = 'new', $rated = true, $custom_scoring_white_win = null, $custom_scoring_white_draw = null, $custom_scoring_black_win = null, $custom_scoring_black_draw = null, $period = null, string $contentType = self::contentTypes['broadcastRoundCreate'][0])
    {

        // verify the required parameter 'broadcast_tournament_id' is set
        if ($broadcast_tournament_id === null || (is_array($broadcast_tournament_id) && count($broadcast_tournament_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $broadcast_tournament_id when calling broadcastRoundCreate'
            );
        }
        if (strlen($broadcast_tournament_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_tournament_id" when calling BroadcastsApi.broadcastRoundCreate, must be smaller than or equal to 8.');
        }
        if (strlen($broadcast_tournament_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_tournament_id" when calling BroadcastsApi.broadcastRoundCreate, must be bigger than or equal to 8.');
        }
        
        // verify the required parameter 'name' is set
        if ($name === null || (is_array($name) && count($name) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $name when calling broadcastRoundCreate'
            );
        }
        if (strlen($name) > 80) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling BroadcastsApi.broadcastRoundCreate, must be smaller than or equal to 80.');
        }
        if (strlen($name) < 3) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling BroadcastsApi.broadcastRoundCreate, must be bigger than or equal to 3.');
        }
        

        if ($only_round !== null && $only_round > 999) {
            throw new \InvalidArgumentException('invalid value for "$only_round" when calling BroadcastsApi.broadcastRoundCreate, must be smaller than or equal to 999.');
        }
        if ($only_round !== null && $only_round < 1) {
            throw new \InvalidArgumentException('invalid value for "$only_round" when calling BroadcastsApi.broadcastRoundCreate, must be bigger than or equal to 1.');
        }
        





        if ($starts_at !== null && $starts_at < 1356998400070) {
            throw new \InvalidArgumentException('invalid value for "$starts_at" when calling BroadcastsApi.broadcastRoundCreate, must be bigger than or equal to 1356998400070.');
        }
        

        if ($delay !== null && $delay > 3600) {
            throw new \InvalidArgumentException('invalid value for "$delay" when calling BroadcastsApi.broadcastRoundCreate, must be smaller than or equal to 3600.');
        }
        if ($delay !== null && $delay < 0) {
            throw new \InvalidArgumentException('invalid value for "$delay" when calling BroadcastsApi.broadcastRoundCreate, must be bigger than or equal to 0.');
        }
        


        if ($custom_scoring_white_win !== null && $custom_scoring_white_win > 10) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_white_win" when calling BroadcastsApi.broadcastRoundCreate, must be smaller than or equal to 10.');
        }
        if ($custom_scoring_white_win !== null && $custom_scoring_white_win < 0) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_white_win" when calling BroadcastsApi.broadcastRoundCreate, must be bigger than or equal to 0.');
        }
        
        if ($custom_scoring_white_draw !== null && $custom_scoring_white_draw > 10) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_white_draw" when calling BroadcastsApi.broadcastRoundCreate, must be smaller than or equal to 10.');
        }
        if ($custom_scoring_white_draw !== null && $custom_scoring_white_draw < 0) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_white_draw" when calling BroadcastsApi.broadcastRoundCreate, must be bigger than or equal to 0.');
        }
        
        if ($custom_scoring_black_win !== null && $custom_scoring_black_win > 10) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_black_win" when calling BroadcastsApi.broadcastRoundCreate, must be smaller than or equal to 10.');
        }
        if ($custom_scoring_black_win !== null && $custom_scoring_black_win < 0) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_black_win" when calling BroadcastsApi.broadcastRoundCreate, must be bigger than or equal to 0.');
        }
        
        if ($custom_scoring_black_draw !== null && $custom_scoring_black_draw > 10) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_black_draw" when calling BroadcastsApi.broadcastRoundCreate, must be smaller than or equal to 10.');
        }
        if ($custom_scoring_black_draw !== null && $custom_scoring_black_draw < 0) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_black_draw" when calling BroadcastsApi.broadcastRoundCreate, must be bigger than or equal to 0.');
        }
        
        if ($period !== null && $period > 60) {
            throw new \InvalidArgumentException('invalid value for "$period" when calling BroadcastsApi.broadcastRoundCreate, must be smaller than or equal to 60.');
        }
        if ($period !== null && $period < 2) {
            throw new \InvalidArgumentException('invalid value for "$period" when calling BroadcastsApi.broadcastRoundCreate, must be bigger than or equal to 2.');
        }
        

        $resourcePath = '/broadcast/{broadcastTournamentId}/new';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($broadcast_tournament_id !== null) {
            $resourcePath = str_replace(
                '{' . 'broadcastTournamentId' . '}',
                ObjectSerializer::toPathValue($broadcast_tournament_id),
                $resourcePath
            );
        }

        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'name' => $name,
            'sync_url' => $sync_url,
            'only_round' => $only_round,
            'slices' => $slices,
            'sync_urls' => $sync_urls,
            'sync_ids' => $sync_ids,
            'sync_users' => $sync_users,
            'sync_source' => $sync_source,
            'starts_at' => $starts_at,
            'starts_after_previous' => $starts_after_previous,
            'delay' => $delay,
            'status' => $status,
            'rated' => $rated,
            'custom_scoring_white_win' => $custom_scoring_white_win,
            'custom_scoring_white_draw' => $custom_scoring_white_draw,
            'custom_scoring_black_win' => $custom_scoring_black_win,
            'custom_scoring_black_draw' => $custom_scoring_black_draw,
            'period' => $period,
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
     * Operation broadcastRoundGet
     *
     * Get a broadcast round
     *
     * @param  string $broadcast_tournament_slug The broadcast tournament slug. Only used for SEO, the slug can be safely replaced by &#x60;-&#x60;. Only the &#x60;broadcastRoundId&#x60; is actually used. (required)
     * @param  string $broadcast_round_slug The broadcast round slug. Only used for SEO, the slug can be safely replaced by &#x60;-&#x60;. Only the &#x60;broadcastRoundId&#x60; is actually used. (required)
     * @param  string $broadcast_round_id The broadcast Round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundGet'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\BroadcastRound
     */
    public function broadcastRoundGet($broadcast_tournament_slug, $broadcast_round_slug, $broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundGet'][0])
    {
        list($response) = $this->broadcastRoundGetWithHttpInfo($broadcast_tournament_slug, $broadcast_round_slug, $broadcast_round_id, $contentType);
        return $response;
    }

    /**
     * Operation broadcastRoundGetWithHttpInfo
     *
     * Get a broadcast round
     *
     * @param  string $broadcast_tournament_slug The broadcast tournament slug. Only used for SEO, the slug can be safely replaced by &#x60;-&#x60;. Only the &#x60;broadcastRoundId&#x60; is actually used. (required)
     * @param  string $broadcast_round_slug The broadcast round slug. Only used for SEO, the slug can be safely replaced by &#x60;-&#x60;. Only the &#x60;broadcastRoundId&#x60; is actually used. (required)
     * @param  string $broadcast_round_id The broadcast Round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundGet'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\BroadcastRound, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastRoundGetWithHttpInfo($broadcast_tournament_slug, $broadcast_round_slug, $broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundGet'][0])
    {
        $request = $this->broadcastRoundGetRequest($broadcast_tournament_slug, $broadcast_round_slug, $broadcast_round_id, $contentType);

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
                        '\Lichess\Model\BroadcastRound',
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
                '\Lichess\Model\BroadcastRound',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\BroadcastRound',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastRoundGetAsync
     *
     * Get a broadcast round
     *
     * @param  string $broadcast_tournament_slug The broadcast tournament slug. Only used for SEO, the slug can be safely replaced by &#x60;-&#x60;. Only the &#x60;broadcastRoundId&#x60; is actually used. (required)
     * @param  string $broadcast_round_slug The broadcast round slug. Only used for SEO, the slug can be safely replaced by &#x60;-&#x60;. Only the &#x60;broadcastRoundId&#x60; is actually used. (required)
     * @param  string $broadcast_round_id The broadcast Round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastRoundGetAsync($broadcast_tournament_slug, $broadcast_round_slug, $broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundGet'][0])
    {
        return $this->broadcastRoundGetAsyncWithHttpInfo($broadcast_tournament_slug, $broadcast_round_slug, $broadcast_round_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastRoundGetAsyncWithHttpInfo
     *
     * Get a broadcast round
     *
     * @param  string $broadcast_tournament_slug The broadcast tournament slug. Only used for SEO, the slug can be safely replaced by &#x60;-&#x60;. Only the &#x60;broadcastRoundId&#x60; is actually used. (required)
     * @param  string $broadcast_round_slug The broadcast round slug. Only used for SEO, the slug can be safely replaced by &#x60;-&#x60;. Only the &#x60;broadcastRoundId&#x60; is actually used. (required)
     * @param  string $broadcast_round_id The broadcast Round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastRoundGetAsyncWithHttpInfo($broadcast_tournament_slug, $broadcast_round_slug, $broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundGet'][0])
    {
        $returnType = '\Lichess\Model\BroadcastRound';
        $request = $this->broadcastRoundGetRequest($broadcast_tournament_slug, $broadcast_round_slug, $broadcast_round_id, $contentType);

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
     * Create request for operation 'broadcastRoundGet'
     *
     * @param  string $broadcast_tournament_slug The broadcast tournament slug. Only used for SEO, the slug can be safely replaced by &#x60;-&#x60;. Only the &#x60;broadcastRoundId&#x60; is actually used. (required)
     * @param  string $broadcast_round_slug The broadcast round slug. Only used for SEO, the slug can be safely replaced by &#x60;-&#x60;. Only the &#x60;broadcastRoundId&#x60; is actually used. (required)
     * @param  string $broadcast_round_id The broadcast Round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastRoundGetRequest($broadcast_tournament_slug, $broadcast_round_slug, $broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundGet'][0])
    {

        // verify the required parameter 'broadcast_tournament_slug' is set
        if ($broadcast_tournament_slug === null || (is_array($broadcast_tournament_slug) && count($broadcast_tournament_slug) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $broadcast_tournament_slug when calling broadcastRoundGet'
            );
        }

        // verify the required parameter 'broadcast_round_slug' is set
        if ($broadcast_round_slug === null || (is_array($broadcast_round_slug) && count($broadcast_round_slug) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $broadcast_round_slug when calling broadcastRoundGet'
            );
        }

        // verify the required parameter 'broadcast_round_id' is set
        if ($broadcast_round_id === null || (is_array($broadcast_round_id) && count($broadcast_round_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $broadcast_round_id when calling broadcastRoundGet'
            );
        }
        if (strlen($broadcast_round_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_round_id" when calling BroadcastsApi.broadcastRoundGet, must be smaller than or equal to 8.');
        }
        if (strlen($broadcast_round_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_round_id" when calling BroadcastsApi.broadcastRoundGet, must be bigger than or equal to 8.');
        }
        

        $resourcePath = '/api/broadcast/{broadcastTournamentSlug}/{broadcastRoundSlug}/{broadcastRoundId}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($broadcast_tournament_slug !== null) {
            $resourcePath = str_replace(
                '{' . 'broadcastTournamentSlug' . '}',
                ObjectSerializer::toPathValue($broadcast_tournament_slug),
                $resourcePath
            );
        }
        // path params
        if ($broadcast_round_slug !== null) {
            $resourcePath = str_replace(
                '{' . 'broadcastRoundSlug' . '}',
                ObjectSerializer::toPathValue($broadcast_round_slug),
                $resourcePath
            );
        }
        // path params
        if ($broadcast_round_id !== null) {
            $resourcePath = str_replace(
                '{' . 'broadcastRoundId' . '}',
                ObjectSerializer::toPathValue($broadcast_round_id),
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
     * Operation broadcastRoundPgn
     *
     * Export one round as PGN
     *
     * @param  string $broadcast_round_id The round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundPgn'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function broadcastRoundPgn($broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundPgn'][0])
    {
        list($response) = $this->broadcastRoundPgnWithHttpInfo($broadcast_round_id, $contentType);
        return $response;
    }

    /**
     * Operation broadcastRoundPgnWithHttpInfo
     *
     * Export one round as PGN
     *
     * @param  string $broadcast_round_id The round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundPgn'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastRoundPgnWithHttpInfo($broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundPgn'][0])
    {
        $request = $this->broadcastRoundPgnRequest($broadcast_round_id, $contentType);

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
                        'string',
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
                'string',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'string',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastRoundPgnAsync
     *
     * Export one round as PGN
     *
     * @param  string $broadcast_round_id The round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastRoundPgnAsync($broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundPgn'][0])
    {
        return $this->broadcastRoundPgnAsyncWithHttpInfo($broadcast_round_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastRoundPgnAsyncWithHttpInfo
     *
     * Export one round as PGN
     *
     * @param  string $broadcast_round_id The round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastRoundPgnAsyncWithHttpInfo($broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundPgn'][0])
    {
        $returnType = 'string';
        $request = $this->broadcastRoundPgnRequest($broadcast_round_id, $contentType);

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
     * Create request for operation 'broadcastRoundPgn'
     *
     * @param  string $broadcast_round_id The round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastRoundPgnRequest($broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundPgn'][0])
    {

        // verify the required parameter 'broadcast_round_id' is set
        if ($broadcast_round_id === null || (is_array($broadcast_round_id) && count($broadcast_round_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $broadcast_round_id when calling broadcastRoundPgn'
            );
        }
        if (strlen($broadcast_round_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_round_id" when calling BroadcastsApi.broadcastRoundPgn, must be smaller than or equal to 8.');
        }
        if (strlen($broadcast_round_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_round_id" when calling BroadcastsApi.broadcastRoundPgn, must be bigger than or equal to 8.');
        }
        

        $resourcePath = '/api/broadcast/round/{broadcastRoundId}.pgn';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($broadcast_round_id !== null) {
            $resourcePath = str_replace(
                '{' . 'broadcastRoundId' . '}',
                ObjectSerializer::toPathValue($broadcast_round_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/x-chess-pgn', ],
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
     * Operation broadcastRoundReset
     *
     * Reset a broadcast round
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundReset'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok
     */
    public function broadcastRoundReset($broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundReset'][0])
    {
        list($response) = $this->broadcastRoundResetWithHttpInfo($broadcast_round_id, $contentType);
        return $response;
    }

    /**
     * Operation broadcastRoundResetWithHttpInfo
     *
     * Reset a broadcast round
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundReset'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastRoundResetWithHttpInfo($broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundReset'][0])
    {
        $request = $this->broadcastRoundResetRequest($broadcast_round_id, $contentType);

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
     * Operation broadcastRoundResetAsync
     *
     * Reset a broadcast round
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundReset'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastRoundResetAsync($broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundReset'][0])
    {
        return $this->broadcastRoundResetAsyncWithHttpInfo($broadcast_round_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastRoundResetAsyncWithHttpInfo
     *
     * Reset a broadcast round
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundReset'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastRoundResetAsyncWithHttpInfo($broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundReset'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->broadcastRoundResetRequest($broadcast_round_id, $contentType);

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
     * Create request for operation 'broadcastRoundReset'
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundReset'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastRoundResetRequest($broadcast_round_id, string $contentType = self::contentTypes['broadcastRoundReset'][0])
    {

        // verify the required parameter 'broadcast_round_id' is set
        if ($broadcast_round_id === null || (is_array($broadcast_round_id) && count($broadcast_round_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $broadcast_round_id when calling broadcastRoundReset'
            );
        }
        if (strlen($broadcast_round_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_round_id" when calling BroadcastsApi.broadcastRoundReset, must be smaller than or equal to 8.');
        }
        if (strlen($broadcast_round_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_round_id" when calling BroadcastsApi.broadcastRoundReset, must be bigger than or equal to 8.');
        }
        

        $resourcePath = '/api/broadcast/round/{broadcastRoundId}/reset';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($broadcast_round_id !== null) {
            $resourcePath = str_replace(
                '{' . 'broadcastRoundId' . '}',
                ObjectSerializer::toPathValue($broadcast_round_id),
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
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation broadcastRoundUpdate
     *
     * Update a broadcast round
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $name Name of the broadcast round. Example: &#x60;Round 1&#x60; (required)
     * @param  bool|null $patch Only update the provided fields, leaving others unchanged (optional)
     * @param  string|null $sync_url URL that Lichess will poll to get updates about the games. It must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/games.pgn &#x60;&#x60;&#x60; (optional)
     * @param  int|null $only_round Filter games by round number  Optional, only keep games from the source that match a round number. It uses the PGN **Round** tag. These would match round 3: &#x60;&#x60;&#x60;txt [Round \\\&quot;3\\\&quot;] [Round \\\&quot;3.1\\\&quot;] &#x60;&#x60;&#x60; If you set a round number, then games without a **Round** tag are dropped.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $slices Select slices of the games  Optional. Select games based on their position in the source. &#x60;&#x60;&#x60;txt 1           only select the first board 1-4         only select the first 4 boards 1,2,3,4     same as above, first 4 boards 11-15,21-25 boards 11 to 15, and boards 21 to 25 2,3,7-9     boards 2, 3, 7, 8, and 9 &#x60;&#x60;&#x60; Slicing is done after filtering by round number.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $sync_urls URLs that Lichess will poll to get updates about the games, separated by newlines. They must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/game-1.pgn https://myserver.org/myevent/round-10/game-2.pgn &#x60;&#x60;&#x60; (optional)
     * @param  string|null $sync_ids Lichess game IDs - Up to 100 Lichess game IDs, separated by spaces. (optional)
     * @param  string|null $sync_users Up to 100 Lichess usernames, separated by spaces (optional)
     * @param  string|null $sync_source Where the games come from. (optional, default to 'push')
     * @param  int|null $starts_at Timestamp in milliseconds of broadcast round start. Leave empty to manually start the broadcast round. Example: &#x60;1356998400070&#x60; (optional)
     * @param  bool|null $starts_after_previous The start date is unknown, and the round will start automatically when the previous round completes. (optional, default to false)
     * @param  int|null $delay Delay in seconds for movements to appear on the broadcast. Leave it empty if you don&#39;t need it. Example: &#x60;900&#x60; (15 min) (optional)
     * @param  string|null $status Lichess can usually detect the round status, but you can also set it manually if needed. (optional, default to 'new')
     * @param  bool|null $rated Whether the round is used when calculating players&#39; rating changes. (optional, default to true)
     * @param  float|null $custom_scoring_white_win custom_scoring_white_win (optional)
     * @param  float|null $custom_scoring_white_draw custom_scoring_white_draw (optional)
     * @param  float|null $custom_scoring_black_win custom_scoring_black_win (optional)
     * @param  float|null $custom_scoring_black_draw custom_scoring_black_draw (optional)
     * @param  int|null $period (Only for Admins) Waiting time for each poll. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundUpdate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\BroadcastRound|\Lichess\Model\Error
     */
    public function broadcastRoundUpdate($broadcast_round_id, $name, $patch = null, $sync_url = null, $only_round = null, $slices = null, $sync_urls = null, $sync_ids = null, $sync_users = null, $sync_source = 'push', $starts_at = null, $starts_after_previous = false, $delay = null, $status = 'new', $rated = true, $custom_scoring_white_win = null, $custom_scoring_white_draw = null, $custom_scoring_black_win = null, $custom_scoring_black_draw = null, $period = null, string $contentType = self::contentTypes['broadcastRoundUpdate'][0])
    {
        list($response) = $this->broadcastRoundUpdateWithHttpInfo($broadcast_round_id, $name, $patch, $sync_url, $only_round, $slices, $sync_urls, $sync_ids, $sync_users, $sync_source, $starts_at, $starts_after_previous, $delay, $status, $rated, $custom_scoring_white_win, $custom_scoring_white_draw, $custom_scoring_black_win, $custom_scoring_black_draw, $period, $contentType);
        return $response;
    }

    /**
     * Operation broadcastRoundUpdateWithHttpInfo
     *
     * Update a broadcast round
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $name Name of the broadcast round. Example: &#x60;Round 1&#x60; (required)
     * @param  bool|null $patch Only update the provided fields, leaving others unchanged (optional)
     * @param  string|null $sync_url URL that Lichess will poll to get updates about the games. It must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/games.pgn &#x60;&#x60;&#x60; (optional)
     * @param  int|null $only_round Filter games by round number  Optional, only keep games from the source that match a round number. It uses the PGN **Round** tag. These would match round 3: &#x60;&#x60;&#x60;txt [Round \\\&quot;3\\\&quot;] [Round \\\&quot;3.1\\\&quot;] &#x60;&#x60;&#x60; If you set a round number, then games without a **Round** tag are dropped.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $slices Select slices of the games  Optional. Select games based on their position in the source. &#x60;&#x60;&#x60;txt 1           only select the first board 1-4         only select the first 4 boards 1,2,3,4     same as above, first 4 boards 11-15,21-25 boards 11 to 15, and boards 21 to 25 2,3,7-9     boards 2, 3, 7, 8, and 9 &#x60;&#x60;&#x60; Slicing is done after filtering by round number.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $sync_urls URLs that Lichess will poll to get updates about the games, separated by newlines. They must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/game-1.pgn https://myserver.org/myevent/round-10/game-2.pgn &#x60;&#x60;&#x60; (optional)
     * @param  string|null $sync_ids Lichess game IDs - Up to 100 Lichess game IDs, separated by spaces. (optional)
     * @param  string|null $sync_users Up to 100 Lichess usernames, separated by spaces (optional)
     * @param  string|null $sync_source Where the games come from. (optional, default to 'push')
     * @param  int|null $starts_at Timestamp in milliseconds of broadcast round start. Leave empty to manually start the broadcast round. Example: &#x60;1356998400070&#x60; (optional)
     * @param  bool|null $starts_after_previous The start date is unknown, and the round will start automatically when the previous round completes. (optional, default to false)
     * @param  int|null $delay Delay in seconds for movements to appear on the broadcast. Leave it empty if you don&#39;t need it. Example: &#x60;900&#x60; (15 min) (optional)
     * @param  string|null $status Lichess can usually detect the round status, but you can also set it manually if needed. (optional, default to 'new')
     * @param  bool|null $rated Whether the round is used when calculating players&#39; rating changes. (optional, default to true)
     * @param  float|null $custom_scoring_white_win (optional)
     * @param  float|null $custom_scoring_white_draw (optional)
     * @param  float|null $custom_scoring_black_win (optional)
     * @param  float|null $custom_scoring_black_draw (optional)
     * @param  int|null $period (Only for Admins) Waiting time for each poll. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundUpdate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\BroadcastRound|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastRoundUpdateWithHttpInfo($broadcast_round_id, $name, $patch = null, $sync_url = null, $only_round = null, $slices = null, $sync_urls = null, $sync_ids = null, $sync_users = null, $sync_source = 'push', $starts_at = null, $starts_after_previous = false, $delay = null, $status = 'new', $rated = true, $custom_scoring_white_win = null, $custom_scoring_white_draw = null, $custom_scoring_black_win = null, $custom_scoring_black_draw = null, $period = null, string $contentType = self::contentTypes['broadcastRoundUpdate'][0])
    {
        $request = $this->broadcastRoundUpdateRequest($broadcast_round_id, $name, $patch, $sync_url, $only_round, $slices, $sync_urls, $sync_ids, $sync_users, $sync_source, $starts_at, $starts_after_previous, $delay, $status, $rated, $custom_scoring_white_win, $custom_scoring_white_draw, $custom_scoring_black_win, $custom_scoring_black_draw, $period, $contentType);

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
                        '\Lichess\Model\BroadcastRound',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\Error',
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
                '\Lichess\Model\BroadcastRound',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\BroadcastRound',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\Error',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastRoundUpdateAsync
     *
     * Update a broadcast round
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $name Name of the broadcast round. Example: &#x60;Round 1&#x60; (required)
     * @param  bool|null $patch Only update the provided fields, leaving others unchanged (optional)
     * @param  string|null $sync_url URL that Lichess will poll to get updates about the games. It must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/games.pgn &#x60;&#x60;&#x60; (optional)
     * @param  int|null $only_round Filter games by round number  Optional, only keep games from the source that match a round number. It uses the PGN **Round** tag. These would match round 3: &#x60;&#x60;&#x60;txt [Round \\\&quot;3\\\&quot;] [Round \\\&quot;3.1\\\&quot;] &#x60;&#x60;&#x60; If you set a round number, then games without a **Round** tag are dropped.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $slices Select slices of the games  Optional. Select games based on their position in the source. &#x60;&#x60;&#x60;txt 1           only select the first board 1-4         only select the first 4 boards 1,2,3,4     same as above, first 4 boards 11-15,21-25 boards 11 to 15, and boards 21 to 25 2,3,7-9     boards 2, 3, 7, 8, and 9 &#x60;&#x60;&#x60; Slicing is done after filtering by round number.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $sync_urls URLs that Lichess will poll to get updates about the games, separated by newlines. They must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/game-1.pgn https://myserver.org/myevent/round-10/game-2.pgn &#x60;&#x60;&#x60; (optional)
     * @param  string|null $sync_ids Lichess game IDs - Up to 100 Lichess game IDs, separated by spaces. (optional)
     * @param  string|null $sync_users Up to 100 Lichess usernames, separated by spaces (optional)
     * @param  string|null $sync_source Where the games come from. (optional, default to 'push')
     * @param  int|null $starts_at Timestamp in milliseconds of broadcast round start. Leave empty to manually start the broadcast round. Example: &#x60;1356998400070&#x60; (optional)
     * @param  bool|null $starts_after_previous The start date is unknown, and the round will start automatically when the previous round completes. (optional, default to false)
     * @param  int|null $delay Delay in seconds for movements to appear on the broadcast. Leave it empty if you don&#39;t need it. Example: &#x60;900&#x60; (15 min) (optional)
     * @param  string|null $status Lichess can usually detect the round status, but you can also set it manually if needed. (optional, default to 'new')
     * @param  bool|null $rated Whether the round is used when calculating players&#39; rating changes. (optional, default to true)
     * @param  float|null $custom_scoring_white_win (optional)
     * @param  float|null $custom_scoring_white_draw (optional)
     * @param  float|null $custom_scoring_black_win (optional)
     * @param  float|null $custom_scoring_black_draw (optional)
     * @param  int|null $period (Only for Admins) Waiting time for each poll. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundUpdate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastRoundUpdateAsync($broadcast_round_id, $name, $patch = null, $sync_url = null, $only_round = null, $slices = null, $sync_urls = null, $sync_ids = null, $sync_users = null, $sync_source = 'push', $starts_at = null, $starts_after_previous = false, $delay = null, $status = 'new', $rated = true, $custom_scoring_white_win = null, $custom_scoring_white_draw = null, $custom_scoring_black_win = null, $custom_scoring_black_draw = null, $period = null, string $contentType = self::contentTypes['broadcastRoundUpdate'][0])
    {
        return $this->broadcastRoundUpdateAsyncWithHttpInfo($broadcast_round_id, $name, $patch, $sync_url, $only_round, $slices, $sync_urls, $sync_ids, $sync_users, $sync_source, $starts_at, $starts_after_previous, $delay, $status, $rated, $custom_scoring_white_win, $custom_scoring_white_draw, $custom_scoring_black_win, $custom_scoring_black_draw, $period, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastRoundUpdateAsyncWithHttpInfo
     *
     * Update a broadcast round
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $name Name of the broadcast round. Example: &#x60;Round 1&#x60; (required)
     * @param  bool|null $patch Only update the provided fields, leaving others unchanged (optional)
     * @param  string|null $sync_url URL that Lichess will poll to get updates about the games. It must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/games.pgn &#x60;&#x60;&#x60; (optional)
     * @param  int|null $only_round Filter games by round number  Optional, only keep games from the source that match a round number. It uses the PGN **Round** tag. These would match round 3: &#x60;&#x60;&#x60;txt [Round \\\&quot;3\\\&quot;] [Round \\\&quot;3.1\\\&quot;] &#x60;&#x60;&#x60; If you set a round number, then games without a **Round** tag are dropped.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $slices Select slices of the games  Optional. Select games based on their position in the source. &#x60;&#x60;&#x60;txt 1           only select the first board 1-4         only select the first 4 boards 1,2,3,4     same as above, first 4 boards 11-15,21-25 boards 11 to 15, and boards 21 to 25 2,3,7-9     boards 2, 3, 7, 8, and 9 &#x60;&#x60;&#x60; Slicing is done after filtering by round number.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $sync_urls URLs that Lichess will poll to get updates about the games, separated by newlines. They must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/game-1.pgn https://myserver.org/myevent/round-10/game-2.pgn &#x60;&#x60;&#x60; (optional)
     * @param  string|null $sync_ids Lichess game IDs - Up to 100 Lichess game IDs, separated by spaces. (optional)
     * @param  string|null $sync_users Up to 100 Lichess usernames, separated by spaces (optional)
     * @param  string|null $sync_source Where the games come from. (optional, default to 'push')
     * @param  int|null $starts_at Timestamp in milliseconds of broadcast round start. Leave empty to manually start the broadcast round. Example: &#x60;1356998400070&#x60; (optional)
     * @param  bool|null $starts_after_previous The start date is unknown, and the round will start automatically when the previous round completes. (optional, default to false)
     * @param  int|null $delay Delay in seconds for movements to appear on the broadcast. Leave it empty if you don&#39;t need it. Example: &#x60;900&#x60; (15 min) (optional)
     * @param  string|null $status Lichess can usually detect the round status, but you can also set it manually if needed. (optional, default to 'new')
     * @param  bool|null $rated Whether the round is used when calculating players&#39; rating changes. (optional, default to true)
     * @param  float|null $custom_scoring_white_win (optional)
     * @param  float|null $custom_scoring_white_draw (optional)
     * @param  float|null $custom_scoring_black_win (optional)
     * @param  float|null $custom_scoring_black_draw (optional)
     * @param  int|null $period (Only for Admins) Waiting time for each poll. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundUpdate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastRoundUpdateAsyncWithHttpInfo($broadcast_round_id, $name, $patch = null, $sync_url = null, $only_round = null, $slices = null, $sync_urls = null, $sync_ids = null, $sync_users = null, $sync_source = 'push', $starts_at = null, $starts_after_previous = false, $delay = null, $status = 'new', $rated = true, $custom_scoring_white_win = null, $custom_scoring_white_draw = null, $custom_scoring_black_win = null, $custom_scoring_black_draw = null, $period = null, string $contentType = self::contentTypes['broadcastRoundUpdate'][0])
    {
        $returnType = '\Lichess\Model\BroadcastRound';
        $request = $this->broadcastRoundUpdateRequest($broadcast_round_id, $name, $patch, $sync_url, $only_round, $slices, $sync_urls, $sync_ids, $sync_users, $sync_source, $starts_at, $starts_after_previous, $delay, $status, $rated, $custom_scoring_white_win, $custom_scoring_white_draw, $custom_scoring_black_win, $custom_scoring_black_draw, $period, $contentType);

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
     * Create request for operation 'broadcastRoundUpdate'
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $name Name of the broadcast round. Example: &#x60;Round 1&#x60; (required)
     * @param  bool|null $patch Only update the provided fields, leaving others unchanged (optional)
     * @param  string|null $sync_url URL that Lichess will poll to get updates about the games. It must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/games.pgn &#x60;&#x60;&#x60; (optional)
     * @param  int|null $only_round Filter games by round number  Optional, only keep games from the source that match a round number. It uses the PGN **Round** tag. These would match round 3: &#x60;&#x60;&#x60;txt [Round \\\&quot;3\\\&quot;] [Round \\\&quot;3.1\\\&quot;] &#x60;&#x60;&#x60; If you set a round number, then games without a **Round** tag are dropped.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $slices Select slices of the games  Optional. Select games based on their position in the source. &#x60;&#x60;&#x60;txt 1           only select the first board 1-4         only select the first 4 boards 1,2,3,4     same as above, first 4 boards 11-15,21-25 boards 11 to 15, and boards 21 to 25 2,3,7-9     boards 2, 3, 7, 8, and 9 &#x60;&#x60;&#x60; Slicing is done after filtering by round number.  It only works if you chose &#x60;syncUrl&#x60; or &#x60;syncUrls&#x60; as the source. (optional)
     * @param  string|null $sync_urls URLs that Lichess will poll to get updates about the games, separated by newlines. They must be publicly accessible from the Internet.  Example: &#x60;&#x60;&#x60;txt https://myserver.org/myevent/round-10/game-1.pgn https://myserver.org/myevent/round-10/game-2.pgn &#x60;&#x60;&#x60; (optional)
     * @param  string|null $sync_ids Lichess game IDs - Up to 100 Lichess game IDs, separated by spaces. (optional)
     * @param  string|null $sync_users Up to 100 Lichess usernames, separated by spaces (optional)
     * @param  string|null $sync_source Where the games come from. (optional, default to 'push')
     * @param  int|null $starts_at Timestamp in milliseconds of broadcast round start. Leave empty to manually start the broadcast round. Example: &#x60;1356998400070&#x60; (optional)
     * @param  bool|null $starts_after_previous The start date is unknown, and the round will start automatically when the previous round completes. (optional, default to false)
     * @param  int|null $delay Delay in seconds for movements to appear on the broadcast. Leave it empty if you don&#39;t need it. Example: &#x60;900&#x60; (15 min) (optional)
     * @param  string|null $status Lichess can usually detect the round status, but you can also set it manually if needed. (optional, default to 'new')
     * @param  bool|null $rated Whether the round is used when calculating players&#39; rating changes. (optional, default to true)
     * @param  float|null $custom_scoring_white_win (optional)
     * @param  float|null $custom_scoring_white_draw (optional)
     * @param  float|null $custom_scoring_black_win (optional)
     * @param  float|null $custom_scoring_black_draw (optional)
     * @param  int|null $period (Only for Admins) Waiting time for each poll. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastRoundUpdate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastRoundUpdateRequest($broadcast_round_id, $name, $patch = null, $sync_url = null, $only_round = null, $slices = null, $sync_urls = null, $sync_ids = null, $sync_users = null, $sync_source = 'push', $starts_at = null, $starts_after_previous = false, $delay = null, $status = 'new', $rated = true, $custom_scoring_white_win = null, $custom_scoring_white_draw = null, $custom_scoring_black_win = null, $custom_scoring_black_draw = null, $period = null, string $contentType = self::contentTypes['broadcastRoundUpdate'][0])
    {

        // verify the required parameter 'broadcast_round_id' is set
        if ($broadcast_round_id === null || (is_array($broadcast_round_id) && count($broadcast_round_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $broadcast_round_id when calling broadcastRoundUpdate'
            );
        }
        if (strlen($broadcast_round_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_round_id" when calling BroadcastsApi.broadcastRoundUpdate, must be smaller than or equal to 8.');
        }
        if (strlen($broadcast_round_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_round_id" when calling BroadcastsApi.broadcastRoundUpdate, must be bigger than or equal to 8.');
        }
        
        // verify the required parameter 'name' is set
        if ($name === null || (is_array($name) && count($name) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $name when calling broadcastRoundUpdate'
            );
        }
        if (strlen($name) > 80) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling BroadcastsApi.broadcastRoundUpdate, must be smaller than or equal to 80.');
        }
        if (strlen($name) < 3) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling BroadcastsApi.broadcastRoundUpdate, must be bigger than or equal to 3.');
        }
        


        if ($only_round !== null && $only_round > 999) {
            throw new \InvalidArgumentException('invalid value for "$only_round" when calling BroadcastsApi.broadcastRoundUpdate, must be smaller than or equal to 999.');
        }
        if ($only_round !== null && $only_round < 1) {
            throw new \InvalidArgumentException('invalid value for "$only_round" when calling BroadcastsApi.broadcastRoundUpdate, must be bigger than or equal to 1.');
        }
        





        if ($starts_at !== null && $starts_at < 1356998400070) {
            throw new \InvalidArgumentException('invalid value for "$starts_at" when calling BroadcastsApi.broadcastRoundUpdate, must be bigger than or equal to 1356998400070.');
        }
        

        if ($delay !== null && $delay > 3600) {
            throw new \InvalidArgumentException('invalid value for "$delay" when calling BroadcastsApi.broadcastRoundUpdate, must be smaller than or equal to 3600.');
        }
        if ($delay !== null && $delay < 0) {
            throw new \InvalidArgumentException('invalid value for "$delay" when calling BroadcastsApi.broadcastRoundUpdate, must be bigger than or equal to 0.');
        }
        


        if ($custom_scoring_white_win !== null && $custom_scoring_white_win > 10) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_white_win" when calling BroadcastsApi.broadcastRoundUpdate, must be smaller than or equal to 10.');
        }
        if ($custom_scoring_white_win !== null && $custom_scoring_white_win < 0) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_white_win" when calling BroadcastsApi.broadcastRoundUpdate, must be bigger than or equal to 0.');
        }
        
        if ($custom_scoring_white_draw !== null && $custom_scoring_white_draw > 10) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_white_draw" when calling BroadcastsApi.broadcastRoundUpdate, must be smaller than or equal to 10.');
        }
        if ($custom_scoring_white_draw !== null && $custom_scoring_white_draw < 0) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_white_draw" when calling BroadcastsApi.broadcastRoundUpdate, must be bigger than or equal to 0.');
        }
        
        if ($custom_scoring_black_win !== null && $custom_scoring_black_win > 10) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_black_win" when calling BroadcastsApi.broadcastRoundUpdate, must be smaller than or equal to 10.');
        }
        if ($custom_scoring_black_win !== null && $custom_scoring_black_win < 0) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_black_win" when calling BroadcastsApi.broadcastRoundUpdate, must be bigger than or equal to 0.');
        }
        
        if ($custom_scoring_black_draw !== null && $custom_scoring_black_draw > 10) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_black_draw" when calling BroadcastsApi.broadcastRoundUpdate, must be smaller than or equal to 10.');
        }
        if ($custom_scoring_black_draw !== null && $custom_scoring_black_draw < 0) {
            throw new \InvalidArgumentException('invalid value for "$custom_scoring_black_draw" when calling BroadcastsApi.broadcastRoundUpdate, must be bigger than or equal to 0.');
        }
        
        if ($period !== null && $period > 60) {
            throw new \InvalidArgumentException('invalid value for "$period" when calling BroadcastsApi.broadcastRoundUpdate, must be smaller than or equal to 60.');
        }
        if ($period !== null && $period < 2) {
            throw new \InvalidArgumentException('invalid value for "$period" when calling BroadcastsApi.broadcastRoundUpdate, must be bigger than or equal to 2.');
        }
        

        $resourcePath = '/broadcast/round/{broadcastRoundId}/edit';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $patch,
            'patch', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);


        // path params
        if ($broadcast_round_id !== null) {
            $resourcePath = str_replace(
                '{' . 'broadcastRoundId' . '}',
                ObjectSerializer::toPathValue($broadcast_round_id),
                $resourcePath
            );
        }

        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'name' => $name,
            'sync_url' => $sync_url,
            'only_round' => $only_round,
            'slices' => $slices,
            'sync_urls' => $sync_urls,
            'sync_ids' => $sync_ids,
            'sync_users' => $sync_users,
            'sync_source' => $sync_source,
            'starts_at' => $starts_at,
            'starts_after_previous' => $starts_after_previous,
            'delay' => $delay,
            'status' => $status,
            'rated' => $rated,
            'custom_scoring_white_win' => $custom_scoring_white_win,
            'custom_scoring_white_draw' => $custom_scoring_white_draw,
            'custom_scoring_black_win' => $custom_scoring_black_win,
            'custom_scoring_black_draw' => $custom_scoring_black_draw,
            'period' => $period,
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
     * Operation broadcastStreamRoundPgn
     *
     * Stream an ongoing broadcast round as PGN
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastStreamRoundPgn'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function broadcastStreamRoundPgn($broadcast_round_id, string $contentType = self::contentTypes['broadcastStreamRoundPgn'][0])
    {
        list($response) = $this->broadcastStreamRoundPgnWithHttpInfo($broadcast_round_id, $contentType);
        return $response;
    }

    /**
     * Operation broadcastStreamRoundPgnWithHttpInfo
     *
     * Stream an ongoing broadcast round as PGN
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastStreamRoundPgn'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastStreamRoundPgnWithHttpInfo($broadcast_round_id, string $contentType = self::contentTypes['broadcastStreamRoundPgn'][0])
    {
        $request = $this->broadcastStreamRoundPgnRequest($broadcast_round_id, $contentType);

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
                        'string',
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
                'string',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'string',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastStreamRoundPgnAsync
     *
     * Stream an ongoing broadcast round as PGN
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastStreamRoundPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastStreamRoundPgnAsync($broadcast_round_id, string $contentType = self::contentTypes['broadcastStreamRoundPgn'][0])
    {
        return $this->broadcastStreamRoundPgnAsyncWithHttpInfo($broadcast_round_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastStreamRoundPgnAsyncWithHttpInfo
     *
     * Stream an ongoing broadcast round as PGN
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastStreamRoundPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastStreamRoundPgnAsyncWithHttpInfo($broadcast_round_id, string $contentType = self::contentTypes['broadcastStreamRoundPgn'][0])
    {
        $returnType = 'string';
        $request = $this->broadcastStreamRoundPgnRequest($broadcast_round_id, $contentType);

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
     * Create request for operation 'broadcastStreamRoundPgn'
     *
     * @param  string $broadcast_round_id The broadcast round ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastStreamRoundPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastStreamRoundPgnRequest($broadcast_round_id, string $contentType = self::contentTypes['broadcastStreamRoundPgn'][0])
    {

        // verify the required parameter 'broadcast_round_id' is set
        if ($broadcast_round_id === null || (is_array($broadcast_round_id) && count($broadcast_round_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $broadcast_round_id when calling broadcastStreamRoundPgn'
            );
        }
        if (strlen($broadcast_round_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_round_id" when calling BroadcastsApi.broadcastStreamRoundPgn, must be smaller than or equal to 8.');
        }
        if (strlen($broadcast_round_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_round_id" when calling BroadcastsApi.broadcastStreamRoundPgn, must be bigger than or equal to 8.');
        }
        

        $resourcePath = '/api/stream/broadcast/round/{broadcastRoundId}.pgn';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($broadcast_round_id !== null) {
            $resourcePath = str_replace(
                '{' . 'broadcastRoundId' . '}',
                ObjectSerializer::toPathValue($broadcast_round_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/x-chess-pgn', ],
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
     * Operation broadcastTourCreate
     *
     * Create a broadcast tournament
     *
     * @param  string $name Name of the broadcast tournament.  Example: &#x60;Sinquefield Cup&#x60; (required)
     * @param  string|null $info_format Tournament format. Example: &#x60;\\\&quot;8-player round-robin\\\&quot; or \\\&quot;5-round Swiss\\\&quot;&#x60; (optional)
     * @param  string|null $info_location Tournament Location (optional)
     * @param  string|null $info_tc Time control. Example: &#x60;\\\&quot;Classical\\\&quot; or \\\&quot;Rapid\\\&quot; or \\\&quot;Rapid &amp; Blitz\\\&quot;&#x60; (optional)
     * @param  string|null $info_fide_tc FIDE rating category. Which FIDE ratings to use (optional)
     * @param  string|null $info_time_zone Timezone of the tournament. Example: &#x60;America/New_York&#x60;. See [list of possible timezone identifiers](https://en.wikipedia.org/wiki/List_of_tz_database_time_zones) for more. (optional)
     * @param  string|null $info_players Mention up to 4 of the best players participating. (optional)
     * @param  string|null $info_website Official website. External website URL (optional)
     * @param  string|null $info_standings Official Standings. External website URL, e.g. chess-results.com, info64.org (optional)
     * @param  string|null $markdown Optional long description of the broadcast. Markdown is supported. (optional)
     * @param  bool|null $show_scores Show players scores based on game results (optional, default to true)
     * @param  bool|null $show_rating_diffs Show player&#39;s rating diffs (optional, default to true)
     * @param  bool|null $team_table Show a team leaderboard. Requires WhiteTeam and BlackTeam PGN tags. (optional, default to false)
     * @param  string|null $visibility Who can view the broadcast. * &#x60;public&#x60;: Default. Anyone can view the broadcast * &#x60;unlisted&#x60;: Only people with the link can view the broadcast * &#x60;private&#x60;: Only the broadcast owner(s) can view the broadcast (optional, default to 'public')
     * @param  string|null $players Optional replace player names, ratings and titles.  One line per player, formatted as such:  &#x60;&#x60;&#x60;txt player name / FIDE ID &#x60;&#x60;&#x60;  Example:  &#x60;&#x60;&#x60;txt Magnus Carlsen / 1503014 &#x60;&#x60;&#x60;  Player names ignore case and punctuation, and match all possible combinations of 2 words: \\\&quot;Jorge Rick Vito\\\&quot; will match \\\&quot;Jorge Rick\\\&quot;, \\\&quot;jorge vito\\\&quot;, \\\&quot;Rick, Vito\\\&quot;, etc.  If the player is NM or WNM, you can:  &#x60;&#x60;&#x60;txt player name / FIDE ID / title &#x60;&#x60;&#x60;  Alternatively, you may set tags manually, like so:  &#x60;&#x60;&#x60;txt player name / rating / title / new name &#x60;&#x60;&#x60;  All values are optional. Example: &#x60;&#x60;&#x60;txt Magnus Carlsen / 2863 / GM YouGotLittUp / 1890 / / Louis Litt &#x60;&#x60;&#x60; (optional)
     * @param  string|null $teams Optional: assign players to teams  One line per player, formatted as such: &#x60;&#x60;&#x60;txt Team name; Fide Id or Player name &#x60;&#x60;&#x60;  Example: &#x60;&#x60;&#x60;txt Team Cats ; 3408230 Team Dogs ; Scooby Doo &#x60;&#x60;&#x60;  By default the PGN tags WhiteTeam and BlackTeam are used. (optional)
     * @param  int|null $tier Optional, for Lichess admins only, used to feature on /broadcast.  * &#x60;3&#x60; for Official: normal tier * &#x60;4&#x60; for Official: high tier * &#x60;5&#x60; for Official: best tier (optional)
     * @param  \Lichess\Model\BroadcastTiebreakExtendedCode[]|null $tiebreaks tiebreaks (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourCreate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\BroadcastWithRounds|\Lichess\Model\Error
     */
    public function broadcastTourCreate($name, $info_format = null, $info_location = null, $info_tc = null, $info_fide_tc = null, $info_time_zone = null, $info_players = null, $info_website = null, $info_standings = null, $markdown = null, $show_scores = true, $show_rating_diffs = true, $team_table = false, $visibility = 'public', $players = null, $teams = null, $tier = null, $tiebreaks = null, string $contentType = self::contentTypes['broadcastTourCreate'][0])
    {
        list($response) = $this->broadcastTourCreateWithHttpInfo($name, $info_format, $info_location, $info_tc, $info_fide_tc, $info_time_zone, $info_players, $info_website, $info_standings, $markdown, $show_scores, $show_rating_diffs, $team_table, $visibility, $players, $teams, $tier, $tiebreaks, $contentType);
        return $response;
    }

    /**
     * Operation broadcastTourCreateWithHttpInfo
     *
     * Create a broadcast tournament
     *
     * @param  string $name Name of the broadcast tournament.  Example: &#x60;Sinquefield Cup&#x60; (required)
     * @param  string|null $info_format Tournament format. Example: &#x60;\\\&quot;8-player round-robin\\\&quot; or \\\&quot;5-round Swiss\\\&quot;&#x60; (optional)
     * @param  string|null $info_location Tournament Location (optional)
     * @param  string|null $info_tc Time control. Example: &#x60;\\\&quot;Classical\\\&quot; or \\\&quot;Rapid\\\&quot; or \\\&quot;Rapid &amp; Blitz\\\&quot;&#x60; (optional)
     * @param  string|null $info_fide_tc FIDE rating category. Which FIDE ratings to use (optional)
     * @param  string|null $info_time_zone Timezone of the tournament. Example: &#x60;America/New_York&#x60;. See [list of possible timezone identifiers](https://en.wikipedia.org/wiki/List_of_tz_database_time_zones) for more. (optional)
     * @param  string|null $info_players Mention up to 4 of the best players participating. (optional)
     * @param  string|null $info_website Official website. External website URL (optional)
     * @param  string|null $info_standings Official Standings. External website URL, e.g. chess-results.com, info64.org (optional)
     * @param  string|null $markdown Optional long description of the broadcast. Markdown is supported. (optional)
     * @param  bool|null $show_scores Show players scores based on game results (optional, default to true)
     * @param  bool|null $show_rating_diffs Show player&#39;s rating diffs (optional, default to true)
     * @param  bool|null $team_table Show a team leaderboard. Requires WhiteTeam and BlackTeam PGN tags. (optional, default to false)
     * @param  string|null $visibility Who can view the broadcast. * &#x60;public&#x60;: Default. Anyone can view the broadcast * &#x60;unlisted&#x60;: Only people with the link can view the broadcast * &#x60;private&#x60;: Only the broadcast owner(s) can view the broadcast (optional, default to 'public')
     * @param  string|null $players Optional replace player names, ratings and titles.  One line per player, formatted as such:  &#x60;&#x60;&#x60;txt player name / FIDE ID &#x60;&#x60;&#x60;  Example:  &#x60;&#x60;&#x60;txt Magnus Carlsen / 1503014 &#x60;&#x60;&#x60;  Player names ignore case and punctuation, and match all possible combinations of 2 words: \\\&quot;Jorge Rick Vito\\\&quot; will match \\\&quot;Jorge Rick\\\&quot;, \\\&quot;jorge vito\\\&quot;, \\\&quot;Rick, Vito\\\&quot;, etc.  If the player is NM or WNM, you can:  &#x60;&#x60;&#x60;txt player name / FIDE ID / title &#x60;&#x60;&#x60;  Alternatively, you may set tags manually, like so:  &#x60;&#x60;&#x60;txt player name / rating / title / new name &#x60;&#x60;&#x60;  All values are optional. Example: &#x60;&#x60;&#x60;txt Magnus Carlsen / 2863 / GM YouGotLittUp / 1890 / / Louis Litt &#x60;&#x60;&#x60; (optional)
     * @param  string|null $teams Optional: assign players to teams  One line per player, formatted as such: &#x60;&#x60;&#x60;txt Team name; Fide Id or Player name &#x60;&#x60;&#x60;  Example: &#x60;&#x60;&#x60;txt Team Cats ; 3408230 Team Dogs ; Scooby Doo &#x60;&#x60;&#x60;  By default the PGN tags WhiteTeam and BlackTeam are used. (optional)
     * @param  int|null $tier Optional, for Lichess admins only, used to feature on /broadcast.  * &#x60;3&#x60; for Official: normal tier * &#x60;4&#x60; for Official: high tier * &#x60;5&#x60; for Official: best tier (optional)
     * @param  \Lichess\Model\BroadcastTiebreakExtendedCode[]|null $tiebreaks (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourCreate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\BroadcastWithRounds|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastTourCreateWithHttpInfo($name, $info_format = null, $info_location = null, $info_tc = null, $info_fide_tc = null, $info_time_zone = null, $info_players = null, $info_website = null, $info_standings = null, $markdown = null, $show_scores = true, $show_rating_diffs = true, $team_table = false, $visibility = 'public', $players = null, $teams = null, $tier = null, $tiebreaks = null, string $contentType = self::contentTypes['broadcastTourCreate'][0])
    {
        $request = $this->broadcastTourCreateRequest($name, $info_format, $info_location, $info_tc, $info_fide_tc, $info_time_zone, $info_players, $info_website, $info_standings, $markdown, $show_scores, $show_rating_diffs, $team_table, $visibility, $players, $teams, $tier, $tiebreaks, $contentType);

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
                        '\Lichess\Model\BroadcastWithRounds',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\Error',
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
                '\Lichess\Model\BroadcastWithRounds',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\BroadcastWithRounds',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\Error',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastTourCreateAsync
     *
     * Create a broadcast tournament
     *
     * @param  string $name Name of the broadcast tournament.  Example: &#x60;Sinquefield Cup&#x60; (required)
     * @param  string|null $info_format Tournament format. Example: &#x60;\\\&quot;8-player round-robin\\\&quot; or \\\&quot;5-round Swiss\\\&quot;&#x60; (optional)
     * @param  string|null $info_location Tournament Location (optional)
     * @param  string|null $info_tc Time control. Example: &#x60;\\\&quot;Classical\\\&quot; or \\\&quot;Rapid\\\&quot; or \\\&quot;Rapid &amp; Blitz\\\&quot;&#x60; (optional)
     * @param  string|null $info_fide_tc FIDE rating category. Which FIDE ratings to use (optional)
     * @param  string|null $info_time_zone Timezone of the tournament. Example: &#x60;America/New_York&#x60;. See [list of possible timezone identifiers](https://en.wikipedia.org/wiki/List_of_tz_database_time_zones) for more. (optional)
     * @param  string|null $info_players Mention up to 4 of the best players participating. (optional)
     * @param  string|null $info_website Official website. External website URL (optional)
     * @param  string|null $info_standings Official Standings. External website URL, e.g. chess-results.com, info64.org (optional)
     * @param  string|null $markdown Optional long description of the broadcast. Markdown is supported. (optional)
     * @param  bool|null $show_scores Show players scores based on game results (optional, default to true)
     * @param  bool|null $show_rating_diffs Show player&#39;s rating diffs (optional, default to true)
     * @param  bool|null $team_table Show a team leaderboard. Requires WhiteTeam and BlackTeam PGN tags. (optional, default to false)
     * @param  string|null $visibility Who can view the broadcast. * &#x60;public&#x60;: Default. Anyone can view the broadcast * &#x60;unlisted&#x60;: Only people with the link can view the broadcast * &#x60;private&#x60;: Only the broadcast owner(s) can view the broadcast (optional, default to 'public')
     * @param  string|null $players Optional replace player names, ratings and titles.  One line per player, formatted as such:  &#x60;&#x60;&#x60;txt player name / FIDE ID &#x60;&#x60;&#x60;  Example:  &#x60;&#x60;&#x60;txt Magnus Carlsen / 1503014 &#x60;&#x60;&#x60;  Player names ignore case and punctuation, and match all possible combinations of 2 words: \\\&quot;Jorge Rick Vito\\\&quot; will match \\\&quot;Jorge Rick\\\&quot;, \\\&quot;jorge vito\\\&quot;, \\\&quot;Rick, Vito\\\&quot;, etc.  If the player is NM or WNM, you can:  &#x60;&#x60;&#x60;txt player name / FIDE ID / title &#x60;&#x60;&#x60;  Alternatively, you may set tags manually, like so:  &#x60;&#x60;&#x60;txt player name / rating / title / new name &#x60;&#x60;&#x60;  All values are optional. Example: &#x60;&#x60;&#x60;txt Magnus Carlsen / 2863 / GM YouGotLittUp / 1890 / / Louis Litt &#x60;&#x60;&#x60; (optional)
     * @param  string|null $teams Optional: assign players to teams  One line per player, formatted as such: &#x60;&#x60;&#x60;txt Team name; Fide Id or Player name &#x60;&#x60;&#x60;  Example: &#x60;&#x60;&#x60;txt Team Cats ; 3408230 Team Dogs ; Scooby Doo &#x60;&#x60;&#x60;  By default the PGN tags WhiteTeam and BlackTeam are used. (optional)
     * @param  int|null $tier Optional, for Lichess admins only, used to feature on /broadcast.  * &#x60;3&#x60; for Official: normal tier * &#x60;4&#x60; for Official: high tier * &#x60;5&#x60; for Official: best tier (optional)
     * @param  \Lichess\Model\BroadcastTiebreakExtendedCode[]|null $tiebreaks (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourCreate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastTourCreateAsync($name, $info_format = null, $info_location = null, $info_tc = null, $info_fide_tc = null, $info_time_zone = null, $info_players = null, $info_website = null, $info_standings = null, $markdown = null, $show_scores = true, $show_rating_diffs = true, $team_table = false, $visibility = 'public', $players = null, $teams = null, $tier = null, $tiebreaks = null, string $contentType = self::contentTypes['broadcastTourCreate'][0])
    {
        return $this->broadcastTourCreateAsyncWithHttpInfo($name, $info_format, $info_location, $info_tc, $info_fide_tc, $info_time_zone, $info_players, $info_website, $info_standings, $markdown, $show_scores, $show_rating_diffs, $team_table, $visibility, $players, $teams, $tier, $tiebreaks, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastTourCreateAsyncWithHttpInfo
     *
     * Create a broadcast tournament
     *
     * @param  string $name Name of the broadcast tournament.  Example: &#x60;Sinquefield Cup&#x60; (required)
     * @param  string|null $info_format Tournament format. Example: &#x60;\\\&quot;8-player round-robin\\\&quot; or \\\&quot;5-round Swiss\\\&quot;&#x60; (optional)
     * @param  string|null $info_location Tournament Location (optional)
     * @param  string|null $info_tc Time control. Example: &#x60;\\\&quot;Classical\\\&quot; or \\\&quot;Rapid\\\&quot; or \\\&quot;Rapid &amp; Blitz\\\&quot;&#x60; (optional)
     * @param  string|null $info_fide_tc FIDE rating category. Which FIDE ratings to use (optional)
     * @param  string|null $info_time_zone Timezone of the tournament. Example: &#x60;America/New_York&#x60;. See [list of possible timezone identifiers](https://en.wikipedia.org/wiki/List_of_tz_database_time_zones) for more. (optional)
     * @param  string|null $info_players Mention up to 4 of the best players participating. (optional)
     * @param  string|null $info_website Official website. External website URL (optional)
     * @param  string|null $info_standings Official Standings. External website URL, e.g. chess-results.com, info64.org (optional)
     * @param  string|null $markdown Optional long description of the broadcast. Markdown is supported. (optional)
     * @param  bool|null $show_scores Show players scores based on game results (optional, default to true)
     * @param  bool|null $show_rating_diffs Show player&#39;s rating diffs (optional, default to true)
     * @param  bool|null $team_table Show a team leaderboard. Requires WhiteTeam and BlackTeam PGN tags. (optional, default to false)
     * @param  string|null $visibility Who can view the broadcast. * &#x60;public&#x60;: Default. Anyone can view the broadcast * &#x60;unlisted&#x60;: Only people with the link can view the broadcast * &#x60;private&#x60;: Only the broadcast owner(s) can view the broadcast (optional, default to 'public')
     * @param  string|null $players Optional replace player names, ratings and titles.  One line per player, formatted as such:  &#x60;&#x60;&#x60;txt player name / FIDE ID &#x60;&#x60;&#x60;  Example:  &#x60;&#x60;&#x60;txt Magnus Carlsen / 1503014 &#x60;&#x60;&#x60;  Player names ignore case and punctuation, and match all possible combinations of 2 words: \\\&quot;Jorge Rick Vito\\\&quot; will match \\\&quot;Jorge Rick\\\&quot;, \\\&quot;jorge vito\\\&quot;, \\\&quot;Rick, Vito\\\&quot;, etc.  If the player is NM or WNM, you can:  &#x60;&#x60;&#x60;txt player name / FIDE ID / title &#x60;&#x60;&#x60;  Alternatively, you may set tags manually, like so:  &#x60;&#x60;&#x60;txt player name / rating / title / new name &#x60;&#x60;&#x60;  All values are optional. Example: &#x60;&#x60;&#x60;txt Magnus Carlsen / 2863 / GM YouGotLittUp / 1890 / / Louis Litt &#x60;&#x60;&#x60; (optional)
     * @param  string|null $teams Optional: assign players to teams  One line per player, formatted as such: &#x60;&#x60;&#x60;txt Team name; Fide Id or Player name &#x60;&#x60;&#x60;  Example: &#x60;&#x60;&#x60;txt Team Cats ; 3408230 Team Dogs ; Scooby Doo &#x60;&#x60;&#x60;  By default the PGN tags WhiteTeam and BlackTeam are used. (optional)
     * @param  int|null $tier Optional, for Lichess admins only, used to feature on /broadcast.  * &#x60;3&#x60; for Official: normal tier * &#x60;4&#x60; for Official: high tier * &#x60;5&#x60; for Official: best tier (optional)
     * @param  \Lichess\Model\BroadcastTiebreakExtendedCode[]|null $tiebreaks (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourCreate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastTourCreateAsyncWithHttpInfo($name, $info_format = null, $info_location = null, $info_tc = null, $info_fide_tc = null, $info_time_zone = null, $info_players = null, $info_website = null, $info_standings = null, $markdown = null, $show_scores = true, $show_rating_diffs = true, $team_table = false, $visibility = 'public', $players = null, $teams = null, $tier = null, $tiebreaks = null, string $contentType = self::contentTypes['broadcastTourCreate'][0])
    {
        $returnType = '\Lichess\Model\BroadcastWithRounds';
        $request = $this->broadcastTourCreateRequest($name, $info_format, $info_location, $info_tc, $info_fide_tc, $info_time_zone, $info_players, $info_website, $info_standings, $markdown, $show_scores, $show_rating_diffs, $team_table, $visibility, $players, $teams, $tier, $tiebreaks, $contentType);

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
     * Create request for operation 'broadcastTourCreate'
     *
     * @param  string $name Name of the broadcast tournament.  Example: &#x60;Sinquefield Cup&#x60; (required)
     * @param  string|null $info_format Tournament format. Example: &#x60;\\\&quot;8-player round-robin\\\&quot; or \\\&quot;5-round Swiss\\\&quot;&#x60; (optional)
     * @param  string|null $info_location Tournament Location (optional)
     * @param  string|null $info_tc Time control. Example: &#x60;\\\&quot;Classical\\\&quot; or \\\&quot;Rapid\\\&quot; or \\\&quot;Rapid &amp; Blitz\\\&quot;&#x60; (optional)
     * @param  string|null $info_fide_tc FIDE rating category. Which FIDE ratings to use (optional)
     * @param  string|null $info_time_zone Timezone of the tournament. Example: &#x60;America/New_York&#x60;. See [list of possible timezone identifiers](https://en.wikipedia.org/wiki/List_of_tz_database_time_zones) for more. (optional)
     * @param  string|null $info_players Mention up to 4 of the best players participating. (optional)
     * @param  string|null $info_website Official website. External website URL (optional)
     * @param  string|null $info_standings Official Standings. External website URL, e.g. chess-results.com, info64.org (optional)
     * @param  string|null $markdown Optional long description of the broadcast. Markdown is supported. (optional)
     * @param  bool|null $show_scores Show players scores based on game results (optional, default to true)
     * @param  bool|null $show_rating_diffs Show player&#39;s rating diffs (optional, default to true)
     * @param  bool|null $team_table Show a team leaderboard. Requires WhiteTeam and BlackTeam PGN tags. (optional, default to false)
     * @param  string|null $visibility Who can view the broadcast. * &#x60;public&#x60;: Default. Anyone can view the broadcast * &#x60;unlisted&#x60;: Only people with the link can view the broadcast * &#x60;private&#x60;: Only the broadcast owner(s) can view the broadcast (optional, default to 'public')
     * @param  string|null $players Optional replace player names, ratings and titles.  One line per player, formatted as such:  &#x60;&#x60;&#x60;txt player name / FIDE ID &#x60;&#x60;&#x60;  Example:  &#x60;&#x60;&#x60;txt Magnus Carlsen / 1503014 &#x60;&#x60;&#x60;  Player names ignore case and punctuation, and match all possible combinations of 2 words: \\\&quot;Jorge Rick Vito\\\&quot; will match \\\&quot;Jorge Rick\\\&quot;, \\\&quot;jorge vito\\\&quot;, \\\&quot;Rick, Vito\\\&quot;, etc.  If the player is NM or WNM, you can:  &#x60;&#x60;&#x60;txt player name / FIDE ID / title &#x60;&#x60;&#x60;  Alternatively, you may set tags manually, like so:  &#x60;&#x60;&#x60;txt player name / rating / title / new name &#x60;&#x60;&#x60;  All values are optional. Example: &#x60;&#x60;&#x60;txt Magnus Carlsen / 2863 / GM YouGotLittUp / 1890 / / Louis Litt &#x60;&#x60;&#x60; (optional)
     * @param  string|null $teams Optional: assign players to teams  One line per player, formatted as such: &#x60;&#x60;&#x60;txt Team name; Fide Id or Player name &#x60;&#x60;&#x60;  Example: &#x60;&#x60;&#x60;txt Team Cats ; 3408230 Team Dogs ; Scooby Doo &#x60;&#x60;&#x60;  By default the PGN tags WhiteTeam and BlackTeam are used. (optional)
     * @param  int|null $tier Optional, for Lichess admins only, used to feature on /broadcast.  * &#x60;3&#x60; for Official: normal tier * &#x60;4&#x60; for Official: high tier * &#x60;5&#x60; for Official: best tier (optional)
     * @param  \Lichess\Model\BroadcastTiebreakExtendedCode[]|null $tiebreaks (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourCreate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastTourCreateRequest($name, $info_format = null, $info_location = null, $info_tc = null, $info_fide_tc = null, $info_time_zone = null, $info_players = null, $info_website = null, $info_standings = null, $markdown = null, $show_scores = true, $show_rating_diffs = true, $team_table = false, $visibility = 'public', $players = null, $teams = null, $tier = null, $tiebreaks = null, string $contentType = self::contentTypes['broadcastTourCreate'][0])
    {

        // verify the required parameter 'name' is set
        if ($name === null || (is_array($name) && count($name) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $name when calling broadcastTourCreate'
            );
        }
        if (strlen($name) > 80) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling BroadcastsApi.broadcastTourCreate, must be smaller than or equal to 80.');
        }
        if (strlen($name) < 3) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling BroadcastsApi.broadcastTourCreate, must be bigger than or equal to 3.');
        }
        
        if ($info_format !== null && strlen($info_format) > 80) {
            throw new \InvalidArgumentException('invalid length for "$info_format" when calling BroadcastsApi.broadcastTourCreate, must be smaller than or equal to 80.');
        }
        
        if ($info_location !== null && strlen($info_location) > 80) {
            throw new \InvalidArgumentException('invalid length for "$info_location" when calling BroadcastsApi.broadcastTourCreate, must be smaller than or equal to 80.');
        }
        
        if ($info_tc !== null && strlen($info_tc) > 80) {
            throw new \InvalidArgumentException('invalid length for "$info_tc" when calling BroadcastsApi.broadcastTourCreate, must be smaller than or equal to 80.');
        }
        


        if ($info_players !== null && strlen($info_players) > 120) {
            throw new \InvalidArgumentException('invalid length for "$info_players" when calling BroadcastsApi.broadcastTourCreate, must be smaller than or equal to 120.');
        }
        


        if ($markdown !== null && strlen($markdown) > 20000) {
            throw new \InvalidArgumentException('invalid length for "$markdown" when calling BroadcastsApi.broadcastTourCreate, must be smaller than or equal to 20000.');
        }
        







        if ($tiebreaks !== null && count($tiebreaks) > 5) {
            throw new \InvalidArgumentException('invalid value for "$tiebreaks" when calling BroadcastsApi.broadcastTourCreate, number of items must be less than or equal to 5.');
        }
        

        $resourcePath = '/broadcast/new';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'name' => $name,
            'info_format' => $info_format,
            'info_location' => $info_location,
            'info_tc' => $info_tc,
            'info_fide_tc' => $info_fide_tc,
            'info_time_zone' => $info_time_zone,
            'info_players' => $info_players,
            'info_website' => $info_website,
            'info_standings' => $info_standings,
            'markdown' => $markdown,
            'show_scores' => $show_scores,
            'show_rating_diffs' => $show_rating_diffs,
            'team_table' => $team_table,
            'visibility' => $visibility,
            'players' => $players,
            'teams' => $teams,
            'tier' => $tier,
            'tiebreaks' => $tiebreaks,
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
     * Operation broadcastTourGet
     *
     * Get a broadcast tournament
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourGet'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\BroadcastWithRounds
     */
    public function broadcastTourGet($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastTourGet'][0])
    {
        list($response) = $this->broadcastTourGetWithHttpInfo($broadcast_tournament_id, $contentType);
        return $response;
    }

    /**
     * Operation broadcastTourGetWithHttpInfo
     *
     * Get a broadcast tournament
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourGet'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\BroadcastWithRounds, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastTourGetWithHttpInfo($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastTourGet'][0])
    {
        $request = $this->broadcastTourGetRequest($broadcast_tournament_id, $contentType);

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
                        '\Lichess\Model\BroadcastWithRounds',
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
                '\Lichess\Model\BroadcastWithRounds',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\BroadcastWithRounds',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastTourGetAsync
     *
     * Get a broadcast tournament
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastTourGetAsync($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastTourGet'][0])
    {
        return $this->broadcastTourGetAsyncWithHttpInfo($broadcast_tournament_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastTourGetAsyncWithHttpInfo
     *
     * Get a broadcast tournament
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastTourGetAsyncWithHttpInfo($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastTourGet'][0])
    {
        $returnType = '\Lichess\Model\BroadcastWithRounds';
        $request = $this->broadcastTourGetRequest($broadcast_tournament_id, $contentType);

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
     * Create request for operation 'broadcastTourGet'
     *
     * @param  string $broadcast_tournament_id The broadcast tournament ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastTourGetRequest($broadcast_tournament_id, string $contentType = self::contentTypes['broadcastTourGet'][0])
    {

        // verify the required parameter 'broadcast_tournament_id' is set
        if ($broadcast_tournament_id === null || (is_array($broadcast_tournament_id) && count($broadcast_tournament_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $broadcast_tournament_id when calling broadcastTourGet'
            );
        }
        if (strlen($broadcast_tournament_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_tournament_id" when calling BroadcastsApi.broadcastTourGet, must be smaller than or equal to 8.');
        }
        if (strlen($broadcast_tournament_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_tournament_id" when calling BroadcastsApi.broadcastTourGet, must be bigger than or equal to 8.');
        }
        

        $resourcePath = '/api/broadcast/{broadcastTournamentId}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($broadcast_tournament_id !== null) {
            $resourcePath = str_replace(
                '{' . 'broadcastTournamentId' . '}',
                ObjectSerializer::toPathValue($broadcast_tournament_id),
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
     * Operation broadcastTourUpdate
     *
     * Update your broadcast tournament
     *
     * @param  string $broadcast_tournament_id The broadcast ID (required)
     * @param  string $name Name of the broadcast tournament.  Example: &#x60;Sinquefield Cup&#x60; (required)
     * @param  string|null $info_format Tournament format. Example: &#x60;\\\&quot;8-player round-robin\\\&quot; or \\\&quot;5-round Swiss\\\&quot;&#x60; (optional)
     * @param  string|null $info_location Tournament Location (optional)
     * @param  string|null $info_tc Time control. Example: &#x60;\\\&quot;Classical\\\&quot; or \\\&quot;Rapid\\\&quot; or \\\&quot;Rapid &amp; Blitz\\\&quot;&#x60; (optional)
     * @param  string|null $info_fide_tc FIDE rating category. Which FIDE ratings to use (optional)
     * @param  string|null $info_time_zone Timezone of the tournament. Example: &#x60;America/New_York&#x60;. See [list of possible timezone identifiers](https://en.wikipedia.org/wiki/List_of_tz_database_time_zones) for more. (optional)
     * @param  string|null $info_players Mention up to 4 of the best players participating. (optional)
     * @param  string|null $info_website Official website. External website URL (optional)
     * @param  string|null $info_standings Official Standings. External website URL, e.g. chess-results.com, info64.org (optional)
     * @param  string|null $markdown Optional long description of the broadcast. Markdown is supported. (optional)
     * @param  bool|null $show_scores Show players scores based on game results (optional, default to true)
     * @param  bool|null $show_rating_diffs Show player&#39;s rating diffs (optional, default to true)
     * @param  bool|null $team_table Show a team leaderboard. Requires WhiteTeam and BlackTeam PGN tags. (optional, default to false)
     * @param  string|null $visibility Who can view the broadcast. * &#x60;public&#x60;: Default. Anyone can view the broadcast * &#x60;unlisted&#x60;: Only people with the link can view the broadcast * &#x60;private&#x60;: Only the broadcast owner(s) can view the broadcast (optional, default to 'public')
     * @param  string|null $players Optional replace player names, ratings and titles.  One line per player, formatted as such:  &#x60;&#x60;&#x60;txt player name / FIDE ID &#x60;&#x60;&#x60;  Example:  &#x60;&#x60;&#x60;txt Magnus Carlsen / 1503014 &#x60;&#x60;&#x60;  Player names ignore case and punctuation, and match all possible combinations of 2 words: \\\&quot;Jorge Rick Vito\\\&quot; will match \\\&quot;Jorge Rick\\\&quot;, \\\&quot;jorge vito\\\&quot;, \\\&quot;Rick, Vito\\\&quot;, etc.  If the player is NM or WNM, you can:  &#x60;&#x60;&#x60;txt player name / FIDE ID / title &#x60;&#x60;&#x60;  Alternatively, you may set tags manually, like so:  &#x60;&#x60;&#x60;txt player name / rating / title / new name &#x60;&#x60;&#x60;  All values are optional. Example: &#x60;&#x60;&#x60;txt Magnus Carlsen / 2863 / GM YouGotLittUp / 1890 / / Louis Litt &#x60;&#x60;&#x60; (optional)
     * @param  string|null $teams Optional: assign players to teams  One line per player, formatted as such: &#x60;&#x60;&#x60;txt Team name; Fide Id or Player name &#x60;&#x60;&#x60;  Example: &#x60;&#x60;&#x60;txt Team Cats ; 3408230 Team Dogs ; Scooby Doo &#x60;&#x60;&#x60;  By default the PGN tags WhiteTeam and BlackTeam are used. (optional)
     * @param  int|null $tier Optional, for Lichess admins only, used to feature on /broadcast.  * &#x60;3&#x60; for Official: normal tier * &#x60;4&#x60; for Official: high tier * &#x60;5&#x60; for Official: best tier (optional)
     * @param  \Lichess\Model\BroadcastTiebreakExtendedCode[]|null $tiebreaks tiebreaks (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourUpdate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok|\Lichess\Model\Error
     */
    public function broadcastTourUpdate($broadcast_tournament_id, $name, $info_format = null, $info_location = null, $info_tc = null, $info_fide_tc = null, $info_time_zone = null, $info_players = null, $info_website = null, $info_standings = null, $markdown = null, $show_scores = true, $show_rating_diffs = true, $team_table = false, $visibility = 'public', $players = null, $teams = null, $tier = null, $tiebreaks = null, string $contentType = self::contentTypes['broadcastTourUpdate'][0])
    {
        list($response) = $this->broadcastTourUpdateWithHttpInfo($broadcast_tournament_id, $name, $info_format, $info_location, $info_tc, $info_fide_tc, $info_time_zone, $info_players, $info_website, $info_standings, $markdown, $show_scores, $show_rating_diffs, $team_table, $visibility, $players, $teams, $tier, $tiebreaks, $contentType);
        return $response;
    }

    /**
     * Operation broadcastTourUpdateWithHttpInfo
     *
     * Update your broadcast tournament
     *
     * @param  string $broadcast_tournament_id The broadcast ID (required)
     * @param  string $name Name of the broadcast tournament.  Example: &#x60;Sinquefield Cup&#x60; (required)
     * @param  string|null $info_format Tournament format. Example: &#x60;\\\&quot;8-player round-robin\\\&quot; or \\\&quot;5-round Swiss\\\&quot;&#x60; (optional)
     * @param  string|null $info_location Tournament Location (optional)
     * @param  string|null $info_tc Time control. Example: &#x60;\\\&quot;Classical\\\&quot; or \\\&quot;Rapid\\\&quot; or \\\&quot;Rapid &amp; Blitz\\\&quot;&#x60; (optional)
     * @param  string|null $info_fide_tc FIDE rating category. Which FIDE ratings to use (optional)
     * @param  string|null $info_time_zone Timezone of the tournament. Example: &#x60;America/New_York&#x60;. See [list of possible timezone identifiers](https://en.wikipedia.org/wiki/List_of_tz_database_time_zones) for more. (optional)
     * @param  string|null $info_players Mention up to 4 of the best players participating. (optional)
     * @param  string|null $info_website Official website. External website URL (optional)
     * @param  string|null $info_standings Official Standings. External website URL, e.g. chess-results.com, info64.org (optional)
     * @param  string|null $markdown Optional long description of the broadcast. Markdown is supported. (optional)
     * @param  bool|null $show_scores Show players scores based on game results (optional, default to true)
     * @param  bool|null $show_rating_diffs Show player&#39;s rating diffs (optional, default to true)
     * @param  bool|null $team_table Show a team leaderboard. Requires WhiteTeam and BlackTeam PGN tags. (optional, default to false)
     * @param  string|null $visibility Who can view the broadcast. * &#x60;public&#x60;: Default. Anyone can view the broadcast * &#x60;unlisted&#x60;: Only people with the link can view the broadcast * &#x60;private&#x60;: Only the broadcast owner(s) can view the broadcast (optional, default to 'public')
     * @param  string|null $players Optional replace player names, ratings and titles.  One line per player, formatted as such:  &#x60;&#x60;&#x60;txt player name / FIDE ID &#x60;&#x60;&#x60;  Example:  &#x60;&#x60;&#x60;txt Magnus Carlsen / 1503014 &#x60;&#x60;&#x60;  Player names ignore case and punctuation, and match all possible combinations of 2 words: \\\&quot;Jorge Rick Vito\\\&quot; will match \\\&quot;Jorge Rick\\\&quot;, \\\&quot;jorge vito\\\&quot;, \\\&quot;Rick, Vito\\\&quot;, etc.  If the player is NM or WNM, you can:  &#x60;&#x60;&#x60;txt player name / FIDE ID / title &#x60;&#x60;&#x60;  Alternatively, you may set tags manually, like so:  &#x60;&#x60;&#x60;txt player name / rating / title / new name &#x60;&#x60;&#x60;  All values are optional. Example: &#x60;&#x60;&#x60;txt Magnus Carlsen / 2863 / GM YouGotLittUp / 1890 / / Louis Litt &#x60;&#x60;&#x60; (optional)
     * @param  string|null $teams Optional: assign players to teams  One line per player, formatted as such: &#x60;&#x60;&#x60;txt Team name; Fide Id or Player name &#x60;&#x60;&#x60;  Example: &#x60;&#x60;&#x60;txt Team Cats ; 3408230 Team Dogs ; Scooby Doo &#x60;&#x60;&#x60;  By default the PGN tags WhiteTeam and BlackTeam are used. (optional)
     * @param  int|null $tier Optional, for Lichess admins only, used to feature on /broadcast.  * &#x60;3&#x60; for Official: normal tier * &#x60;4&#x60; for Official: high tier * &#x60;5&#x60; for Official: best tier (optional)
     * @param  \Lichess\Model\BroadcastTiebreakExtendedCode[]|null $tiebreaks (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourUpdate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastTourUpdateWithHttpInfo($broadcast_tournament_id, $name, $info_format = null, $info_location = null, $info_tc = null, $info_fide_tc = null, $info_time_zone = null, $info_players = null, $info_website = null, $info_standings = null, $markdown = null, $show_scores = true, $show_rating_diffs = true, $team_table = false, $visibility = 'public', $players = null, $teams = null, $tier = null, $tiebreaks = null, string $contentType = self::contentTypes['broadcastTourUpdate'][0])
    {
        $request = $this->broadcastTourUpdateRequest($broadcast_tournament_id, $name, $info_format, $info_location, $info_tc, $info_fide_tc, $info_time_zone, $info_players, $info_website, $info_standings, $markdown, $show_scores, $show_rating_diffs, $team_table, $visibility, $players, $teams, $tier, $tiebreaks, $contentType);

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
                case 400:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\Error',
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
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\Error',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastTourUpdateAsync
     *
     * Update your broadcast tournament
     *
     * @param  string $broadcast_tournament_id The broadcast ID (required)
     * @param  string $name Name of the broadcast tournament.  Example: &#x60;Sinquefield Cup&#x60; (required)
     * @param  string|null $info_format Tournament format. Example: &#x60;\\\&quot;8-player round-robin\\\&quot; or \\\&quot;5-round Swiss\\\&quot;&#x60; (optional)
     * @param  string|null $info_location Tournament Location (optional)
     * @param  string|null $info_tc Time control. Example: &#x60;\\\&quot;Classical\\\&quot; or \\\&quot;Rapid\\\&quot; or \\\&quot;Rapid &amp; Blitz\\\&quot;&#x60; (optional)
     * @param  string|null $info_fide_tc FIDE rating category. Which FIDE ratings to use (optional)
     * @param  string|null $info_time_zone Timezone of the tournament. Example: &#x60;America/New_York&#x60;. See [list of possible timezone identifiers](https://en.wikipedia.org/wiki/List_of_tz_database_time_zones) for more. (optional)
     * @param  string|null $info_players Mention up to 4 of the best players participating. (optional)
     * @param  string|null $info_website Official website. External website URL (optional)
     * @param  string|null $info_standings Official Standings. External website URL, e.g. chess-results.com, info64.org (optional)
     * @param  string|null $markdown Optional long description of the broadcast. Markdown is supported. (optional)
     * @param  bool|null $show_scores Show players scores based on game results (optional, default to true)
     * @param  bool|null $show_rating_diffs Show player&#39;s rating diffs (optional, default to true)
     * @param  bool|null $team_table Show a team leaderboard. Requires WhiteTeam and BlackTeam PGN tags. (optional, default to false)
     * @param  string|null $visibility Who can view the broadcast. * &#x60;public&#x60;: Default. Anyone can view the broadcast * &#x60;unlisted&#x60;: Only people with the link can view the broadcast * &#x60;private&#x60;: Only the broadcast owner(s) can view the broadcast (optional, default to 'public')
     * @param  string|null $players Optional replace player names, ratings and titles.  One line per player, formatted as such:  &#x60;&#x60;&#x60;txt player name / FIDE ID &#x60;&#x60;&#x60;  Example:  &#x60;&#x60;&#x60;txt Magnus Carlsen / 1503014 &#x60;&#x60;&#x60;  Player names ignore case and punctuation, and match all possible combinations of 2 words: \\\&quot;Jorge Rick Vito\\\&quot; will match \\\&quot;Jorge Rick\\\&quot;, \\\&quot;jorge vito\\\&quot;, \\\&quot;Rick, Vito\\\&quot;, etc.  If the player is NM or WNM, you can:  &#x60;&#x60;&#x60;txt player name / FIDE ID / title &#x60;&#x60;&#x60;  Alternatively, you may set tags manually, like so:  &#x60;&#x60;&#x60;txt player name / rating / title / new name &#x60;&#x60;&#x60;  All values are optional. Example: &#x60;&#x60;&#x60;txt Magnus Carlsen / 2863 / GM YouGotLittUp / 1890 / / Louis Litt &#x60;&#x60;&#x60; (optional)
     * @param  string|null $teams Optional: assign players to teams  One line per player, formatted as such: &#x60;&#x60;&#x60;txt Team name; Fide Id or Player name &#x60;&#x60;&#x60;  Example: &#x60;&#x60;&#x60;txt Team Cats ; 3408230 Team Dogs ; Scooby Doo &#x60;&#x60;&#x60;  By default the PGN tags WhiteTeam and BlackTeam are used. (optional)
     * @param  int|null $tier Optional, for Lichess admins only, used to feature on /broadcast.  * &#x60;3&#x60; for Official: normal tier * &#x60;4&#x60; for Official: high tier * &#x60;5&#x60; for Official: best tier (optional)
     * @param  \Lichess\Model\BroadcastTiebreakExtendedCode[]|null $tiebreaks (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourUpdate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastTourUpdateAsync($broadcast_tournament_id, $name, $info_format = null, $info_location = null, $info_tc = null, $info_fide_tc = null, $info_time_zone = null, $info_players = null, $info_website = null, $info_standings = null, $markdown = null, $show_scores = true, $show_rating_diffs = true, $team_table = false, $visibility = 'public', $players = null, $teams = null, $tier = null, $tiebreaks = null, string $contentType = self::contentTypes['broadcastTourUpdate'][0])
    {
        return $this->broadcastTourUpdateAsyncWithHttpInfo($broadcast_tournament_id, $name, $info_format, $info_location, $info_tc, $info_fide_tc, $info_time_zone, $info_players, $info_website, $info_standings, $markdown, $show_scores, $show_rating_diffs, $team_table, $visibility, $players, $teams, $tier, $tiebreaks, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastTourUpdateAsyncWithHttpInfo
     *
     * Update your broadcast tournament
     *
     * @param  string $broadcast_tournament_id The broadcast ID (required)
     * @param  string $name Name of the broadcast tournament.  Example: &#x60;Sinquefield Cup&#x60; (required)
     * @param  string|null $info_format Tournament format. Example: &#x60;\\\&quot;8-player round-robin\\\&quot; or \\\&quot;5-round Swiss\\\&quot;&#x60; (optional)
     * @param  string|null $info_location Tournament Location (optional)
     * @param  string|null $info_tc Time control. Example: &#x60;\\\&quot;Classical\\\&quot; or \\\&quot;Rapid\\\&quot; or \\\&quot;Rapid &amp; Blitz\\\&quot;&#x60; (optional)
     * @param  string|null $info_fide_tc FIDE rating category. Which FIDE ratings to use (optional)
     * @param  string|null $info_time_zone Timezone of the tournament. Example: &#x60;America/New_York&#x60;. See [list of possible timezone identifiers](https://en.wikipedia.org/wiki/List_of_tz_database_time_zones) for more. (optional)
     * @param  string|null $info_players Mention up to 4 of the best players participating. (optional)
     * @param  string|null $info_website Official website. External website URL (optional)
     * @param  string|null $info_standings Official Standings. External website URL, e.g. chess-results.com, info64.org (optional)
     * @param  string|null $markdown Optional long description of the broadcast. Markdown is supported. (optional)
     * @param  bool|null $show_scores Show players scores based on game results (optional, default to true)
     * @param  bool|null $show_rating_diffs Show player&#39;s rating diffs (optional, default to true)
     * @param  bool|null $team_table Show a team leaderboard. Requires WhiteTeam and BlackTeam PGN tags. (optional, default to false)
     * @param  string|null $visibility Who can view the broadcast. * &#x60;public&#x60;: Default. Anyone can view the broadcast * &#x60;unlisted&#x60;: Only people with the link can view the broadcast * &#x60;private&#x60;: Only the broadcast owner(s) can view the broadcast (optional, default to 'public')
     * @param  string|null $players Optional replace player names, ratings and titles.  One line per player, formatted as such:  &#x60;&#x60;&#x60;txt player name / FIDE ID &#x60;&#x60;&#x60;  Example:  &#x60;&#x60;&#x60;txt Magnus Carlsen / 1503014 &#x60;&#x60;&#x60;  Player names ignore case and punctuation, and match all possible combinations of 2 words: \\\&quot;Jorge Rick Vito\\\&quot; will match \\\&quot;Jorge Rick\\\&quot;, \\\&quot;jorge vito\\\&quot;, \\\&quot;Rick, Vito\\\&quot;, etc.  If the player is NM or WNM, you can:  &#x60;&#x60;&#x60;txt player name / FIDE ID / title &#x60;&#x60;&#x60;  Alternatively, you may set tags manually, like so:  &#x60;&#x60;&#x60;txt player name / rating / title / new name &#x60;&#x60;&#x60;  All values are optional. Example: &#x60;&#x60;&#x60;txt Magnus Carlsen / 2863 / GM YouGotLittUp / 1890 / / Louis Litt &#x60;&#x60;&#x60; (optional)
     * @param  string|null $teams Optional: assign players to teams  One line per player, formatted as such: &#x60;&#x60;&#x60;txt Team name; Fide Id or Player name &#x60;&#x60;&#x60;  Example: &#x60;&#x60;&#x60;txt Team Cats ; 3408230 Team Dogs ; Scooby Doo &#x60;&#x60;&#x60;  By default the PGN tags WhiteTeam and BlackTeam are used. (optional)
     * @param  int|null $tier Optional, for Lichess admins only, used to feature on /broadcast.  * &#x60;3&#x60; for Official: normal tier * &#x60;4&#x60; for Official: high tier * &#x60;5&#x60; for Official: best tier (optional)
     * @param  \Lichess\Model\BroadcastTiebreakExtendedCode[]|null $tiebreaks (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourUpdate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastTourUpdateAsyncWithHttpInfo($broadcast_tournament_id, $name, $info_format = null, $info_location = null, $info_tc = null, $info_fide_tc = null, $info_time_zone = null, $info_players = null, $info_website = null, $info_standings = null, $markdown = null, $show_scores = true, $show_rating_diffs = true, $team_table = false, $visibility = 'public', $players = null, $teams = null, $tier = null, $tiebreaks = null, string $contentType = self::contentTypes['broadcastTourUpdate'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->broadcastTourUpdateRequest($broadcast_tournament_id, $name, $info_format, $info_location, $info_tc, $info_fide_tc, $info_time_zone, $info_players, $info_website, $info_standings, $markdown, $show_scores, $show_rating_diffs, $team_table, $visibility, $players, $teams, $tier, $tiebreaks, $contentType);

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
     * Create request for operation 'broadcastTourUpdate'
     *
     * @param  string $broadcast_tournament_id The broadcast ID (required)
     * @param  string $name Name of the broadcast tournament.  Example: &#x60;Sinquefield Cup&#x60; (required)
     * @param  string|null $info_format Tournament format. Example: &#x60;\\\&quot;8-player round-robin\\\&quot; or \\\&quot;5-round Swiss\\\&quot;&#x60; (optional)
     * @param  string|null $info_location Tournament Location (optional)
     * @param  string|null $info_tc Time control. Example: &#x60;\\\&quot;Classical\\\&quot; or \\\&quot;Rapid\\\&quot; or \\\&quot;Rapid &amp; Blitz\\\&quot;&#x60; (optional)
     * @param  string|null $info_fide_tc FIDE rating category. Which FIDE ratings to use (optional)
     * @param  string|null $info_time_zone Timezone of the tournament. Example: &#x60;America/New_York&#x60;. See [list of possible timezone identifiers](https://en.wikipedia.org/wiki/List_of_tz_database_time_zones) for more. (optional)
     * @param  string|null $info_players Mention up to 4 of the best players participating. (optional)
     * @param  string|null $info_website Official website. External website URL (optional)
     * @param  string|null $info_standings Official Standings. External website URL, e.g. chess-results.com, info64.org (optional)
     * @param  string|null $markdown Optional long description of the broadcast. Markdown is supported. (optional)
     * @param  bool|null $show_scores Show players scores based on game results (optional, default to true)
     * @param  bool|null $show_rating_diffs Show player&#39;s rating diffs (optional, default to true)
     * @param  bool|null $team_table Show a team leaderboard. Requires WhiteTeam and BlackTeam PGN tags. (optional, default to false)
     * @param  string|null $visibility Who can view the broadcast. * &#x60;public&#x60;: Default. Anyone can view the broadcast * &#x60;unlisted&#x60;: Only people with the link can view the broadcast * &#x60;private&#x60;: Only the broadcast owner(s) can view the broadcast (optional, default to 'public')
     * @param  string|null $players Optional replace player names, ratings and titles.  One line per player, formatted as such:  &#x60;&#x60;&#x60;txt player name / FIDE ID &#x60;&#x60;&#x60;  Example:  &#x60;&#x60;&#x60;txt Magnus Carlsen / 1503014 &#x60;&#x60;&#x60;  Player names ignore case and punctuation, and match all possible combinations of 2 words: \\\&quot;Jorge Rick Vito\\\&quot; will match \\\&quot;Jorge Rick\\\&quot;, \\\&quot;jorge vito\\\&quot;, \\\&quot;Rick, Vito\\\&quot;, etc.  If the player is NM or WNM, you can:  &#x60;&#x60;&#x60;txt player name / FIDE ID / title &#x60;&#x60;&#x60;  Alternatively, you may set tags manually, like so:  &#x60;&#x60;&#x60;txt player name / rating / title / new name &#x60;&#x60;&#x60;  All values are optional. Example: &#x60;&#x60;&#x60;txt Magnus Carlsen / 2863 / GM YouGotLittUp / 1890 / / Louis Litt &#x60;&#x60;&#x60; (optional)
     * @param  string|null $teams Optional: assign players to teams  One line per player, formatted as such: &#x60;&#x60;&#x60;txt Team name; Fide Id or Player name &#x60;&#x60;&#x60;  Example: &#x60;&#x60;&#x60;txt Team Cats ; 3408230 Team Dogs ; Scooby Doo &#x60;&#x60;&#x60;  By default the PGN tags WhiteTeam and BlackTeam are used. (optional)
     * @param  int|null $tier Optional, for Lichess admins only, used to feature on /broadcast.  * &#x60;3&#x60; for Official: normal tier * &#x60;4&#x60; for Official: high tier * &#x60;5&#x60; for Official: best tier (optional)
     * @param  \Lichess\Model\BroadcastTiebreakExtendedCode[]|null $tiebreaks (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastTourUpdate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastTourUpdateRequest($broadcast_tournament_id, $name, $info_format = null, $info_location = null, $info_tc = null, $info_fide_tc = null, $info_time_zone = null, $info_players = null, $info_website = null, $info_standings = null, $markdown = null, $show_scores = true, $show_rating_diffs = true, $team_table = false, $visibility = 'public', $players = null, $teams = null, $tier = null, $tiebreaks = null, string $contentType = self::contentTypes['broadcastTourUpdate'][0])
    {

        // verify the required parameter 'broadcast_tournament_id' is set
        if ($broadcast_tournament_id === null || (is_array($broadcast_tournament_id) && count($broadcast_tournament_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $broadcast_tournament_id when calling broadcastTourUpdate'
            );
        }
        if (strlen($broadcast_tournament_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_tournament_id" when calling BroadcastsApi.broadcastTourUpdate, must be smaller than or equal to 8.');
        }
        if (strlen($broadcast_tournament_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$broadcast_tournament_id" when calling BroadcastsApi.broadcastTourUpdate, must be bigger than or equal to 8.');
        }
        
        // verify the required parameter 'name' is set
        if ($name === null || (is_array($name) && count($name) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $name when calling broadcastTourUpdate'
            );
        }
        if (strlen($name) > 80) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling BroadcastsApi.broadcastTourUpdate, must be smaller than or equal to 80.');
        }
        if (strlen($name) < 3) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling BroadcastsApi.broadcastTourUpdate, must be bigger than or equal to 3.');
        }
        
        if ($info_format !== null && strlen($info_format) > 80) {
            throw new \InvalidArgumentException('invalid length for "$info_format" when calling BroadcastsApi.broadcastTourUpdate, must be smaller than or equal to 80.');
        }
        
        if ($info_location !== null && strlen($info_location) > 80) {
            throw new \InvalidArgumentException('invalid length for "$info_location" when calling BroadcastsApi.broadcastTourUpdate, must be smaller than or equal to 80.');
        }
        
        if ($info_tc !== null && strlen($info_tc) > 80) {
            throw new \InvalidArgumentException('invalid length for "$info_tc" when calling BroadcastsApi.broadcastTourUpdate, must be smaller than or equal to 80.');
        }
        


        if ($info_players !== null && strlen($info_players) > 120) {
            throw new \InvalidArgumentException('invalid length for "$info_players" when calling BroadcastsApi.broadcastTourUpdate, must be smaller than or equal to 120.');
        }
        


        if ($markdown !== null && strlen($markdown) > 20000) {
            throw new \InvalidArgumentException('invalid length for "$markdown" when calling BroadcastsApi.broadcastTourUpdate, must be smaller than or equal to 20000.');
        }
        







        if ($tiebreaks !== null && count($tiebreaks) > 5) {
            throw new \InvalidArgumentException('invalid value for "$tiebreaks" when calling BroadcastsApi.broadcastTourUpdate, number of items must be less than or equal to 5.');
        }
        

        $resourcePath = '/broadcast/{broadcastTournamentId}/edit';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($broadcast_tournament_id !== null) {
            $resourcePath = str_replace(
                '{' . 'broadcastTournamentId' . '}',
                ObjectSerializer::toPathValue($broadcast_tournament_id),
                $resourcePath
            );
        }

        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'name' => $name,
            'info_format' => $info_format,
            'info_location' => $info_location,
            'info_tc' => $info_tc,
            'info_fide_tc' => $info_fide_tc,
            'info_time_zone' => $info_time_zone,
            'info_players' => $info_players,
            'info_website' => $info_website,
            'info_standings' => $info_standings,
            'markdown' => $markdown,
            'show_scores' => $show_scores,
            'show_rating_diffs' => $show_rating_diffs,
            'team_table' => $team_table,
            'visibility' => $visibility,
            'players' => $players,
            'teams' => $teams,
            'tier' => $tier,
            'tiebreaks' => $tiebreaks,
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
     * Operation broadcastsByUser
     *
     * Get broadcasts created by a user
     *
     * @param  string $username username (required)
     * @param  int|null $page page (optional, default to 1)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsByUser'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\BroadcastsByUser200Response
     */
    public function broadcastsByUser($username, $page = 1, $html = null, string $contentType = self::contentTypes['broadcastsByUser'][0])
    {
        list($response) = $this->broadcastsByUserWithHttpInfo($username, $page, $html, $contentType);
        return $response;
    }

    /**
     * Operation broadcastsByUserWithHttpInfo
     *
     * Get broadcasts created by a user
     *
     * @param  string $username (required)
     * @param  int|null $page (optional, default to 1)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsByUser'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\BroadcastsByUser200Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastsByUserWithHttpInfo($username, $page = 1, $html = null, string $contentType = self::contentTypes['broadcastsByUser'][0])
    {
        $request = $this->broadcastsByUserRequest($username, $page, $html, $contentType);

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
                        '\Lichess\Model\BroadcastsByUser200Response',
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
                '\Lichess\Model\BroadcastsByUser200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\BroadcastsByUser200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastsByUserAsync
     *
     * Get broadcasts created by a user
     *
     * @param  string $username (required)
     * @param  int|null $page (optional, default to 1)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsByUser'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastsByUserAsync($username, $page = 1, $html = null, string $contentType = self::contentTypes['broadcastsByUser'][0])
    {
        return $this->broadcastsByUserAsyncWithHttpInfo($username, $page, $html, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastsByUserAsyncWithHttpInfo
     *
     * Get broadcasts created by a user
     *
     * @param  string $username (required)
     * @param  int|null $page (optional, default to 1)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsByUser'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastsByUserAsyncWithHttpInfo($username, $page = 1, $html = null, string $contentType = self::contentTypes['broadcastsByUser'][0])
    {
        $returnType = '\Lichess\Model\BroadcastsByUser200Response';
        $request = $this->broadcastsByUserRequest($username, $page, $html, $contentType);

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
     * Create request for operation 'broadcastsByUser'
     *
     * @param  string $username (required)
     * @param  int|null $page (optional, default to 1)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsByUser'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastsByUserRequest($username, $page = 1, $html = null, string $contentType = self::contentTypes['broadcastsByUser'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling broadcastsByUser'
            );
        }




        $resourcePath = '/api/broadcast/by/{username}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $page,
            'page', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $html,
            'html', // param base name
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
     * Operation broadcastsOfficial
     *
     * Get official broadcasts
     *
     * @param  int|null $nb Max number of broadcasts to fetch (optional, default to 20)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsOfficial'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\BroadcastWithRounds
     */
    public function broadcastsOfficial($nb = 20, $html = null, string $contentType = self::contentTypes['broadcastsOfficial'][0])
    {
        list($response) = $this->broadcastsOfficialWithHttpInfo($nb, $html, $contentType);
        return $response;
    }

    /**
     * Operation broadcastsOfficialWithHttpInfo
     *
     * Get official broadcasts
     *
     * @param  int|null $nb Max number of broadcasts to fetch (optional, default to 20)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsOfficial'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\BroadcastWithRounds, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastsOfficialWithHttpInfo($nb = 20, $html = null, string $contentType = self::contentTypes['broadcastsOfficial'][0])
    {
        $request = $this->broadcastsOfficialRequest($nb, $html, $contentType);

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
                        '\Lichess\Model\BroadcastWithRounds',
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
                '\Lichess\Model\BroadcastWithRounds',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\BroadcastWithRounds',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastsOfficialAsync
     *
     * Get official broadcasts
     *
     * @param  int|null $nb Max number of broadcasts to fetch (optional, default to 20)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsOfficial'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastsOfficialAsync($nb = 20, $html = null, string $contentType = self::contentTypes['broadcastsOfficial'][0])
    {
        return $this->broadcastsOfficialAsyncWithHttpInfo($nb, $html, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastsOfficialAsyncWithHttpInfo
     *
     * Get official broadcasts
     *
     * @param  int|null $nb Max number of broadcasts to fetch (optional, default to 20)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsOfficial'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastsOfficialAsyncWithHttpInfo($nb = 20, $html = null, string $contentType = self::contentTypes['broadcastsOfficial'][0])
    {
        $returnType = '\Lichess\Model\BroadcastWithRounds';
        $request = $this->broadcastsOfficialRequest($nb, $html, $contentType);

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
     * Create request for operation 'broadcastsOfficial'
     *
     * @param  int|null $nb Max number of broadcasts to fetch (optional, default to 20)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsOfficial'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastsOfficialRequest($nb = 20, $html = null, string $contentType = self::contentTypes['broadcastsOfficial'][0])
    {

        if ($nb !== null && $nb > 100) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling BroadcastsApi.broadcastsOfficial, must be smaller than or equal to 100.');
        }
        if ($nb !== null && $nb < 1) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling BroadcastsApi.broadcastsOfficial, must be bigger than or equal to 1.');
        }
        


        $resourcePath = '/api/broadcast';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $nb,
            'nb', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $html,
            'html', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);




        $headers = $this->headerSelector->selectHeaders(
            ['application/x-ndjson', ],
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
     * Operation broadcastsSearch
     *
     * Search broadcasts
     *
     * @param  int|null $page Which page to fetch. (optional, default to 1)
     * @param  string|null $q Search term (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsSearch'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\BroadcastsSearch200Response
     */
    public function broadcastsSearch($page = 1, $q = null, string $contentType = self::contentTypes['broadcastsSearch'][0])
    {
        list($response) = $this->broadcastsSearchWithHttpInfo($page, $q, $contentType);
        return $response;
    }

    /**
     * Operation broadcastsSearchWithHttpInfo
     *
     * Search broadcasts
     *
     * @param  int|null $page Which page to fetch. (optional, default to 1)
     * @param  string|null $q Search term (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsSearch'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\BroadcastsSearch200Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastsSearchWithHttpInfo($page = 1, $q = null, string $contentType = self::contentTypes['broadcastsSearch'][0])
    {
        $request = $this->broadcastsSearchRequest($page, $q, $contentType);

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
                        '\Lichess\Model\BroadcastsSearch200Response',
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
                '\Lichess\Model\BroadcastsSearch200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\BroadcastsSearch200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastsSearchAsync
     *
     * Search broadcasts
     *
     * @param  int|null $page Which page to fetch. (optional, default to 1)
     * @param  string|null $q Search term (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsSearch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastsSearchAsync($page = 1, $q = null, string $contentType = self::contentTypes['broadcastsSearch'][0])
    {
        return $this->broadcastsSearchAsyncWithHttpInfo($page, $q, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastsSearchAsyncWithHttpInfo
     *
     * Search broadcasts
     *
     * @param  int|null $page Which page to fetch. (optional, default to 1)
     * @param  string|null $q Search term (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsSearch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastsSearchAsyncWithHttpInfo($page = 1, $q = null, string $contentType = self::contentTypes['broadcastsSearch'][0])
    {
        $returnType = '\Lichess\Model\BroadcastsSearch200Response';
        $request = $this->broadcastsSearchRequest($page, $q, $contentType);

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
     * Create request for operation 'broadcastsSearch'
     *
     * @param  int|null $page Which page to fetch. (optional, default to 1)
     * @param  string|null $q Search term (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsSearch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastsSearchRequest($page = 1, $q = null, string $contentType = self::contentTypes['broadcastsSearch'][0])
    {

        if ($page !== null && $page > 20) {
            throw new \InvalidArgumentException('invalid value for "$page" when calling BroadcastsApi.broadcastsSearch, must be smaller than or equal to 20.');
        }
        if ($page !== null && $page < 1) {
            throw new \InvalidArgumentException('invalid value for "$page" when calling BroadcastsApi.broadcastsSearch, must be bigger than or equal to 1.');
        }
        


        $resourcePath = '/api/broadcast/search';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $page,
            'page', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $q,
            'q', // param base name
            'string', // openApiType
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
     * Operation broadcastsTop
     *
     * Get paginated top broadcast previews
     *
     * @param  int|null $page Which page to fetch. Only page 1 has \&quot;active\&quot; broadcasts. (optional, default to 1)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsTop'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\BroadcastTop
     */
    public function broadcastsTop($page = 1, $html = null, string $contentType = self::contentTypes['broadcastsTop'][0])
    {
        list($response) = $this->broadcastsTopWithHttpInfo($page, $html, $contentType);
        return $response;
    }

    /**
     * Operation broadcastsTopWithHttpInfo
     *
     * Get paginated top broadcast previews
     *
     * @param  int|null $page Which page to fetch. Only page 1 has \&quot;active\&quot; broadcasts. (optional, default to 1)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsTop'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\BroadcastTop, HTTP status code, HTTP response headers (array of strings)
     */
    public function broadcastsTopWithHttpInfo($page = 1, $html = null, string $contentType = self::contentTypes['broadcastsTop'][0])
    {
        $request = $this->broadcastsTopRequest($page, $html, $contentType);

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
                        '\Lichess\Model\BroadcastTop',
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
                '\Lichess\Model\BroadcastTop',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\BroadcastTop',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation broadcastsTopAsync
     *
     * Get paginated top broadcast previews
     *
     * @param  int|null $page Which page to fetch. Only page 1 has \&quot;active\&quot; broadcasts. (optional, default to 1)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsTop'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastsTopAsync($page = 1, $html = null, string $contentType = self::contentTypes['broadcastsTop'][0])
    {
        return $this->broadcastsTopAsyncWithHttpInfo($page, $html, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation broadcastsTopAsyncWithHttpInfo
     *
     * Get paginated top broadcast previews
     *
     * @param  int|null $page Which page to fetch. Only page 1 has \&quot;active\&quot; broadcasts. (optional, default to 1)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsTop'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function broadcastsTopAsyncWithHttpInfo($page = 1, $html = null, string $contentType = self::contentTypes['broadcastsTop'][0])
    {
        $returnType = '\Lichess\Model\BroadcastTop';
        $request = $this->broadcastsTopRequest($page, $html, $contentType);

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
     * Create request for operation 'broadcastsTop'
     *
     * @param  int|null $page Which page to fetch. Only page 1 has \&quot;active\&quot; broadcasts. (optional, default to 1)
     * @param  bool|null $html Convert the \&quot;description\&quot; field from markdown to HTML (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['broadcastsTop'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function broadcastsTopRequest($page = 1, $html = null, string $contentType = self::contentTypes['broadcastsTop'][0])
    {

        if ($page !== null && $page > 20) {
            throw new \InvalidArgumentException('invalid value for "$page" when calling BroadcastsApi.broadcastsTop, must be smaller than or equal to 20.');
        }
        if ($page !== null && $page < 1) {
            throw new \InvalidArgumentException('invalid value for "$page" when calling BroadcastsApi.broadcastsTop, must be bigger than or equal to 1.');
        }
        


        $resourcePath = '/api/broadcast/top';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $page,
            'page', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $html,
            'html', // param base name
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
