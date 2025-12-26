<?php
/**
 * OpeningExplorerApi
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
 * OpeningExplorerApi Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class OpeningExplorerApi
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
        'openingExplorerLichess' => [
            'application/json',
        ],
        'openingExplorerMaster' => [
            'application/json',
        ],
        'openingExplorerMasterGame' => [
            'application/json',
        ],
        'openingExplorerPlayer' => [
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
     * Operation openingExplorerLichess
     *
     * Lichess games
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  \LichessModelVariantKey|null $variant Variant (optional)
     * @param  string|null $fen X-FEN or EPD of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  \Lichess\Model\Speed[]|null $speeds Comma separated list of game speeds to filter by (optional)
     * @param  int[]|null $ratings Comma separated list of ratings groups to filter by. Each group ranges from its value to the next higher group in the enum (&#x60;0&#x60; from 0 to 999, &#x60;1000&#x60; from 1000 to 1199, ..., &#x60;2500&#x60; from 2500 to any rating above). (optional)
     * @param  string|null $since Include only games from this month or later (optional, default to '1952-01')
     * @param  string|null $until Include only games from this month or earlier (optional, default to '3000-12')
     * @param  int|null $moves Number of most common moves to display (optional, default to 12)
     * @param  int|null $top_games Maximum number of top games to display.  Due to the way banned users are handled internally, the response may contain fewer games than expected. (optional, default to 4)
     * @param  int|null $recent_games Maximum number of recent games to display.  Due to the way banned users are handled internally, the response may contain fewer games than expected. (optional, default to 4)
     * @param  bool|null $history Optionally retrieve history (optional, default to false)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerLichess'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\OpeningExplorerLichess
     */
    public function openingExplorerLichess($variant = null, $fen = null, $play = '', $speeds = null, $ratings = null, $since = '1952-01', $until = '3000-12', $moves = 12, $top_games = 4, $recent_games = 4, $history = false, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerLichess'][0])
    {
        list($response) = $this->openingExplorerLichessWithHttpInfo($variant, $fen, $play, $speeds, $ratings, $since, $until, $moves, $top_games, $recent_games, $history, $hostIndex, $variables, $contentType);
        return $response;
    }

    /**
     * Operation openingExplorerLichessWithHttpInfo
     *
     * Lichess games
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  \LichessModelVariantKey|null $variant Variant (optional)
     * @param  string|null $fen X-FEN or EPD of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  \Lichess\Model\Speed[]|null $speeds Comma separated list of game speeds to filter by (optional)
     * @param  int[]|null $ratings Comma separated list of ratings groups to filter by. Each group ranges from its value to the next higher group in the enum (&#x60;0&#x60; from 0 to 999, &#x60;1000&#x60; from 1000 to 1199, ..., &#x60;2500&#x60; from 2500 to any rating above). (optional)
     * @param  string|null $since Include only games from this month or later (optional, default to '1952-01')
     * @param  string|null $until Include only games from this month or earlier (optional, default to '3000-12')
     * @param  int|null $moves Number of most common moves to display (optional, default to 12)
     * @param  int|null $top_games Maximum number of top games to display.  Due to the way banned users are handled internally, the response may contain fewer games than expected. (optional, default to 4)
     * @param  int|null $recent_games Maximum number of recent games to display.  Due to the way banned users are handled internally, the response may contain fewer games than expected. (optional, default to 4)
     * @param  bool|null $history Optionally retrieve history (optional, default to false)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerLichess'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\OpeningExplorerLichess, HTTP status code, HTTP response headers (array of strings)
     */
    public function openingExplorerLichessWithHttpInfo($variant = null, $fen = null, $play = '', $speeds = null, $ratings = null, $since = '1952-01', $until = '3000-12', $moves = 12, $top_games = 4, $recent_games = 4, $history = false, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerLichess'][0])
    {
        $request = $this->openingExplorerLichessRequest($variant, $fen, $play, $speeds, $ratings, $since, $until, $moves, $top_games, $recent_games, $history, $hostIndex, $variables, $contentType);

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
                        '\Lichess\Model\OpeningExplorerLichess',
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
                '\Lichess\Model\OpeningExplorerLichess',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\OpeningExplorerLichess',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation openingExplorerLichessAsync
     *
     * Lichess games
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  \LichessModelVariantKey|null $variant Variant (optional)
     * @param  string|null $fen X-FEN or EPD of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  \Lichess\Model\Speed[]|null $speeds Comma separated list of game speeds to filter by (optional)
     * @param  int[]|null $ratings Comma separated list of ratings groups to filter by. Each group ranges from its value to the next higher group in the enum (&#x60;0&#x60; from 0 to 999, &#x60;1000&#x60; from 1000 to 1199, ..., &#x60;2500&#x60; from 2500 to any rating above). (optional)
     * @param  string|null $since Include only games from this month or later (optional, default to '1952-01')
     * @param  string|null $until Include only games from this month or earlier (optional, default to '3000-12')
     * @param  int|null $moves Number of most common moves to display (optional, default to 12)
     * @param  int|null $top_games Maximum number of top games to display.  Due to the way banned users are handled internally, the response may contain fewer games than expected. (optional, default to 4)
     * @param  int|null $recent_games Maximum number of recent games to display.  Due to the way banned users are handled internally, the response may contain fewer games than expected. (optional, default to 4)
     * @param  bool|null $history Optionally retrieve history (optional, default to false)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerLichess'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function openingExplorerLichessAsync($variant = null, $fen = null, $play = '', $speeds = null, $ratings = null, $since = '1952-01', $until = '3000-12', $moves = 12, $top_games = 4, $recent_games = 4, $history = false, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerLichess'][0])
    {
        return $this->openingExplorerLichessAsyncWithHttpInfo($variant, $fen, $play, $speeds, $ratings, $since, $until, $moves, $top_games, $recent_games, $history, $hostIndex, $variables, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation openingExplorerLichessAsyncWithHttpInfo
     *
     * Lichess games
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  \LichessModelVariantKey|null $variant Variant (optional)
     * @param  string|null $fen X-FEN or EPD of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  \Lichess\Model\Speed[]|null $speeds Comma separated list of game speeds to filter by (optional)
     * @param  int[]|null $ratings Comma separated list of ratings groups to filter by. Each group ranges from its value to the next higher group in the enum (&#x60;0&#x60; from 0 to 999, &#x60;1000&#x60; from 1000 to 1199, ..., &#x60;2500&#x60; from 2500 to any rating above). (optional)
     * @param  string|null $since Include only games from this month or later (optional, default to '1952-01')
     * @param  string|null $until Include only games from this month or earlier (optional, default to '3000-12')
     * @param  int|null $moves Number of most common moves to display (optional, default to 12)
     * @param  int|null $top_games Maximum number of top games to display.  Due to the way banned users are handled internally, the response may contain fewer games than expected. (optional, default to 4)
     * @param  int|null $recent_games Maximum number of recent games to display.  Due to the way banned users are handled internally, the response may contain fewer games than expected. (optional, default to 4)
     * @param  bool|null $history Optionally retrieve history (optional, default to false)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerLichess'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function openingExplorerLichessAsyncWithHttpInfo($variant = null, $fen = null, $play = '', $speeds = null, $ratings = null, $since = '1952-01', $until = '3000-12', $moves = 12, $top_games = 4, $recent_games = 4, $history = false, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerLichess'][0])
    {
        $returnType = '\Lichess\Model\OpeningExplorerLichess';
        $request = $this->openingExplorerLichessRequest($variant, $fen, $play, $speeds, $ratings, $since, $until, $moves, $top_games, $recent_games, $history, $hostIndex, $variables, $contentType);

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
     * Create request for operation 'openingExplorerLichess'
     *
    * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
    * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  \LichessModelVariantKey|null $variant Variant (optional)
     * @param  string|null $fen X-FEN or EPD of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  \Lichess\Model\Speed[]|null $speeds Comma separated list of game speeds to filter by (optional)
     * @param  int[]|null $ratings Comma separated list of ratings groups to filter by. Each group ranges from its value to the next higher group in the enum (&#x60;0&#x60; from 0 to 999, &#x60;1000&#x60; from 1000 to 1199, ..., &#x60;2500&#x60; from 2500 to any rating above). (optional)
     * @param  string|null $since Include only games from this month or later (optional, default to '1952-01')
     * @param  string|null $until Include only games from this month or earlier (optional, default to '3000-12')
     * @param  int|null $moves Number of most common moves to display (optional, default to 12)
     * @param  int|null $top_games Maximum number of top games to display.  Due to the way banned users are handled internally, the response may contain fewer games than expected. (optional, default to 4)
     * @param  int|null $recent_games Maximum number of recent games to display.  Due to the way banned users are handled internally, the response may contain fewer games than expected. (optional, default to 4)
     * @param  bool|null $history Optionally retrieve history (optional, default to false)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerLichess'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function openingExplorerLichessRequest($variant = null, $fen = null, $play = '', $speeds = null, $ratings = null, $since = '1952-01', $until = '3000-12', $moves = 12, $top_games = 4, $recent_games = 4, $history = false, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerLichess'][0])
    {









        if ($top_games !== null && $top_games > 4) {
            throw new \InvalidArgumentException('invalid value for "$top_games" when calling OpeningExplorerApi.openingExplorerLichess, must be smaller than or equal to 4.');
        }
        
        if ($recent_games !== null && $recent_games > 4) {
            throw new \InvalidArgumentException('invalid value for "$recent_games" when calling OpeningExplorerApi.openingExplorerLichess, must be smaller than or equal to 4.');
        }
        


        $resourcePath = '/lichess';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $variant,
            'variant', // param base name
            'VariantKey', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $fen,
            'fen', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $play,
            'play', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $speeds,
            'speeds', // param base name
            'array', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $ratings,
            'ratings', // param base name
            'array', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $since,
            'since', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $until,
            'until', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $moves,
            'moves', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $top_games,
            'topGames', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $recent_games,
            'recentGames', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $history,
            'history', // param base name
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

        # Preserve the original behavior of server indexing.
        if ($hostIndex === null) {
            $hostIndex = $this->hostIndex;
        }

        $hostSettings = $this->getHostSettingsForopeningExplorerLichess();

        if ($hostIndex < 0 || $hostIndex >= count($hostSettings)) {
            throw new \InvalidArgumentException("Invalid index {$hostIndex} when selecting the host. Must be less than ".count($hostSettings));
        }
        $operationHost = Configuration::getHostString($hostSettings, $hostIndex, $variables);
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Returns an array of host settings for Operation openingExplorerLichess
     *
     * @return array an array of host settings
     */
    protected function getHostSettingsForopeningExplorerLichess(): array
    {
        return [
            [
                "url" => "https://explorer.lichess.ovh",
                "description" => "No description provided",
            ]
        ];
    }

    /**
     * Operation openingExplorerMaster
     *
     * Masters database
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string|null $fen X-FEN of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  int|null $since Include only games from this year or later (optional, default to 1952)
     * @param  int|null $until Include only games from this year or earlier (optional)
     * @param  int|null $moves Number of most common moves to display (optional, default to 12)
     * @param  int|null $top_games Number of top games to display (optional, default to 15)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerMaster'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\OpeningExplorerMasters
     */
    public function openingExplorerMaster($fen = null, $play = '', $since = 1952, $until = null, $moves = 12, $top_games = 15, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerMaster'][0])
    {
        list($response) = $this->openingExplorerMasterWithHttpInfo($fen, $play, $since, $until, $moves, $top_games, $hostIndex, $variables, $contentType);
        return $response;
    }

    /**
     * Operation openingExplorerMasterWithHttpInfo
     *
     * Masters database
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string|null $fen X-FEN of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  int|null $since Include only games from this year or later (optional, default to 1952)
     * @param  int|null $until Include only games from this year or earlier (optional)
     * @param  int|null $moves Number of most common moves to display (optional, default to 12)
     * @param  int|null $top_games Number of top games to display (optional, default to 15)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerMaster'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\OpeningExplorerMasters, HTTP status code, HTTP response headers (array of strings)
     */
    public function openingExplorerMasterWithHttpInfo($fen = null, $play = '', $since = 1952, $until = null, $moves = 12, $top_games = 15, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerMaster'][0])
    {
        $request = $this->openingExplorerMasterRequest($fen, $play, $since, $until, $moves, $top_games, $hostIndex, $variables, $contentType);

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
                        '\Lichess\Model\OpeningExplorerMasters',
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
                '\Lichess\Model\OpeningExplorerMasters',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\OpeningExplorerMasters',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation openingExplorerMasterAsync
     *
     * Masters database
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string|null $fen X-FEN of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  int|null $since Include only games from this year or later (optional, default to 1952)
     * @param  int|null $until Include only games from this year or earlier (optional)
     * @param  int|null $moves Number of most common moves to display (optional, default to 12)
     * @param  int|null $top_games Number of top games to display (optional, default to 15)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerMaster'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function openingExplorerMasterAsync($fen = null, $play = '', $since = 1952, $until = null, $moves = 12, $top_games = 15, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerMaster'][0])
    {
        return $this->openingExplorerMasterAsyncWithHttpInfo($fen, $play, $since, $until, $moves, $top_games, $hostIndex, $variables, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation openingExplorerMasterAsyncWithHttpInfo
     *
     * Masters database
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string|null $fen X-FEN of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  int|null $since Include only games from this year or later (optional, default to 1952)
     * @param  int|null $until Include only games from this year or earlier (optional)
     * @param  int|null $moves Number of most common moves to display (optional, default to 12)
     * @param  int|null $top_games Number of top games to display (optional, default to 15)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerMaster'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function openingExplorerMasterAsyncWithHttpInfo($fen = null, $play = '', $since = 1952, $until = null, $moves = 12, $top_games = 15, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerMaster'][0])
    {
        $returnType = '\Lichess\Model\OpeningExplorerMasters';
        $request = $this->openingExplorerMasterRequest($fen, $play, $since, $until, $moves, $top_games, $hostIndex, $variables, $contentType);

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
     * Create request for operation 'openingExplorerMaster'
     *
    * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
    * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string|null $fen X-FEN of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  int|null $since Include only games from this year or later (optional, default to 1952)
     * @param  int|null $until Include only games from this year or earlier (optional)
     * @param  int|null $moves Number of most common moves to display (optional, default to 12)
     * @param  int|null $top_games Number of top games to display (optional, default to 15)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerMaster'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function openingExplorerMasterRequest($fen = null, $play = '', $since = 1952, $until = null, $moves = 12, $top_games = 15, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerMaster'][0])
    {






        if ($top_games !== null && $top_games > 15) {
            throw new \InvalidArgumentException('invalid value for "$top_games" when calling OpeningExplorerApi.openingExplorerMaster, must be smaller than or equal to 15.');
        }
        

        $resourcePath = '/masters';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $fen,
            'fen', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $play,
            'play', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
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
            $moves,
            'moves', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $top_games,
            'topGames', // param base name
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


        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        # Preserve the original behavior of server indexing.
        if ($hostIndex === null) {
            $hostIndex = $this->hostIndex;
        }

        $hostSettings = $this->getHostSettingsForopeningExplorerMaster();

        if ($hostIndex < 0 || $hostIndex >= count($hostSettings)) {
            throw new \InvalidArgumentException("Invalid index {$hostIndex} when selecting the host. Must be less than ".count($hostSettings));
        }
        $operationHost = Configuration::getHostString($hostSettings, $hostIndex, $variables);
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Returns an array of host settings for Operation openingExplorerMaster
     *
     * @return array an array of host settings
     */
    protected function getHostSettingsForopeningExplorerMaster(): array
    {
        return [
            [
                "url" => "https://explorer.lichess.ovh",
                "description" => "No description provided",
            ]
        ];
    }

    /**
     * Operation openingExplorerMasterGame
     *
     * OTB master game
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string $game_id game_id (required)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerMasterGame'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function openingExplorerMasterGame($game_id, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerMasterGame'][0])
    {
        list($response) = $this->openingExplorerMasterGameWithHttpInfo($game_id, $hostIndex, $variables, $contentType);
        return $response;
    }

    /**
     * Operation openingExplorerMasterGameWithHttpInfo
     *
     * OTB master game
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string $game_id (required)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerMasterGame'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function openingExplorerMasterGameWithHttpInfo($game_id, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerMasterGame'][0])
    {
        $request = $this->openingExplorerMasterGameRequest($game_id, $hostIndex, $variables, $contentType);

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
     * Operation openingExplorerMasterGameAsync
     *
     * OTB master game
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string $game_id (required)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerMasterGame'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function openingExplorerMasterGameAsync($game_id, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerMasterGame'][0])
    {
        return $this->openingExplorerMasterGameAsyncWithHttpInfo($game_id, $hostIndex, $variables, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation openingExplorerMasterGameAsyncWithHttpInfo
     *
     * OTB master game
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string $game_id (required)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerMasterGame'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function openingExplorerMasterGameAsyncWithHttpInfo($game_id, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerMasterGame'][0])
    {
        $returnType = 'string';
        $request = $this->openingExplorerMasterGameRequest($game_id, $hostIndex, $variables, $contentType);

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
     * Create request for operation 'openingExplorerMasterGame'
     *
    * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
    * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string $game_id (required)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerMasterGame'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function openingExplorerMasterGameRequest($game_id, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerMasterGame'][0])
    {

        // verify the required parameter 'game_id' is set
        if ($game_id === null || (is_array($game_id) && count($game_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $game_id when calling openingExplorerMasterGame'
            );
        }


        $resourcePath = '/master/pgn/{gameId}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($game_id !== null) {
            $resourcePath = str_replace(
                '{' . 'gameId' . '}',
                ObjectSerializer::toPathValue($game_id),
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

        # Preserve the original behavior of server indexing.
        if ($hostIndex === null) {
            $hostIndex = $this->hostIndex;
        }

        $hostSettings = $this->getHostSettingsForopeningExplorerMasterGame();

        if ($hostIndex < 0 || $hostIndex >= count($hostSettings)) {
            throw new \InvalidArgumentException("Invalid index {$hostIndex} when selecting the host. Must be less than ".count($hostSettings));
        }
        $operationHost = Configuration::getHostString($hostSettings, $hostIndex, $variables);
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Returns an array of host settings for Operation openingExplorerMasterGame
     *
     * @return array an array of host settings
     */
    protected function getHostSettingsForopeningExplorerMasterGame(): array
    {
        return [
            [
                "url" => "https://explorer.lichess.ovh",
                "description" => "No description provided",
            ]
        ];
    }

    /**
     * Operation openingExplorerPlayer
     *
     * Player games
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string $player Username or ID of the player (required)
     * @param  string $color Look for games with *player* on the given side (required)
     * @param  \LichessModelVariantKey|null $variant Variant (optional)
     * @param  string|null $fen X-FEN of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  \Lichess\Model\Speed[]|null $speeds Comma separated list of game speeds to look for (optional)
     * @param  string[]|null $modes Comma separated list of modes (optional)
     * @param  string|null $since Include only games from this month or later (optional, default to '1952-01')
     * @param  string|null $until Include only games from this month or earlier (optional, default to '3000-12')
     * @param  int|null $moves Number of most common moves to display (optional)
     * @param  int|null $recent_games Number of recent games to display (optional, default to 8)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerPlayer'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\OpeningExplorerPlayer
     */
    public function openingExplorerPlayer($player, $color, $variant = null, $fen = null, $play = '', $speeds = null, $modes = null, $since = '1952-01', $until = '3000-12', $moves = null, $recent_games = 8, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerPlayer'][0])
    {
        list($response) = $this->openingExplorerPlayerWithHttpInfo($player, $color, $variant, $fen, $play, $speeds, $modes, $since, $until, $moves, $recent_games, $hostIndex, $variables, $contentType);
        return $response;
    }

    /**
     * Operation openingExplorerPlayerWithHttpInfo
     *
     * Player games
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string $player Username or ID of the player (required)
     * @param  string $color Look for games with *player* on the given side (required)
     * @param  \LichessModelVariantKey|null $variant Variant (optional)
     * @param  string|null $fen X-FEN of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  \Lichess\Model\Speed[]|null $speeds Comma separated list of game speeds to look for (optional)
     * @param  string[]|null $modes Comma separated list of modes (optional)
     * @param  string|null $since Include only games from this month or later (optional, default to '1952-01')
     * @param  string|null $until Include only games from this month or earlier (optional, default to '3000-12')
     * @param  int|null $moves Number of most common moves to display (optional)
     * @param  int|null $recent_games Number of recent games to display (optional, default to 8)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerPlayer'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\OpeningExplorerPlayer, HTTP status code, HTTP response headers (array of strings)
     */
    public function openingExplorerPlayerWithHttpInfo($player, $color, $variant = null, $fen = null, $play = '', $speeds = null, $modes = null, $since = '1952-01', $until = '3000-12', $moves = null, $recent_games = 8, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerPlayer'][0])
    {
        $request = $this->openingExplorerPlayerRequest($player, $color, $variant, $fen, $play, $speeds, $modes, $since, $until, $moves, $recent_games, $hostIndex, $variables, $contentType);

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
                        '\Lichess\Model\OpeningExplorerPlayer',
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
                '\Lichess\Model\OpeningExplorerPlayer',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\OpeningExplorerPlayer',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation openingExplorerPlayerAsync
     *
     * Player games
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string $player Username or ID of the player (required)
     * @param  string $color Look for games with *player* on the given side (required)
     * @param  \LichessModelVariantKey|null $variant Variant (optional)
     * @param  string|null $fen X-FEN of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  \Lichess\Model\Speed[]|null $speeds Comma separated list of game speeds to look for (optional)
     * @param  string[]|null $modes Comma separated list of modes (optional)
     * @param  string|null $since Include only games from this month or later (optional, default to '1952-01')
     * @param  string|null $until Include only games from this month or earlier (optional, default to '3000-12')
     * @param  int|null $moves Number of most common moves to display (optional)
     * @param  int|null $recent_games Number of recent games to display (optional, default to 8)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerPlayer'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function openingExplorerPlayerAsync($player, $color, $variant = null, $fen = null, $play = '', $speeds = null, $modes = null, $since = '1952-01', $until = '3000-12', $moves = null, $recent_games = 8, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerPlayer'][0])
    {
        return $this->openingExplorerPlayerAsyncWithHttpInfo($player, $color, $variant, $fen, $play, $speeds, $modes, $since, $until, $moves, $recent_games, $hostIndex, $variables, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation openingExplorerPlayerAsyncWithHttpInfo
     *
     * Player games
     *
     * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
     * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string $player Username or ID of the player (required)
     * @param  string $color Look for games with *player* on the given side (required)
     * @param  \LichessModelVariantKey|null $variant Variant (optional)
     * @param  string|null $fen X-FEN of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  \Lichess\Model\Speed[]|null $speeds Comma separated list of game speeds to look for (optional)
     * @param  string[]|null $modes Comma separated list of modes (optional)
     * @param  string|null $since Include only games from this month or later (optional, default to '1952-01')
     * @param  string|null $until Include only games from this month or earlier (optional, default to '3000-12')
     * @param  int|null $moves Number of most common moves to display (optional)
     * @param  int|null $recent_games Number of recent games to display (optional, default to 8)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerPlayer'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function openingExplorerPlayerAsyncWithHttpInfo($player, $color, $variant = null, $fen = null, $play = '', $speeds = null, $modes = null, $since = '1952-01', $until = '3000-12', $moves = null, $recent_games = 8, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerPlayer'][0])
    {
        $returnType = '\Lichess\Model\OpeningExplorerPlayer';
        $request = $this->openingExplorerPlayerRequest($player, $color, $variant, $fen, $play, $speeds, $modes, $since, $until, $moves, $recent_games, $hostIndex, $variables, $contentType);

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
     * Create request for operation 'openingExplorerPlayer'
     *
    * This operation contains host(s) defined in the OpenAPI spec. Use 'hostIndex' to select the host.
    * if needed, use the 'variables' parameter to pass variables to the host.
     * URL: https://explorer.lichess.ovh
     *
     * @param  string $player Username or ID of the player (required)
     * @param  string $color Look for games with *player* on the given side (required)
     * @param  \LichessModelVariantKey|null $variant Variant (optional)
     * @param  string|null $fen X-FEN of the root position (optional)
     * @param  string|null $play Comma separated sequence of legal moves in UCI notation. Play additional moves starting from &#x60;fen&#x60;. Required to find an opening name, if &#x60;fen&#x60; is not an exact match for a named position. (optional, default to '')
     * @param  \Lichess\Model\Speed[]|null $speeds Comma separated list of game speeds to look for (optional)
     * @param  string[]|null $modes Comma separated list of modes (optional)
     * @param  string|null $since Include only games from this month or later (optional, default to '1952-01')
     * @param  string|null $until Include only games from this month or earlier (optional, default to '3000-12')
     * @param  int|null $moves Number of most common moves to display (optional)
     * @param  int|null $recent_games Number of recent games to display (optional, default to 8)
     * @param  null|int $hostIndex Host index. Defaults to null. If null, then the library will use $this->hostIndex instead
     * @param  array $variables Associative array of variables to pass to the host. Defaults to empty array.
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['openingExplorerPlayer'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function openingExplorerPlayerRequest($player, $color, $variant = null, $fen = null, $play = '', $speeds = null, $modes = null, $since = '1952-01', $until = '3000-12', $moves = null, $recent_games = 8, ?int $hostIndex = null, array $variables = [], string $contentType = self::contentTypes['openingExplorerPlayer'][0])
    {

        // verify the required parameter 'player' is set
        if ($player === null || (is_array($player) && count($player) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $player when calling openingExplorerPlayer'
            );
        }

        // verify the required parameter 'color' is set
        if ($color === null || (is_array($color) && count($color) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $color when calling openingExplorerPlayer'
            );
        }









        if ($recent_games !== null && $recent_games > 8) {
            throw new \InvalidArgumentException('invalid value for "$recent_games" when calling OpeningExplorerApi.openingExplorerPlayer, must be smaller than or equal to 8.');
        }
        

        $resourcePath = '/player';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $player,
            'player', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            true // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $color,
            'color', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            true // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $variant,
            'variant', // param base name
            'VariantKey', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $fen,
            'fen', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $play,
            'play', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $speeds,
            'speeds', // param base name
            'array', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $modes,
            'modes', // param base name
            'array', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $since,
            'since', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $until,
            'until', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $moves,
            'moves', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $recent_games,
            'recentGames', // param base name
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


        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        # Preserve the original behavior of server indexing.
        if ($hostIndex === null) {
            $hostIndex = $this->hostIndex;
        }

        $hostSettings = $this->getHostSettingsForopeningExplorerPlayer();

        if ($hostIndex < 0 || $hostIndex >= count($hostSettings)) {
            throw new \InvalidArgumentException("Invalid index {$hostIndex} when selecting the host. Must be less than ".count($hostSettings));
        }
        $operationHost = Configuration::getHostString($hostSettings, $hostIndex, $variables);
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Returns an array of host settings for Operation openingExplorerPlayer
     *
     * @return array an array of host settings
     */
    protected function getHostSettingsForopeningExplorerPlayer(): array
    {
        return [
            [
                "url" => "https://explorer.lichess.ovh",
                "description" => "No description provided",
            ]
        ];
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
