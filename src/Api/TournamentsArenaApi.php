<?php
/**
 * TournamentsArenaApi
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
 * TournamentsArenaApi Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class TournamentsArenaApi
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
        'apiTeamArena' => [
            'application/json',
        ],
        'apiTournament' => [
            'application/json',
        ],
        'apiTournamentJoin' => [
            'application/x-www-form-urlencoded',
        ],
        'apiTournamentPost' => [
            'application/x-www-form-urlencoded',
        ],
        'apiTournamentTeamBattlePost' => [
            'application/x-www-form-urlencoded',
        ],
        'apiTournamentTerminate' => [
            'application/json',
        ],
        'apiTournamentUpdate' => [
            'application/x-www-form-urlencoded',
        ],
        'apiTournamentWithdraw' => [
            'application/json',
        ],
        'apiUserNameTournamentCreated' => [
            'application/json',
        ],
        'apiUserNameTournamentPlayed' => [
            'application/json',
        ],
        'gamesByTournament' => [
            'application/json',
        ],
        'resultsByTournament' => [
            'application/json',
        ],
        'teamsByTournament' => [
            'application/json',
        ],
        'tournament' => [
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
     * Operation apiTeamArena
     *
     * Get team Arena tournaments
     *
     * @param  string $team_id ID of the team (required)
     * @param  int|null $max How many tournaments to download. (optional, default to 100)
     * @param  \Lichess\Model\ArenaStatusName|null $status [Filter] Only arena tournaments in this current state. (optional)
     * @param  string|null $created_by [Filter] Only arena tournaments created by a given user. (optional)
     * @param  string|null $name [Filter] Only arena tournaments with a given name. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTeamArena'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ArenaTournament
     */
    public function apiTeamArena($team_id, $max = 100, $status = null, $created_by = null, $name = null, string $contentType = self::contentTypes['apiTeamArena'][0])
    {
        list($response) = $this->apiTeamArenaWithHttpInfo($team_id, $max, $status, $created_by, $name, $contentType);
        return $response;
    }

    /**
     * Operation apiTeamArenaWithHttpInfo
     *
     * Get team Arena tournaments
     *
     * @param  string $team_id ID of the team (required)
     * @param  int|null $max How many tournaments to download. (optional, default to 100)
     * @param  \Lichess\Model\ArenaStatusName|null $status [Filter] Only arena tournaments in this current state. (optional)
     * @param  string|null $created_by [Filter] Only arena tournaments created by a given user. (optional)
     * @param  string|null $name [Filter] Only arena tournaments with a given name. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTeamArena'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ArenaTournament, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiTeamArenaWithHttpInfo($team_id, $max = 100, $status = null, $created_by = null, $name = null, string $contentType = self::contentTypes['apiTeamArena'][0])
    {
        $request = $this->apiTeamArenaRequest($team_id, $max, $status, $created_by, $name, $contentType);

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
                        '\Lichess\Model\ArenaTournament',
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
                '\Lichess\Model\ArenaTournament',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ArenaTournament',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiTeamArenaAsync
     *
     * Get team Arena tournaments
     *
     * @param  string $team_id ID of the team (required)
     * @param  int|null $max How many tournaments to download. (optional, default to 100)
     * @param  \Lichess\Model\ArenaStatusName|null $status [Filter] Only arena tournaments in this current state. (optional)
     * @param  string|null $created_by [Filter] Only arena tournaments created by a given user. (optional)
     * @param  string|null $name [Filter] Only arena tournaments with a given name. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTeamArena'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTeamArenaAsync($team_id, $max = 100, $status = null, $created_by = null, $name = null, string $contentType = self::contentTypes['apiTeamArena'][0])
    {
        return $this->apiTeamArenaAsyncWithHttpInfo($team_id, $max, $status, $created_by, $name, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiTeamArenaAsyncWithHttpInfo
     *
     * Get team Arena tournaments
     *
     * @param  string $team_id ID of the team (required)
     * @param  int|null $max How many tournaments to download. (optional, default to 100)
     * @param  \Lichess\Model\ArenaStatusName|null $status [Filter] Only arena tournaments in this current state. (optional)
     * @param  string|null $created_by [Filter] Only arena tournaments created by a given user. (optional)
     * @param  string|null $name [Filter] Only arena tournaments with a given name. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTeamArena'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTeamArenaAsyncWithHttpInfo($team_id, $max = 100, $status = null, $created_by = null, $name = null, string $contentType = self::contentTypes['apiTeamArena'][0])
    {
        $returnType = '\Lichess\Model\ArenaTournament';
        $request = $this->apiTeamArenaRequest($team_id, $max, $status, $created_by, $name, $contentType);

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
     * Create request for operation 'apiTeamArena'
     *
     * @param  string $team_id ID of the team (required)
     * @param  int|null $max How many tournaments to download. (optional, default to 100)
     * @param  \Lichess\Model\ArenaStatusName|null $status [Filter] Only arena tournaments in this current state. (optional)
     * @param  string|null $created_by [Filter] Only arena tournaments created by a given user. (optional)
     * @param  string|null $name [Filter] Only arena tournaments with a given name. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTeamArena'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiTeamArenaRequest($team_id, $max = 100, $status = null, $created_by = null, $name = null, string $contentType = self::contentTypes['apiTeamArena'][0])
    {

        // verify the required parameter 'team_id' is set
        if ($team_id === null || (is_array($team_id) && count($team_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $team_id when calling apiTeamArena'
            );
        }

        if ($max !== null && $max < 1) {
            throw new \InvalidArgumentException('invalid value for "$max" when calling TournamentsArenaApi.apiTeamArena, must be bigger than or equal to 1.');
        }
        




        $resourcePath = '/api/team/{teamId}/arena';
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
            $status,
            'status', // param base name
            'ArenaStatusName', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $created_by,
            'createdBy', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $name,
            'name', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);


        // path params
        if ($team_id !== null) {
            $resourcePath = str_replace(
                '{' . 'teamId' . '}',
                ObjectSerializer::toPathValue($team_id),
                $resourcePath
            );
        }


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
     * Operation apiTournament
     *
     * Get current tournaments
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournament'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ArenaTournaments
     */
    public function apiTournament(string $contentType = self::contentTypes['apiTournament'][0])
    {
        list($response) = $this->apiTournamentWithHttpInfo($contentType);
        return $response;
    }

    /**
     * Operation apiTournamentWithHttpInfo
     *
     * Get current tournaments
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournament'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ArenaTournaments, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiTournamentWithHttpInfo(string $contentType = self::contentTypes['apiTournament'][0])
    {
        $request = $this->apiTournamentRequest($contentType);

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
                        '\Lichess\Model\ArenaTournaments',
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
                '\Lichess\Model\ArenaTournaments',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ArenaTournaments',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiTournamentAsync
     *
     * Get current tournaments
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTournamentAsync(string $contentType = self::contentTypes['apiTournament'][0])
    {
        return $this->apiTournamentAsyncWithHttpInfo($contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiTournamentAsyncWithHttpInfo
     *
     * Get current tournaments
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTournamentAsyncWithHttpInfo(string $contentType = self::contentTypes['apiTournament'][0])
    {
        $returnType = '\Lichess\Model\ArenaTournaments';
        $request = $this->apiTournamentRequest($contentType);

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
     * Create request for operation 'apiTournament'
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiTournamentRequest(string $contentType = self::contentTypes['apiTournament'][0])
    {


        $resourcePath = '/api/tournament';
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
     * Operation apiTournamentJoin
     *
     * Join an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $password The tournament password, if one is required. Can also be a [user-specific entry code](https://github.com/lichess-org/api/tree/master/example/tournament-entry-code) generated and shared by the organizer. (optional)
     * @param  string|null $team The team to join the tournament with, for team battle tournaments (optional)
     * @param  bool|null $pair_me_asap If the tournament is started, attempt to pair the user, even if they are not connected to the tournament page. This expires after one minute, to avoid pairing a user who is long gone. You may call \\\&quot;join\\\&quot; again to extend the waiting. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentJoin'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok|\Lichess\Model\Error
     */
    public function apiTournamentJoin($id, $password = null, $team = null, $pair_me_asap = false, string $contentType = self::contentTypes['apiTournamentJoin'][0])
    {
        list($response) = $this->apiTournamentJoinWithHttpInfo($id, $password, $team, $pair_me_asap, $contentType);
        return $response;
    }

    /**
     * Operation apiTournamentJoinWithHttpInfo
     *
     * Join an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $password The tournament password, if one is required. Can also be a [user-specific entry code](https://github.com/lichess-org/api/tree/master/example/tournament-entry-code) generated and shared by the organizer. (optional)
     * @param  string|null $team The team to join the tournament with, for team battle tournaments (optional)
     * @param  bool|null $pair_me_asap If the tournament is started, attempt to pair the user, even if they are not connected to the tournament page. This expires after one minute, to avoid pairing a user who is long gone. You may call \\\&quot;join\\\&quot; again to extend the waiting. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentJoin'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiTournamentJoinWithHttpInfo($id, $password = null, $team = null, $pair_me_asap = false, string $contentType = self::contentTypes['apiTournamentJoin'][0])
    {
        $request = $this->apiTournamentJoinRequest($id, $password, $team, $pair_me_asap, $contentType);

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
     * Operation apiTournamentJoinAsync
     *
     * Join an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $password The tournament password, if one is required. Can also be a [user-specific entry code](https://github.com/lichess-org/api/tree/master/example/tournament-entry-code) generated and shared by the organizer. (optional)
     * @param  string|null $team The team to join the tournament with, for team battle tournaments (optional)
     * @param  bool|null $pair_me_asap If the tournament is started, attempt to pair the user, even if they are not connected to the tournament page. This expires after one minute, to avoid pairing a user who is long gone. You may call \\\&quot;join\\\&quot; again to extend the waiting. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentJoin'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTournamentJoinAsync($id, $password = null, $team = null, $pair_me_asap = false, string $contentType = self::contentTypes['apiTournamentJoin'][0])
    {
        return $this->apiTournamentJoinAsyncWithHttpInfo($id, $password, $team, $pair_me_asap, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiTournamentJoinAsyncWithHttpInfo
     *
     * Join an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $password The tournament password, if one is required. Can also be a [user-specific entry code](https://github.com/lichess-org/api/tree/master/example/tournament-entry-code) generated and shared by the organizer. (optional)
     * @param  string|null $team The team to join the tournament with, for team battle tournaments (optional)
     * @param  bool|null $pair_me_asap If the tournament is started, attempt to pair the user, even if they are not connected to the tournament page. This expires after one minute, to avoid pairing a user who is long gone. You may call \\\&quot;join\\\&quot; again to extend the waiting. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentJoin'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTournamentJoinAsyncWithHttpInfo($id, $password = null, $team = null, $pair_me_asap = false, string $contentType = self::contentTypes['apiTournamentJoin'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->apiTournamentJoinRequest($id, $password, $team, $pair_me_asap, $contentType);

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
     * Create request for operation 'apiTournamentJoin'
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $password The tournament password, if one is required. Can also be a [user-specific entry code](https://github.com/lichess-org/api/tree/master/example/tournament-entry-code) generated and shared by the organizer. (optional)
     * @param  string|null $team The team to join the tournament with, for team battle tournaments (optional)
     * @param  bool|null $pair_me_asap If the tournament is started, attempt to pair the user, even if they are not connected to the tournament page. This expires after one minute, to avoid pairing a user who is long gone. You may call \\\&quot;join\\\&quot; again to extend the waiting. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentJoin'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiTournamentJoinRequest($id, $password = null, $team = null, $pair_me_asap = false, string $contentType = self::contentTypes['apiTournamentJoin'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiTournamentJoin'
            );
        }





        $resourcePath = '/api/tournament/{id}/join';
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

        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'password' => $password,
            'team' => $team,
            'pair_me_asap' => $pair_me_asap,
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
     * Operation apiTournamentPost
     *
     * Create a new Arena tournament
     *
     * @param  float $clock_time Clock initial time in minutes (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $minutes How long the tournament lasts, in minutes (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $wait_minutes How long to wait before starting the tournament, from now, in minutes (optional, default to 5)
     * @param  int|null $start_date Timestamp (in milliseconds) to start the tournament at a given date and time. Overrides the &#x60;waitMinutes&#x60; setting (optional)
     * @param  \Lichess\Model\VariantKey|null $variant variant (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $berserkable Whether the players can use berserk. Only allowed if clockIncrement &lt;&#x3D; clockTime * 2 (optional, default to true)
     * @param  bool|null $streakable After 2 wins, consecutive wins grant 4 points instead of 2. (optional, default to true)
     * @param  bool|null $has_chat Whether the players can discuss in a chat (optional, default to true)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  string|null $password Make the tournament private, and restrict access with a password. You can also [generate user-specific entry codes](https://github.com/lichess-org/api/tree/master/example/tournament-entry-code) based on this password. (optional)
     * @param  string|null $team_battle_by_team Set the ID of a team you lead to create a team battle. The other teams can be added using the [team battle edit endpoint](#tag/arena-tournaments/post/apitournamentteam-battleid). (optional)
     * @param  string|null $conditions_team_member_team_id Restrict entry to members of a team. The teamId is the last part of a team URL, e.g. &#x60;https://lichess.org/team/coders&#x60; has teamId &#x3D; &#x60;coders&#x60;. Leave empty to let everyone join the tournament. Do not use this to create team battles, use &#x60;teamBattleByTeam&#x60; instead. (optional)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  bool|null $conditions_bots Whether bots are allowed to join the tournament. (optional, default to false)
     * @param  int|null $conditions_account_age Minium account age in days required to join. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentPost'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ArenaTournamentFull|\Lichess\Model\Error
     */
    public function apiTournamentPost($clock_time, $clock_increment, $minutes, $name = null, $wait_minutes = 5, $start_date = null, $variant = null, $rated = true, $position = null, $berserkable = true, $streakable = true, $has_chat = true, $description = null, $password = null, $team_battle_by_team = null, $conditions_team_member_team_id = null, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_allow_list = null, $conditions_bots = false, $conditions_account_age = null, string $contentType = self::contentTypes['apiTournamentPost'][0])
    {
        list($response) = $this->apiTournamentPostWithHttpInfo($clock_time, $clock_increment, $minutes, $name, $wait_minutes, $start_date, $variant, $rated, $position, $berserkable, $streakable, $has_chat, $description, $password, $team_battle_by_team, $conditions_team_member_team_id, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_allow_list, $conditions_bots, $conditions_account_age, $contentType);
        return $response;
    }

    /**
     * Operation apiTournamentPostWithHttpInfo
     *
     * Create a new Arena tournament
     *
     * @param  float $clock_time Clock initial time in minutes (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $minutes How long the tournament lasts, in minutes (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $wait_minutes How long to wait before starting the tournament, from now, in minutes (optional, default to 5)
     * @param  int|null $start_date Timestamp (in milliseconds) to start the tournament at a given date and time. Overrides the &#x60;waitMinutes&#x60; setting (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $berserkable Whether the players can use berserk. Only allowed if clockIncrement &lt;&#x3D; clockTime * 2 (optional, default to true)
     * @param  bool|null $streakable After 2 wins, consecutive wins grant 4 points instead of 2. (optional, default to true)
     * @param  bool|null $has_chat Whether the players can discuss in a chat (optional, default to true)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  string|null $password Make the tournament private, and restrict access with a password. You can also [generate user-specific entry codes](https://github.com/lichess-org/api/tree/master/example/tournament-entry-code) based on this password. (optional)
     * @param  string|null $team_battle_by_team Set the ID of a team you lead to create a team battle. The other teams can be added using the [team battle edit endpoint](#tag/arena-tournaments/post/apitournamentteam-battleid). (optional)
     * @param  string|null $conditions_team_member_team_id Restrict entry to members of a team. The teamId is the last part of a team URL, e.g. &#x60;https://lichess.org/team/coders&#x60; has teamId &#x3D; &#x60;coders&#x60;. Leave empty to let everyone join the tournament. Do not use this to create team battles, use &#x60;teamBattleByTeam&#x60; instead. (optional)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  bool|null $conditions_bots Whether bots are allowed to join the tournament. (optional, default to false)
     * @param  int|null $conditions_account_age Minium account age in days required to join. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentPost'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ArenaTournamentFull|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiTournamentPostWithHttpInfo($clock_time, $clock_increment, $minutes, $name = null, $wait_minutes = 5, $start_date = null, $variant = null, $rated = true, $position = null, $berserkable = true, $streakable = true, $has_chat = true, $description = null, $password = null, $team_battle_by_team = null, $conditions_team_member_team_id = null, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_allow_list = null, $conditions_bots = false, $conditions_account_age = null, string $contentType = self::contentTypes['apiTournamentPost'][0])
    {
        $request = $this->apiTournamentPostRequest($clock_time, $clock_increment, $minutes, $name, $wait_minutes, $start_date, $variant, $rated, $position, $berserkable, $streakable, $has_chat, $description, $password, $team_battle_by_team, $conditions_team_member_team_id, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_allow_list, $conditions_bots, $conditions_account_age, $contentType);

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
                        '\Lichess\Model\ArenaTournamentFull',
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
                '\Lichess\Model\ArenaTournamentFull',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ArenaTournamentFull',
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
     * Operation apiTournamentPostAsync
     *
     * Create a new Arena tournament
     *
     * @param  float $clock_time Clock initial time in minutes (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $minutes How long the tournament lasts, in minutes (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $wait_minutes How long to wait before starting the tournament, from now, in minutes (optional, default to 5)
     * @param  int|null $start_date Timestamp (in milliseconds) to start the tournament at a given date and time. Overrides the &#x60;waitMinutes&#x60; setting (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $berserkable Whether the players can use berserk. Only allowed if clockIncrement &lt;&#x3D; clockTime * 2 (optional, default to true)
     * @param  bool|null $streakable After 2 wins, consecutive wins grant 4 points instead of 2. (optional, default to true)
     * @param  bool|null $has_chat Whether the players can discuss in a chat (optional, default to true)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  string|null $password Make the tournament private, and restrict access with a password. You can also [generate user-specific entry codes](https://github.com/lichess-org/api/tree/master/example/tournament-entry-code) based on this password. (optional)
     * @param  string|null $team_battle_by_team Set the ID of a team you lead to create a team battle. The other teams can be added using the [team battle edit endpoint](#tag/arena-tournaments/post/apitournamentteam-battleid). (optional)
     * @param  string|null $conditions_team_member_team_id Restrict entry to members of a team. The teamId is the last part of a team URL, e.g. &#x60;https://lichess.org/team/coders&#x60; has teamId &#x3D; &#x60;coders&#x60;. Leave empty to let everyone join the tournament. Do not use this to create team battles, use &#x60;teamBattleByTeam&#x60; instead. (optional)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  bool|null $conditions_bots Whether bots are allowed to join the tournament. (optional, default to false)
     * @param  int|null $conditions_account_age Minium account age in days required to join. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTournamentPostAsync($clock_time, $clock_increment, $minutes, $name = null, $wait_minutes = 5, $start_date = null, $variant = null, $rated = true, $position = null, $berserkable = true, $streakable = true, $has_chat = true, $description = null, $password = null, $team_battle_by_team = null, $conditions_team_member_team_id = null, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_allow_list = null, $conditions_bots = false, $conditions_account_age = null, string $contentType = self::contentTypes['apiTournamentPost'][0])
    {
        return $this->apiTournamentPostAsyncWithHttpInfo($clock_time, $clock_increment, $minutes, $name, $wait_minutes, $start_date, $variant, $rated, $position, $berserkable, $streakable, $has_chat, $description, $password, $team_battle_by_team, $conditions_team_member_team_id, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_allow_list, $conditions_bots, $conditions_account_age, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiTournamentPostAsyncWithHttpInfo
     *
     * Create a new Arena tournament
     *
     * @param  float $clock_time Clock initial time in minutes (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $minutes How long the tournament lasts, in minutes (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $wait_minutes How long to wait before starting the tournament, from now, in minutes (optional, default to 5)
     * @param  int|null $start_date Timestamp (in milliseconds) to start the tournament at a given date and time. Overrides the &#x60;waitMinutes&#x60; setting (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $berserkable Whether the players can use berserk. Only allowed if clockIncrement &lt;&#x3D; clockTime * 2 (optional, default to true)
     * @param  bool|null $streakable After 2 wins, consecutive wins grant 4 points instead of 2. (optional, default to true)
     * @param  bool|null $has_chat Whether the players can discuss in a chat (optional, default to true)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  string|null $password Make the tournament private, and restrict access with a password. You can also [generate user-specific entry codes](https://github.com/lichess-org/api/tree/master/example/tournament-entry-code) based on this password. (optional)
     * @param  string|null $team_battle_by_team Set the ID of a team you lead to create a team battle. The other teams can be added using the [team battle edit endpoint](#tag/arena-tournaments/post/apitournamentteam-battleid). (optional)
     * @param  string|null $conditions_team_member_team_id Restrict entry to members of a team. The teamId is the last part of a team URL, e.g. &#x60;https://lichess.org/team/coders&#x60; has teamId &#x3D; &#x60;coders&#x60;. Leave empty to let everyone join the tournament. Do not use this to create team battles, use &#x60;teamBattleByTeam&#x60; instead. (optional)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  bool|null $conditions_bots Whether bots are allowed to join the tournament. (optional, default to false)
     * @param  int|null $conditions_account_age Minium account age in days required to join. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTournamentPostAsyncWithHttpInfo($clock_time, $clock_increment, $minutes, $name = null, $wait_minutes = 5, $start_date = null, $variant = null, $rated = true, $position = null, $berserkable = true, $streakable = true, $has_chat = true, $description = null, $password = null, $team_battle_by_team = null, $conditions_team_member_team_id = null, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_allow_list = null, $conditions_bots = false, $conditions_account_age = null, string $contentType = self::contentTypes['apiTournamentPost'][0])
    {
        $returnType = '\Lichess\Model\ArenaTournamentFull';
        $request = $this->apiTournamentPostRequest($clock_time, $clock_increment, $minutes, $name, $wait_minutes, $start_date, $variant, $rated, $position, $berserkable, $streakable, $has_chat, $description, $password, $team_battle_by_team, $conditions_team_member_team_id, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_allow_list, $conditions_bots, $conditions_account_age, $contentType);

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
     * Create request for operation 'apiTournamentPost'
     *
     * @param  float $clock_time Clock initial time in minutes (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $minutes How long the tournament lasts, in minutes (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $wait_minutes How long to wait before starting the tournament, from now, in minutes (optional, default to 5)
     * @param  int|null $start_date Timestamp (in milliseconds) to start the tournament at a given date and time. Overrides the &#x60;waitMinutes&#x60; setting (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $berserkable Whether the players can use berserk. Only allowed if clockIncrement &lt;&#x3D; clockTime * 2 (optional, default to true)
     * @param  bool|null $streakable After 2 wins, consecutive wins grant 4 points instead of 2. (optional, default to true)
     * @param  bool|null $has_chat Whether the players can discuss in a chat (optional, default to true)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  string|null $password Make the tournament private, and restrict access with a password. You can also [generate user-specific entry codes](https://github.com/lichess-org/api/tree/master/example/tournament-entry-code) based on this password. (optional)
     * @param  string|null $team_battle_by_team Set the ID of a team you lead to create a team battle. The other teams can be added using the [team battle edit endpoint](#tag/arena-tournaments/post/apitournamentteam-battleid). (optional)
     * @param  string|null $conditions_team_member_team_id Restrict entry to members of a team. The teamId is the last part of a team URL, e.g. &#x60;https://lichess.org/team/coders&#x60; has teamId &#x3D; &#x60;coders&#x60;. Leave empty to let everyone join the tournament. Do not use this to create team battles, use &#x60;teamBattleByTeam&#x60; instead. (optional)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  bool|null $conditions_bots Whether bots are allowed to join the tournament. (optional, default to false)
     * @param  int|null $conditions_account_age Minium account age in days required to join. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiTournamentPostRequest($clock_time, $clock_increment, $minutes, $name = null, $wait_minutes = 5, $start_date = null, $variant = null, $rated = true, $position = null, $berserkable = true, $streakable = true, $has_chat = true, $description = null, $password = null, $team_battle_by_team = null, $conditions_team_member_team_id = null, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_allow_list = null, $conditions_bots = false, $conditions_account_age = null, string $contentType = self::contentTypes['apiTournamentPost'][0])
    {

        // verify the required parameter 'clock_time' is set
        if ($clock_time === null || (is_array($clock_time) && count($clock_time) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $clock_time when calling apiTournamentPost'
            );
        }

        // verify the required parameter 'clock_increment' is set
        if ($clock_increment === null || (is_array($clock_increment) && count($clock_increment) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $clock_increment when calling apiTournamentPost'
            );
        }

        // verify the required parameter 'minutes' is set
        if ($minutes === null || (is_array($minutes) && count($minutes) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $minutes when calling apiTournamentPost'
            );
        }

        if ($name !== null && strlen($name) > 30) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling TournamentsArenaApi.apiTournamentPost, must be smaller than or equal to 30.');
        }
        if ($name !== null && strlen($name) < 2) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling TournamentsArenaApi.apiTournamentPost, must be bigger than or equal to 2.');
        }
        



















        $resourcePath = '/api/tournament';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'name' => $name,
            'clock_time' => $clock_time,
            'clock_increment' => $clock_increment,
            'minutes' => $minutes,
            'wait_minutes' => $wait_minutes,
            'start_date' => $start_date,
            'variant' => $variant,
            'rated' => $rated,
            'position' => $position,
            'berserkable' => $berserkable,
            'streakable' => $streakable,
            'has_chat' => $has_chat,
            'description' => $description,
            'password' => $password,
            'team_battle_by_team' => $team_battle_by_team,
            'conditions_team_member_team_id' => $conditions_team_member_team_id,
            'conditions_min_rating_rating' => $conditions_min_rating_rating,
            'conditions_max_rating_rating' => $conditions_max_rating_rating,
            'conditions_nb_rated_game_nb' => $conditions_nb_rated_game_nb,
            'conditions_allow_list' => $conditions_allow_list,
            'conditions_bots' => $conditions_bots,
            'conditions_account_age' => $conditions_account_age,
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
     * Operation apiTournamentTeamBattlePost
     *
     * Update a team battle
     *
     * @param  string $id The tournament ID (required)
     * @param  string $teams All team IDs of the team battle, separated by commas. Make sure to always send the full list. Teams that are not in the list will be removed from the team battle. Example: &#x60;coders,zhigalko_sergei-fan-club,hhSwTKZv&#x60; (required)
     * @param  int $nb_leaders Number team leaders per team. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentTeamBattlePost'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ArenaTournamentFull|\Lichess\Model\Error
     */
    public function apiTournamentTeamBattlePost($id, $teams, $nb_leaders, string $contentType = self::contentTypes['apiTournamentTeamBattlePost'][0])
    {
        list($response) = $this->apiTournamentTeamBattlePostWithHttpInfo($id, $teams, $nb_leaders, $contentType);
        return $response;
    }

    /**
     * Operation apiTournamentTeamBattlePostWithHttpInfo
     *
     * Update a team battle
     *
     * @param  string $id The tournament ID (required)
     * @param  string $teams All team IDs of the team battle, separated by commas. Make sure to always send the full list. Teams that are not in the list will be removed from the team battle. Example: &#x60;coders,zhigalko_sergei-fan-club,hhSwTKZv&#x60; (required)
     * @param  int $nb_leaders Number team leaders per team. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentTeamBattlePost'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ArenaTournamentFull|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiTournamentTeamBattlePostWithHttpInfo($id, $teams, $nb_leaders, string $contentType = self::contentTypes['apiTournamentTeamBattlePost'][0])
    {
        $request = $this->apiTournamentTeamBattlePostRequest($id, $teams, $nb_leaders, $contentType);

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
                        '\Lichess\Model\ArenaTournamentFull',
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
                '\Lichess\Model\ArenaTournamentFull',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ArenaTournamentFull',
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
     * Operation apiTournamentTeamBattlePostAsync
     *
     * Update a team battle
     *
     * @param  string $id The tournament ID (required)
     * @param  string $teams All team IDs of the team battle, separated by commas. Make sure to always send the full list. Teams that are not in the list will be removed from the team battle. Example: &#x60;coders,zhigalko_sergei-fan-club,hhSwTKZv&#x60; (required)
     * @param  int $nb_leaders Number team leaders per team. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentTeamBattlePost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTournamentTeamBattlePostAsync($id, $teams, $nb_leaders, string $contentType = self::contentTypes['apiTournamentTeamBattlePost'][0])
    {
        return $this->apiTournamentTeamBattlePostAsyncWithHttpInfo($id, $teams, $nb_leaders, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiTournamentTeamBattlePostAsyncWithHttpInfo
     *
     * Update a team battle
     *
     * @param  string $id The tournament ID (required)
     * @param  string $teams All team IDs of the team battle, separated by commas. Make sure to always send the full list. Teams that are not in the list will be removed from the team battle. Example: &#x60;coders,zhigalko_sergei-fan-club,hhSwTKZv&#x60; (required)
     * @param  int $nb_leaders Number team leaders per team. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentTeamBattlePost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTournamentTeamBattlePostAsyncWithHttpInfo($id, $teams, $nb_leaders, string $contentType = self::contentTypes['apiTournamentTeamBattlePost'][0])
    {
        $returnType = '\Lichess\Model\ArenaTournamentFull';
        $request = $this->apiTournamentTeamBattlePostRequest($id, $teams, $nb_leaders, $contentType);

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
     * Create request for operation 'apiTournamentTeamBattlePost'
     *
     * @param  string $id The tournament ID (required)
     * @param  string $teams All team IDs of the team battle, separated by commas. Make sure to always send the full list. Teams that are not in the list will be removed from the team battle. Example: &#x60;coders,zhigalko_sergei-fan-club,hhSwTKZv&#x60; (required)
     * @param  int $nb_leaders Number team leaders per team. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentTeamBattlePost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiTournamentTeamBattlePostRequest($id, $teams, $nb_leaders, string $contentType = self::contentTypes['apiTournamentTeamBattlePost'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiTournamentTeamBattlePost'
            );
        }
        if (strlen($id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$id" when calling TournamentsArenaApi.apiTournamentTeamBattlePost, must be smaller than or equal to 8.');
        }
        if (strlen($id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$id" when calling TournamentsArenaApi.apiTournamentTeamBattlePost, must be bigger than or equal to 8.');
        }
        
        // verify the required parameter 'teams' is set
        if ($teams === null || (is_array($teams) && count($teams) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $teams when calling apiTournamentTeamBattlePost'
            );
        }

        // verify the required parameter 'nb_leaders' is set
        if ($nb_leaders === null || (is_array($nb_leaders) && count($nb_leaders) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $nb_leaders when calling apiTournamentTeamBattlePost'
            );
        }


        $resourcePath = '/api/tournament/team-battle/{id}';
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

        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'teams' => $teams,
            'nb_leaders' => $nb_leaders,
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
     * Operation apiTournamentTerminate
     *
     * Terminate an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentTerminate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok|\Lichess\Model\Error
     */
    public function apiTournamentTerminate($id, string $contentType = self::contentTypes['apiTournamentTerminate'][0])
    {
        list($response) = $this->apiTournamentTerminateWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation apiTournamentTerminateWithHttpInfo
     *
     * Terminate an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentTerminate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiTournamentTerminateWithHttpInfo($id, string $contentType = self::contentTypes['apiTournamentTerminate'][0])
    {
        $request = $this->apiTournamentTerminateRequest($id, $contentType);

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
     * Operation apiTournamentTerminateAsync
     *
     * Terminate an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentTerminate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTournamentTerminateAsync($id, string $contentType = self::contentTypes['apiTournamentTerminate'][0])
    {
        return $this->apiTournamentTerminateAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiTournamentTerminateAsyncWithHttpInfo
     *
     * Terminate an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentTerminate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTournamentTerminateAsyncWithHttpInfo($id, string $contentType = self::contentTypes['apiTournamentTerminate'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->apiTournamentTerminateRequest($id, $contentType);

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
     * Create request for operation 'apiTournamentTerminate'
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentTerminate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiTournamentTerminateRequest($id, string $contentType = self::contentTypes['apiTournamentTerminate'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiTournamentTerminate'
            );
        }


        $resourcePath = '/api/tournament/{id}/terminate';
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
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiTournamentUpdate
     *
     * Update an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  float $clock_time Clock initial time in minutes (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $minutes How long the tournament lasts, in minutes (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $wait_minutes How long to wait before starting the tournament, from now, in minutes (optional, default to 5)
     * @param  int|null $start_date Timestamp (in milliseconds) to start the tournament at a given date and time. Overrides the &#x60;waitMinutes&#x60; setting (optional)
     * @param  \Lichess\Model\VariantKey|null $variant variant (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $berserkable Whether the players can use berserk. Only allowed if clockIncrement &lt;&#x3D; clockTime * 2 (optional, default to true)
     * @param  bool|null $streakable After 2 wins, consecutive wins grant 4 points instead of 2. (optional, default to true)
     * @param  bool|null $has_chat Whether the players can discuss in a chat (optional, default to true)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  string|null $password Make the tournament private, and restrict access with a password (optional)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  bool|null $conditions_bots Whether bots are allowed to join the tournament. (optional, default to false)
     * @param  int|null $conditions_account_age Minium account age in days required to join. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentUpdate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ArenaTournamentFull|\Lichess\Model\Error
     */
    public function apiTournamentUpdate($id, $clock_time, $clock_increment, $minutes, $name = null, $wait_minutes = 5, $start_date = null, $variant = null, $rated = true, $position = null, $berserkable = true, $streakable = true, $has_chat = true, $description = null, $password = null, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_allow_list = null, $conditions_bots = false, $conditions_account_age = null, string $contentType = self::contentTypes['apiTournamentUpdate'][0])
    {
        list($response) = $this->apiTournamentUpdateWithHttpInfo($id, $clock_time, $clock_increment, $minutes, $name, $wait_minutes, $start_date, $variant, $rated, $position, $berserkable, $streakable, $has_chat, $description, $password, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_allow_list, $conditions_bots, $conditions_account_age, $contentType);
        return $response;
    }

    /**
     * Operation apiTournamentUpdateWithHttpInfo
     *
     * Update an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  float $clock_time Clock initial time in minutes (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $minutes How long the tournament lasts, in minutes (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $wait_minutes How long to wait before starting the tournament, from now, in minutes (optional, default to 5)
     * @param  int|null $start_date Timestamp (in milliseconds) to start the tournament at a given date and time. Overrides the &#x60;waitMinutes&#x60; setting (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $berserkable Whether the players can use berserk. Only allowed if clockIncrement &lt;&#x3D; clockTime * 2 (optional, default to true)
     * @param  bool|null $streakable After 2 wins, consecutive wins grant 4 points instead of 2. (optional, default to true)
     * @param  bool|null $has_chat Whether the players can discuss in a chat (optional, default to true)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  string|null $password Make the tournament private, and restrict access with a password (optional)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  bool|null $conditions_bots Whether bots are allowed to join the tournament. (optional, default to false)
     * @param  int|null $conditions_account_age Minium account age in days required to join. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentUpdate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ArenaTournamentFull|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiTournamentUpdateWithHttpInfo($id, $clock_time, $clock_increment, $minutes, $name = null, $wait_minutes = 5, $start_date = null, $variant = null, $rated = true, $position = null, $berserkable = true, $streakable = true, $has_chat = true, $description = null, $password = null, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_allow_list = null, $conditions_bots = false, $conditions_account_age = null, string $contentType = self::contentTypes['apiTournamentUpdate'][0])
    {
        $request = $this->apiTournamentUpdateRequest($id, $clock_time, $clock_increment, $minutes, $name, $wait_minutes, $start_date, $variant, $rated, $position, $berserkable, $streakable, $has_chat, $description, $password, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_allow_list, $conditions_bots, $conditions_account_age, $contentType);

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
                        '\Lichess\Model\ArenaTournamentFull',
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
                '\Lichess\Model\ArenaTournamentFull',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ArenaTournamentFull',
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
     * Operation apiTournamentUpdateAsync
     *
     * Update an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  float $clock_time Clock initial time in minutes (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $minutes How long the tournament lasts, in minutes (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $wait_minutes How long to wait before starting the tournament, from now, in minutes (optional, default to 5)
     * @param  int|null $start_date Timestamp (in milliseconds) to start the tournament at a given date and time. Overrides the &#x60;waitMinutes&#x60; setting (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $berserkable Whether the players can use berserk. Only allowed if clockIncrement &lt;&#x3D; clockTime * 2 (optional, default to true)
     * @param  bool|null $streakable After 2 wins, consecutive wins grant 4 points instead of 2. (optional, default to true)
     * @param  bool|null $has_chat Whether the players can discuss in a chat (optional, default to true)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  string|null $password Make the tournament private, and restrict access with a password (optional)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  bool|null $conditions_bots Whether bots are allowed to join the tournament. (optional, default to false)
     * @param  int|null $conditions_account_age Minium account age in days required to join. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentUpdate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTournamentUpdateAsync($id, $clock_time, $clock_increment, $minutes, $name = null, $wait_minutes = 5, $start_date = null, $variant = null, $rated = true, $position = null, $berserkable = true, $streakable = true, $has_chat = true, $description = null, $password = null, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_allow_list = null, $conditions_bots = false, $conditions_account_age = null, string $contentType = self::contentTypes['apiTournamentUpdate'][0])
    {
        return $this->apiTournamentUpdateAsyncWithHttpInfo($id, $clock_time, $clock_increment, $minutes, $name, $wait_minutes, $start_date, $variant, $rated, $position, $berserkable, $streakable, $has_chat, $description, $password, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_allow_list, $conditions_bots, $conditions_account_age, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiTournamentUpdateAsyncWithHttpInfo
     *
     * Update an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  float $clock_time Clock initial time in minutes (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $minutes How long the tournament lasts, in minutes (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $wait_minutes How long to wait before starting the tournament, from now, in minutes (optional, default to 5)
     * @param  int|null $start_date Timestamp (in milliseconds) to start the tournament at a given date and time. Overrides the &#x60;waitMinutes&#x60; setting (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $berserkable Whether the players can use berserk. Only allowed if clockIncrement &lt;&#x3D; clockTime * 2 (optional, default to true)
     * @param  bool|null $streakable After 2 wins, consecutive wins grant 4 points instead of 2. (optional, default to true)
     * @param  bool|null $has_chat Whether the players can discuss in a chat (optional, default to true)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  string|null $password Make the tournament private, and restrict access with a password (optional)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  bool|null $conditions_bots Whether bots are allowed to join the tournament. (optional, default to false)
     * @param  int|null $conditions_account_age Minium account age in days required to join. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentUpdate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTournamentUpdateAsyncWithHttpInfo($id, $clock_time, $clock_increment, $minutes, $name = null, $wait_minutes = 5, $start_date = null, $variant = null, $rated = true, $position = null, $berserkable = true, $streakable = true, $has_chat = true, $description = null, $password = null, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_allow_list = null, $conditions_bots = false, $conditions_account_age = null, string $contentType = self::contentTypes['apiTournamentUpdate'][0])
    {
        $returnType = '\Lichess\Model\ArenaTournamentFull';
        $request = $this->apiTournamentUpdateRequest($id, $clock_time, $clock_increment, $minutes, $name, $wait_minutes, $start_date, $variant, $rated, $position, $berserkable, $streakable, $has_chat, $description, $password, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_allow_list, $conditions_bots, $conditions_account_age, $contentType);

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
     * Create request for operation 'apiTournamentUpdate'
     *
     * @param  string $id The tournament ID. (required)
     * @param  float $clock_time Clock initial time in minutes (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $minutes How long the tournament lasts, in minutes (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $wait_minutes How long to wait before starting the tournament, from now, in minutes (optional, default to 5)
     * @param  int|null $start_date Timestamp (in milliseconds) to start the tournament at a given date and time. Overrides the &#x60;waitMinutes&#x60; setting (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $berserkable Whether the players can use berserk. Only allowed if clockIncrement &lt;&#x3D; clockTime * 2 (optional, default to true)
     * @param  bool|null $streakable After 2 wins, consecutive wins grant 4 points instead of 2. (optional, default to true)
     * @param  bool|null $has_chat Whether the players can discuss in a chat (optional, default to true)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  string|null $password Make the tournament private, and restrict access with a password (optional)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  bool|null $conditions_bots Whether bots are allowed to join the tournament. (optional, default to false)
     * @param  int|null $conditions_account_age Minium account age in days required to join. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentUpdate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiTournamentUpdateRequest($id, $clock_time, $clock_increment, $minutes, $name = null, $wait_minutes = 5, $start_date = null, $variant = null, $rated = true, $position = null, $berserkable = true, $streakable = true, $has_chat = true, $description = null, $password = null, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_allow_list = null, $conditions_bots = false, $conditions_account_age = null, string $contentType = self::contentTypes['apiTournamentUpdate'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiTournamentUpdate'
            );
        }

        // verify the required parameter 'clock_time' is set
        if ($clock_time === null || (is_array($clock_time) && count($clock_time) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $clock_time when calling apiTournamentUpdate'
            );
        }

        // verify the required parameter 'clock_increment' is set
        if ($clock_increment === null || (is_array($clock_increment) && count($clock_increment) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $clock_increment when calling apiTournamentUpdate'
            );
        }

        // verify the required parameter 'minutes' is set
        if ($minutes === null || (is_array($minutes) && count($minutes) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $minutes when calling apiTournamentUpdate'
            );
        }

        if ($name !== null && strlen($name) > 30) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling TournamentsArenaApi.apiTournamentUpdate, must be smaller than or equal to 30.');
        }
        if ($name !== null && strlen($name) < 2) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling TournamentsArenaApi.apiTournamentUpdate, must be bigger than or equal to 2.');
        }
        

















        $resourcePath = '/api/tournament/{id}';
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

        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'name' => $name,
            'clock_time' => $clock_time,
            'clock_increment' => $clock_increment,
            'minutes' => $minutes,
            'wait_minutes' => $wait_minutes,
            'start_date' => $start_date,
            'variant' => $variant,
            'rated' => $rated,
            'position' => $position,
            'berserkable' => $berserkable,
            'streakable' => $streakable,
            'has_chat' => $has_chat,
            'description' => $description,
            'password' => $password,
            'conditions_min_rating_rating' => $conditions_min_rating_rating,
            'conditions_max_rating_rating' => $conditions_max_rating_rating,
            'conditions_nb_rated_game_nb' => $conditions_nb_rated_game_nb,
            'conditions_allow_list' => $conditions_allow_list,
            'conditions_bots' => $conditions_bots,
            'conditions_account_age' => $conditions_account_age,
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
     * Operation apiTournamentWithdraw
     *
     * Pause or leave an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentWithdraw'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok|\Lichess\Model\Error
     */
    public function apiTournamentWithdraw($id, string $contentType = self::contentTypes['apiTournamentWithdraw'][0])
    {
        list($response) = $this->apiTournamentWithdrawWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation apiTournamentWithdrawWithHttpInfo
     *
     * Pause or leave an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentWithdraw'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiTournamentWithdrawWithHttpInfo($id, string $contentType = self::contentTypes['apiTournamentWithdraw'][0])
    {
        $request = $this->apiTournamentWithdrawRequest($id, $contentType);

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
     * Operation apiTournamentWithdrawAsync
     *
     * Pause or leave an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentWithdraw'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTournamentWithdrawAsync($id, string $contentType = self::contentTypes['apiTournamentWithdraw'][0])
    {
        return $this->apiTournamentWithdrawAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiTournamentWithdrawAsyncWithHttpInfo
     *
     * Pause or leave an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentWithdraw'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTournamentWithdrawAsyncWithHttpInfo($id, string $contentType = self::contentTypes['apiTournamentWithdraw'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->apiTournamentWithdrawRequest($id, $contentType);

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
     * Create request for operation 'apiTournamentWithdraw'
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTournamentWithdraw'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiTournamentWithdrawRequest($id, string $contentType = self::contentTypes['apiTournamentWithdraw'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiTournamentWithdraw'
            );
        }


        $resourcePath = '/api/tournament/{id}/withdraw';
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
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiUserNameTournamentCreated
     *
     * Get tournaments created by a user
     *
     * @param  string $username The user whose created tournaments to fetch (required)
     * @param  int|null $nb Max number of tournaments to fetch (optional)
     * @param  int|null $status Include tournaments in the given status: \&quot;Created\&quot; (10), \&quot;Started\&quot; (20), \&quot;Finished\&quot; (30) You can add this parameter more than once to include tournaments in different statuses. Example: &#x60;?status&#x3D;10&amp;status&#x3D;20&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserNameTournamentCreated'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ArenaTournament
     */
    public function apiUserNameTournamentCreated($username, $nb = null, $status = null, string $contentType = self::contentTypes['apiUserNameTournamentCreated'][0])
    {
        list($response) = $this->apiUserNameTournamentCreatedWithHttpInfo($username, $nb, $status, $contentType);
        return $response;
    }

    /**
     * Operation apiUserNameTournamentCreatedWithHttpInfo
     *
     * Get tournaments created by a user
     *
     * @param  string $username The user whose created tournaments to fetch (required)
     * @param  int|null $nb Max number of tournaments to fetch (optional)
     * @param  int|null $status Include tournaments in the given status: \&quot;Created\&quot; (10), \&quot;Started\&quot; (20), \&quot;Finished\&quot; (30) You can add this parameter more than once to include tournaments in different statuses. Example: &#x60;?status&#x3D;10&amp;status&#x3D;20&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserNameTournamentCreated'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ArenaTournament, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiUserNameTournamentCreatedWithHttpInfo($username, $nb = null, $status = null, string $contentType = self::contentTypes['apiUserNameTournamentCreated'][0])
    {
        $request = $this->apiUserNameTournamentCreatedRequest($username, $nb, $status, $contentType);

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
                        '\Lichess\Model\ArenaTournament',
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
                '\Lichess\Model\ArenaTournament',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ArenaTournament',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiUserNameTournamentCreatedAsync
     *
     * Get tournaments created by a user
     *
     * @param  string $username The user whose created tournaments to fetch (required)
     * @param  int|null $nb Max number of tournaments to fetch (optional)
     * @param  int|null $status Include tournaments in the given status: \&quot;Created\&quot; (10), \&quot;Started\&quot; (20), \&quot;Finished\&quot; (30) You can add this parameter more than once to include tournaments in different statuses. Example: &#x60;?status&#x3D;10&amp;status&#x3D;20&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserNameTournamentCreated'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUserNameTournamentCreatedAsync($username, $nb = null, $status = null, string $contentType = self::contentTypes['apiUserNameTournamentCreated'][0])
    {
        return $this->apiUserNameTournamentCreatedAsyncWithHttpInfo($username, $nb, $status, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiUserNameTournamentCreatedAsyncWithHttpInfo
     *
     * Get tournaments created by a user
     *
     * @param  string $username The user whose created tournaments to fetch (required)
     * @param  int|null $nb Max number of tournaments to fetch (optional)
     * @param  int|null $status Include tournaments in the given status: \&quot;Created\&quot; (10), \&quot;Started\&quot; (20), \&quot;Finished\&quot; (30) You can add this parameter more than once to include tournaments in different statuses. Example: &#x60;?status&#x3D;10&amp;status&#x3D;20&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserNameTournamentCreated'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUserNameTournamentCreatedAsyncWithHttpInfo($username, $nb = null, $status = null, string $contentType = self::contentTypes['apiUserNameTournamentCreated'][0])
    {
        $returnType = '\Lichess\Model\ArenaTournament';
        $request = $this->apiUserNameTournamentCreatedRequest($username, $nb, $status, $contentType);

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
     * Create request for operation 'apiUserNameTournamentCreated'
     *
     * @param  string $username The user whose created tournaments to fetch (required)
     * @param  int|null $nb Max number of tournaments to fetch (optional)
     * @param  int|null $status Include tournaments in the given status: \&quot;Created\&quot; (10), \&quot;Started\&quot; (20), \&quot;Finished\&quot; (30) You can add this parameter more than once to include tournaments in different statuses. Example: &#x60;?status&#x3D;10&amp;status&#x3D;20&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserNameTournamentCreated'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiUserNameTournamentCreatedRequest($username, $nb = null, $status = null, string $contentType = self::contentTypes['apiUserNameTournamentCreated'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling apiUserNameTournamentCreated'
            );
        }

        if ($nb !== null && $nb < 1) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling TournamentsArenaApi.apiUserNameTournamentCreated, must be bigger than or equal to 1.');
        }
        


        $resourcePath = '/api/user/{username}/tournament/created';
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
            $status,
            'status', // param base name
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
     * Operation apiUserNameTournamentPlayed
     *
     * Get tournaments played by a user
     *
     * @param  string $username The user whose played tournaments to fetch (required)
     * @param  int|null $nb Max number of tournaments to fetch (optional)
     * @param  bool|null $performance Include the player performance rating in the response, at some cost for the server. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserNameTournamentPlayed'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ArenaTournamentPlayed
     */
    public function apiUserNameTournamentPlayed($username, $nb = null, $performance = null, string $contentType = self::contentTypes['apiUserNameTournamentPlayed'][0])
    {
        list($response) = $this->apiUserNameTournamentPlayedWithHttpInfo($username, $nb, $performance, $contentType);
        return $response;
    }

    /**
     * Operation apiUserNameTournamentPlayedWithHttpInfo
     *
     * Get tournaments played by a user
     *
     * @param  string $username The user whose played tournaments to fetch (required)
     * @param  int|null $nb Max number of tournaments to fetch (optional)
     * @param  bool|null $performance Include the player performance rating in the response, at some cost for the server. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserNameTournamentPlayed'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ArenaTournamentPlayed, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiUserNameTournamentPlayedWithHttpInfo($username, $nb = null, $performance = null, string $contentType = self::contentTypes['apiUserNameTournamentPlayed'][0])
    {
        $request = $this->apiUserNameTournamentPlayedRequest($username, $nb, $performance, $contentType);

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
                        '\Lichess\Model\ArenaTournamentPlayed',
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
                '\Lichess\Model\ArenaTournamentPlayed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ArenaTournamentPlayed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiUserNameTournamentPlayedAsync
     *
     * Get tournaments played by a user
     *
     * @param  string $username The user whose played tournaments to fetch (required)
     * @param  int|null $nb Max number of tournaments to fetch (optional)
     * @param  bool|null $performance Include the player performance rating in the response, at some cost for the server. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserNameTournamentPlayed'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUserNameTournamentPlayedAsync($username, $nb = null, $performance = null, string $contentType = self::contentTypes['apiUserNameTournamentPlayed'][0])
    {
        return $this->apiUserNameTournamentPlayedAsyncWithHttpInfo($username, $nb, $performance, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiUserNameTournamentPlayedAsyncWithHttpInfo
     *
     * Get tournaments played by a user
     *
     * @param  string $username The user whose played tournaments to fetch (required)
     * @param  int|null $nb Max number of tournaments to fetch (optional)
     * @param  bool|null $performance Include the player performance rating in the response, at some cost for the server. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserNameTournamentPlayed'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiUserNameTournamentPlayedAsyncWithHttpInfo($username, $nb = null, $performance = null, string $contentType = self::contentTypes['apiUserNameTournamentPlayed'][0])
    {
        $returnType = '\Lichess\Model\ArenaTournamentPlayed';
        $request = $this->apiUserNameTournamentPlayedRequest($username, $nb, $performance, $contentType);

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
     * Create request for operation 'apiUserNameTournamentPlayed'
     *
     * @param  string $username The user whose played tournaments to fetch (required)
     * @param  int|null $nb Max number of tournaments to fetch (optional)
     * @param  bool|null $performance Include the player performance rating in the response, at some cost for the server. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiUserNameTournamentPlayed'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiUserNameTournamentPlayedRequest($username, $nb = null, $performance = null, string $contentType = self::contentTypes['apiUserNameTournamentPlayed'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling apiUserNameTournamentPlayed'
            );
        }

        if ($nb !== null && $nb < 1) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling TournamentsArenaApi.apiUserNameTournamentPlayed, must be bigger than or equal to 1.');
        }
        


        $resourcePath = '/api/user/{username}/tournament/played';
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
            $performance,
            'performance', // param base name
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
     * Operation gamesByTournament
     *
     * Export games of an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  string|null $player Only games of a particular player. Leave empty to fetch games of all players. (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByTournament'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function gamesByTournament($id, $accept = 'application/x-chess-pgn', $player = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, string $contentType = self::contentTypes['gamesByTournament'][0])
    {
        list($response) = $this->gamesByTournamentWithHttpInfo($id, $accept, $player, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $contentType);
        return $response;
    }

    /**
     * Operation gamesByTournamentWithHttpInfo
     *
     * Export games of an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  string|null $player Only games of a particular player. Leave empty to fetch games of all players. (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByTournament'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function gamesByTournamentWithHttpInfo($id, $accept = 'application/x-chess-pgn', $player = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, string $contentType = self::contentTypes['gamesByTournament'][0])
    {
        $request = $this->gamesByTournamentRequest($id, $accept, $player, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $contentType);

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
     * Operation gamesByTournamentAsync
     *
     * Export games of an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  string|null $player Only games of a particular player. Leave empty to fetch games of all players. (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByTournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gamesByTournamentAsync($id, $accept = 'application/x-chess-pgn', $player = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, string $contentType = self::contentTypes['gamesByTournament'][0])
    {
        return $this->gamesByTournamentAsyncWithHttpInfo($id, $accept, $player, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation gamesByTournamentAsyncWithHttpInfo
     *
     * Export games of an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  string|null $player Only games of a particular player. Leave empty to fetch games of all players. (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByTournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gamesByTournamentAsyncWithHttpInfo($id, $accept = 'application/x-chess-pgn', $player = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, string $contentType = self::contentTypes['gamesByTournament'][0])
    {
        $returnType = 'string';
        $request = $this->gamesByTournamentRequest($id, $accept, $player, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $contentType);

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
     * Create request for operation 'gamesByTournament'
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  string|null $player Only games of a particular player. Leave empty to fetch games of all players. (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesByTournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function gamesByTournamentRequest($id, $accept = 'application/x-chess-pgn', $player = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, string $contentType = self::contentTypes['gamesByTournament'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling gamesByTournament'
            );
        }












        $resourcePath = '/api/tournament/{id}/games';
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

        // header params
        if ($accept !== null) {
            $headerParams['Accept'] = ObjectSerializer::toHeaderValue($accept);
        }

        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{' . 'id' . '}',
                ObjectSerializer::toPathValue($id),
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
     * Operation resultsByTournament
     *
     * Get results of an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $nb Max number of players to fetch (optional)
     * @param  bool|null $sheet Add a &#x60;sheet&#x60; field to the player document. It&#39;s an expensive server computation that slows down the stream. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['resultsByTournament'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ResultsByTournament200Response
     */
    public function resultsByTournament($id, $nb = null, $sheet = false, string $contentType = self::contentTypes['resultsByTournament'][0])
    {
        list($response) = $this->resultsByTournamentWithHttpInfo($id, $nb, $sheet, $contentType);
        return $response;
    }

    /**
     * Operation resultsByTournamentWithHttpInfo
     *
     * Get results of an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $nb Max number of players to fetch (optional)
     * @param  bool|null $sheet Add a &#x60;sheet&#x60; field to the player document. It&#39;s an expensive server computation that slows down the stream. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['resultsByTournament'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ResultsByTournament200Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function resultsByTournamentWithHttpInfo($id, $nb = null, $sheet = false, string $contentType = self::contentTypes['resultsByTournament'][0])
    {
        $request = $this->resultsByTournamentRequest($id, $nb, $sheet, $contentType);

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
                        '\Lichess\Model\ResultsByTournament200Response',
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
                '\Lichess\Model\ResultsByTournament200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ResultsByTournament200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation resultsByTournamentAsync
     *
     * Get results of an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $nb Max number of players to fetch (optional)
     * @param  bool|null $sheet Add a &#x60;sheet&#x60; field to the player document. It&#39;s an expensive server computation that slows down the stream. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['resultsByTournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function resultsByTournamentAsync($id, $nb = null, $sheet = false, string $contentType = self::contentTypes['resultsByTournament'][0])
    {
        return $this->resultsByTournamentAsyncWithHttpInfo($id, $nb, $sheet, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation resultsByTournamentAsyncWithHttpInfo
     *
     * Get results of an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $nb Max number of players to fetch (optional)
     * @param  bool|null $sheet Add a &#x60;sheet&#x60; field to the player document. It&#39;s an expensive server computation that slows down the stream. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['resultsByTournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function resultsByTournamentAsyncWithHttpInfo($id, $nb = null, $sheet = false, string $contentType = self::contentTypes['resultsByTournament'][0])
    {
        $returnType = '\Lichess\Model\ResultsByTournament200Response';
        $request = $this->resultsByTournamentRequest($id, $nb, $sheet, $contentType);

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
     * Create request for operation 'resultsByTournament'
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $nb Max number of players to fetch (optional)
     * @param  bool|null $sheet Add a &#x60;sheet&#x60; field to the player document. It&#39;s an expensive server computation that slows down the stream. (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['resultsByTournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function resultsByTournamentRequest($id, $nb = null, $sheet = false, string $contentType = self::contentTypes['resultsByTournament'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling resultsByTournament'
            );
        }

        if ($nb !== null && $nb < 1) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling TournamentsArenaApi.resultsByTournament, must be bigger than or equal to 1.');
        }
        


        $resourcePath = '/api/tournament/{id}/results';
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
            $sheet,
            'sheet', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);


        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{' . 'id' . '}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }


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
     * Operation teamsByTournament
     *
     * Get team standing of a team battle
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['teamsByTournament'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\TeamsByTournament200Response
     */
    public function teamsByTournament($id, string $contentType = self::contentTypes['teamsByTournament'][0])
    {
        list($response) = $this->teamsByTournamentWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation teamsByTournamentWithHttpInfo
     *
     * Get team standing of a team battle
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['teamsByTournament'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\TeamsByTournament200Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function teamsByTournamentWithHttpInfo($id, string $contentType = self::contentTypes['teamsByTournament'][0])
    {
        $request = $this->teamsByTournamentRequest($id, $contentType);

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
                        '\Lichess\Model\TeamsByTournament200Response',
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
                '\Lichess\Model\TeamsByTournament200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\TeamsByTournament200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation teamsByTournamentAsync
     *
     * Get team standing of a team battle
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['teamsByTournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function teamsByTournamentAsync($id, string $contentType = self::contentTypes['teamsByTournament'][0])
    {
        return $this->teamsByTournamentAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation teamsByTournamentAsyncWithHttpInfo
     *
     * Get team standing of a team battle
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['teamsByTournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function teamsByTournamentAsyncWithHttpInfo($id, string $contentType = self::contentTypes['teamsByTournament'][0])
    {
        $returnType = '\Lichess\Model\TeamsByTournament200Response';
        $request = $this->teamsByTournamentRequest($id, $contentType);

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
     * Create request for operation 'teamsByTournament'
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['teamsByTournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function teamsByTournamentRequest($id, string $contentType = self::contentTypes['teamsByTournament'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling teamsByTournament'
            );
        }


        $resourcePath = '/api/tournament/{id}/teams';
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
     * Operation tournament
     *
     * Get info about an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $page Specify which page of player standings to view. (optional, default to 1)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['tournament'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ArenaTournamentFull
     */
    public function tournament($id, $page = 1, string $contentType = self::contentTypes['tournament'][0])
    {
        list($response) = $this->tournamentWithHttpInfo($id, $page, $contentType);
        return $response;
    }

    /**
     * Operation tournamentWithHttpInfo
     *
     * Get info about an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $page Specify which page of player standings to view. (optional, default to 1)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['tournament'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ArenaTournamentFull, HTTP status code, HTTP response headers (array of strings)
     */
    public function tournamentWithHttpInfo($id, $page = 1, string $contentType = self::contentTypes['tournament'][0])
    {
        $request = $this->tournamentRequest($id, $page, $contentType);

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
                        '\Lichess\Model\ArenaTournamentFull',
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
                '\Lichess\Model\ArenaTournamentFull',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ArenaTournamentFull',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation tournamentAsync
     *
     * Get info about an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $page Specify which page of player standings to view. (optional, default to 1)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['tournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function tournamentAsync($id, $page = 1, string $contentType = self::contentTypes['tournament'][0])
    {
        return $this->tournamentAsyncWithHttpInfo($id, $page, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation tournamentAsyncWithHttpInfo
     *
     * Get info about an Arena tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $page Specify which page of player standings to view. (optional, default to 1)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['tournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function tournamentAsyncWithHttpInfo($id, $page = 1, string $contentType = self::contentTypes['tournament'][0])
    {
        $returnType = '\Lichess\Model\ArenaTournamentFull';
        $request = $this->tournamentRequest($id, $page, $contentType);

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
     * Create request for operation 'tournament'
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $page Specify which page of player standings to view. (optional, default to 1)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['tournament'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function tournamentRequest($id, $page = 1, string $contentType = self::contentTypes['tournament'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling tournament'
            );
        }

        if ($page !== null && $page > 200) {
            throw new \InvalidArgumentException('invalid value for "$page" when calling TournamentsArenaApi.tournament, must be smaller than or equal to 200.');
        }
        if ($page !== null && $page < 1) {
            throw new \InvalidArgumentException('invalid value for "$page" when calling TournamentsArenaApi.tournament, must be bigger than or equal to 1.');
        }
        

        $resourcePath = '/api/tournament/{id}';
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
