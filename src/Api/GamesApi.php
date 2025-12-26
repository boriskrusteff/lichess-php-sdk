<?php
/**
 * GamesApi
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
 * GamesApi Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class GamesApi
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
        'apiAccountPlaying' => [
            'application/json',
        ],
        'apiExportBookmarks' => [
            'application/json',
        ],
        'apiGamesUser' => [
            'application/json',
        ],
        'apiImportedGamesUser' => [
            'application/json',
        ],
        'apiUserCurrentGame' => [
            'application/json',
        ],
        'gameImport' => [
            'application/x-www-form-urlencoded',
        ],
        'gamePgn' => [
            'application/json',
        ],
        'gamesByIds' => [
            'text/plain',
        ],
        'gamesByIdsAdd' => [
            'text/plain',
        ],
        'gamesByUsers' => [
            'text/plain',
        ],
        'gamesExportIds' => [
            'text/plain',
        ],
        'streamGame' => [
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
     * Operation apiAccountPlaying
     *
     * Get my ongoing games
     *
     * @param  int|null $nb Max number of games to fetch (optional, default to 9)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiAccountPlaying'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ApiAccountPlaying200Response
     */
    public function apiAccountPlaying($nb = 9, string $contentType = self::contentTypes['apiAccountPlaying'][0])
    {
        list($response) = $this->apiAccountPlayingWithHttpInfo($nb, $contentType);
        return $response;
    }

    /**
     * Operation apiAccountPlayingWithHttpInfo
     *
     * Get my ongoing games
     *
     * @param  int|null $nb Max number of games to fetch (optional, default to 9)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiAccountPlaying'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ApiAccountPlaying200Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiAccountPlayingWithHttpInfo($nb = 9, string $contentType = self::contentTypes['apiAccountPlaying'][0])
    {
        $request = $this->apiAccountPlayingRequest($nb, $contentType);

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
                        '\Lichess\Model\ApiAccountPlaying200Response',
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
                '\Lichess\Model\ApiAccountPlaying200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ApiAccountPlaying200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiAccountPlayingAsync
     *
     * Get my ongoing games
     *
     * @param  int|null $nb Max number of games to fetch (optional, default to 9)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiAccountPlaying'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiAccountPlayingAsync($nb = 9, string $contentType = self::contentTypes['apiAccountPlaying'][0])
    {
        return $this->apiAccountPlayingAsyncWithHttpInfo($nb, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiAccountPlayingAsyncWithHttpInfo
     *
     * Get my ongoing games
     *
     * @param  int|null $nb Max number of games to fetch (optional, default to 9)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiAccountPlaying'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiAccountPlayingAsyncWithHttpInfo($nb = 9, string $contentType = self::contentTypes['apiAccountPlaying'][0])
    {
        $returnType = '\Lichess\Model\ApiAccountPlaying200Response';
        $request = $this->apiAccountPlayingRequest($nb, $contentType);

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
     * Create request for operation 'apiAccountPlaying'
     *
     * @param  int|null $nb Max number of games to fetch (optional, default to 9)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiAccountPlaying'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiAccountPlayingRequest($nb = 9, string $contentType = self::contentTypes['apiAccountPlaying'][0])
    {

        if ($nb !== null && $nb > 50) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling GamesApi.apiAccountPlaying, must be smaller than or equal to 50.');
        }
        if ($nb !== null && $nb < 1) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling GamesApi.apiAccountPlaying, must be bigger than or equal to 1.');
        }
        

        $resourcePath = '/api/account/playing';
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
     * Operation apiExportBookmarks
     *
     * Export your bookmarked games
     *
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  int|null $since Download games bookmarked since this timestamp. Defaults to account creation date. (optional)
     * @param  int|null $until Download games bookmarked until this timestamp. Defaults to now. (optional)
     * @param  int|null $max How many bookmarked games to download. Leave empty to download all bookmarked games. (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $last_fen Include the X-FEN notation of the last position of the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string|null $sort Sort order of the bookmarks. (optional, default to 'dateDesc')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiExportBookmarks'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function apiExportBookmarks($accept = 'application/x-chess-pgn', $since = null, $until = null, $max = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $literate = false, $last_fen = false, $sort = 'dateDesc', string $contentType = self::contentTypes['apiExportBookmarks'][0])
    {
        list($response) = $this->apiExportBookmarksWithHttpInfo($accept, $since, $until, $max, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $last_fen, $sort, $contentType);
        return $response;
    }

    /**
     * Operation apiExportBookmarksWithHttpInfo
     *
     * Export your bookmarked games
     *
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  int|null $since Download games bookmarked since this timestamp. Defaults to account creation date. (optional)
     * @param  int|null $until Download games bookmarked until this timestamp. Defaults to now. (optional)
     * @param  int|null $max How many bookmarked games to download. Leave empty to download all bookmarked games. (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $last_fen Include the X-FEN notation of the last position of the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string|null $sort Sort order of the bookmarks. (optional, default to 'dateDesc')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiExportBookmarks'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiExportBookmarksWithHttpInfo($accept = 'application/x-chess-pgn', $since = null, $until = null, $max = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $literate = false, $last_fen = false, $sort = 'dateDesc', string $contentType = self::contentTypes['apiExportBookmarks'][0])
    {
        $request = $this->apiExportBookmarksRequest($accept, $since, $until, $max, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $last_fen, $sort, $contentType);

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
     * Operation apiExportBookmarksAsync
     *
     * Export your bookmarked games
     *
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  int|null $since Download games bookmarked since this timestamp. Defaults to account creation date. (optional)
     * @param  int|null $until Download games bookmarked until this timestamp. Defaults to now. (optional)
     * @param  int|null $max How many bookmarked games to download. Leave empty to download all bookmarked games. (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $last_fen Include the X-FEN notation of the last position of the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string|null $sort Sort order of the bookmarks. (optional, default to 'dateDesc')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiExportBookmarks'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiExportBookmarksAsync($accept = 'application/x-chess-pgn', $since = null, $until = null, $max = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $literate = false, $last_fen = false, $sort = 'dateDesc', string $contentType = self::contentTypes['apiExportBookmarks'][0])
    {
        return $this->apiExportBookmarksAsyncWithHttpInfo($accept, $since, $until, $max, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $last_fen, $sort, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiExportBookmarksAsyncWithHttpInfo
     *
     * Export your bookmarked games
     *
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  int|null $since Download games bookmarked since this timestamp. Defaults to account creation date. (optional)
     * @param  int|null $until Download games bookmarked until this timestamp. Defaults to now. (optional)
     * @param  int|null $max How many bookmarked games to download. Leave empty to download all bookmarked games. (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $last_fen Include the X-FEN notation of the last position of the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string|null $sort Sort order of the bookmarks. (optional, default to 'dateDesc')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiExportBookmarks'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiExportBookmarksAsyncWithHttpInfo($accept = 'application/x-chess-pgn', $since = null, $until = null, $max = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $literate = false, $last_fen = false, $sort = 'dateDesc', string $contentType = self::contentTypes['apiExportBookmarks'][0])
    {
        $returnType = 'string';
        $request = $this->apiExportBookmarksRequest($accept, $since, $until, $max, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $last_fen, $sort, $contentType);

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
     * Create request for operation 'apiExportBookmarks'
     *
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  int|null $since Download games bookmarked since this timestamp. Defaults to account creation date. (optional)
     * @param  int|null $until Download games bookmarked until this timestamp. Defaults to now. (optional)
     * @param  int|null $max How many bookmarked games to download. Leave empty to download all bookmarked games. (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $last_fen Include the X-FEN notation of the last position of the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string|null $sort Sort order of the bookmarks. (optional, default to 'dateDesc')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiExportBookmarks'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiExportBookmarksRequest($accept = 'application/x-chess-pgn', $since = null, $until = null, $max = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $literate = false, $last_fen = false, $sort = 'dateDesc', string $contentType = self::contentTypes['apiExportBookmarks'][0])
    {


        if ($since !== null && $since < 1356998400070) {
            throw new \InvalidArgumentException('invalid value for "$since" when calling GamesApi.apiExportBookmarks, must be bigger than or equal to 1356998400070.');
        }
        
        if ($until !== null && $until < 1356998400070) {
            throw new \InvalidArgumentException('invalid value for "$until" when calling GamesApi.apiExportBookmarks, must be bigger than or equal to 1356998400070.');
        }
        
        if ($max !== null && $max < 1) {
            throw new \InvalidArgumentException('invalid value for "$max" when calling GamesApi.apiExportBookmarks, must be bigger than or equal to 1.');
        }
        












        $resourcePath = '/api/games/export/bookmarks';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $since,
            'since', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $until,
            'until', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $max,
            'max', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $moves,
            'moves', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $pgn_in_json,
            'pgnInJson', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $tags,
            'tags', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $clocks,
            'clocks', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $evals,
            'evals', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $accuracy,
            'accuracy', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $opening,
            'opening', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $division,
            'division', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $literate,
            'literate', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $last_fen,
            'lastFen', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $sort,
            'sort', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);

        // header params
        if ($accept !== null) {
            $headerParams['Accept'] = ObjectSerializer::toHeaderValue($accept);
        }



        $headers = $this->headerSelector->selectHeaders(
            ['application/x-chess-pgn', 'application/x-ndjson', ],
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
     * Operation apiGamesUser
     *
     * Export games of a user
     *
     * @param  string $username The user name. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  int|null $since Download games played since this timestamp. Defaults to account creation date. (optional)
     * @param  int|null $until Download games played until this timestamp. Defaults to now. (optional)
     * @param  int|null $max How many games to download. Leave empty to download all games. (optional)
     * @param  string|null $vs [Filter] Only games played against this opponent (optional)
     * @param  bool|null $rated [Filter] Only rated (&#x60;true&#x60;) or casual (&#x60;false&#x60;) games (optional)
     * @param  \Lichess\Model\PerfType|null $perf_type [Filter] Only games in these speeds or variants. Multiple perf types can be specified, separated by a comma. Example: blitz,rapid,classical (optional)
     * @param  string|null $color [Filter] Only games played as this color. (optional)
     * @param  bool|null $analysed [Filter] Only games with or without a computer analysis available (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $ongoing Ongoing games are delayed by a few seconds ranging from 3 to 60 depending on the time control, as to prevent cheat bots from using this API. (optional, default to false)
     * @param  bool|null $finished Include finished games. Set to &#x60;false&#x60; to only get ongoing games. (optional, default to true)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $last_fen Include the X-FEN notation of the last position of the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $with_bookmarked Add a &#x60;bookmarked: true&#x60; JSON field when the logged in user has bookmarked the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string|null $sort Sort order of the games. (optional, default to 'dateDesc')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiGamesUser'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function apiGamesUser($username, $accept = 'application/x-chess-pgn', $since = null, $until = null, $max = null, $vs = null, $rated = null, $perf_type = null, $color = null, $analysed = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $ongoing = false, $finished = true, $literate = false, $last_fen = false, $with_bookmarked = false, $sort = 'dateDesc', string $contentType = self::contentTypes['apiGamesUser'][0])
    {
        list($response) = $this->apiGamesUserWithHttpInfo($username, $accept, $since, $until, $max, $vs, $rated, $perf_type, $color, $analysed, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $ongoing, $finished, $literate, $last_fen, $with_bookmarked, $sort, $contentType);
        return $response;
    }

    /**
     * Operation apiGamesUserWithHttpInfo
     *
     * Export games of a user
     *
     * @param  string $username The user name. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  int|null $since Download games played since this timestamp. Defaults to account creation date. (optional)
     * @param  int|null $until Download games played until this timestamp. Defaults to now. (optional)
     * @param  int|null $max How many games to download. Leave empty to download all games. (optional)
     * @param  string|null $vs [Filter] Only games played against this opponent (optional)
     * @param  bool|null $rated [Filter] Only rated (&#x60;true&#x60;) or casual (&#x60;false&#x60;) games (optional)
     * @param  \Lichess\Model\PerfType|null $perf_type [Filter] Only games in these speeds or variants. Multiple perf types can be specified, separated by a comma. Example: blitz,rapid,classical (optional)
     * @param  string|null $color [Filter] Only games played as this color. (optional)
     * @param  bool|null $analysed [Filter] Only games with or without a computer analysis available (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $ongoing Ongoing games are delayed by a few seconds ranging from 3 to 60 depending on the time control, as to prevent cheat bots from using this API. (optional, default to false)
     * @param  bool|null $finished Include finished games. Set to &#x60;false&#x60; to only get ongoing games. (optional, default to true)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $last_fen Include the X-FEN notation of the last position of the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $with_bookmarked Add a &#x60;bookmarked: true&#x60; JSON field when the logged in user has bookmarked the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string|null $sort Sort order of the games. (optional, default to 'dateDesc')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiGamesUser'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiGamesUserWithHttpInfo($username, $accept = 'application/x-chess-pgn', $since = null, $until = null, $max = null, $vs = null, $rated = null, $perf_type = null, $color = null, $analysed = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $ongoing = false, $finished = true, $literate = false, $last_fen = false, $with_bookmarked = false, $sort = 'dateDesc', string $contentType = self::contentTypes['apiGamesUser'][0])
    {
        $request = $this->apiGamesUserRequest($username, $accept, $since, $until, $max, $vs, $rated, $perf_type, $color, $analysed, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $ongoing, $finished, $literate, $last_fen, $with_bookmarked, $sort, $contentType);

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
     * Operation apiGamesUserAsync
     *
     * Export games of a user
     *
     * @param  string $username The user name. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  int|null $since Download games played since this timestamp. Defaults to account creation date. (optional)
     * @param  int|null $until Download games played until this timestamp. Defaults to now. (optional)
     * @param  int|null $max How many games to download. Leave empty to download all games. (optional)
     * @param  string|null $vs [Filter] Only games played against this opponent (optional)
     * @param  bool|null $rated [Filter] Only rated (&#x60;true&#x60;) or casual (&#x60;false&#x60;) games (optional)
     * @param  \Lichess\Model\PerfType|null $perf_type [Filter] Only games in these speeds or variants. Multiple perf types can be specified, separated by a comma. Example: blitz,rapid,classical (optional)
     * @param  string|null $color [Filter] Only games played as this color. (optional)
     * @param  bool|null $analysed [Filter] Only games with or without a computer analysis available (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $ongoing Ongoing games are delayed by a few seconds ranging from 3 to 60 depending on the time control, as to prevent cheat bots from using this API. (optional, default to false)
     * @param  bool|null $finished Include finished games. Set to &#x60;false&#x60; to only get ongoing games. (optional, default to true)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $last_fen Include the X-FEN notation of the last position of the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $with_bookmarked Add a &#x60;bookmarked: true&#x60; JSON field when the logged in user has bookmarked the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string|null $sort Sort order of the games. (optional, default to 'dateDesc')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiGamesUser'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiGamesUserAsync($username, $accept = 'application/x-chess-pgn', $since = null, $until = null, $max = null, $vs = null, $rated = null, $perf_type = null, $color = null, $analysed = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $ongoing = false, $finished = true, $literate = false, $last_fen = false, $with_bookmarked = false, $sort = 'dateDesc', string $contentType = self::contentTypes['apiGamesUser'][0])
    {
        return $this->apiGamesUserAsyncWithHttpInfo($username, $accept, $since, $until, $max, $vs, $rated, $perf_type, $color, $analysed, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $ongoing, $finished, $literate, $last_fen, $with_bookmarked, $sort, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiGamesUserAsyncWithHttpInfo
     *
     * Export games of a user
     *
     * @param  string $username The user name. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  int|null $since Download games played since this timestamp. Defaults to account creation date. (optional)
     * @param  int|null $until Download games played until this timestamp. Defaults to now. (optional)
     * @param  int|null $max How many games to download. Leave empty to download all games. (optional)
     * @param  string|null $vs [Filter] Only games played against this opponent (optional)
     * @param  bool|null $rated [Filter] Only rated (&#x60;true&#x60;) or casual (&#x60;false&#x60;) games (optional)
     * @param  \Lichess\Model\PerfType|null $perf_type [Filter] Only games in these speeds or variants. Multiple perf types can be specified, separated by a comma. Example: blitz,rapid,classical (optional)
     * @param  string|null $color [Filter] Only games played as this color. (optional)
     * @param  bool|null $analysed [Filter] Only games with or without a computer analysis available (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $ongoing Ongoing games are delayed by a few seconds ranging from 3 to 60 depending on the time control, as to prevent cheat bots from using this API. (optional, default to false)
     * @param  bool|null $finished Include finished games. Set to &#x60;false&#x60; to only get ongoing games. (optional, default to true)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $last_fen Include the X-FEN notation of the last position of the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $with_bookmarked Add a &#x60;bookmarked: true&#x60; JSON field when the logged in user has bookmarked the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string|null $sort Sort order of the games. (optional, default to 'dateDesc')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiGamesUser'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiGamesUserAsyncWithHttpInfo($username, $accept = 'application/x-chess-pgn', $since = null, $until = null, $max = null, $vs = null, $rated = null, $perf_type = null, $color = null, $analysed = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $ongoing = false, $finished = true, $literate = false, $last_fen = false, $with_bookmarked = false, $sort = 'dateDesc', string $contentType = self::contentTypes['apiGamesUser'][0])
    {
        $returnType = 'string';
        $request = $this->apiGamesUserRequest($username, $accept, $since, $until, $max, $vs, $rated, $perf_type, $color, $analysed, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $ongoing, $finished, $literate, $last_fen, $with_bookmarked, $sort, $contentType);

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
     * Create request for operation 'apiGamesUser'
     *
     * @param  string $username The user name. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  int|null $since Download games played since this timestamp. Defaults to account creation date. (optional)
     * @param  int|null $until Download games played until this timestamp. Defaults to now. (optional)
     * @param  int|null $max How many games to download. Leave empty to download all games. (optional)
     * @param  string|null $vs [Filter] Only games played against this opponent (optional)
     * @param  bool|null $rated [Filter] Only rated (&#x60;true&#x60;) or casual (&#x60;false&#x60;) games (optional)
     * @param  \Lichess\Model\PerfType|null $perf_type [Filter] Only games in these speeds or variants. Multiple perf types can be specified, separated by a comma. Example: blitz,rapid,classical (optional)
     * @param  string|null $color [Filter] Only games played as this color. (optional)
     * @param  bool|null $analysed [Filter] Only games with or without a computer analysis available (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $ongoing Ongoing games are delayed by a few seconds ranging from 3 to 60 depending on the time control, as to prevent cheat bots from using this API. (optional, default to false)
     * @param  bool|null $finished Include finished games. Set to &#x60;false&#x60; to only get ongoing games. (optional, default to true)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $last_fen Include the X-FEN notation of the last position of the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  bool|null $with_bookmarked Add a &#x60;bookmarked: true&#x60; JSON field when the logged in user has bookmarked the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string|null $sort Sort order of the games. (optional, default to 'dateDesc')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiGamesUser'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiGamesUserRequest($username, $accept = 'application/x-chess-pgn', $since = null, $until = null, $max = null, $vs = null, $rated = null, $perf_type = null, $color = null, $analysed = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $ongoing = false, $finished = true, $literate = false, $last_fen = false, $with_bookmarked = false, $sort = 'dateDesc', string $contentType = self::contentTypes['apiGamesUser'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling apiGamesUser'
            );
        }


        if ($since !== null && $since < 1356998400070) {
            throw new \InvalidArgumentException('invalid value for "$since" when calling GamesApi.apiGamesUser, must be bigger than or equal to 1356998400070.');
        }
        
        if ($until !== null && $until < 1356998400070) {
            throw new \InvalidArgumentException('invalid value for "$until" when calling GamesApi.apiGamesUser, must be bigger than or equal to 1356998400070.');
        }
        
        if ($max !== null && $max < 1) {
            throw new \InvalidArgumentException('invalid value for "$max" when calling GamesApi.apiGamesUser, must be bigger than or equal to 1.');
        }
        




















        $resourcePath = '/api/games/user/{username}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $since,
            'since', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $until,
            'until', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $max,
            'max', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $vs,
            'vs', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $rated,
            'rated', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $perf_type,
            'perfType', // param base name
            'PerfType', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $color,
            'color', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $analysed,
            'analysed', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $moves,
            'moves', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $pgn_in_json,
            'pgnInJson', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $tags,
            'tags', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $clocks,
            'clocks', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $evals,
            'evals', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $accuracy,
            'accuracy', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $opening,
            'opening', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $division,
            'division', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $ongoing,
            'ongoing', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $finished,
            'finished', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $literate,
            'literate', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $last_fen,
            'lastFen', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $with_bookmarked,
            'withBookmarked', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $sort,
            'sort', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);

        // header params
        if ($accept !== null) {
            $headerParams['Accept'] = ObjectSerializer::toHeaderValue($accept);
        }

        // path params
        if ($username !== null) {
            $resourcePath = str_replace(
                '{' . 'username' . '}',
                ObjectSerializer::toPathValue($username),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/x-chess-pgn', 'application/x-ndjson', ],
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
     * Operation apiImportedGamesUser
     *
     * Export your imported games
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiImportedGamesUser'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function apiImportedGamesUser(string $contentType = self::contentTypes['apiImportedGamesUser'][0])
    {
        list($response) = $this->apiImportedGamesUserWithHttpInfo($contentType);
        return $response;
    }

    /**
     * Operation apiImportedGamesUserWithHttpInfo
     *
     * Export your imported games
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiImportedGamesUser'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiImportedGamesUserWithHttpInfo(string $contentType = self::contentTypes['apiImportedGamesUser'][0])
    {
        $request = $this->apiImportedGamesUserRequest($contentType);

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
     * Operation apiImportedGamesUserAsync
     *
     * Export your imported games
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiImportedGamesUser'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiImportedGamesUserAsync(string $contentType = self::contentTypes['apiImportedGamesUser'][0])
    {
        return $this->apiImportedGamesUserAsyncWithHttpInfo($contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiImportedGamesUserAsyncWithHttpInfo
     *
     * Export your imported games
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiImportedGamesUser'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiImportedGamesUserAsyncWithHttpInfo(string $contentType = self::contentTypes['apiImportedGamesUser'][0])
    {
        $returnType = 'string';
        $request = $this->apiImportedGamesUserRequest($contentType);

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
     * Create request for operation 'apiImportedGamesUser'
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiImportedGamesUser'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiImportedGamesUserRequest(string $contentType = self::contentTypes['apiImportedGamesUser'][0])
    {


        $resourcePath = '/api/games/export/imports';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;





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
     * Operation apiUserCurrentGame
     *
     * Export ongoing game of a user
     *
     * @param  string $username username (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/json&#x60; to get the games in JSON format. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to true)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to true)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to true)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserCurrentGame'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function apiUserCurrentGame($username, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = true, $evals = true, $accuracy = false, $opening = true, $division = false, $literate = false, string $contentType = self::contentTypes['apiUserCurrentGame'][0])
    {
        list($response) = $this->apiUserCurrentGameWithHttpInfo($username, $accept, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $contentType);
        return $response;
    }

    /**
     * Operation apiUserCurrentGameWithHttpInfo
     *
     * Export ongoing game of a user
     *
     * @param  string $username (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/json&#x60; to get the games in JSON format. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to true)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to true)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to true)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserCurrentGame'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiUserCurrentGameWithHttpInfo($username, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = true, $evals = true, $accuracy = false, $opening = true, $division = false, $literate = false, string $contentType = self::contentTypes['apiUserCurrentGame'][0])
    {
        $request = $this->apiUserCurrentGameRequest($username, $accept, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $contentType);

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
     * Operation apiUserCurrentGameAsync
     *
     * Export ongoing game of a user
     *
     * @param  string $username (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/json&#x60; to get the games in JSON format. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to true)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to true)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to true)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserCurrentGame'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUserCurrentGameAsync($username, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = true, $evals = true, $accuracy = false, $opening = true, $division = false, $literate = false, string $contentType = self::contentTypes['apiUserCurrentGame'][0])
    {
        return $this->apiUserCurrentGameAsyncWithHttpInfo($username, $accept, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiUserCurrentGameAsyncWithHttpInfo
     *
     * Export ongoing game of a user
     *
     * @param  string $username (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/json&#x60; to get the games in JSON format. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to true)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to true)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to true)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserCurrentGame'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUserCurrentGameAsyncWithHttpInfo($username, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = true, $evals = true, $accuracy = false, $opening = true, $division = false, $literate = false, string $contentType = self::contentTypes['apiUserCurrentGame'][0])
    {
        $returnType = 'string';
        $request = $this->apiUserCurrentGameRequest($username, $accept, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $contentType);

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
     * Create request for operation 'apiUserCurrentGame'
     *
     * @param  string $username (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/json&#x60; to get the games in JSON format. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to true)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to true)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to true)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserCurrentGame'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiUserCurrentGameRequest($username, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = true, $evals = true, $accuracy = false, $opening = true, $division = false, $literate = false, string $contentType = self::contentTypes['apiUserCurrentGame'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling apiUserCurrentGame'
            );
        }












        $resourcePath = '/api/user/{username}/current-game';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $moves,
            'moves', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $pgn_in_json,
            'pgnInJson', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $tags,
            'tags', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $clocks,
            'clocks', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $evals,
            'evals', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $accuracy,
            'accuracy', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $opening,
            'opening', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $division,
            'division', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $literate,
            'literate', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);

        // header params
        if ($accept !== null) {
            $headerParams['Accept'] = ObjectSerializer::toHeaderValue($accept);
        }

        // path params
        if ($username !== null) {
            $resourcePath = str_replace(
                '{' . 'username' . '}',
                ObjectSerializer::toPathValue($username),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/x-chess-pgn', 'application/json', ],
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
     * Operation gameImport
     *
     * Import one game
     *
     * @param  string|null $pgn The PGN. It can contain only one game. Most standard tags are supported. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gameImport'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\GameImport200Response
     */
    public function gameImport($pgn = null, string $contentType = self::contentTypes['gameImport'][0])
    {
        list($response) = $this->gameImportWithHttpInfo($pgn, $contentType);
        return $response;
    }

    /**
     * Operation gameImportWithHttpInfo
     *
     * Import one game
     *
     * @param  string|null $pgn The PGN. It can contain only one game. Most standard tags are supported. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gameImport'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\GameImport200Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function gameImportWithHttpInfo($pgn = null, string $contentType = self::contentTypes['gameImport'][0])
    {
        $request = $this->gameImportRequest($pgn, $contentType);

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
                        '\Lichess\Model\GameImport200Response',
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
                '\Lichess\Model\GameImport200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\GameImport200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation gameImportAsync
     *
     * Import one game
     *
     * @param  string|null $pgn The PGN. It can contain only one game. Most standard tags are supported. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gameImport'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gameImportAsync($pgn = null, string $contentType = self::contentTypes['gameImport'][0])
    {
        return $this->gameImportAsyncWithHttpInfo($pgn, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation gameImportAsyncWithHttpInfo
     *
     * Import one game
     *
     * @param  string|null $pgn The PGN. It can contain only one game. Most standard tags are supported. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gameImport'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gameImportAsyncWithHttpInfo($pgn = null, string $contentType = self::contentTypes['gameImport'][0])
    {
        $returnType = '\Lichess\Model\GameImport200Response';
        $request = $this->gameImportRequest($pgn, $contentType);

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
     * Create request for operation 'gameImport'
     *
     * @param  string|null $pgn The PGN. It can contain only one game. Most standard tags are supported. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gameImport'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function gameImportRequest($pgn = null, string $contentType = self::contentTypes['gameImport'][0])
    {



        $resourcePath = '/api/import';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'pgn' => $pgn,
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
     * Operation gamePgn
     *
     * Export one game
     *
     * @param  string $game_id The game ID (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/json&#x60; to get the games in JSON format. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to true)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to true)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to true)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to true)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $with_bookmarked Add a &#x60;bookmarked: true&#x60; JSON field when the logged in user has bookmarked the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamePgn'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function gamePgn($game_id, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = true, $evals = true, $accuracy = false, $opening = true, $division = true, $literate = false, $with_bookmarked = false, string $contentType = self::contentTypes['gamePgn'][0])
    {
        list($response) = $this->gamePgnWithHttpInfo($game_id, $accept, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $with_bookmarked, $contentType);
        return $response;
    }

    /**
     * Operation gamePgnWithHttpInfo
     *
     * Export one game
     *
     * @param  string $game_id The game ID (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/json&#x60; to get the games in JSON format. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to true)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to true)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to true)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to true)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $with_bookmarked Add a &#x60;bookmarked: true&#x60; JSON field when the logged in user has bookmarked the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamePgn'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function gamePgnWithHttpInfo($game_id, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = true, $evals = true, $accuracy = false, $opening = true, $division = true, $literate = false, $with_bookmarked = false, string $contentType = self::contentTypes['gamePgn'][0])
    {
        $request = $this->gamePgnRequest($game_id, $accept, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $with_bookmarked, $contentType);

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
     * Operation gamePgnAsync
     *
     * Export one game
     *
     * @param  string $game_id The game ID (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/json&#x60; to get the games in JSON format. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to true)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to true)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to true)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to true)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $with_bookmarked Add a &#x60;bookmarked: true&#x60; JSON field when the logged in user has bookmarked the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamePgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gamePgnAsync($game_id, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = true, $evals = true, $accuracy = false, $opening = true, $division = true, $literate = false, $with_bookmarked = false, string $contentType = self::contentTypes['gamePgn'][0])
    {
        return $this->gamePgnAsyncWithHttpInfo($game_id, $accept, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $with_bookmarked, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation gamePgnAsyncWithHttpInfo
     *
     * Export one game
     *
     * @param  string $game_id The game ID (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/json&#x60; to get the games in JSON format. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to true)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to true)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to true)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to true)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $with_bookmarked Add a &#x60;bookmarked: true&#x60; JSON field when the logged in user has bookmarked the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamePgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gamePgnAsyncWithHttpInfo($game_id, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = true, $evals = true, $accuracy = false, $opening = true, $division = true, $literate = false, $with_bookmarked = false, string $contentType = self::contentTypes['gamePgn'][0])
    {
        $returnType = 'string';
        $request = $this->gamePgnRequest($game_id, $accept, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $with_bookmarked, $contentType);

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
     * Create request for operation 'gamePgn'
     *
     * @param  string $game_id The game ID (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/json&#x60; to get the games in JSON format. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to true)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to true)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to true)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to true)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  bool|null $with_bookmarked Add a &#x60;bookmarked: true&#x60; JSON field when the logged in user has bookmarked the game. The response type must be set to &#x60;application/x-ndjson&#x60; by the request &#x60;Accept&#x60; header. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamePgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function gamePgnRequest($game_id, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = true, $evals = true, $accuracy = false, $opening = true, $division = true, $literate = false, $with_bookmarked = false, string $contentType = self::contentTypes['gamePgn'][0])
    {

        // verify the required parameter 'game_id' is set
        if ($game_id === null || (is_array($game_id) && count($game_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $game_id when calling gamePgn'
            );
        }
        if (strlen($game_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$game_id" when calling GamesApi.gamePgn, must be smaller than or equal to 8.');
        }
        if (strlen($game_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$game_id" when calling GamesApi.gamePgn, must be bigger than or equal to 8.');
        }
        












        $resourcePath = '/game/export/{gameId}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $moves,
            'moves', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $pgn_in_json,
            'pgnInJson', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $tags,
            'tags', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $clocks,
            'clocks', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $evals,
            'evals', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $accuracy,
            'accuracy', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $opening,
            'opening', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $division,
            'division', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $literate,
            'literate', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $with_bookmarked,
            'withBookmarked', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);

        // header params
        if ($accept !== null) {
            $headerParams['Accept'] = ObjectSerializer::toHeaderValue($accept);
        }

        // path params
        if ($game_id !== null) {
            $resourcePath = str_replace(
                '{' . 'gameId' . '}',
                ObjectSerializer::toPathValue($game_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/x-chess-pgn', 'application/json', ],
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
     * Operation gamesByIds
     *
     * Stream games by IDs
     *
     * @param  string $stream_id stream_id (required)
     * @param  string $body Up to 500 or 1000 game IDs separated by commas. Example: &#x60;gameId01,gameId02,gameId03&#x60; (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByIds'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\GameStreamGame[]
     */
    public function gamesByIds($stream_id, $body, string $contentType = self::contentTypes['gamesByIds'][0])
    {
        list($response) = $this->gamesByIdsWithHttpInfo($stream_id, $body, $contentType);
        return $response;
    }

    /**
     * Operation gamesByIdsWithHttpInfo
     *
     * Stream games by IDs
     *
     * @param  string $stream_id (required)
     * @param  string $body Up to 500 or 1000 game IDs separated by commas. Example: &#x60;gameId01,gameId02,gameId03&#x60; (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByIds'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\GameStreamGame[], HTTP status code, HTTP response headers (array of strings)
     */
    public function gamesByIdsWithHttpInfo($stream_id, $body, string $contentType = self::contentTypes['gamesByIds'][0])
    {
        $request = $this->gamesByIdsRequest($stream_id, $body, $contentType);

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
                        '\Lichess\Model\GameStreamGame[]',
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
                '\Lichess\Model\GameStreamGame[]',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\GameStreamGame[]',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation gamesByIdsAsync
     *
     * Stream games by IDs
     *
     * @param  string $stream_id (required)
     * @param  string $body Up to 500 or 1000 game IDs separated by commas. Example: &#x60;gameId01,gameId02,gameId03&#x60; (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByIds'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gamesByIdsAsync($stream_id, $body, string $contentType = self::contentTypes['gamesByIds'][0])
    {
        return $this->gamesByIdsAsyncWithHttpInfo($stream_id, $body, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation gamesByIdsAsyncWithHttpInfo
     *
     * Stream games by IDs
     *
     * @param  string $stream_id (required)
     * @param  string $body Up to 500 or 1000 game IDs separated by commas. Example: &#x60;gameId01,gameId02,gameId03&#x60; (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByIds'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gamesByIdsAsyncWithHttpInfo($stream_id, $body, string $contentType = self::contentTypes['gamesByIds'][0])
    {
        $returnType = '\Lichess\Model\GameStreamGame[]';
        $request = $this->gamesByIdsRequest($stream_id, $body, $contentType);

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
     * Create request for operation 'gamesByIds'
     *
     * @param  string $stream_id (required)
     * @param  string $body Up to 500 or 1000 game IDs separated by commas. Example: &#x60;gameId01,gameId02,gameId03&#x60; (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByIds'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function gamesByIdsRequest($stream_id, $body, string $contentType = self::contentTypes['gamesByIds'][0])
    {

        // verify the required parameter 'stream_id' is set
        if ($stream_id === null || (is_array($stream_id) && count($stream_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $stream_id when calling gamesByIds'
            );
        }

        // verify the required parameter 'body' is set
        if ($body === null || (is_array($body) && count($body) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $body when calling gamesByIds'
            );
        }


        $resourcePath = '/api/stream/games/{streamId}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($stream_id !== null) {
            $resourcePath = str_replace(
                '{' . 'streamId' . '}',
                ObjectSerializer::toPathValue($stream_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/x-ndjson', ],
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
     * Operation gamesByIdsAdd
     *
     * Add game IDs to stream
     *
     * @param  string $stream_id stream_id (required)
     * @param  string $body Up to 500 or 1000 game IDs separated by commas. Example: &#x60;gameId04,gameId05,gameId06&#x60; (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByIdsAdd'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok
     */
    public function gamesByIdsAdd($stream_id, $body, string $contentType = self::contentTypes['gamesByIdsAdd'][0])
    {
        list($response) = $this->gamesByIdsAddWithHttpInfo($stream_id, $body, $contentType);
        return $response;
    }

    /**
     * Operation gamesByIdsAddWithHttpInfo
     *
     * Add game IDs to stream
     *
     * @param  string $stream_id (required)
     * @param  string $body Up to 500 or 1000 game IDs separated by commas. Example: &#x60;gameId04,gameId05,gameId06&#x60; (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByIdsAdd'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok, HTTP status code, HTTP response headers (array of strings)
     */
    public function gamesByIdsAddWithHttpInfo($stream_id, $body, string $contentType = self::contentTypes['gamesByIdsAdd'][0])
    {
        $request = $this->gamesByIdsAddRequest($stream_id, $body, $contentType);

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
     * Operation gamesByIdsAddAsync
     *
     * Add game IDs to stream
     *
     * @param  string $stream_id (required)
     * @param  string $body Up to 500 or 1000 game IDs separated by commas. Example: &#x60;gameId04,gameId05,gameId06&#x60; (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByIdsAdd'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gamesByIdsAddAsync($stream_id, $body, string $contentType = self::contentTypes['gamesByIdsAdd'][0])
    {
        return $this->gamesByIdsAddAsyncWithHttpInfo($stream_id, $body, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation gamesByIdsAddAsyncWithHttpInfo
     *
     * Add game IDs to stream
     *
     * @param  string $stream_id (required)
     * @param  string $body Up to 500 or 1000 game IDs separated by commas. Example: &#x60;gameId04,gameId05,gameId06&#x60; (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByIdsAdd'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gamesByIdsAddAsyncWithHttpInfo($stream_id, $body, string $contentType = self::contentTypes['gamesByIdsAdd'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->gamesByIdsAddRequest($stream_id, $body, $contentType);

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
     * Create request for operation 'gamesByIdsAdd'
     *
     * @param  string $stream_id (required)
     * @param  string $body Up to 500 or 1000 game IDs separated by commas. Example: &#x60;gameId04,gameId05,gameId06&#x60; (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByIdsAdd'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function gamesByIdsAddRequest($stream_id, $body, string $contentType = self::contentTypes['gamesByIdsAdd'][0])
    {

        // verify the required parameter 'stream_id' is set
        if ($stream_id === null || (is_array($stream_id) && count($stream_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $stream_id when calling gamesByIdsAdd'
            );
        }

        // verify the required parameter 'body' is set
        if ($body === null || (is_array($body) && count($body) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $body when calling gamesByIdsAdd'
            );
        }


        $resourcePath = '/api/stream/games/{streamId}/add';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($stream_id !== null) {
            $resourcePath = str_replace(
                '{' . 'streamId' . '}',
                ObjectSerializer::toPathValue($stream_id),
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
     * Operation gamesByUsers
     *
     * Stream games of users
     *
     * @param  string $body Up to 300 user IDs separated by commas. Example: &#x60;thibault,maia1,maia5&#x60; (required)
     * @param  bool|null $with_current_games Include the already started games at the beginning of the stream. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByUsers'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\GameStreamGame[]
     */
    public function gamesByUsers($body, $with_current_games = false, string $contentType = self::contentTypes['gamesByUsers'][0])
    {
        list($response) = $this->gamesByUsersWithHttpInfo($body, $with_current_games, $contentType);
        return $response;
    }

    /**
     * Operation gamesByUsersWithHttpInfo
     *
     * Stream games of users
     *
     * @param  string $body Up to 300 user IDs separated by commas. Example: &#x60;thibault,maia1,maia5&#x60; (required)
     * @param  bool|null $with_current_games Include the already started games at the beginning of the stream. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByUsers'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\GameStreamGame[], HTTP status code, HTTP response headers (array of strings)
     */
    public function gamesByUsersWithHttpInfo($body, $with_current_games = false, string $contentType = self::contentTypes['gamesByUsers'][0])
    {
        $request = $this->gamesByUsersRequest($body, $with_current_games, $contentType);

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
                        '\Lichess\Model\GameStreamGame[]',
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
                '\Lichess\Model\GameStreamGame[]',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\GameStreamGame[]',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation gamesByUsersAsync
     *
     * Stream games of users
     *
     * @param  string $body Up to 300 user IDs separated by commas. Example: &#x60;thibault,maia1,maia5&#x60; (required)
     * @param  bool|null $with_current_games Include the already started games at the beginning of the stream. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByUsers'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gamesByUsersAsync($body, $with_current_games = false, string $contentType = self::contentTypes['gamesByUsers'][0])
    {
        return $this->gamesByUsersAsyncWithHttpInfo($body, $with_current_games, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation gamesByUsersAsyncWithHttpInfo
     *
     * Stream games of users
     *
     * @param  string $body Up to 300 user IDs separated by commas. Example: &#x60;thibault,maia1,maia5&#x60; (required)
     * @param  bool|null $with_current_games Include the already started games at the beginning of the stream. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByUsers'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gamesByUsersAsyncWithHttpInfo($body, $with_current_games = false, string $contentType = self::contentTypes['gamesByUsers'][0])
    {
        $returnType = '\Lichess\Model\GameStreamGame[]';
        $request = $this->gamesByUsersRequest($body, $with_current_games, $contentType);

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
     * Create request for operation 'gamesByUsers'
     *
     * @param  string $body Up to 300 user IDs separated by commas. Example: &#x60;thibault,maia1,maia5&#x60; (required)
     * @param  bool|null $with_current_games Include the already started games at the beginning of the stream. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByUsers'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function gamesByUsersRequest($body, $with_current_games = false, string $contentType = self::contentTypes['gamesByUsers'][0])
    {

        // verify the required parameter 'body' is set
        if ($body === null || (is_array($body) && count($body) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $body when calling gamesByUsers'
            );
        }



        $resourcePath = '/api/stream/games-by-users';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $with_current_games,
            'withCurrentGames', // param base name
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
     * Operation gamesExportIds
     *
     * Export games by IDs
     *
     * @param  string $body Game IDs separated by commas. Up to 300. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesExportIds'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function gamesExportIds($body, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $literate = false, string $contentType = self::contentTypes['gamesExportIds'][0])
    {
        list($response) = $this->gamesExportIdsWithHttpInfo($body, $accept, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $contentType);
        return $response;
    }

    /**
     * Operation gamesExportIdsWithHttpInfo
     *
     * Export games by IDs
     *
     * @param  string $body Game IDs separated by commas. Up to 300. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesExportIds'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function gamesExportIdsWithHttpInfo($body, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $literate = false, string $contentType = self::contentTypes['gamesExportIds'][0])
    {
        $request = $this->gamesExportIdsRequest($body, $accept, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $contentType);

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
     * Operation gamesExportIdsAsync
     *
     * Export games by IDs
     *
     * @param  string $body Game IDs separated by commas. Up to 300. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesExportIds'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gamesExportIdsAsync($body, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $literate = false, string $contentType = self::contentTypes['gamesExportIds'][0])
    {
        return $this->gamesExportIdsAsyncWithHttpInfo($body, $accept, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation gamesExportIdsAsyncWithHttpInfo
     *
     * Export games by IDs
     *
     * @param  string $body Game IDs separated by commas. Up to 300. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesExportIds'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gamesExportIdsAsyncWithHttpInfo($body, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $literate = false, string $contentType = self::contentTypes['gamesExportIds'][0])
    {
        $returnType = 'string';
        $request = $this->gamesExportIdsRequest($body, $accept, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $literate, $contentType);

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
     * Create request for operation 'gamesExportIds'
     *
     * @param  string $body Game IDs separated by commas. Up to 300. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  bool|null $literate Insert textual annotations in the PGN about the opening, analysis variations, mistakes, and game termination. Example: &#x60;5... g4? { (-0.98 → 0.60) Mistake. Best move was h6. } (5... h6 6. d4 Ne7 7. g3 d5 8. exd5 fxg3 9. hxg3 c6 10. dxc6)&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesExportIds'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function gamesExportIdsRequest($body, $accept = 'application/x-chess-pgn', $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, $literate = false, string $contentType = self::contentTypes['gamesExportIds'][0])
    {

        // verify the required parameter 'body' is set
        if ($body === null || (is_array($body) && count($body) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $body when calling gamesExportIds'
            );
        }












        $resourcePath = '/api/games/export/_ids';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $moves,
            'moves', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $pgn_in_json,
            'pgnInJson', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $tags,
            'tags', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $clocks,
            'clocks', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $evals,
            'evals', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $accuracy,
            'accuracy', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $opening,
            'opening', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $division,
            'division', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $literate,
            'literate', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);

        // header params
        if ($accept !== null) {
            $headerParams['Accept'] = ObjectSerializer::toHeaderValue($accept);
        }



        $headers = $this->headerSelector->selectHeaders(
            ['application/x-chess-pgn', 'application/x-ndjson', ],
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
     * Operation streamGame
     *
     * Stream moves of a game
     *
     * @param  string $id id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['streamGame'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\MoveStreamEntry[]|\Lichess\Model\StreamGame429Response
     */
    public function streamGame($id, string $contentType = self::contentTypes['streamGame'][0])
    {
        list($response) = $this->streamGameWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation streamGameWithHttpInfo
     *
     * Stream moves of a game
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['streamGame'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\MoveStreamEntry[]|\Lichess\Model\StreamGame429Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function streamGameWithHttpInfo($id, string $contentType = self::contentTypes['streamGame'][0])
    {
        $request = $this->streamGameRequest($id, $contentType);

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
                        '\Lichess\Model\MoveStreamEntry[]',
                        $request,
                        $response,
                    );
                case 429:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\StreamGame429Response',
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
                '\Lichess\Model\MoveStreamEntry[]',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\MoveStreamEntry[]',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 429:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\StreamGame429Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation streamGameAsync
     *
     * Stream moves of a game
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['streamGame'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function streamGameAsync($id, string $contentType = self::contentTypes['streamGame'][0])
    {
        return $this->streamGameAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation streamGameAsyncWithHttpInfo
     *
     * Stream moves of a game
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['streamGame'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function streamGameAsyncWithHttpInfo($id, string $contentType = self::contentTypes['streamGame'][0])
    {
        $returnType = '\Lichess\Model\MoveStreamEntry[]';
        $request = $this->streamGameRequest($id, $contentType);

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
     * Create request for operation 'streamGame'
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['streamGame'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function streamGameRequest($id, string $contentType = self::contentTypes['streamGame'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling streamGame'
            );
        }


        $resourcePath = '/api/stream/game/{id}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{' . 'id' . '}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/x-ndjson', 'application/json', ],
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
