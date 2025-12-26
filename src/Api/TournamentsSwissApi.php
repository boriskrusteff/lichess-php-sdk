<?php
/**
 * TournamentsSwissApi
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
 * TournamentsSwissApi Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class TournamentsSwissApi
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
        'apiSwissJoin' => [
            'application/x-www-form-urlencoded',
        ],
        'apiSwissNew' => [
            'application/x-www-form-urlencoded',
        ],
        'apiSwissScheduleNextRound' => [
            'application/x-www-form-urlencoded',
        ],
        'apiSwissTerminate' => [
            'application/json',
        ],
        'apiSwissUpdate' => [
            'application/x-www-form-urlencoded',
        ],
        'apiSwissWithdraw' => [
            'application/json',
        ],
        'apiTeamSwiss' => [
            'application/json',
        ],
        'gamesBySwiss' => [
            'application/json',
        ],
        'resultsBySwiss' => [
            'application/json',
        ],
        'swiss' => [
            'application/json',
        ],
        'swissTrf' => [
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
     * Operation apiSwissJoin
     *
     * Join a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $password The tournament password, if one is required (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissJoin'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok|\Lichess\Model\Error
     */
    public function apiSwissJoin($id, $password = null, string $contentType = self::contentTypes['apiSwissJoin'][0])
    {
        list($response) = $this->apiSwissJoinWithHttpInfo($id, $password, $contentType);
        return $response;
    }

    /**
     * Operation apiSwissJoinWithHttpInfo
     *
     * Join a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $password The tournament password, if one is required (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissJoin'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiSwissJoinWithHttpInfo($id, $password = null, string $contentType = self::contentTypes['apiSwissJoin'][0])
    {
        $request = $this->apiSwissJoinRequest($id, $password, $contentType);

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
     * Operation apiSwissJoinAsync
     *
     * Join a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $password The tournament password, if one is required (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissJoin'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiSwissJoinAsync($id, $password = null, string $contentType = self::contentTypes['apiSwissJoin'][0])
    {
        return $this->apiSwissJoinAsyncWithHttpInfo($id, $password, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiSwissJoinAsyncWithHttpInfo
     *
     * Join a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $password The tournament password, if one is required (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissJoin'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiSwissJoinAsyncWithHttpInfo($id, $password = null, string $contentType = self::contentTypes['apiSwissJoin'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->apiSwissJoinRequest($id, $password, $contentType);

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
     * Create request for operation 'apiSwissJoin'
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $password The tournament password, if one is required (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissJoin'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiSwissJoinRequest($id, $password = null, string $contentType = self::contentTypes['apiSwissJoin'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiSwissJoin'
            );
        }



        $resourcePath = '/api/swiss/{id}/join';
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
     * Operation apiSwissNew
     *
     * Create a new Swiss tournament
     *
     * @param  string $team_id ID of the team (required)
     * @param  int $clock_limit Clock initial time in seconds (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $nb_rounds Maximum number of rounds to play (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $starts_at Timestamp in milliseconds to start the tournament at a given date and time. By default, it starts 10 minutes after creation. (optional)
     * @param  int|null $round_interval How long to wait between each round, in seconds. Set to 99999999 to manually schedule each round from the tournament UI. If empty or -1, a sensible value is picked automatically. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant variant (optional)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard and the game cannot be rated. (optional)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $password Make the tournament private and restrict access with a password. (optional)
     * @param  string|null $forbidden_pairings Usernames of players that must not play together. Two usernames per line, separated by a space. (optional)
     * @param  string|null $manual_pairings Manual pairings for the next round. Two usernames per line, separated by a space. Example: &#x60;&#x60;&#x60; PlayerA PlayerB PlayerC PlayerD &#x60;&#x60;&#x60; To give a bye (1 point) to a player instead of a pairing, add a line like so: &#x60;&#x60;&#x60; PlayerE 1 &#x60;&#x60;&#x60; Missing players will be considered absent and get zero points. (optional)
     * @param  int|null $chat_for Who can read and write in the chat. - 0  &#x3D; No-one - 10 &#x3D; Only team leaders - 20 &#x3D; Only team members - 30 &#x3D; All Lichess players (optional, default to 20)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  bool|null $conditions_play_your_games Only let players join if they have played their last swiss game. If they failed to show up in a recent swiss event, they won&#39;t be able to enter yours. This results in a better swiss experience for the players who actually show up. (optional, default to false)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissNew'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\SwissTournament|\Lichess\Model\Error
     */
    public function apiSwissNew($team_id, $clock_limit, $clock_increment, $nb_rounds, $name = null, $starts_at = null, $round_interval = null, $variant = null, $position = null, $description = null, $rated = true, $password = null, $forbidden_pairings = null, $manual_pairings = null, $chat_for = 20, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_play_your_games = false, $conditions_allow_list = null, string $contentType = self::contentTypes['apiSwissNew'][0])
    {
        list($response) = $this->apiSwissNewWithHttpInfo($team_id, $clock_limit, $clock_increment, $nb_rounds, $name, $starts_at, $round_interval, $variant, $position, $description, $rated, $password, $forbidden_pairings, $manual_pairings, $chat_for, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_play_your_games, $conditions_allow_list, $contentType);
        return $response;
    }

    /**
     * Operation apiSwissNewWithHttpInfo
     *
     * Create a new Swiss tournament
     *
     * @param  string $team_id ID of the team (required)
     * @param  int $clock_limit Clock initial time in seconds (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $nb_rounds Maximum number of rounds to play (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $starts_at Timestamp in milliseconds to start the tournament at a given date and time. By default, it starts 10 minutes after creation. (optional)
     * @param  int|null $round_interval How long to wait between each round, in seconds. Set to 99999999 to manually schedule each round from the tournament UI. If empty or -1, a sensible value is picked automatically. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard and the game cannot be rated. (optional)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $password Make the tournament private and restrict access with a password. (optional)
     * @param  string|null $forbidden_pairings Usernames of players that must not play together. Two usernames per line, separated by a space. (optional)
     * @param  string|null $manual_pairings Manual pairings for the next round. Two usernames per line, separated by a space. Example: &#x60;&#x60;&#x60; PlayerA PlayerB PlayerC PlayerD &#x60;&#x60;&#x60; To give a bye (1 point) to a player instead of a pairing, add a line like so: &#x60;&#x60;&#x60; PlayerE 1 &#x60;&#x60;&#x60; Missing players will be considered absent and get zero points. (optional)
     * @param  int|null $chat_for Who can read and write in the chat. - 0  &#x3D; No-one - 10 &#x3D; Only team leaders - 20 &#x3D; Only team members - 30 &#x3D; All Lichess players (optional, default to 20)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  bool|null $conditions_play_your_games Only let players join if they have played their last swiss game. If they failed to show up in a recent swiss event, they won&#39;t be able to enter yours. This results in a better swiss experience for the players who actually show up. (optional, default to false)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissNew'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\SwissTournament|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiSwissNewWithHttpInfo($team_id, $clock_limit, $clock_increment, $nb_rounds, $name = null, $starts_at = null, $round_interval = null, $variant = null, $position = null, $description = null, $rated = true, $password = null, $forbidden_pairings = null, $manual_pairings = null, $chat_for = 20, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_play_your_games = false, $conditions_allow_list = null, string $contentType = self::contentTypes['apiSwissNew'][0])
    {
        $request = $this->apiSwissNewRequest($team_id, $clock_limit, $clock_increment, $nb_rounds, $name, $starts_at, $round_interval, $variant, $position, $description, $rated, $password, $forbidden_pairings, $manual_pairings, $chat_for, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_play_your_games, $conditions_allow_list, $contentType);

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
                        '\Lichess\Model\SwissTournament',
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
                '\Lichess\Model\SwissTournament',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\SwissTournament',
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
     * Operation apiSwissNewAsync
     *
     * Create a new Swiss tournament
     *
     * @param  string $team_id ID of the team (required)
     * @param  int $clock_limit Clock initial time in seconds (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $nb_rounds Maximum number of rounds to play (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $starts_at Timestamp in milliseconds to start the tournament at a given date and time. By default, it starts 10 minutes after creation. (optional)
     * @param  int|null $round_interval How long to wait between each round, in seconds. Set to 99999999 to manually schedule each round from the tournament UI. If empty or -1, a sensible value is picked automatically. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard and the game cannot be rated. (optional)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $password Make the tournament private and restrict access with a password. (optional)
     * @param  string|null $forbidden_pairings Usernames of players that must not play together. Two usernames per line, separated by a space. (optional)
     * @param  string|null $manual_pairings Manual pairings for the next round. Two usernames per line, separated by a space. Example: &#x60;&#x60;&#x60; PlayerA PlayerB PlayerC PlayerD &#x60;&#x60;&#x60; To give a bye (1 point) to a player instead of a pairing, add a line like so: &#x60;&#x60;&#x60; PlayerE 1 &#x60;&#x60;&#x60; Missing players will be considered absent and get zero points. (optional)
     * @param  int|null $chat_for Who can read and write in the chat. - 0  &#x3D; No-one - 10 &#x3D; Only team leaders - 20 &#x3D; Only team members - 30 &#x3D; All Lichess players (optional, default to 20)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  bool|null $conditions_play_your_games Only let players join if they have played their last swiss game. If they failed to show up in a recent swiss event, they won&#39;t be able to enter yours. This results in a better swiss experience for the players who actually show up. (optional, default to false)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissNew'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiSwissNewAsync($team_id, $clock_limit, $clock_increment, $nb_rounds, $name = null, $starts_at = null, $round_interval = null, $variant = null, $position = null, $description = null, $rated = true, $password = null, $forbidden_pairings = null, $manual_pairings = null, $chat_for = 20, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_play_your_games = false, $conditions_allow_list = null, string $contentType = self::contentTypes['apiSwissNew'][0])
    {
        return $this->apiSwissNewAsyncWithHttpInfo($team_id, $clock_limit, $clock_increment, $nb_rounds, $name, $starts_at, $round_interval, $variant, $position, $description, $rated, $password, $forbidden_pairings, $manual_pairings, $chat_for, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_play_your_games, $conditions_allow_list, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiSwissNewAsyncWithHttpInfo
     *
     * Create a new Swiss tournament
     *
     * @param  string $team_id ID of the team (required)
     * @param  int $clock_limit Clock initial time in seconds (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $nb_rounds Maximum number of rounds to play (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $starts_at Timestamp in milliseconds to start the tournament at a given date and time. By default, it starts 10 minutes after creation. (optional)
     * @param  int|null $round_interval How long to wait between each round, in seconds. Set to 99999999 to manually schedule each round from the tournament UI. If empty or -1, a sensible value is picked automatically. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard and the game cannot be rated. (optional)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $password Make the tournament private and restrict access with a password. (optional)
     * @param  string|null $forbidden_pairings Usernames of players that must not play together. Two usernames per line, separated by a space. (optional)
     * @param  string|null $manual_pairings Manual pairings for the next round. Two usernames per line, separated by a space. Example: &#x60;&#x60;&#x60; PlayerA PlayerB PlayerC PlayerD &#x60;&#x60;&#x60; To give a bye (1 point) to a player instead of a pairing, add a line like so: &#x60;&#x60;&#x60; PlayerE 1 &#x60;&#x60;&#x60; Missing players will be considered absent and get zero points. (optional)
     * @param  int|null $chat_for Who can read and write in the chat. - 0  &#x3D; No-one - 10 &#x3D; Only team leaders - 20 &#x3D; Only team members - 30 &#x3D; All Lichess players (optional, default to 20)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  bool|null $conditions_play_your_games Only let players join if they have played their last swiss game. If they failed to show up in a recent swiss event, they won&#39;t be able to enter yours. This results in a better swiss experience for the players who actually show up. (optional, default to false)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissNew'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiSwissNewAsyncWithHttpInfo($team_id, $clock_limit, $clock_increment, $nb_rounds, $name = null, $starts_at = null, $round_interval = null, $variant = null, $position = null, $description = null, $rated = true, $password = null, $forbidden_pairings = null, $manual_pairings = null, $chat_for = 20, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_play_your_games = false, $conditions_allow_list = null, string $contentType = self::contentTypes['apiSwissNew'][0])
    {
        $returnType = '\Lichess\Model\SwissTournament';
        $request = $this->apiSwissNewRequest($team_id, $clock_limit, $clock_increment, $nb_rounds, $name, $starts_at, $round_interval, $variant, $position, $description, $rated, $password, $forbidden_pairings, $manual_pairings, $chat_for, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_play_your_games, $conditions_allow_list, $contentType);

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
     * Create request for operation 'apiSwissNew'
     *
     * @param  string $team_id ID of the team (required)
     * @param  int $clock_limit Clock initial time in seconds (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $nb_rounds Maximum number of rounds to play (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $starts_at Timestamp in milliseconds to start the tournament at a given date and time. By default, it starts 10 minutes after creation. (optional)
     * @param  int|null $round_interval How long to wait between each round, in seconds. Set to 99999999 to manually schedule each round from the tournament UI. If empty or -1, a sensible value is picked automatically. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard and the game cannot be rated. (optional)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $password Make the tournament private and restrict access with a password. (optional)
     * @param  string|null $forbidden_pairings Usernames of players that must not play together. Two usernames per line, separated by a space. (optional)
     * @param  string|null $manual_pairings Manual pairings for the next round. Two usernames per line, separated by a space. Example: &#x60;&#x60;&#x60; PlayerA PlayerB PlayerC PlayerD &#x60;&#x60;&#x60; To give a bye (1 point) to a player instead of a pairing, add a line like so: &#x60;&#x60;&#x60; PlayerE 1 &#x60;&#x60;&#x60; Missing players will be considered absent and get zero points. (optional)
     * @param  int|null $chat_for Who can read and write in the chat. - 0  &#x3D; No-one - 10 &#x3D; Only team leaders - 20 &#x3D; Only team members - 30 &#x3D; All Lichess players (optional, default to 20)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  bool|null $conditions_play_your_games Only let players join if they have played their last swiss game. If they failed to show up in a recent swiss event, they won&#39;t be able to enter yours. This results in a better swiss experience for the players who actually show up. (optional, default to false)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissNew'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiSwissNewRequest($team_id, $clock_limit, $clock_increment, $nb_rounds, $name = null, $starts_at = null, $round_interval = null, $variant = null, $position = null, $description = null, $rated = true, $password = null, $forbidden_pairings = null, $manual_pairings = null, $chat_for = 20, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_play_your_games = false, $conditions_allow_list = null, string $contentType = self::contentTypes['apiSwissNew'][0])
    {

        // verify the required parameter 'team_id' is set
        if ($team_id === null || (is_array($team_id) && count($team_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $team_id when calling apiSwissNew'
            );
        }

        // verify the required parameter 'clock_limit' is set
        if ($clock_limit === null || (is_array($clock_limit) && count($clock_limit) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $clock_limit when calling apiSwissNew'
            );
        }

        // verify the required parameter 'clock_increment' is set
        if ($clock_increment === null || (is_array($clock_increment) && count($clock_increment) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $clock_increment when calling apiSwissNew'
            );
        }
        if ($clock_increment > 120) {
            throw new \InvalidArgumentException('invalid value for "$clock_increment" when calling TournamentsSwissApi.apiSwissNew, must be smaller than or equal to 120.');
        }
        if ($clock_increment < 0) {
            throw new \InvalidArgumentException('invalid value for "$clock_increment" when calling TournamentsSwissApi.apiSwissNew, must be bigger than or equal to 0.');
        }
        
        // verify the required parameter 'nb_rounds' is set
        if ($nb_rounds === null || (is_array($nb_rounds) && count($nb_rounds) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $nb_rounds when calling apiSwissNew'
            );
        }
        if ($nb_rounds > 100) {
            throw new \InvalidArgumentException('invalid value for "$nb_rounds" when calling TournamentsSwissApi.apiSwissNew, must be smaller than or equal to 100.');
        }
        if ($nb_rounds < 3) {
            throw new \InvalidArgumentException('invalid value for "$nb_rounds" when calling TournamentsSwissApi.apiSwissNew, must be bigger than or equal to 3.');
        }
        
        if ($name !== null && strlen($name) > 30) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling TournamentsSwissApi.apiSwissNew, must be smaller than or equal to 30.');
        }
        if ($name !== null && strlen($name) < 2) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling TournamentsSwissApi.apiSwissNew, must be bigger than or equal to 2.');
        }
        












        if ($conditions_nb_rated_game_nb !== null && $conditions_nb_rated_game_nb > 200) {
            throw new \InvalidArgumentException('invalid value for "$conditions_nb_rated_game_nb" when calling TournamentsSwissApi.apiSwissNew, must be smaller than or equal to 200.');
        }
        if ($conditions_nb_rated_game_nb !== null && $conditions_nb_rated_game_nb < 0) {
            throw new \InvalidArgumentException('invalid value for "$conditions_nb_rated_game_nb" when calling TournamentsSwissApi.apiSwissNew, must be bigger than or equal to 0.');
        }
        



        $resourcePath = '/api/swiss/new/{teamId}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($team_id !== null) {
            $resourcePath = str_replace(
                '{' . 'teamId' . '}',
                ObjectSerializer::toPathValue($team_id),
                $resourcePath
            );
        }

        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'name' => $name,
            'clock_limit' => $clock_limit,
            'clock_increment' => $clock_increment,
            'nb_rounds' => $nb_rounds,
            'starts_at' => $starts_at,
            'round_interval' => $round_interval,
            'variant' => $variant,
            'position' => $position,
            'description' => $description,
            'rated' => $rated,
            'password' => $password,
            'forbidden_pairings' => $forbidden_pairings,
            'manual_pairings' => $manual_pairings,
            'chat_for' => $chat_for,
            'conditions_min_rating_rating' => $conditions_min_rating_rating,
            'conditions_max_rating_rating' => $conditions_max_rating_rating,
            'conditions_nb_rated_game_nb' => $conditions_nb_rated_game_nb,
            'conditions_play_your_games' => $conditions_play_your_games,
            'conditions_allow_list' => $conditions_allow_list,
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
     * Operation apiSwissScheduleNextRound
     *
     * Manually schedule the next round
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $date Timestamp in milliseconds to start the next round at a given date and time. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissScheduleNextRound'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return void
     */
    public function apiSwissScheduleNextRound($id, $date = null, string $contentType = self::contentTypes['apiSwissScheduleNextRound'][0])
    {
        $this->apiSwissScheduleNextRoundWithHttpInfo($id, $date, $contentType);
    }

    /**
     * Operation apiSwissScheduleNextRoundWithHttpInfo
     *
     * Manually schedule the next round
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $date Timestamp in milliseconds to start the next round at a given date and time. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissScheduleNextRound'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of null, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiSwissScheduleNextRoundWithHttpInfo($id, $date = null, string $contentType = self::contentTypes['apiSwissScheduleNextRound'][0])
    {
        $request = $this->apiSwissScheduleNextRoundRequest($id, $date, $contentType);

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


            return [null, $statusCode, $response->getHeaders()];
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\Error',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\SwissUnauthorisedEdit',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiSwissScheduleNextRoundAsync
     *
     * Manually schedule the next round
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $date Timestamp in milliseconds to start the next round at a given date and time. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissScheduleNextRound'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiSwissScheduleNextRoundAsync($id, $date = null, string $contentType = self::contentTypes['apiSwissScheduleNextRound'][0])
    {
        return $this->apiSwissScheduleNextRoundAsyncWithHttpInfo($id, $date, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiSwissScheduleNextRoundAsyncWithHttpInfo
     *
     * Manually schedule the next round
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $date Timestamp in milliseconds to start the next round at a given date and time. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissScheduleNextRound'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiSwissScheduleNextRoundAsyncWithHttpInfo($id, $date = null, string $contentType = self::contentTypes['apiSwissScheduleNextRound'][0])
    {
        $returnType = '';
        $request = $this->apiSwissScheduleNextRoundRequest($id, $date, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    return [null, $response->getStatusCode(), $response->getHeaders()];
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
     * Create request for operation 'apiSwissScheduleNextRound'
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $date Timestamp in milliseconds to start the next round at a given date and time. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissScheduleNextRound'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiSwissScheduleNextRoundRequest($id, $date = null, string $contentType = self::contentTypes['apiSwissScheduleNextRound'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiSwissScheduleNextRound'
            );
        }



        $resourcePath = '/api/swiss/{id}/schedule-next-round';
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
            'date' => $date,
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
     * Operation apiSwissTerminate
     *
     * Terminate a Swiss tournament
     *
     * @param  string $id The Swiss tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissTerminate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok|\Lichess\Model\Error
     */
    public function apiSwissTerminate($id, string $contentType = self::contentTypes['apiSwissTerminate'][0])
    {
        list($response) = $this->apiSwissTerminateWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation apiSwissTerminateWithHttpInfo
     *
     * Terminate a Swiss tournament
     *
     * @param  string $id The Swiss tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissTerminate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiSwissTerminateWithHttpInfo($id, string $contentType = self::contentTypes['apiSwissTerminate'][0])
    {
        $request = $this->apiSwissTerminateRequest($id, $contentType);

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
     * Operation apiSwissTerminateAsync
     *
     * Terminate a Swiss tournament
     *
     * @param  string $id The Swiss tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissTerminate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiSwissTerminateAsync($id, string $contentType = self::contentTypes['apiSwissTerminate'][0])
    {
        return $this->apiSwissTerminateAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiSwissTerminateAsyncWithHttpInfo
     *
     * Terminate a Swiss tournament
     *
     * @param  string $id The Swiss tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissTerminate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiSwissTerminateAsyncWithHttpInfo($id, string $contentType = self::contentTypes['apiSwissTerminate'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->apiSwissTerminateRequest($id, $contentType);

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
     * Create request for operation 'apiSwissTerminate'
     *
     * @param  string $id The Swiss tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissTerminate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiSwissTerminateRequest($id, string $contentType = self::contentTypes['apiSwissTerminate'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiSwissTerminate'
            );
        }


        $resourcePath = '/api/swiss/{id}/terminate';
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
     * Operation apiSwissUpdate
     *
     * Update a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int $clock_limit Clock initial time in seconds (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $nb_rounds Maximum number of rounds to play (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $starts_at Timestamp in milliseconds to start the tournament at a given date and time. By default, it starts 10 minutes after creation. (optional)
     * @param  int|null $round_interval How long to wait between each round, in seconds. Set to 99999999 to manually schedule each round from the tournament UI, or [with the API](#tag/Swiss-tournaments/operation/apiSwissScheduleNextRound). If empty or -1, a sensible value is picked automatically. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant variant (optional)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard and the game cannot be rated. (optional)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $password Make the tournament private and restrict access with a password. (optional)
     * @param  string|null $forbidden_pairings Usernames of players that must not play together. Two usernames per line, separated by a space. (optional)
     * @param  string|null $manual_pairings Manual pairings for the next round. Two usernames per line, separated by a space. Present players without a valid pairing will be given a bye, which is worth 1 point. Forfeited players will get 0 points. (optional)
     * @param  int|null $chat_for Who can read and write in the chat. - 0  &#x3D; No-one - 10 &#x3D; Only team leaders - 20 &#x3D; Only team members - 30 &#x3D; All Lichess players (optional, default to 20)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  bool|null $conditions_play_your_games Only let players join if they have played their last swiss game. If they failed to show up in a recent swiss event, they won&#39;t be able to enter yours. This results in a better swiss experience for the players who actually show up. (optional, default to false)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissUpdate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\SwissTournament|\Lichess\Model\Error|\Lichess\Model\SwissUnauthorisedEdit
     */
    public function apiSwissUpdate($id, $clock_limit, $clock_increment, $nb_rounds, $name = null, $starts_at = null, $round_interval = null, $variant = null, $position = null, $description = null, $rated = true, $password = null, $forbidden_pairings = null, $manual_pairings = null, $chat_for = 20, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_play_your_games = false, $conditions_allow_list = null, string $contentType = self::contentTypes['apiSwissUpdate'][0])
    {
        list($response) = $this->apiSwissUpdateWithHttpInfo($id, $clock_limit, $clock_increment, $nb_rounds, $name, $starts_at, $round_interval, $variant, $position, $description, $rated, $password, $forbidden_pairings, $manual_pairings, $chat_for, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_play_your_games, $conditions_allow_list, $contentType);
        return $response;
    }

    /**
     * Operation apiSwissUpdateWithHttpInfo
     *
     * Update a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int $clock_limit Clock initial time in seconds (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $nb_rounds Maximum number of rounds to play (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $starts_at Timestamp in milliseconds to start the tournament at a given date and time. By default, it starts 10 minutes after creation. (optional)
     * @param  int|null $round_interval How long to wait between each round, in seconds. Set to 99999999 to manually schedule each round from the tournament UI, or [with the API](#tag/Swiss-tournaments/operation/apiSwissScheduleNextRound). If empty or -1, a sensible value is picked automatically. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard and the game cannot be rated. (optional)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $password Make the tournament private and restrict access with a password. (optional)
     * @param  string|null $forbidden_pairings Usernames of players that must not play together. Two usernames per line, separated by a space. (optional)
     * @param  string|null $manual_pairings Manual pairings for the next round. Two usernames per line, separated by a space. Present players without a valid pairing will be given a bye, which is worth 1 point. Forfeited players will get 0 points. (optional)
     * @param  int|null $chat_for Who can read and write in the chat. - 0  &#x3D; No-one - 10 &#x3D; Only team leaders - 20 &#x3D; Only team members - 30 &#x3D; All Lichess players (optional, default to 20)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  bool|null $conditions_play_your_games Only let players join if they have played their last swiss game. If they failed to show up in a recent swiss event, they won&#39;t be able to enter yours. This results in a better swiss experience for the players who actually show up. (optional, default to false)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissUpdate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\SwissTournament|\Lichess\Model\Error|\Lichess\Model\SwissUnauthorisedEdit, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiSwissUpdateWithHttpInfo($id, $clock_limit, $clock_increment, $nb_rounds, $name = null, $starts_at = null, $round_interval = null, $variant = null, $position = null, $description = null, $rated = true, $password = null, $forbidden_pairings = null, $manual_pairings = null, $chat_for = 20, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_play_your_games = false, $conditions_allow_list = null, string $contentType = self::contentTypes['apiSwissUpdate'][0])
    {
        $request = $this->apiSwissUpdateRequest($id, $clock_limit, $clock_increment, $nb_rounds, $name, $starts_at, $round_interval, $variant, $position, $description, $rated, $password, $forbidden_pairings, $manual_pairings, $chat_for, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_play_your_games, $conditions_allow_list, $contentType);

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
                        '\Lichess\Model\SwissTournament',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\Error',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\SwissUnauthorisedEdit',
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
                '\Lichess\Model\SwissTournament',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\SwissTournament',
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
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\SwissUnauthorisedEdit',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiSwissUpdateAsync
     *
     * Update a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int $clock_limit Clock initial time in seconds (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $nb_rounds Maximum number of rounds to play (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $starts_at Timestamp in milliseconds to start the tournament at a given date and time. By default, it starts 10 minutes after creation. (optional)
     * @param  int|null $round_interval How long to wait between each round, in seconds. Set to 99999999 to manually schedule each round from the tournament UI, or [with the API](#tag/Swiss-tournaments/operation/apiSwissScheduleNextRound). If empty or -1, a sensible value is picked automatically. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard and the game cannot be rated. (optional)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $password Make the tournament private and restrict access with a password. (optional)
     * @param  string|null $forbidden_pairings Usernames of players that must not play together. Two usernames per line, separated by a space. (optional)
     * @param  string|null $manual_pairings Manual pairings for the next round. Two usernames per line, separated by a space. Present players without a valid pairing will be given a bye, which is worth 1 point. Forfeited players will get 0 points. (optional)
     * @param  int|null $chat_for Who can read and write in the chat. - 0  &#x3D; No-one - 10 &#x3D; Only team leaders - 20 &#x3D; Only team members - 30 &#x3D; All Lichess players (optional, default to 20)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  bool|null $conditions_play_your_games Only let players join if they have played their last swiss game. If they failed to show up in a recent swiss event, they won&#39;t be able to enter yours. This results in a better swiss experience for the players who actually show up. (optional, default to false)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissUpdate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiSwissUpdateAsync($id, $clock_limit, $clock_increment, $nb_rounds, $name = null, $starts_at = null, $round_interval = null, $variant = null, $position = null, $description = null, $rated = true, $password = null, $forbidden_pairings = null, $manual_pairings = null, $chat_for = 20, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_play_your_games = false, $conditions_allow_list = null, string $contentType = self::contentTypes['apiSwissUpdate'][0])
    {
        return $this->apiSwissUpdateAsyncWithHttpInfo($id, $clock_limit, $clock_increment, $nb_rounds, $name, $starts_at, $round_interval, $variant, $position, $description, $rated, $password, $forbidden_pairings, $manual_pairings, $chat_for, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_play_your_games, $conditions_allow_list, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiSwissUpdateAsyncWithHttpInfo
     *
     * Update a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int $clock_limit Clock initial time in seconds (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $nb_rounds Maximum number of rounds to play (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $starts_at Timestamp in milliseconds to start the tournament at a given date and time. By default, it starts 10 minutes after creation. (optional)
     * @param  int|null $round_interval How long to wait between each round, in seconds. Set to 99999999 to manually schedule each round from the tournament UI, or [with the API](#tag/Swiss-tournaments/operation/apiSwissScheduleNextRound). If empty or -1, a sensible value is picked automatically. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard and the game cannot be rated. (optional)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $password Make the tournament private and restrict access with a password. (optional)
     * @param  string|null $forbidden_pairings Usernames of players that must not play together. Two usernames per line, separated by a space. (optional)
     * @param  string|null $manual_pairings Manual pairings for the next round. Two usernames per line, separated by a space. Present players without a valid pairing will be given a bye, which is worth 1 point. Forfeited players will get 0 points. (optional)
     * @param  int|null $chat_for Who can read and write in the chat. - 0  &#x3D; No-one - 10 &#x3D; Only team leaders - 20 &#x3D; Only team members - 30 &#x3D; All Lichess players (optional, default to 20)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  bool|null $conditions_play_your_games Only let players join if they have played their last swiss game. If they failed to show up in a recent swiss event, they won&#39;t be able to enter yours. This results in a better swiss experience for the players who actually show up. (optional, default to false)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissUpdate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiSwissUpdateAsyncWithHttpInfo($id, $clock_limit, $clock_increment, $nb_rounds, $name = null, $starts_at = null, $round_interval = null, $variant = null, $position = null, $description = null, $rated = true, $password = null, $forbidden_pairings = null, $manual_pairings = null, $chat_for = 20, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_play_your_games = false, $conditions_allow_list = null, string $contentType = self::contentTypes['apiSwissUpdate'][0])
    {
        $returnType = '\Lichess\Model\SwissTournament';
        $request = $this->apiSwissUpdateRequest($id, $clock_limit, $clock_increment, $nb_rounds, $name, $starts_at, $round_interval, $variant, $position, $description, $rated, $password, $forbidden_pairings, $manual_pairings, $chat_for, $conditions_min_rating_rating, $conditions_max_rating_rating, $conditions_nb_rated_game_nb, $conditions_play_your_games, $conditions_allow_list, $contentType);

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
     * Create request for operation 'apiSwissUpdate'
     *
     * @param  string $id The tournament ID. (required)
     * @param  int $clock_limit Clock initial time in seconds (required)
     * @param  int $clock_increment Clock increment in seconds (required)
     * @param  int $nb_rounds Maximum number of rounds to play (required)
     * @param  string|null $name The tournament name. Leave empty to get a random Grandmaster name (optional)
     * @param  int|null $starts_at Timestamp in milliseconds to start the tournament at a given date and time. By default, it starts 10 minutes after creation. (optional)
     * @param  int|null $round_interval How long to wait between each round, in seconds. Set to 99999999 to manually schedule each round from the tournament UI, or [with the API](#tag/Swiss-tournaments/operation/apiSwissScheduleNextRound). If empty or -1, a sensible value is picked automatically. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $position Custom initial position (in X-FEN). Variant must be standard and the game cannot be rated. (optional)
     * @param  string|null $description Anything you want to tell players about the tournament (optional)
     * @param  bool|null $rated Games are rated and impact players ratings (optional, default to true)
     * @param  string|null $password Make the tournament private and restrict access with a password. (optional)
     * @param  string|null $forbidden_pairings Usernames of players that must not play together. Two usernames per line, separated by a space. (optional)
     * @param  string|null $manual_pairings Manual pairings for the next round. Two usernames per line, separated by a space. Present players without a valid pairing will be given a bye, which is worth 1 point. Forfeited players will get 0 points. (optional)
     * @param  int|null $chat_for Who can read and write in the chat. - 0  &#x3D; No-one - 10 &#x3D; Only team leaders - 20 &#x3D; Only team members - 30 &#x3D; All Lichess players (optional, default to 20)
     * @param  int|null $conditions_min_rating_rating Minimum rating to join. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_max_rating_rating Maximum rating to join. Based on best rating reached in the last 7 days. Leave empty to let everyone join the tournament. (optional)
     * @param  int|null $conditions_nb_rated_game_nb Minimum number of rated games required to join. (optional)
     * @param  bool|null $conditions_play_your_games Only let players join if they have played their last swiss game. If they failed to show up in a recent swiss event, they won&#39;t be able to enter yours. This results in a better swiss experience for the players who actually show up. (optional, default to false)
     * @param  string|null $conditions_allow_list Predefined list of usernames that are allowed to join, separated by commas. If this list is non-empty, then usernames absent from this list will be forbidden to join. Adding &#x60;%titled&#x60; to the list additionally allows any titled player to join. Example: &#x60;thibault,german11,%titled&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissUpdate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiSwissUpdateRequest($id, $clock_limit, $clock_increment, $nb_rounds, $name = null, $starts_at = null, $round_interval = null, $variant = null, $position = null, $description = null, $rated = true, $password = null, $forbidden_pairings = null, $manual_pairings = null, $chat_for = 20, $conditions_min_rating_rating = null, $conditions_max_rating_rating = null, $conditions_nb_rated_game_nb = null, $conditions_play_your_games = false, $conditions_allow_list = null, string $contentType = self::contentTypes['apiSwissUpdate'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiSwissUpdate'
            );
        }

        // verify the required parameter 'clock_limit' is set
        if ($clock_limit === null || (is_array($clock_limit) && count($clock_limit) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $clock_limit when calling apiSwissUpdate'
            );
        }

        // verify the required parameter 'clock_increment' is set
        if ($clock_increment === null || (is_array($clock_increment) && count($clock_increment) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $clock_increment when calling apiSwissUpdate'
            );
        }
        if ($clock_increment > 120) {
            throw new \InvalidArgumentException('invalid value for "$clock_increment" when calling TournamentsSwissApi.apiSwissUpdate, must be smaller than or equal to 120.');
        }
        if ($clock_increment < 0) {
            throw new \InvalidArgumentException('invalid value for "$clock_increment" when calling TournamentsSwissApi.apiSwissUpdate, must be bigger than or equal to 0.');
        }
        
        // verify the required parameter 'nb_rounds' is set
        if ($nb_rounds === null || (is_array($nb_rounds) && count($nb_rounds) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $nb_rounds when calling apiSwissUpdate'
            );
        }
        if ($nb_rounds > 100) {
            throw new \InvalidArgumentException('invalid value for "$nb_rounds" when calling TournamentsSwissApi.apiSwissUpdate, must be smaller than or equal to 100.');
        }
        if ($nb_rounds < 3) {
            throw new \InvalidArgumentException('invalid value for "$nb_rounds" when calling TournamentsSwissApi.apiSwissUpdate, must be bigger than or equal to 3.');
        }
        
        if ($name !== null && strlen($name) > 30) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling TournamentsSwissApi.apiSwissUpdate, must be smaller than or equal to 30.');
        }
        if ($name !== null && strlen($name) < 2) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling TournamentsSwissApi.apiSwissUpdate, must be bigger than or equal to 2.');
        }
        












        if ($conditions_nb_rated_game_nb !== null && $conditions_nb_rated_game_nb > 200) {
            throw new \InvalidArgumentException('invalid value for "$conditions_nb_rated_game_nb" when calling TournamentsSwissApi.apiSwissUpdate, must be smaller than or equal to 200.');
        }
        if ($conditions_nb_rated_game_nb !== null && $conditions_nb_rated_game_nb < 0) {
            throw new \InvalidArgumentException('invalid value for "$conditions_nb_rated_game_nb" when calling TournamentsSwissApi.apiSwissUpdate, must be bigger than or equal to 0.');
        }
        



        $resourcePath = '/api/swiss/{id}/edit';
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
            'clock_limit' => $clock_limit,
            'clock_increment' => $clock_increment,
            'nb_rounds' => $nb_rounds,
            'starts_at' => $starts_at,
            'round_interval' => $round_interval,
            'variant' => $variant,
            'position' => $position,
            'description' => $description,
            'rated' => $rated,
            'password' => $password,
            'forbidden_pairings' => $forbidden_pairings,
            'manual_pairings' => $manual_pairings,
            'chat_for' => $chat_for,
            'conditions_min_rating_rating' => $conditions_min_rating_rating,
            'conditions_max_rating_rating' => $conditions_max_rating_rating,
            'conditions_nb_rated_game_nb' => $conditions_nb_rated_game_nb,
            'conditions_play_your_games' => $conditions_play_your_games,
            'conditions_allow_list' => $conditions_allow_list,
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
     * Operation apiSwissWithdraw
     *
     * Pause or leave a swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissWithdraw'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok
     */
    public function apiSwissWithdraw($id, string $contentType = self::contentTypes['apiSwissWithdraw'][0])
    {
        list($response) = $this->apiSwissWithdrawWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation apiSwissWithdrawWithHttpInfo
     *
     * Pause or leave a swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissWithdraw'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiSwissWithdrawWithHttpInfo($id, string $contentType = self::contentTypes['apiSwissWithdraw'][0])
    {
        $request = $this->apiSwissWithdrawRequest($id, $contentType);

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
     * Operation apiSwissWithdrawAsync
     *
     * Pause or leave a swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissWithdraw'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiSwissWithdrawAsync($id, string $contentType = self::contentTypes['apiSwissWithdraw'][0])
    {
        return $this->apiSwissWithdrawAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiSwissWithdrawAsyncWithHttpInfo
     *
     * Pause or leave a swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissWithdraw'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiSwissWithdrawAsyncWithHttpInfo($id, string $contentType = self::contentTypes['apiSwissWithdraw'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->apiSwissWithdrawRequest($id, $contentType);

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
     * Create request for operation 'apiSwissWithdraw'
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiSwissWithdraw'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiSwissWithdrawRequest($id, string $contentType = self::contentTypes['apiSwissWithdraw'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiSwissWithdraw'
            );
        }


        $resourcePath = '/api/swiss/{id}/withdraw';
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
     * Operation apiTeamSwiss
     *
     * Get team swiss tournaments
     *
     * @param  string $team_id team_id (required)
     * @param  int|null $max How many tournaments to download. (optional, default to 100)
     * @param  \Lichess\Model\SwissStatus|null $status [Filter] Only swiss tournaments in this current state. (optional)
     * @param  string|null $created_by [Filter] Only swiss tournaments created by a given user. (optional)
     * @param  string|null $name [Filter] Only swiss tournaments with a given name. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTeamSwiss'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\SwissTournament
     */
    public function apiTeamSwiss($team_id, $max = 100, $status = null, $created_by = null, $name = null, string $contentType = self::contentTypes['apiTeamSwiss'][0])
    {
        list($response) = $this->apiTeamSwissWithHttpInfo($team_id, $max, $status, $created_by, $name, $contentType);
        return $response;
    }

    /**
     * Operation apiTeamSwissWithHttpInfo
     *
     * Get team swiss tournaments
     *
     * @param  string $team_id (required)
     * @param  int|null $max How many tournaments to download. (optional, default to 100)
     * @param  \Lichess\Model\SwissStatus|null $status [Filter] Only swiss tournaments in this current state. (optional)
     * @param  string|null $created_by [Filter] Only swiss tournaments created by a given user. (optional)
     * @param  string|null $name [Filter] Only swiss tournaments with a given name. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTeamSwiss'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\SwissTournament, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiTeamSwissWithHttpInfo($team_id, $max = 100, $status = null, $created_by = null, $name = null, string $contentType = self::contentTypes['apiTeamSwiss'][0])
    {
        $request = $this->apiTeamSwissRequest($team_id, $max, $status, $created_by, $name, $contentType);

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
                        '\Lichess\Model\SwissTournament',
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
                '\Lichess\Model\SwissTournament',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\SwissTournament',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiTeamSwissAsync
     *
     * Get team swiss tournaments
     *
     * @param  string $team_id (required)
     * @param  int|null $max How many tournaments to download. (optional, default to 100)
     * @param  \Lichess\Model\SwissStatus|null $status [Filter] Only swiss tournaments in this current state. (optional)
     * @param  string|null $created_by [Filter] Only swiss tournaments created by a given user. (optional)
     * @param  string|null $name [Filter] Only swiss tournaments with a given name. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTeamSwiss'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTeamSwissAsync($team_id, $max = 100, $status = null, $created_by = null, $name = null, string $contentType = self::contentTypes['apiTeamSwiss'][0])
    {
        return $this->apiTeamSwissAsyncWithHttpInfo($team_id, $max, $status, $created_by, $name, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiTeamSwissAsyncWithHttpInfo
     *
     * Get team swiss tournaments
     *
     * @param  string $team_id (required)
     * @param  int|null $max How many tournaments to download. (optional, default to 100)
     * @param  \Lichess\Model\SwissStatus|null $status [Filter] Only swiss tournaments in this current state. (optional)
     * @param  string|null $created_by [Filter] Only swiss tournaments created by a given user. (optional)
     * @param  string|null $name [Filter] Only swiss tournaments with a given name. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTeamSwiss'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTeamSwissAsyncWithHttpInfo($team_id, $max = 100, $status = null, $created_by = null, $name = null, string $contentType = self::contentTypes['apiTeamSwiss'][0])
    {
        $returnType = '\Lichess\Model\SwissTournament';
        $request = $this->apiTeamSwissRequest($team_id, $max, $status, $created_by, $name, $contentType);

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
     * Create request for operation 'apiTeamSwiss'
     *
     * @param  string $team_id (required)
     * @param  int|null $max How many tournaments to download. (optional, default to 100)
     * @param  \Lichess\Model\SwissStatus|null $status [Filter] Only swiss tournaments in this current state. (optional)
     * @param  string|null $created_by [Filter] Only swiss tournaments created by a given user. (optional)
     * @param  string|null $name [Filter] Only swiss tournaments with a given name. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTeamSwiss'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiTeamSwissRequest($team_id, $max = 100, $status = null, $created_by = null, $name = null, string $contentType = self::contentTypes['apiTeamSwiss'][0])
    {

        // verify the required parameter 'team_id' is set
        if ($team_id === null || (is_array($team_id) && count($team_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $team_id when calling apiTeamSwiss'
            );
        }

        if ($max !== null && $max < 1) {
            throw new \InvalidArgumentException('invalid value for "$max" when calling TournamentsSwissApi.apiTeamSwiss, must be bigger than or equal to 1.');
        }
        




        $resourcePath = '/api/team/{teamId}/swiss';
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
            'SwissStatus', // openApiType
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
     * Operation gamesBySwiss
     *
     * Export games of a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  string|null $player Only the games played by a given player (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesBySwiss'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function gamesBySwiss($id, $accept = 'application/x-chess-pgn', $player = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, string $contentType = self::contentTypes['gamesBySwiss'][0])
    {
        list($response) = $this->gamesBySwissWithHttpInfo($id, $accept, $player, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $contentType);
        return $response;
    }

    /**
     * Operation gamesBySwissWithHttpInfo
     *
     * Export games of a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  string|null $player Only the games played by a given player (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesBySwiss'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function gamesBySwissWithHttpInfo($id, $accept = 'application/x-chess-pgn', $player = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, string $contentType = self::contentTypes['gamesBySwiss'][0])
    {
        $request = $this->gamesBySwissRequest($id, $accept, $player, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $contentType);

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
     * Operation gamesBySwissAsync
     *
     * Export games of a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  string|null $player Only the games played by a given player (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesBySwiss'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gamesBySwissAsync($id, $accept = 'application/x-chess-pgn', $player = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, string $contentType = self::contentTypes['gamesBySwiss'][0])
    {
        return $this->gamesBySwissAsyncWithHttpInfo($id, $accept, $player, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation gamesBySwissAsyncWithHttpInfo
     *
     * Export games of a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  string|null $player Only the games played by a given player (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesBySwiss'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function gamesBySwissAsyncWithHttpInfo($id, $accept = 'application/x-chess-pgn', $player = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, string $contentType = self::contentTypes['gamesBySwiss'][0])
    {
        $returnType = 'string';
        $request = $this->gamesBySwissRequest($id, $accept, $player, $moves, $pgn_in_json, $tags, $clocks, $evals, $accuracy, $opening, $division, $contentType);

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
     * Create request for operation 'gamesBySwiss'
     *
     * @param  string $id The tournament ID. (required)
     * @param  string|null $accept Specify the desired response format. Use &#x60;application/x-chess-pgn&#x60; to get the games in PGN format. Use &#x60;application/x-ndjson&#x60; to get the games in ndjson format. [Read about ndjson here](#description/streaming-with-nd-json) and how you can parse it in Javascript. (optional, default to 'application/x-chess-pgn')
     * @param  string|null $player Only the games played by a given player (optional)
     * @param  bool|null $moves Include the PGN moves. (optional, default to true)
     * @param  bool|null $pgn_in_json Include the full PGN within the JSON response, in a &#x60;pgn&#x60; field. (optional, default to false)
     * @param  bool|null $tags Include the PGN tags. (optional, default to true)
     * @param  bool|null $clocks Include clock status when available. Either as PGN comments: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; Or in a &#x60;clocks&#x60; JSON field, as centisecond integers, depending on the response type. (optional, default to false)
     * @param  bool|null $evals Include analysis evaluations and comments, when available. Either as PGN comments: &#x60;12. Bxf6 { [%eval 0.23] } a3 { [%eval -1.09] }&#x60; Or in an &#x60;analysis&#x60; JSON field, depending on the response type. (optional, default to false)
     * @param  bool|null $accuracy Include [accuracy percent](https://lichess.org/page/accuracy) of each player, when available. Only available in JSON. (optional, default to false)
     * @param  bool|null $opening Include the opening name. Example: &#x60;[Opening \&quot;King&#39;s Gambit Accepted, King&#39;s Knight Gambit\&quot;]&#x60; (optional, default to false)
     * @param  bool|null $division Plies which mark the beginning of the middlegame and endgame. Only available in JSON (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['gamesBySwiss'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function gamesBySwissRequest($id, $accept = 'application/x-chess-pgn', $player = null, $moves = true, $pgn_in_json = false, $tags = true, $clocks = false, $evals = false, $accuracy = false, $opening = false, $division = false, string $contentType = self::contentTypes['gamesBySwiss'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling gamesBySwiss'
            );
        }












        $resourcePath = '/api/swiss/{id}/games';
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
     * Operation resultsBySwiss
     *
     * Get results of a swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $nb Max number of players to fetch (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['resultsBySwiss'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ResultsBySwiss200Response
     */
    public function resultsBySwiss($id, $nb = null, string $contentType = self::contentTypes['resultsBySwiss'][0])
    {
        list($response) = $this->resultsBySwissWithHttpInfo($id, $nb, $contentType);
        return $response;
    }

    /**
     * Operation resultsBySwissWithHttpInfo
     *
     * Get results of a swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $nb Max number of players to fetch (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['resultsBySwiss'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ResultsBySwiss200Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function resultsBySwissWithHttpInfo($id, $nb = null, string $contentType = self::contentTypes['resultsBySwiss'][0])
    {
        $request = $this->resultsBySwissRequest($id, $nb, $contentType);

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
                        '\Lichess\Model\ResultsBySwiss200Response',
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
                '\Lichess\Model\ResultsBySwiss200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ResultsBySwiss200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation resultsBySwissAsync
     *
     * Get results of a swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $nb Max number of players to fetch (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['resultsBySwiss'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function resultsBySwissAsync($id, $nb = null, string $contentType = self::contentTypes['resultsBySwiss'][0])
    {
        return $this->resultsBySwissAsyncWithHttpInfo($id, $nb, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation resultsBySwissAsyncWithHttpInfo
     *
     * Get results of a swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $nb Max number of players to fetch (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['resultsBySwiss'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function resultsBySwissAsyncWithHttpInfo($id, $nb = null, string $contentType = self::contentTypes['resultsBySwiss'][0])
    {
        $returnType = '\Lichess\Model\ResultsBySwiss200Response';
        $request = $this->resultsBySwissRequest($id, $nb, $contentType);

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
     * Create request for operation 'resultsBySwiss'
     *
     * @param  string $id The tournament ID. (required)
     * @param  int|null $nb Max number of players to fetch (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['resultsBySwiss'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function resultsBySwissRequest($id, $nb = null, string $contentType = self::contentTypes['resultsBySwiss'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling resultsBySwiss'
            );
        }

        if ($nb !== null && $nb < 1) {
            throw new \InvalidArgumentException('invalid value for "$nb" when calling TournamentsSwissApi.resultsBySwiss, must be bigger than or equal to 1.');
        }
        

        $resourcePath = '/api/swiss/{id}/results';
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
     * Operation swiss
     *
     * Get info about a Swiss tournament
     *
     * @param  string $id The Swiss tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['swiss'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\SwissTournament
     */
    public function swiss($id, string $contentType = self::contentTypes['swiss'][0])
    {
        list($response) = $this->swissWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation swissWithHttpInfo
     *
     * Get info about a Swiss tournament
     *
     * @param  string $id The Swiss tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['swiss'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\SwissTournament, HTTP status code, HTTP response headers (array of strings)
     */
    public function swissWithHttpInfo($id, string $contentType = self::contentTypes['swiss'][0])
    {
        $request = $this->swissRequest($id, $contentType);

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
                        '\Lichess\Model\SwissTournament',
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
                '\Lichess\Model\SwissTournament',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\SwissTournament',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation swissAsync
     *
     * Get info about a Swiss tournament
     *
     * @param  string $id The Swiss tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['swiss'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function swissAsync($id, string $contentType = self::contentTypes['swiss'][0])
    {
        return $this->swissAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation swissAsyncWithHttpInfo
     *
     * Get info about a Swiss tournament
     *
     * @param  string $id The Swiss tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['swiss'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function swissAsyncWithHttpInfo($id, string $contentType = self::contentTypes['swiss'][0])
    {
        $returnType = '\Lichess\Model\SwissTournament';
        $request = $this->swissRequest($id, $contentType);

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
     * Create request for operation 'swiss'
     *
     * @param  string $id The Swiss tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['swiss'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function swissRequest($id, string $contentType = self::contentTypes['swiss'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling swiss'
            );
        }


        $resourcePath = '/api/swiss/{id}';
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
     * Operation swissTrf
     *
     * Export TRF of a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['swissTrf'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function swissTrf($id, string $contentType = self::contentTypes['swissTrf'][0])
    {
        list($response) = $this->swissTrfWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation swissTrfWithHttpInfo
     *
     * Export TRF of a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['swissTrf'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function swissTrfWithHttpInfo($id, string $contentType = self::contentTypes['swissTrf'][0])
    {
        $request = $this->swissTrfRequest($id, $contentType);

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
     * Operation swissTrfAsync
     *
     * Export TRF of a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['swissTrf'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function swissTrfAsync($id, string $contentType = self::contentTypes['swissTrf'][0])
    {
        return $this->swissTrfAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation swissTrfAsyncWithHttpInfo
     *
     * Export TRF of a Swiss tournament
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['swissTrf'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function swissTrfAsyncWithHttpInfo($id, string $contentType = self::contentTypes['swissTrf'][0])
    {
        $returnType = 'string';
        $request = $this->swissTrfRequest($id, $contentType);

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
     * Create request for operation 'swissTrf'
     *
     * @param  string $id The tournament ID. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['swissTrf'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function swissTrfRequest($id, string $contentType = self::contentTypes['swissTrf'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling swissTrf'
            );
        }


        $resourcePath = '/swiss/{id}.trf';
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
            ['text/plain', ],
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
