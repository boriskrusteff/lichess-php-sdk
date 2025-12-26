<?php
/**
 * PuzzlesApi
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
 * PuzzlesApi Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class PuzzlesApi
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
        'apiPuzzleActivity' => [
            'application/json',
        ],
        'apiPuzzleBatchSelect' => [
            'application/json',
        ],
        'apiPuzzleBatchSolve' => [
            'application/json',
        ],
        'apiPuzzleDaily' => [
            'application/json',
        ],
        'apiPuzzleDashboard' => [
            'application/json',
        ],
        'apiPuzzleId' => [
            'application/json',
        ],
        'apiPuzzleNext' => [
            'application/json',
        ],
        'apiPuzzleReplay' => [
            'application/json',
        ],
        'apiStormDashboard' => [
            'application/json',
        ],
        'racerGet' => [
            'application/json',
        ],
        'racerPost' => [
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
     * Operation apiPuzzleActivity
     *
     * Get your puzzle activity
     *
     * @param  int|null $max How many entries to download. Leave empty to download all activity. (optional)
     * @param  int|null $before Download entries before this timestamp. Defaults to now. Use &#x60;before&#x60; and &#x60;max&#x60; for pagination. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleActivity'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\PuzzleActivity
     */
    public function apiPuzzleActivity($max = null, $before = null, string $contentType = self::contentTypes['apiPuzzleActivity'][0])
    {
        list($response) = $this->apiPuzzleActivityWithHttpInfo($max, $before, $contentType);
        return $response;
    }

    /**
     * Operation apiPuzzleActivityWithHttpInfo
     *
     * Get your puzzle activity
     *
     * @param  int|null $max How many entries to download. Leave empty to download all activity. (optional)
     * @param  int|null $before Download entries before this timestamp. Defaults to now. Use &#x60;before&#x60; and &#x60;max&#x60; for pagination. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleActivity'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\PuzzleActivity, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiPuzzleActivityWithHttpInfo($max = null, $before = null, string $contentType = self::contentTypes['apiPuzzleActivity'][0])
    {
        $request = $this->apiPuzzleActivityRequest($max, $before, $contentType);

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
                        '\Lichess\Model\PuzzleActivity',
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
                '\Lichess\Model\PuzzleActivity',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\PuzzleActivity',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiPuzzleActivityAsync
     *
     * Get your puzzle activity
     *
     * @param  int|null $max How many entries to download. Leave empty to download all activity. (optional)
     * @param  int|null $before Download entries before this timestamp. Defaults to now. Use &#x60;before&#x60; and &#x60;max&#x60; for pagination. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleActivity'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleActivityAsync($max = null, $before = null, string $contentType = self::contentTypes['apiPuzzleActivity'][0])
    {
        return $this->apiPuzzleActivityAsyncWithHttpInfo($max, $before, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiPuzzleActivityAsyncWithHttpInfo
     *
     * Get your puzzle activity
     *
     * @param  int|null $max How many entries to download. Leave empty to download all activity. (optional)
     * @param  int|null $before Download entries before this timestamp. Defaults to now. Use &#x60;before&#x60; and &#x60;max&#x60; for pagination. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleActivity'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleActivityAsyncWithHttpInfo($max = null, $before = null, string $contentType = self::contentTypes['apiPuzzleActivity'][0])
    {
        $returnType = '\Lichess\Model\PuzzleActivity';
        $request = $this->apiPuzzleActivityRequest($max, $before, $contentType);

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
     * Create request for operation 'apiPuzzleActivity'
     *
     * @param  int|null $max How many entries to download. Leave empty to download all activity. (optional)
     * @param  int|null $before Download entries before this timestamp. Defaults to now. Use &#x60;before&#x60; and &#x60;max&#x60; for pagination. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleActivity'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiPuzzleActivityRequest($max = null, $before = null, string $contentType = self::contentTypes['apiPuzzleActivity'][0])
    {

        if ($max !== null && $max < 1) {
            throw new \InvalidArgumentException('invalid value for "$max" when calling PuzzlesApi.apiPuzzleActivity, must be bigger than or equal to 1.');
        }
        
        if ($before !== null && $before < 1356998400070) {
            throw new \InvalidArgumentException('invalid value for "$before" when calling PuzzlesApi.apiPuzzleActivity, must be bigger than or equal to 1356998400070.');
        }
        

        $resourcePath = '/api/puzzle/activity';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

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
            $before,
            'before', // param base name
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
     * Operation apiPuzzleBatchSelect
     *
     * Get multiple puzzles at once
     *
     * @param  string $angle The theme or opening to filter puzzles with. Recommended: &#x60;mix&#x60;.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (required)
     * @param  string|null $difficulty The desired puzzle difficulty, relative to the authenticated user puzzle rating, or 1500 if anonymous. (optional)
     * @param  int|null $nb How many puzzles to fetch. Just set it to &#x60;1&#x60; if you only need one puzzle. (optional, default to 15)
     * @param  string|null $color The color to play. Better left empty to automatically get 50% white. Currently only works when &#x60;nb&#x3D;1&#x60;. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleBatchSelect'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\PuzzleBatchSelect
     */
    public function apiPuzzleBatchSelect($angle, $difficulty = null, $nb = 15, $color = null, string $contentType = self::contentTypes['apiPuzzleBatchSelect'][0])
    {
        list($response) = $this->apiPuzzleBatchSelectWithHttpInfo($angle, $difficulty, $nb, $color, $contentType);
        return $response;
    }

    /**
     * Operation apiPuzzleBatchSelectWithHttpInfo
     *
     * Get multiple puzzles at once
     *
     * @param  string $angle The theme or opening to filter puzzles with. Recommended: &#x60;mix&#x60;.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (required)
     * @param  string|null $difficulty The desired puzzle difficulty, relative to the authenticated user puzzle rating, or 1500 if anonymous. (optional)
     * @param  int|null $nb How many puzzles to fetch. Just set it to &#x60;1&#x60; if you only need one puzzle. (optional, default to 15)
     * @param  string|null $color The color to play. Better left empty to automatically get 50% white. Currently only works when &#x60;nb&#x3D;1&#x60;. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleBatchSelect'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\PuzzleBatchSelect, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiPuzzleBatchSelectWithHttpInfo($angle, $difficulty = null, $nb = 15, $color = null, string $contentType = self::contentTypes['apiPuzzleBatchSelect'][0])
    {
        $request = $this->apiPuzzleBatchSelectRequest($angle, $difficulty, $nb, $color, $contentType);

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
                        '\Lichess\Model\PuzzleBatchSelect',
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
                '\Lichess\Model\PuzzleBatchSelect',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\PuzzleBatchSelect',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiPuzzleBatchSelectAsync
     *
     * Get multiple puzzles at once
     *
     * @param  string $angle The theme or opening to filter puzzles with. Recommended: &#x60;mix&#x60;.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (required)
     * @param  string|null $difficulty The desired puzzle difficulty, relative to the authenticated user puzzle rating, or 1500 if anonymous. (optional)
     * @param  int|null $nb How many puzzles to fetch. Just set it to &#x60;1&#x60; if you only need one puzzle. (optional, default to 15)
     * @param  string|null $color The color to play. Better left empty to automatically get 50% white. Currently only works when &#x60;nb&#x3D;1&#x60;. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleBatchSelect'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleBatchSelectAsync($angle, $difficulty = null, $nb = 15, $color = null, string $contentType = self::contentTypes['apiPuzzleBatchSelect'][0])
    {
        return $this->apiPuzzleBatchSelectAsyncWithHttpInfo($angle, $difficulty, $nb, $color, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiPuzzleBatchSelectAsyncWithHttpInfo
     *
     * Get multiple puzzles at once
     *
     * @param  string $angle The theme or opening to filter puzzles with. Recommended: &#x60;mix&#x60;.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (required)
     * @param  string|null $difficulty The desired puzzle difficulty, relative to the authenticated user puzzle rating, or 1500 if anonymous. (optional)
     * @param  int|null $nb How many puzzles to fetch. Just set it to &#x60;1&#x60; if you only need one puzzle. (optional, default to 15)
     * @param  string|null $color The color to play. Better left empty to automatically get 50% white. Currently only works when &#x60;nb&#x3D;1&#x60;. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleBatchSelect'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleBatchSelectAsyncWithHttpInfo($angle, $difficulty = null, $nb = 15, $color = null, string $contentType = self::contentTypes['apiPuzzleBatchSelect'][0])
    {
        $returnType = '\Lichess\Model\PuzzleBatchSelect';
        $request = $this->apiPuzzleBatchSelectRequest($angle, $difficulty, $nb, $color, $contentType);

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
     * Create request for operation 'apiPuzzleBatchSelect'
     *
     * @param  string $angle The theme or opening to filter puzzles with. Recommended: &#x60;mix&#x60;.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (required)
     * @param  string|null $difficulty The desired puzzle difficulty, relative to the authenticated user puzzle rating, or 1500 if anonymous. (optional)
     * @param  int|null $nb How many puzzles to fetch. Just set it to &#x60;1&#x60; if you only need one puzzle. (optional, default to 15)
     * @param  string|null $color The color to play. Better left empty to automatically get 50% white. Currently only works when &#x60;nb&#x3D;1&#x60;. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleBatchSelect'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiPuzzleBatchSelectRequest($angle, $difficulty = null, $nb = 15, $color = null, string $contentType = self::contentTypes['apiPuzzleBatchSelect'][0])
    {

        // verify the required parameter 'angle' is set
        if ($angle === null || (is_array($angle) && count($angle) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $angle when calling apiPuzzleBatchSelect'
            );
        }


        if ($nb !== null && $nb > 50) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling PuzzlesApi.apiPuzzleBatchSelect, must be smaller than or equal to 50.');
        }
        if ($nb !== null && $nb < 1) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling PuzzlesApi.apiPuzzleBatchSelect, must be bigger than or equal to 1.');
        }
        


        $resourcePath = '/api/puzzle/batch/{angle}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $difficulty,
            'difficulty', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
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
            $color,
            'color', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);


        // path params
        if ($angle !== null) {
            $resourcePath = str_replace(
                '{' . 'angle' . '}',
                ObjectSerializer::toPathValue($angle),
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
     * Operation apiPuzzleBatchSolve
     *
     * Solve multiple puzzles at once
     *
     * @param  string $angle The theme or opening of the solved puzzles.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (required)
     * @param  \Lichess\Model\PuzzleBatchSolveRequest $puzzle_batch_solve_request List of solved puzzles (required)
     * @param  int|null $nb When &gt; 0, the response includes a new puzzle batch with that many puzzles.  This is equivalent to calling [/api/puzzle/batch/{angle}](#tag/Puzzles/operation/apiPuzzleBatchSelect), and can sometimes save a request. (optional, default to 0)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleBatchSolve'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\PuzzleBatchSolveResponse
     */
    public function apiPuzzleBatchSolve($angle, $puzzle_batch_solve_request, $nb = 0, string $contentType = self::contentTypes['apiPuzzleBatchSolve'][0])
    {
        list($response) = $this->apiPuzzleBatchSolveWithHttpInfo($angle, $puzzle_batch_solve_request, $nb, $contentType);
        return $response;
    }

    /**
     * Operation apiPuzzleBatchSolveWithHttpInfo
     *
     * Solve multiple puzzles at once
     *
     * @param  string $angle The theme or opening of the solved puzzles.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (required)
     * @param  \Lichess\Model\PuzzleBatchSolveRequest $puzzle_batch_solve_request List of solved puzzles (required)
     * @param  int|null $nb When &gt; 0, the response includes a new puzzle batch with that many puzzles.  This is equivalent to calling [/api/puzzle/batch/{angle}](#tag/Puzzles/operation/apiPuzzleBatchSelect), and can sometimes save a request. (optional, default to 0)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleBatchSolve'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\PuzzleBatchSolveResponse, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiPuzzleBatchSolveWithHttpInfo($angle, $puzzle_batch_solve_request, $nb = 0, string $contentType = self::contentTypes['apiPuzzleBatchSolve'][0])
    {
        $request = $this->apiPuzzleBatchSolveRequest($angle, $puzzle_batch_solve_request, $nb, $contentType);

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
                        '\Lichess\Model\PuzzleBatchSolveResponse',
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
                '\Lichess\Model\PuzzleBatchSolveResponse',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\PuzzleBatchSolveResponse',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiPuzzleBatchSolveAsync
     *
     * Solve multiple puzzles at once
     *
     * @param  string $angle The theme or opening of the solved puzzles.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (required)
     * @param  \Lichess\Model\PuzzleBatchSolveRequest $puzzle_batch_solve_request List of solved puzzles (required)
     * @param  int|null $nb When &gt; 0, the response includes a new puzzle batch with that many puzzles.  This is equivalent to calling [/api/puzzle/batch/{angle}](#tag/Puzzles/operation/apiPuzzleBatchSelect), and can sometimes save a request. (optional, default to 0)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleBatchSolve'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleBatchSolveAsync($angle, $puzzle_batch_solve_request, $nb = 0, string $contentType = self::contentTypes['apiPuzzleBatchSolve'][0])
    {
        return $this->apiPuzzleBatchSolveAsyncWithHttpInfo($angle, $puzzle_batch_solve_request, $nb, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiPuzzleBatchSolveAsyncWithHttpInfo
     *
     * Solve multiple puzzles at once
     *
     * @param  string $angle The theme or opening of the solved puzzles.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (required)
     * @param  \Lichess\Model\PuzzleBatchSolveRequest $puzzle_batch_solve_request List of solved puzzles (required)
     * @param  int|null $nb When &gt; 0, the response includes a new puzzle batch with that many puzzles.  This is equivalent to calling [/api/puzzle/batch/{angle}](#tag/Puzzles/operation/apiPuzzleBatchSelect), and can sometimes save a request. (optional, default to 0)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleBatchSolve'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleBatchSolveAsyncWithHttpInfo($angle, $puzzle_batch_solve_request, $nb = 0, string $contentType = self::contentTypes['apiPuzzleBatchSolve'][0])
    {
        $returnType = '\Lichess\Model\PuzzleBatchSolveResponse';
        $request = $this->apiPuzzleBatchSolveRequest($angle, $puzzle_batch_solve_request, $nb, $contentType);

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
     * Create request for operation 'apiPuzzleBatchSolve'
     *
     * @param  string $angle The theme or opening of the solved puzzles.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (required)
     * @param  \Lichess\Model\PuzzleBatchSolveRequest $puzzle_batch_solve_request List of solved puzzles (required)
     * @param  int|null $nb When &gt; 0, the response includes a new puzzle batch with that many puzzles.  This is equivalent to calling [/api/puzzle/batch/{angle}](#tag/Puzzles/operation/apiPuzzleBatchSelect), and can sometimes save a request. (optional, default to 0)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleBatchSolve'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiPuzzleBatchSolveRequest($angle, $puzzle_batch_solve_request, $nb = 0, string $contentType = self::contentTypes['apiPuzzleBatchSolve'][0])
    {

        // verify the required parameter 'angle' is set
        if ($angle === null || (is_array($angle) && count($angle) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $angle when calling apiPuzzleBatchSolve'
            );
        }

        // verify the required parameter 'puzzle_batch_solve_request' is set
        if ($puzzle_batch_solve_request === null || (is_array($puzzle_batch_solve_request) && count($puzzle_batch_solve_request) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $puzzle_batch_solve_request when calling apiPuzzleBatchSolve'
            );
        }

        if ($nb !== null && $nb > 50) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling PuzzlesApi.apiPuzzleBatchSolve, must be smaller than or equal to 50.');
        }
        if ($nb !== null && $nb < 0) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling PuzzlesApi.apiPuzzleBatchSolve, must be bigger than or equal to 0.');
        }
        

        $resourcePath = '/api/puzzle/batch/{angle}';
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


        // path params
        if ($angle !== null) {
            $resourcePath = str_replace(
                '{' . 'angle' . '}',
                ObjectSerializer::toPathValue($angle),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($puzzle_batch_solve_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($puzzle_batch_solve_request));
            } else {
                $httpBody = $puzzle_batch_solve_request;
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
     * Operation apiPuzzleDaily
     *
     * Get the daily puzzle
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleDaily'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\PuzzleAndGame
     */
    public function apiPuzzleDaily(string $contentType = self::contentTypes['apiPuzzleDaily'][0])
    {
        list($response) = $this->apiPuzzleDailyWithHttpInfo($contentType);
        return $response;
    }

    /**
     * Operation apiPuzzleDailyWithHttpInfo
     *
     * Get the daily puzzle
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleDaily'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\PuzzleAndGame, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiPuzzleDailyWithHttpInfo(string $contentType = self::contentTypes['apiPuzzleDaily'][0])
    {
        $request = $this->apiPuzzleDailyRequest($contentType);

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
                        '\Lichess\Model\PuzzleAndGame',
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
                '\Lichess\Model\PuzzleAndGame',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\PuzzleAndGame',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiPuzzleDailyAsync
     *
     * Get the daily puzzle
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleDaily'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleDailyAsync(string $contentType = self::contentTypes['apiPuzzleDaily'][0])
    {
        return $this->apiPuzzleDailyAsyncWithHttpInfo($contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiPuzzleDailyAsyncWithHttpInfo
     *
     * Get the daily puzzle
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleDaily'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleDailyAsyncWithHttpInfo(string $contentType = self::contentTypes['apiPuzzleDaily'][0])
    {
        $returnType = '\Lichess\Model\PuzzleAndGame';
        $request = $this->apiPuzzleDailyRequest($contentType);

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
     * Create request for operation 'apiPuzzleDaily'
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleDaily'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiPuzzleDailyRequest(string $contentType = self::contentTypes['apiPuzzleDaily'][0])
    {


        $resourcePath = '/api/puzzle/daily';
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
     * Operation apiPuzzleDashboard
     *
     * Get your puzzle dashboard
     *
     * @param  int $days How many days to look back when aggregating puzzle results. 30 is sensible. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleDashboard'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\PuzzleDashboard
     */
    public function apiPuzzleDashboard($days, string $contentType = self::contentTypes['apiPuzzleDashboard'][0])
    {
        list($response) = $this->apiPuzzleDashboardWithHttpInfo($days, $contentType);
        return $response;
    }

    /**
     * Operation apiPuzzleDashboardWithHttpInfo
     *
     * Get your puzzle dashboard
     *
     * @param  int $days How many days to look back when aggregating puzzle results. 30 is sensible. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleDashboard'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\PuzzleDashboard, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiPuzzleDashboardWithHttpInfo($days, string $contentType = self::contentTypes['apiPuzzleDashboard'][0])
    {
        $request = $this->apiPuzzleDashboardRequest($days, $contentType);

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
                        '\Lichess\Model\PuzzleDashboard',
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
                '\Lichess\Model\PuzzleDashboard',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\PuzzleDashboard',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiPuzzleDashboardAsync
     *
     * Get your puzzle dashboard
     *
     * @param  int $days How many days to look back when aggregating puzzle results. 30 is sensible. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleDashboard'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleDashboardAsync($days, string $contentType = self::contentTypes['apiPuzzleDashboard'][0])
    {
        return $this->apiPuzzleDashboardAsyncWithHttpInfo($days, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiPuzzleDashboardAsyncWithHttpInfo
     *
     * Get your puzzle dashboard
     *
     * @param  int $days How many days to look back when aggregating puzzle results. 30 is sensible. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleDashboard'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleDashboardAsyncWithHttpInfo($days, string $contentType = self::contentTypes['apiPuzzleDashboard'][0])
    {
        $returnType = '\Lichess\Model\PuzzleDashboard';
        $request = $this->apiPuzzleDashboardRequest($days, $contentType);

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
     * Create request for operation 'apiPuzzleDashboard'
     *
     * @param  int $days How many days to look back when aggregating puzzle results. 30 is sensible. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleDashboard'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiPuzzleDashboardRequest($days, string $contentType = self::contentTypes['apiPuzzleDashboard'][0])
    {

        // verify the required parameter 'days' is set
        if ($days === null || (is_array($days) && count($days) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $days when calling apiPuzzleDashboard'
            );
        }
        if ($days < 1) {
            throw new \InvalidArgumentException('invalid value for "$days" when calling PuzzlesApi.apiPuzzleDashboard, must be bigger than or equal to 1.');
        }
        

        $resourcePath = '/api/puzzle/dashboard/{days}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($days !== null) {
            $resourcePath = str_replace(
                '{' . 'days' . '}',
                ObjectSerializer::toPathValue($days),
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
     * Operation apiPuzzleId
     *
     * Get a puzzle by its ID
     *
     * @param  string $id The puzzle ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleId'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\PuzzleAndGame
     */
    public function apiPuzzleId($id, string $contentType = self::contentTypes['apiPuzzleId'][0])
    {
        list($response) = $this->apiPuzzleIdWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation apiPuzzleIdWithHttpInfo
     *
     * Get a puzzle by its ID
     *
     * @param  string $id The puzzle ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleId'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\PuzzleAndGame, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiPuzzleIdWithHttpInfo($id, string $contentType = self::contentTypes['apiPuzzleId'][0])
    {
        $request = $this->apiPuzzleIdRequest($id, $contentType);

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
                        '\Lichess\Model\PuzzleAndGame',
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
                '\Lichess\Model\PuzzleAndGame',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\PuzzleAndGame',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiPuzzleIdAsync
     *
     * Get a puzzle by its ID
     *
     * @param  string $id The puzzle ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleId'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleIdAsync($id, string $contentType = self::contentTypes['apiPuzzleId'][0])
    {
        return $this->apiPuzzleIdAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiPuzzleIdAsyncWithHttpInfo
     *
     * Get a puzzle by its ID
     *
     * @param  string $id The puzzle ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleId'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleIdAsyncWithHttpInfo($id, string $contentType = self::contentTypes['apiPuzzleId'][0])
    {
        $returnType = '\Lichess\Model\PuzzleAndGame';
        $request = $this->apiPuzzleIdRequest($id, $contentType);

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
     * Create request for operation 'apiPuzzleId'
     *
     * @param  string $id The puzzle ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleId'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiPuzzleIdRequest($id, string $contentType = self::contentTypes['apiPuzzleId'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiPuzzleId'
            );
        }


        $resourcePath = '/api/puzzle/{id}';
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
     * Operation apiPuzzleNext
     *
     * Get a new puzzle
     *
     * @param  string|null $angle The theme or opening to filter puzzles with.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (optional)
     * @param  string|null $difficulty The desired puzzle difficulty, relative to the authenticated user puzzle rating, or 1500 if anonymous. (optional)
     * @param  string|null $color The color to play. Better left empty to automatically get 50% white. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleNext'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\PuzzleAndGame
     */
    public function apiPuzzleNext($angle = null, $difficulty = null, $color = null, string $contentType = self::contentTypes['apiPuzzleNext'][0])
    {
        list($response) = $this->apiPuzzleNextWithHttpInfo($angle, $difficulty, $color, $contentType);
        return $response;
    }

    /**
     * Operation apiPuzzleNextWithHttpInfo
     *
     * Get a new puzzle
     *
     * @param  string|null $angle The theme or opening to filter puzzles with.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (optional)
     * @param  string|null $difficulty The desired puzzle difficulty, relative to the authenticated user puzzle rating, or 1500 if anonymous. (optional)
     * @param  string|null $color The color to play. Better left empty to automatically get 50% white. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleNext'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\PuzzleAndGame, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiPuzzleNextWithHttpInfo($angle = null, $difficulty = null, $color = null, string $contentType = self::contentTypes['apiPuzzleNext'][0])
    {
        $request = $this->apiPuzzleNextRequest($angle, $difficulty, $color, $contentType);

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
                        '\Lichess\Model\PuzzleAndGame',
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
                '\Lichess\Model\PuzzleAndGame',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\PuzzleAndGame',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiPuzzleNextAsync
     *
     * Get a new puzzle
     *
     * @param  string|null $angle The theme or opening to filter puzzles with.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (optional)
     * @param  string|null $difficulty The desired puzzle difficulty, relative to the authenticated user puzzle rating, or 1500 if anonymous. (optional)
     * @param  string|null $color The color to play. Better left empty to automatically get 50% white. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleNext'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleNextAsync($angle = null, $difficulty = null, $color = null, string $contentType = self::contentTypes['apiPuzzleNext'][0])
    {
        return $this->apiPuzzleNextAsyncWithHttpInfo($angle, $difficulty, $color, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiPuzzleNextAsyncWithHttpInfo
     *
     * Get a new puzzle
     *
     * @param  string|null $angle The theme or opening to filter puzzles with.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (optional)
     * @param  string|null $difficulty The desired puzzle difficulty, relative to the authenticated user puzzle rating, or 1500 if anonymous. (optional)
     * @param  string|null $color The color to play. Better left empty to automatically get 50% white. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleNext'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleNextAsyncWithHttpInfo($angle = null, $difficulty = null, $color = null, string $contentType = self::contentTypes['apiPuzzleNext'][0])
    {
        $returnType = '\Lichess\Model\PuzzleAndGame';
        $request = $this->apiPuzzleNextRequest($angle, $difficulty, $color, $contentType);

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
     * Create request for operation 'apiPuzzleNext'
     *
     * @param  string|null $angle The theme or opening to filter puzzles with.  Available themes are listed in [the lichess source code](https://github.com/ornicar/lila/blob/master/translation/source/puzzleTheme.xml) and [the lichess training themes hyperlinks](https://lichess.org/training/themes). (optional)
     * @param  string|null $difficulty The desired puzzle difficulty, relative to the authenticated user puzzle rating, or 1500 if anonymous. (optional)
     * @param  string|null $color The color to play. Better left empty to automatically get 50% white. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleNext'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiPuzzleNextRequest($angle = null, $difficulty = null, $color = null, string $contentType = self::contentTypes['apiPuzzleNext'][0])
    {





        $resourcePath = '/api/puzzle/next';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $angle,
            'angle', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $difficulty,
            'difficulty', // param base name
            'string', // openApiType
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
     * Operation apiPuzzleReplay
     *
     * Get puzzles to replay
     *
     * @param  int $days How many days to look back when aggregating puzzle results. 30 is sensible. (required)
     * @param  string $theme The theme or opening to filter puzzles with. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleReplay'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\PuzzleReplay|\Lichess\Model\ApiPuzzleReplay404Response
     */
    public function apiPuzzleReplay($days, $theme, string $contentType = self::contentTypes['apiPuzzleReplay'][0])
    {
        list($response) = $this->apiPuzzleReplayWithHttpInfo($days, $theme, $contentType);
        return $response;
    }

    /**
     * Operation apiPuzzleReplayWithHttpInfo
     *
     * Get puzzles to replay
     *
     * @param  int $days How many days to look back when aggregating puzzle results. 30 is sensible. (required)
     * @param  string $theme The theme or opening to filter puzzles with. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleReplay'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\PuzzleReplay|\Lichess\Model\ApiPuzzleReplay404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiPuzzleReplayWithHttpInfo($days, $theme, string $contentType = self::contentTypes['apiPuzzleReplay'][0])
    {
        $request = $this->apiPuzzleReplayRequest($days, $theme, $contentType);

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
                        '\Lichess\Model\PuzzleReplay',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\ApiPuzzleReplay404Response',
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
                '\Lichess\Model\PuzzleReplay',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\PuzzleReplay',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ApiPuzzleReplay404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiPuzzleReplayAsync
     *
     * Get puzzles to replay
     *
     * @param  int $days How many days to look back when aggregating puzzle results. 30 is sensible. (required)
     * @param  string $theme The theme or opening to filter puzzles with. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleReplay'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleReplayAsync($days, $theme, string $contentType = self::contentTypes['apiPuzzleReplay'][0])
    {
        return $this->apiPuzzleReplayAsyncWithHttpInfo($days, $theme, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiPuzzleReplayAsyncWithHttpInfo
     *
     * Get puzzles to replay
     *
     * @param  int $days How many days to look back when aggregating puzzle results. 30 is sensible. (required)
     * @param  string $theme The theme or opening to filter puzzles with. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleReplay'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiPuzzleReplayAsyncWithHttpInfo($days, $theme, string $contentType = self::contentTypes['apiPuzzleReplay'][0])
    {
        $returnType = '\Lichess\Model\PuzzleReplay';
        $request = $this->apiPuzzleReplayRequest($days, $theme, $contentType);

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
     * Create request for operation 'apiPuzzleReplay'
     *
     * @param  int $days How many days to look back when aggregating puzzle results. 30 is sensible. (required)
     * @param  string $theme The theme or opening to filter puzzles with. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiPuzzleReplay'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiPuzzleReplayRequest($days, $theme, string $contentType = self::contentTypes['apiPuzzleReplay'][0])
    {

        // verify the required parameter 'days' is set
        if ($days === null || (is_array($days) && count($days) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $days when calling apiPuzzleReplay'
            );
        }

        // verify the required parameter 'theme' is set
        if ($theme === null || (is_array($theme) && count($theme) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $theme when calling apiPuzzleReplay'
            );
        }


        $resourcePath = '/api/puzzle/replay/{days}/{theme}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($days !== null) {
            $resourcePath = str_replace(
                '{' . 'days' . '}',
                ObjectSerializer::toPathValue($days),
                $resourcePath
            );
        }
        // path params
        if ($theme !== null) {
            $resourcePath = str_replace(
                '{' . 'theme' . '}',
                ObjectSerializer::toPathValue($theme),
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
     * Operation apiStormDashboard
     *
     * Get the storm dashboard of a player
     *
     * @param  string $username Username of the player (required)
     * @param  int|null $days How many days of history to return (optional, default to 30)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStormDashboard'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\PuzzleStormDashboard
     */
    public function apiStormDashboard($username, $days = 30, string $contentType = self::contentTypes['apiStormDashboard'][0])
    {
        list($response) = $this->apiStormDashboardWithHttpInfo($username, $days, $contentType);
        return $response;
    }

    /**
     * Operation apiStormDashboardWithHttpInfo
     *
     * Get the storm dashboard of a player
     *
     * @param  string $username Username of the player (required)
     * @param  int|null $days How many days of history to return (optional, default to 30)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStormDashboard'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\PuzzleStormDashboard, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiStormDashboardWithHttpInfo($username, $days = 30, string $contentType = self::contentTypes['apiStormDashboard'][0])
    {
        $request = $this->apiStormDashboardRequest($username, $days, $contentType);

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
                        '\Lichess\Model\PuzzleStormDashboard',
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
                '\Lichess\Model\PuzzleStormDashboard',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\PuzzleStormDashboard',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiStormDashboardAsync
     *
     * Get the storm dashboard of a player
     *
     * @param  string $username Username of the player (required)
     * @param  int|null $days How many days of history to return (optional, default to 30)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStormDashboard'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiStormDashboardAsync($username, $days = 30, string $contentType = self::contentTypes['apiStormDashboard'][0])
    {
        return $this->apiStormDashboardAsyncWithHttpInfo($username, $days, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiStormDashboardAsyncWithHttpInfo
     *
     * Get the storm dashboard of a player
     *
     * @param  string $username Username of the player (required)
     * @param  int|null $days How many days of history to return (optional, default to 30)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStormDashboard'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiStormDashboardAsyncWithHttpInfo($username, $days = 30, string $contentType = self::contentTypes['apiStormDashboard'][0])
    {
        $returnType = '\Lichess\Model\PuzzleStormDashboard';
        $request = $this->apiStormDashboardRequest($username, $days, $contentType);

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
     * Create request for operation 'apiStormDashboard'
     *
     * @param  string $username Username of the player (required)
     * @param  int|null $days How many days of history to return (optional, default to 30)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStormDashboard'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiStormDashboardRequest($username, $days = 30, string $contentType = self::contentTypes['apiStormDashboard'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling apiStormDashboard'
            );
        }

        if ($days !== null && $days > 365) {
            throw new \InvalidArgumentException('invalid value for "$days" when calling PuzzlesApi.apiStormDashboard, must be smaller than or equal to 365.');
        }
        if ($days !== null && $days < 0) {
            throw new \InvalidArgumentException('invalid value for "$days" when calling PuzzlesApi.apiStormDashboard, must be bigger than or equal to 0.');
        }
        

        $resourcePath = '/api/storm/dashboard/{username}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $days,
            'days', // param base name
            'integer', // openApiType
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
     * Operation racerGet
     *
     * Get puzzle race results
     *
     * @param  string $id The puzzle race ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['racerGet'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\PuzzleRaceResults|\Lichess\Model\NotFound
     */
    public function racerGet($id, string $contentType = self::contentTypes['racerGet'][0])
    {
        list($response) = $this->racerGetWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation racerGetWithHttpInfo
     *
     * Get puzzle race results
     *
     * @param  string $id The puzzle race ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['racerGet'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\PuzzleRaceResults|\Lichess\Model\NotFound, HTTP status code, HTTP response headers (array of strings)
     */
    public function racerGetWithHttpInfo($id, string $contentType = self::contentTypes['racerGet'][0])
    {
        $request = $this->racerGetRequest($id, $contentType);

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
                        '\Lichess\Model\PuzzleRaceResults',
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
                '\Lichess\Model\PuzzleRaceResults',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\PuzzleRaceResults',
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
     * Operation racerGetAsync
     *
     * Get puzzle race results
     *
     * @param  string $id The puzzle race ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['racerGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function racerGetAsync($id, string $contentType = self::contentTypes['racerGet'][0])
    {
        return $this->racerGetAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation racerGetAsyncWithHttpInfo
     *
     * Get puzzle race results
     *
     * @param  string $id The puzzle race ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['racerGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function racerGetAsyncWithHttpInfo($id, string $contentType = self::contentTypes['racerGet'][0])
    {
        $returnType = '\Lichess\Model\PuzzleRaceResults';
        $request = $this->racerGetRequest($id, $contentType);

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
     * Create request for operation 'racerGet'
     *
     * @param  string $id The puzzle race ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['racerGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function racerGetRequest($id, string $contentType = self::contentTypes['racerGet'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling racerGet'
            );
        }


        $resourcePath = '/api/racer/{id}';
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
     * Operation racerPost
     *
     * Create and join a puzzle race
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['racerPost'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\PuzzleRacer
     */
    public function racerPost(string $contentType = self::contentTypes['racerPost'][0])
    {
        list($response) = $this->racerPostWithHttpInfo($contentType);
        return $response;
    }

    /**
     * Operation racerPostWithHttpInfo
     *
     * Create and join a puzzle race
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['racerPost'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\PuzzleRacer, HTTP status code, HTTP response headers (array of strings)
     */
    public function racerPostWithHttpInfo(string $contentType = self::contentTypes['racerPost'][0])
    {
        $request = $this->racerPostRequest($contentType);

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
                        '\Lichess\Model\PuzzleRacer',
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
                '\Lichess\Model\PuzzleRacer',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\PuzzleRacer',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation racerPostAsync
     *
     * Create and join a puzzle race
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['racerPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function racerPostAsync(string $contentType = self::contentTypes['racerPost'][0])
    {
        return $this->racerPostAsyncWithHttpInfo($contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation racerPostAsyncWithHttpInfo
     *
     * Create and join a puzzle race
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['racerPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function racerPostAsyncWithHttpInfo(string $contentType = self::contentTypes['racerPost'][0])
    {
        $returnType = '\Lichess\Model\PuzzleRacer';
        $request = $this->racerPostRequest($contentType);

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
     * Create request for operation 'racerPost'
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['racerPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function racerPostRequest(string $contentType = self::contentTypes['racerPost'][0])
    {


        $resourcePath = '/api/racer';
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
