<?php
/**
 * ChallengesApi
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
 * ChallengesApi Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class ChallengesApi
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
        'adminChallengeTokens' => [
            'application/x-www-form-urlencoded',
        ],
        'challengeAccept' => [
            'application/json',
        ],
        'challengeAi' => [
            'application/x-www-form-urlencoded',
        ],
        'challengeCancel' => [
            'application/json',
        ],
        'challengeCreate' => [
            'application/x-www-form-urlencoded',
        ],
        'challengeDecline' => [
            'application/x-www-form-urlencoded',
        ],
        'challengeList' => [
            'application/json',
        ],
        'challengeOpen' => [
            'application/x-www-form-urlencoded',
        ],
        'challengeShow' => [
            'application/json',
        ],
        'challengeStartClocks' => [
            'application/json',
        ],
        'roundAddTime' => [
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
     * Operation adminChallengeTokens
     *
     * Admin challenge tokens
     *
     * @param  string $users Usernames separated with commas (required)
     * @param  string $description User visible description of the token (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['adminChallengeTokens'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array<string,string>|\Lichess\Model\Error
     */
    public function adminChallengeTokens($users, $description, string $contentType = self::contentTypes['adminChallengeTokens'][0])
    {
        list($response) = $this->adminChallengeTokensWithHttpInfo($users, $description, $contentType);
        return $response;
    }

    /**
     * Operation adminChallengeTokensWithHttpInfo
     *
     * Admin challenge tokens
     *
     * @param  string $users Usernames separated with commas (required)
     * @param  string $description User visible description of the token (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['adminChallengeTokens'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of array<string,string>|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function adminChallengeTokensWithHttpInfo($users, $description, string $contentType = self::contentTypes['adminChallengeTokens'][0])
    {
        $request = $this->adminChallengeTokensRequest($users, $description, $contentType);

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
                        'array<string,string>',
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
                'array<string,string>',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'array<string,string>',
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
     * Operation adminChallengeTokensAsync
     *
     * Admin challenge tokens
     *
     * @param  string $users Usernames separated with commas (required)
     * @param  string $description User visible description of the token (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['adminChallengeTokens'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function adminChallengeTokensAsync($users, $description, string $contentType = self::contentTypes['adminChallengeTokens'][0])
    {
        return $this->adminChallengeTokensAsyncWithHttpInfo($users, $description, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation adminChallengeTokensAsyncWithHttpInfo
     *
     * Admin challenge tokens
     *
     * @param  string $users Usernames separated with commas (required)
     * @param  string $description User visible description of the token (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['adminChallengeTokens'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function adminChallengeTokensAsyncWithHttpInfo($users, $description, string $contentType = self::contentTypes['adminChallengeTokens'][0])
    {
        $returnType = 'array<string,string>';
        $request = $this->adminChallengeTokensRequest($users, $description, $contentType);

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
     * Create request for operation 'adminChallengeTokens'
     *
     * @param  string $users Usernames separated with commas (required)
     * @param  string $description User visible description of the token (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['adminChallengeTokens'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function adminChallengeTokensRequest($users, $description, string $contentType = self::contentTypes['adminChallengeTokens'][0])
    {

        // verify the required parameter 'users' is set
        if ($users === null || (is_array($users) && count($users) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $users when calling adminChallengeTokens'
            );
        }

        // verify the required parameter 'description' is set
        if ($description === null || (is_array($description) && count($description) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $description when calling adminChallengeTokens'
            );
        }


        $resourcePath = '/api/token/admin-challenge';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'users' => $users,
            'description' => $description,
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
     * Operation challengeAccept
     *
     * Accept a challenge
     *
     * @param  string $challenge_id challenge_id (required)
     * @param  string|null $color Accept challenge as this color (only valid if this is an [open challenge](#challenge/open)) (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeAccept'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok|\Lichess\Model\NotFound
     */
    public function challengeAccept($challenge_id, $color = null, string $contentType = self::contentTypes['challengeAccept'][0])
    {
        list($response) = $this->challengeAcceptWithHttpInfo($challenge_id, $color, $contentType);
        return $response;
    }

    /**
     * Operation challengeAcceptWithHttpInfo
     *
     * Accept a challenge
     *
     * @param  string $challenge_id (required)
     * @param  string|null $color Accept challenge as this color (only valid if this is an [open challenge](#challenge/open)) (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeAccept'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok|\Lichess\Model\NotFound, HTTP status code, HTTP response headers (array of strings)
     */
    public function challengeAcceptWithHttpInfo($challenge_id, $color = null, string $contentType = self::contentTypes['challengeAccept'][0])
    {
        $request = $this->challengeAcceptRequest($challenge_id, $color, $contentType);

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
     * Operation challengeAcceptAsync
     *
     * Accept a challenge
     *
     * @param  string $challenge_id (required)
     * @param  string|null $color Accept challenge as this color (only valid if this is an [open challenge](#challenge/open)) (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeAccept'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeAcceptAsync($challenge_id, $color = null, string $contentType = self::contentTypes['challengeAccept'][0])
    {
        return $this->challengeAcceptAsyncWithHttpInfo($challenge_id, $color, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation challengeAcceptAsyncWithHttpInfo
     *
     * Accept a challenge
     *
     * @param  string $challenge_id (required)
     * @param  string|null $color Accept challenge as this color (only valid if this is an [open challenge](#challenge/open)) (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeAccept'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeAcceptAsyncWithHttpInfo($challenge_id, $color = null, string $contentType = self::contentTypes['challengeAccept'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->challengeAcceptRequest($challenge_id, $color, $contentType);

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
     * Create request for operation 'challengeAccept'
     *
     * @param  string $challenge_id (required)
     * @param  string|null $color Accept challenge as this color (only valid if this is an [open challenge](#challenge/open)) (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeAccept'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function challengeAcceptRequest($challenge_id, $color = null, string $contentType = self::contentTypes['challengeAccept'][0])
    {

        // verify the required parameter 'challenge_id' is set
        if ($challenge_id === null || (is_array($challenge_id) && count($challenge_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $challenge_id when calling challengeAccept'
            );
        }



        $resourcePath = '/api/challenge/{challengeId}/accept';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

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
        if ($challenge_id !== null) {
            $resourcePath = str_replace(
                '{' . 'challengeId' . '}',
                ObjectSerializer::toPathValue($challenge_id),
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
     * Operation challengeAi
     *
     * Challenge the AI
     *
     * @param  int $level AI strength (required)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $days Days per move, for correspondence games. Clock settings must be omitted. (optional)
     * @param  \Lichess\Model\ChallengeColor|null $color Which color you get to play (optional)
     * @param  \Lichess\Model\VariantKey|null $variant variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeAi'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ChallengeAi201Response|\Lichess\Model\Error
     */
    public function challengeAi($level, $clock_limit = null, $clock_increment = null, $days = null, $color = null, $variant = null, $fen = null, string $contentType = self::contentTypes['challengeAi'][0])
    {
        list($response) = $this->challengeAiWithHttpInfo($level, $clock_limit, $clock_increment, $days, $color, $variant, $fen, $contentType);
        return $response;
    }

    /**
     * Operation challengeAiWithHttpInfo
     *
     * Challenge the AI
     *
     * @param  int $level AI strength (required)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $days Days per move, for correspondence games. Clock settings must be omitted. (optional)
     * @param  \Lichess\Model\ChallengeColor|null $color Which color you get to play (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeAi'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ChallengeAi201Response|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function challengeAiWithHttpInfo($level, $clock_limit = null, $clock_increment = null, $days = null, $color = null, $variant = null, $fen = null, string $contentType = self::contentTypes['challengeAi'][0])
    {
        $request = $this->challengeAiRequest($level, $clock_limit, $clock_increment, $days, $color, $variant, $fen, $contentType);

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
                case 201:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\ChallengeAi201Response',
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
                '\Lichess\Model\ChallengeAi201Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 201:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ChallengeAi201Response',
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
     * Operation challengeAiAsync
     *
     * Challenge the AI
     *
     * @param  int $level AI strength (required)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $days Days per move, for correspondence games. Clock settings must be omitted. (optional)
     * @param  \Lichess\Model\ChallengeColor|null $color Which color you get to play (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeAi'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeAiAsync($level, $clock_limit = null, $clock_increment = null, $days = null, $color = null, $variant = null, $fen = null, string $contentType = self::contentTypes['challengeAi'][0])
    {
        return $this->challengeAiAsyncWithHttpInfo($level, $clock_limit, $clock_increment, $days, $color, $variant, $fen, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation challengeAiAsyncWithHttpInfo
     *
     * Challenge the AI
     *
     * @param  int $level AI strength (required)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $days Days per move, for correspondence games. Clock settings must be omitted. (optional)
     * @param  \Lichess\Model\ChallengeColor|null $color Which color you get to play (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeAi'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeAiAsyncWithHttpInfo($level, $clock_limit = null, $clock_increment = null, $days = null, $color = null, $variant = null, $fen = null, string $contentType = self::contentTypes['challengeAi'][0])
    {
        $returnType = '\Lichess\Model\ChallengeAi201Response';
        $request = $this->challengeAiRequest($level, $clock_limit, $clock_increment, $days, $color, $variant, $fen, $contentType);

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
     * Create request for operation 'challengeAi'
     *
     * @param  int $level AI strength (required)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $days Days per move, for correspondence games. Clock settings must be omitted. (optional)
     * @param  \Lichess\Model\ChallengeColor|null $color Which color you get to play (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeAi'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function challengeAiRequest($level, $clock_limit = null, $clock_increment = null, $days = null, $color = null, $variant = null, $fen = null, string $contentType = self::contentTypes['challengeAi'][0])
    {

        // verify the required parameter 'level' is set
        if ($level === null || (is_array($level) && count($level) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $level when calling challengeAi'
            );
        }
        if ($level > 8) {
            throw new \InvalidArgumentException('invalid value for "$level" when calling ChallengesApi.challengeAi, must be smaller than or equal to 8.');
        }
        if ($level < 1) {
            throw new \InvalidArgumentException('invalid value for "$level" when calling ChallengesApi.challengeAi, must be bigger than or equal to 1.');
        }
        
        if ($clock_limit !== null && $clock_limit > 10800) {
            throw new \InvalidArgumentException('invalid value for "$clock_limit" when calling ChallengesApi.challengeAi, must be smaller than or equal to 10800.');
        }
        if ($clock_limit !== null && $clock_limit < 0) {
            throw new \InvalidArgumentException('invalid value for "$clock_limit" when calling ChallengesApi.challengeAi, must be bigger than or equal to 0.');
        }
        
        if ($clock_increment !== null && $clock_increment > 60) {
            throw new \InvalidArgumentException('invalid value for "$clock_increment" when calling ChallengesApi.challengeAi, must be smaller than or equal to 60.');
        }
        if ($clock_increment !== null && $clock_increment < 0) {
            throw new \InvalidArgumentException('invalid value for "$clock_increment" when calling ChallengesApi.challengeAi, must be bigger than or equal to 0.');
        }
        





        $resourcePath = '/api/challenge/ai';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'level' => $level,
            'clock_limit' => $clock_limit,
            'clock_increment' => $clock_increment,
            'days' => $days,
            'color' => $color,
            'variant' => $variant,
            'fen' => $fen,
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
     * Operation challengeCancel
     *
     * Cancel a challenge
     *
     * @param  string $challenge_id challenge_id (required)
     * @param  string|null $opponent_token Optional &#x60;challenge:write&#x60; token of the opponent. If set, the game can be canceled even if both players have moved. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeCancel'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok|\Lichess\Model\NotFound
     */
    public function challengeCancel($challenge_id, $opponent_token = null, string $contentType = self::contentTypes['challengeCancel'][0])
    {
        list($response) = $this->challengeCancelWithHttpInfo($challenge_id, $opponent_token, $contentType);
        return $response;
    }

    /**
     * Operation challengeCancelWithHttpInfo
     *
     * Cancel a challenge
     *
     * @param  string $challenge_id (required)
     * @param  string|null $opponent_token Optional &#x60;challenge:write&#x60; token of the opponent. If set, the game can be canceled even if both players have moved. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeCancel'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok|\Lichess\Model\NotFound, HTTP status code, HTTP response headers (array of strings)
     */
    public function challengeCancelWithHttpInfo($challenge_id, $opponent_token = null, string $contentType = self::contentTypes['challengeCancel'][0])
    {
        $request = $this->challengeCancelRequest($challenge_id, $opponent_token, $contentType);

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
     * Operation challengeCancelAsync
     *
     * Cancel a challenge
     *
     * @param  string $challenge_id (required)
     * @param  string|null $opponent_token Optional &#x60;challenge:write&#x60; token of the opponent. If set, the game can be canceled even if both players have moved. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeCancel'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeCancelAsync($challenge_id, $opponent_token = null, string $contentType = self::contentTypes['challengeCancel'][0])
    {
        return $this->challengeCancelAsyncWithHttpInfo($challenge_id, $opponent_token, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation challengeCancelAsyncWithHttpInfo
     *
     * Cancel a challenge
     *
     * @param  string $challenge_id (required)
     * @param  string|null $opponent_token Optional &#x60;challenge:write&#x60; token of the opponent. If set, the game can be canceled even if both players have moved. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeCancel'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeCancelAsyncWithHttpInfo($challenge_id, $opponent_token = null, string $contentType = self::contentTypes['challengeCancel'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->challengeCancelRequest($challenge_id, $opponent_token, $contentType);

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
     * Create request for operation 'challengeCancel'
     *
     * @param  string $challenge_id (required)
     * @param  string|null $opponent_token Optional &#x60;challenge:write&#x60; token of the opponent. If set, the game can be canceled even if both players have moved. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeCancel'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function challengeCancelRequest($challenge_id, $opponent_token = null, string $contentType = self::contentTypes['challengeCancel'][0])
    {

        // verify the required parameter 'challenge_id' is set
        if ($challenge_id === null || (is_array($challenge_id) && count($challenge_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $challenge_id when calling challengeCancel'
            );
        }



        $resourcePath = '/api/challenge/{challengeId}/cancel';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $opponent_token,
            'opponentToken', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);


        // path params
        if ($challenge_id !== null) {
            $resourcePath = str_replace(
                '{' . 'challengeId' . '}',
                ObjectSerializer::toPathValue($challenge_id),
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
     * Operation challengeCreate
     *
     * Create a challenge
     *
     * @param  string $username username (required)
     * @param  int $days Days per move, for correspondence games. Clock settings must be omitted. (required)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. Valid values are 0, 15, 30, 45, 60, 90, and any multiple of 60 up to 10800 (3 hours). (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  bool|null $rated Game is rated and impacts players ratings (optional, default to false)
     * @param  \Lichess\Model\ChallengeColor|null $color Which color you get to play (optional)
     * @param  \Lichess\Model\VariantKey|null $variant variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $keep_alive_stream If set, the response is streamed as [ndjson](#description/streaming-with-nd-json). The challenge is kept alive until the connection is closed by the client. When the challenge is accepted, declined or canceled, a message of the form &#x60;{\\\&quot;done\\\&quot;:\\\&quot;accepted\\\&quot;}&#x60; is sent, then the connection is closed by the server. If not set, the response is not streamed, and the challenge expires after 20s if not accepted. (optional)
     * @param  string|null $rules Extra game rules separated by commas. Example: &#x60;noAbort,noRematch&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeCreate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ChallengeJson|\Lichess\Model\Error
     */
    public function challengeCreate($username, $days, $clock_limit = null, $clock_increment = null, $rated = false, $color = null, $variant = null, $fen = null, $keep_alive_stream = null, $rules = null, string $contentType = self::contentTypes['challengeCreate'][0])
    {
        list($response) = $this->challengeCreateWithHttpInfo($username, $days, $clock_limit, $clock_increment, $rated, $color, $variant, $fen, $keep_alive_stream, $rules, $contentType);
        return $response;
    }

    /**
     * Operation challengeCreateWithHttpInfo
     *
     * Create a challenge
     *
     * @param  string $username (required)
     * @param  int $days Days per move, for correspondence games. Clock settings must be omitted. (required)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. Valid values are 0, 15, 30, 45, 60, 90, and any multiple of 60 up to 10800 (3 hours). (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  bool|null $rated Game is rated and impacts players ratings (optional, default to false)
     * @param  \Lichess\Model\ChallengeColor|null $color Which color you get to play (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $keep_alive_stream If set, the response is streamed as [ndjson](#description/streaming-with-nd-json). The challenge is kept alive until the connection is closed by the client. When the challenge is accepted, declined or canceled, a message of the form &#x60;{\\\&quot;done\\\&quot;:\\\&quot;accepted\\\&quot;}&#x60; is sent, then the connection is closed by the server. If not set, the response is not streamed, and the challenge expires after 20s if not accepted. (optional)
     * @param  string|null $rules Extra game rules separated by commas. Example: &#x60;noAbort,noRematch&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeCreate'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ChallengeJson|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function challengeCreateWithHttpInfo($username, $days, $clock_limit = null, $clock_increment = null, $rated = false, $color = null, $variant = null, $fen = null, $keep_alive_stream = null, $rules = null, string $contentType = self::contentTypes['challengeCreate'][0])
    {
        $request = $this->challengeCreateRequest($username, $days, $clock_limit, $clock_increment, $rated, $color, $variant, $fen, $keep_alive_stream, $rules, $contentType);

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
                        '\Lichess\Model\ChallengeJson',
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
                '\Lichess\Model\ChallengeJson',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ChallengeJson',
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
     * Operation challengeCreateAsync
     *
     * Create a challenge
     *
     * @param  string $username (required)
     * @param  int $days Days per move, for correspondence games. Clock settings must be omitted. (required)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. Valid values are 0, 15, 30, 45, 60, 90, and any multiple of 60 up to 10800 (3 hours). (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  bool|null $rated Game is rated and impacts players ratings (optional, default to false)
     * @param  \Lichess\Model\ChallengeColor|null $color Which color you get to play (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $keep_alive_stream If set, the response is streamed as [ndjson](#description/streaming-with-nd-json). The challenge is kept alive until the connection is closed by the client. When the challenge is accepted, declined or canceled, a message of the form &#x60;{\\\&quot;done\\\&quot;:\\\&quot;accepted\\\&quot;}&#x60; is sent, then the connection is closed by the server. If not set, the response is not streamed, and the challenge expires after 20s if not accepted. (optional)
     * @param  string|null $rules Extra game rules separated by commas. Example: &#x60;noAbort,noRematch&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeCreate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeCreateAsync($username, $days, $clock_limit = null, $clock_increment = null, $rated = false, $color = null, $variant = null, $fen = null, $keep_alive_stream = null, $rules = null, string $contentType = self::contentTypes['challengeCreate'][0])
    {
        return $this->challengeCreateAsyncWithHttpInfo($username, $days, $clock_limit, $clock_increment, $rated, $color, $variant, $fen, $keep_alive_stream, $rules, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation challengeCreateAsyncWithHttpInfo
     *
     * Create a challenge
     *
     * @param  string $username (required)
     * @param  int $days Days per move, for correspondence games. Clock settings must be omitted. (required)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. Valid values are 0, 15, 30, 45, 60, 90, and any multiple of 60 up to 10800 (3 hours). (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  bool|null $rated Game is rated and impacts players ratings (optional, default to false)
     * @param  \Lichess\Model\ChallengeColor|null $color Which color you get to play (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $keep_alive_stream If set, the response is streamed as [ndjson](#description/streaming-with-nd-json). The challenge is kept alive until the connection is closed by the client. When the challenge is accepted, declined or canceled, a message of the form &#x60;{\\\&quot;done\\\&quot;:\\\&quot;accepted\\\&quot;}&#x60; is sent, then the connection is closed by the server. If not set, the response is not streamed, and the challenge expires after 20s if not accepted. (optional)
     * @param  string|null $rules Extra game rules separated by commas. Example: &#x60;noAbort,noRematch&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeCreate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeCreateAsyncWithHttpInfo($username, $days, $clock_limit = null, $clock_increment = null, $rated = false, $color = null, $variant = null, $fen = null, $keep_alive_stream = null, $rules = null, string $contentType = self::contentTypes['challengeCreate'][0])
    {
        $returnType = '\Lichess\Model\ChallengeJson';
        $request = $this->challengeCreateRequest($username, $days, $clock_limit, $clock_increment, $rated, $color, $variant, $fen, $keep_alive_stream, $rules, $contentType);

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
     * Create request for operation 'challengeCreate'
     *
     * @param  string $username (required)
     * @param  int $days Days per move, for correspondence games. Clock settings must be omitted. (required)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. Valid values are 0, 15, 30, 45, 60, 90, and any multiple of 60 up to 10800 (3 hours). (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  bool|null $rated Game is rated and impacts players ratings (optional, default to false)
     * @param  \Lichess\Model\ChallengeColor|null $color Which color you get to play (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  bool|null $keep_alive_stream If set, the response is streamed as [ndjson](#description/streaming-with-nd-json). The challenge is kept alive until the connection is closed by the client. When the challenge is accepted, declined or canceled, a message of the form &#x60;{\\\&quot;done\\\&quot;:\\\&quot;accepted\\\&quot;}&#x60; is sent, then the connection is closed by the server. If not set, the response is not streamed, and the challenge expires after 20s if not accepted. (optional)
     * @param  string|null $rules Extra game rules separated by commas. Example: &#x60;noAbort,noRematch&#x60; (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeCreate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function challengeCreateRequest($username, $days, $clock_limit = null, $clock_increment = null, $rated = false, $color = null, $variant = null, $fen = null, $keep_alive_stream = null, $rules = null, string $contentType = self::contentTypes['challengeCreate'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling challengeCreate'
            );
        }

        // verify the required parameter 'days' is set
        if ($days === null || (is_array($days) && count($days) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $days when calling challengeCreate'
            );
        }

        if ($clock_limit !== null && $clock_limit > 10800) {
            throw new \InvalidArgumentException('invalid value for "$clock_limit" when calling ChallengesApi.challengeCreate, must be smaller than or equal to 10800.');
        }
        if ($clock_limit !== null && $clock_limit < 0) {
            throw new \InvalidArgumentException('invalid value for "$clock_limit" when calling ChallengesApi.challengeCreate, must be bigger than or equal to 0.');
        }
        
        if ($clock_increment !== null && $clock_increment > 60) {
            throw new \InvalidArgumentException('invalid value for "$clock_increment" when calling ChallengesApi.challengeCreate, must be smaller than or equal to 60.');
        }
        if ($clock_increment !== null && $clock_increment < 0) {
            throw new \InvalidArgumentException('invalid value for "$clock_increment" when calling ChallengesApi.challengeCreate, must be bigger than or equal to 0.');
        }
        







        $resourcePath = '/api/challenge/{username}';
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
            'clock_limit' => $clock_limit,
            'clock_increment' => $clock_increment,
            'days' => $days,
            'rated' => $rated,
            'color' => $color,
            'variant' => $variant,
            'fen' => $fen,
            'keep_alive_stream' => $keep_alive_stream,
            'rules' => $rules,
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
     * Operation challengeDecline
     *
     * Decline a challenge
     *
     * @param  string $challenge_id challenge_id (required)
     * @param  string|null $reason Reason challenge was declined. It will be translated to the player&#39;s language. See [the full list in the translation file](https://github.com/ornicar/lila/blob/master/translation/source/challenge.xml#L14). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeDecline'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok|\Lichess\Model\NotFound
     */
    public function challengeDecline($challenge_id, $reason = null, string $contentType = self::contentTypes['challengeDecline'][0])
    {
        list($response) = $this->challengeDeclineWithHttpInfo($challenge_id, $reason, $contentType);
        return $response;
    }

    /**
     * Operation challengeDeclineWithHttpInfo
     *
     * Decline a challenge
     *
     * @param  string $challenge_id (required)
     * @param  string|null $reason Reason challenge was declined. It will be translated to the player&#39;s language. See [the full list in the translation file](https://github.com/ornicar/lila/blob/master/translation/source/challenge.xml#L14). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeDecline'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok|\Lichess\Model\NotFound, HTTP status code, HTTP response headers (array of strings)
     */
    public function challengeDeclineWithHttpInfo($challenge_id, $reason = null, string $contentType = self::contentTypes['challengeDecline'][0])
    {
        $request = $this->challengeDeclineRequest($challenge_id, $reason, $contentType);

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
     * Operation challengeDeclineAsync
     *
     * Decline a challenge
     *
     * @param  string $challenge_id (required)
     * @param  string|null $reason Reason challenge was declined. It will be translated to the player&#39;s language. See [the full list in the translation file](https://github.com/ornicar/lila/blob/master/translation/source/challenge.xml#L14). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeDecline'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeDeclineAsync($challenge_id, $reason = null, string $contentType = self::contentTypes['challengeDecline'][0])
    {
        return $this->challengeDeclineAsyncWithHttpInfo($challenge_id, $reason, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation challengeDeclineAsyncWithHttpInfo
     *
     * Decline a challenge
     *
     * @param  string $challenge_id (required)
     * @param  string|null $reason Reason challenge was declined. It will be translated to the player&#39;s language. See [the full list in the translation file](https://github.com/ornicar/lila/blob/master/translation/source/challenge.xml#L14). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeDecline'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeDeclineAsyncWithHttpInfo($challenge_id, $reason = null, string $contentType = self::contentTypes['challengeDecline'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->challengeDeclineRequest($challenge_id, $reason, $contentType);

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
     * Create request for operation 'challengeDecline'
     *
     * @param  string $challenge_id (required)
     * @param  string|null $reason Reason challenge was declined. It will be translated to the player&#39;s language. See [the full list in the translation file](https://github.com/ornicar/lila/blob/master/translation/source/challenge.xml#L14). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeDecline'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function challengeDeclineRequest($challenge_id, $reason = null, string $contentType = self::contentTypes['challengeDecline'][0])
    {

        // verify the required parameter 'challenge_id' is set
        if ($challenge_id === null || (is_array($challenge_id) && count($challenge_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $challenge_id when calling challengeDecline'
            );
        }



        $resourcePath = '/api/challenge/{challengeId}/decline';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($challenge_id !== null) {
            $resourcePath = str_replace(
                '{' . 'challengeId' . '}',
                ObjectSerializer::toPathValue($challenge_id),
                $resourcePath
            );
        }

        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'reason' => $reason,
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
     * Operation challengeList
     *
     * List your challenges
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeList'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ChallengeList200Response
     */
    public function challengeList(string $contentType = self::contentTypes['challengeList'][0])
    {
        list($response) = $this->challengeListWithHttpInfo($contentType);
        return $response;
    }

    /**
     * Operation challengeListWithHttpInfo
     *
     * List your challenges
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeList'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ChallengeList200Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function challengeListWithHttpInfo(string $contentType = self::contentTypes['challengeList'][0])
    {
        $request = $this->challengeListRequest($contentType);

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
                        '\Lichess\Model\ChallengeList200Response',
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
                '\Lichess\Model\ChallengeList200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ChallengeList200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation challengeListAsync
     *
     * List your challenges
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeList'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeListAsync(string $contentType = self::contentTypes['challengeList'][0])
    {
        return $this->challengeListAsyncWithHttpInfo($contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation challengeListAsyncWithHttpInfo
     *
     * List your challenges
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeList'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeListAsyncWithHttpInfo(string $contentType = self::contentTypes['challengeList'][0])
    {
        $returnType = '\Lichess\Model\ChallengeList200Response';
        $request = $this->challengeListRequest($contentType);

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
     * Create request for operation 'challengeList'
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeList'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function challengeListRequest(string $contentType = self::contentTypes['challengeList'][0])
    {


        $resourcePath = '/api/challenge';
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
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation challengeOpen
     *
     * Open-ended challenge
     *
     * @param  bool|null $rated Game is rated and impacts players ratings (optional, default to false)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $days Days per turn. For correspondence challenges. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  string|null $name Optional name for the challenge, that players will see on the challenge page. (optional)
     * @param  string|null $rules Extra game rules separated by commas. Example: &#x60;noRematch,noGiveTime&#x60; The &#x60;noAbort&#x60; rule is available for Lichess admins only (optional)
     * @param  string|null $users Optional pair of usernames, separated by a comma. If set, only these users will be allowed to join the game. The first username gets the white pieces. Example: &#x60;Username1,Username2&#x60; (optional)
     * @param  int|null $expires_at Timestamp in milliseconds to expire the challenge. Defaults to 24h after creation. Can&#39;t be more than 2 weeks after creation. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeOpen'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ChallengeOpenJson|\Lichess\Model\Error
     */
    public function challengeOpen($rated = false, $clock_limit = null, $clock_increment = null, $days = null, $variant = null, $fen = null, $name = null, $rules = null, $users = null, $expires_at = null, string $contentType = self::contentTypes['challengeOpen'][0])
    {
        list($response) = $this->challengeOpenWithHttpInfo($rated, $clock_limit, $clock_increment, $days, $variant, $fen, $name, $rules, $users, $expires_at, $contentType);
        return $response;
    }

    /**
     * Operation challengeOpenWithHttpInfo
     *
     * Open-ended challenge
     *
     * @param  bool|null $rated Game is rated and impacts players ratings (optional, default to false)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $days Days per turn. For correspondence challenges. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  string|null $name Optional name for the challenge, that players will see on the challenge page. (optional)
     * @param  string|null $rules Extra game rules separated by commas. Example: &#x60;noRematch,noGiveTime&#x60; The &#x60;noAbort&#x60; rule is available for Lichess admins only (optional)
     * @param  string|null $users Optional pair of usernames, separated by a comma. If set, only these users will be allowed to join the game. The first username gets the white pieces. Example: &#x60;Username1,Username2&#x60; (optional)
     * @param  int|null $expires_at Timestamp in milliseconds to expire the challenge. Defaults to 24h after creation. Can&#39;t be more than 2 weeks after creation. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeOpen'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ChallengeOpenJson|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function challengeOpenWithHttpInfo($rated = false, $clock_limit = null, $clock_increment = null, $days = null, $variant = null, $fen = null, $name = null, $rules = null, $users = null, $expires_at = null, string $contentType = self::contentTypes['challengeOpen'][0])
    {
        $request = $this->challengeOpenRequest($rated, $clock_limit, $clock_increment, $days, $variant, $fen, $name, $rules, $users, $expires_at, $contentType);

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
                        '\Lichess\Model\ChallengeOpenJson',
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
                '\Lichess\Model\ChallengeOpenJson',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ChallengeOpenJson',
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
     * Operation challengeOpenAsync
     *
     * Open-ended challenge
     *
     * @param  bool|null $rated Game is rated and impacts players ratings (optional, default to false)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $days Days per turn. For correspondence challenges. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  string|null $name Optional name for the challenge, that players will see on the challenge page. (optional)
     * @param  string|null $rules Extra game rules separated by commas. Example: &#x60;noRematch,noGiveTime&#x60; The &#x60;noAbort&#x60; rule is available for Lichess admins only (optional)
     * @param  string|null $users Optional pair of usernames, separated by a comma. If set, only these users will be allowed to join the game. The first username gets the white pieces. Example: &#x60;Username1,Username2&#x60; (optional)
     * @param  int|null $expires_at Timestamp in milliseconds to expire the challenge. Defaults to 24h after creation. Can&#39;t be more than 2 weeks after creation. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeOpen'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeOpenAsync($rated = false, $clock_limit = null, $clock_increment = null, $days = null, $variant = null, $fen = null, $name = null, $rules = null, $users = null, $expires_at = null, string $contentType = self::contentTypes['challengeOpen'][0])
    {
        return $this->challengeOpenAsyncWithHttpInfo($rated, $clock_limit, $clock_increment, $days, $variant, $fen, $name, $rules, $users, $expires_at, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation challengeOpenAsyncWithHttpInfo
     *
     * Open-ended challenge
     *
     * @param  bool|null $rated Game is rated and impacts players ratings (optional, default to false)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $days Days per turn. For correspondence challenges. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  string|null $name Optional name for the challenge, that players will see on the challenge page. (optional)
     * @param  string|null $rules Extra game rules separated by commas. Example: &#x60;noRematch,noGiveTime&#x60; The &#x60;noAbort&#x60; rule is available for Lichess admins only (optional)
     * @param  string|null $users Optional pair of usernames, separated by a comma. If set, only these users will be allowed to join the game. The first username gets the white pieces. Example: &#x60;Username1,Username2&#x60; (optional)
     * @param  int|null $expires_at Timestamp in milliseconds to expire the challenge. Defaults to 24h after creation. Can&#39;t be more than 2 weeks after creation. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeOpen'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeOpenAsyncWithHttpInfo($rated = false, $clock_limit = null, $clock_increment = null, $days = null, $variant = null, $fen = null, $name = null, $rules = null, $users = null, $expires_at = null, string $contentType = self::contentTypes['challengeOpen'][0])
    {
        $returnType = '\Lichess\Model\ChallengeOpenJson';
        $request = $this->challengeOpenRequest($rated, $clock_limit, $clock_increment, $days, $variant, $fen, $name, $rules, $users, $expires_at, $contentType);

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
     * Create request for operation 'challengeOpen'
     *
     * @param  bool|null $rated Game is rated and impacts players ratings (optional, default to false)
     * @param  int|null $clock_limit Clock initial time in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $clock_increment Clock increment in seconds. If empty, a correspondence game is created. (optional)
     * @param  int|null $days Days per turn. For correspondence challenges. (optional)
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string|null $fen Custom initial position (in X-FEN). Variant must be standard, fromPosition, or chess960 (if a valid 960 starting position), and the game cannot be rated. (optional)
     * @param  string|null $name Optional name for the challenge, that players will see on the challenge page. (optional)
     * @param  string|null $rules Extra game rules separated by commas. Example: &#x60;noRematch,noGiveTime&#x60; The &#x60;noAbort&#x60; rule is available for Lichess admins only (optional)
     * @param  string|null $users Optional pair of usernames, separated by a comma. If set, only these users will be allowed to join the game. The first username gets the white pieces. Example: &#x60;Username1,Username2&#x60; (optional)
     * @param  int|null $expires_at Timestamp in milliseconds to expire the challenge. Defaults to 24h after creation. Can&#39;t be more than 2 weeks after creation. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeOpen'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function challengeOpenRequest($rated = false, $clock_limit = null, $clock_increment = null, $days = null, $variant = null, $fen = null, $name = null, $rules = null, $users = null, $expires_at = null, string $contentType = self::contentTypes['challengeOpen'][0])
    {


        if ($clock_limit !== null && $clock_limit > 10800) {
            throw new \InvalidArgumentException('invalid value for "$clock_limit" when calling ChallengesApi.challengeOpen, must be smaller than or equal to 10800.');
        }
        if ($clock_limit !== null && $clock_limit < 0) {
            throw new \InvalidArgumentException('invalid value for "$clock_limit" when calling ChallengesApi.challengeOpen, must be bigger than or equal to 0.');
        }
        
        if ($clock_increment !== null && $clock_increment > 60) {
            throw new \InvalidArgumentException('invalid value for "$clock_increment" when calling ChallengesApi.challengeOpen, must be smaller than or equal to 60.');
        }
        if ($clock_increment !== null && $clock_increment < 0) {
            throw new \InvalidArgumentException('invalid value for "$clock_increment" when calling ChallengesApi.challengeOpen, must be bigger than or equal to 0.');
        }
        








        $resourcePath = '/api/challenge/open';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'rated' => $rated,
            'clock_limit' => $clock_limit,
            'clock_increment' => $clock_increment,
            'days' => $days,
            'variant' => $variant,
            'fen' => $fen,
            'name' => $name,
            'rules' => $rules,
            'users' => $users,
            'expires_at' => $expires_at,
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
     * Operation challengeShow
     *
     * Show one challenge
     *
     * @param  string $challenge_id The challenge ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeShow'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ChallengeJson
     */
    public function challengeShow($challenge_id, string $contentType = self::contentTypes['challengeShow'][0])
    {
        list($response) = $this->challengeShowWithHttpInfo($challenge_id, $contentType);
        return $response;
    }

    /**
     * Operation challengeShowWithHttpInfo
     *
     * Show one challenge
     *
     * @param  string $challenge_id The challenge ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeShow'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ChallengeJson, HTTP status code, HTTP response headers (array of strings)
     */
    public function challengeShowWithHttpInfo($challenge_id, string $contentType = self::contentTypes['challengeShow'][0])
    {
        $request = $this->challengeShowRequest($challenge_id, $contentType);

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
                        '\Lichess\Model\ChallengeJson',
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
                '\Lichess\Model\ChallengeJson',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ChallengeJson',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation challengeShowAsync
     *
     * Show one challenge
     *
     * @param  string $challenge_id The challenge ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeShow'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeShowAsync($challenge_id, string $contentType = self::contentTypes['challengeShow'][0])
    {
        return $this->challengeShowAsyncWithHttpInfo($challenge_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation challengeShowAsyncWithHttpInfo
     *
     * Show one challenge
     *
     * @param  string $challenge_id The challenge ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeShow'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeShowAsyncWithHttpInfo($challenge_id, string $contentType = self::contentTypes['challengeShow'][0])
    {
        $returnType = '\Lichess\Model\ChallengeJson';
        $request = $this->challengeShowRequest($challenge_id, $contentType);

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
     * Create request for operation 'challengeShow'
     *
     * @param  string $challenge_id The challenge ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeShow'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function challengeShowRequest($challenge_id, string $contentType = self::contentTypes['challengeShow'][0])
    {

        // verify the required parameter 'challenge_id' is set
        if ($challenge_id === null || (is_array($challenge_id) && count($challenge_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $challenge_id when calling challengeShow'
            );
        }


        $resourcePath = '/api/challenge/{challengeId}/show';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($challenge_id !== null) {
            $resourcePath = str_replace(
                '{' . 'challengeId' . '}',
                ObjectSerializer::toPathValue($challenge_id),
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
     * Operation challengeStartClocks
     *
     * Start clocks of a game
     *
     * @param  string $game_id game_id (required)
     * @param  string $token1 OAuth token of a player (required)
     * @param  string|null $token2 OAuth token of the other player. Omit for AI games that have only one player. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeStartClocks'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok
     */
    public function challengeStartClocks($game_id, $token1, $token2 = null, string $contentType = self::contentTypes['challengeStartClocks'][0])
    {
        list($response) = $this->challengeStartClocksWithHttpInfo($game_id, $token1, $token2, $contentType);
        return $response;
    }

    /**
     * Operation challengeStartClocksWithHttpInfo
     *
     * Start clocks of a game
     *
     * @param  string $game_id (required)
     * @param  string $token1 OAuth token of a player (required)
     * @param  string|null $token2 OAuth token of the other player. Omit for AI games that have only one player. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeStartClocks'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok, HTTP status code, HTTP response headers (array of strings)
     */
    public function challengeStartClocksWithHttpInfo($game_id, $token1, $token2 = null, string $contentType = self::contentTypes['challengeStartClocks'][0])
    {
        $request = $this->challengeStartClocksRequest($game_id, $token1, $token2, $contentType);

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
     * Operation challengeStartClocksAsync
     *
     * Start clocks of a game
     *
     * @param  string $game_id (required)
     * @param  string $token1 OAuth token of a player (required)
     * @param  string|null $token2 OAuth token of the other player. Omit for AI games that have only one player. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeStartClocks'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeStartClocksAsync($game_id, $token1, $token2 = null, string $contentType = self::contentTypes['challengeStartClocks'][0])
    {
        return $this->challengeStartClocksAsyncWithHttpInfo($game_id, $token1, $token2, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation challengeStartClocksAsyncWithHttpInfo
     *
     * Start clocks of a game
     *
     * @param  string $game_id (required)
     * @param  string $token1 OAuth token of a player (required)
     * @param  string|null $token2 OAuth token of the other player. Omit for AI games that have only one player. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeStartClocks'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function challengeStartClocksAsyncWithHttpInfo($game_id, $token1, $token2 = null, string $contentType = self::contentTypes['challengeStartClocks'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->challengeStartClocksRequest($game_id, $token1, $token2, $contentType);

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
     * Create request for operation 'challengeStartClocks'
     *
     * @param  string $game_id (required)
     * @param  string $token1 OAuth token of a player (required)
     * @param  string|null $token2 OAuth token of the other player. Omit for AI games that have only one player. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['challengeStartClocks'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function challengeStartClocksRequest($game_id, $token1, $token2 = null, string $contentType = self::contentTypes['challengeStartClocks'][0])
    {

        // verify the required parameter 'game_id' is set
        if ($game_id === null || (is_array($game_id) && count($game_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $game_id when calling challengeStartClocks'
            );
        }

        // verify the required parameter 'token1' is set
        if ($token1 === null || (is_array($token1) && count($token1) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $token1 when calling challengeStartClocks'
            );
        }



        $resourcePath = '/api/challenge/{gameId}/start-clocks';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $token1,
            'token1', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            true // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $token2,
            'token2', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);


        // path params
        if ($game_id !== null) {
            $resourcePath = str_replace(
                '{' . 'gameId' . '}',
                ObjectSerializer::toPathValue($game_id),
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
     * Operation roundAddTime
     *
     * Add time to the opponent clock
     *
     * @param  string $game_id game_id (required)
     * @param  int $seconds How many seconds to give (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['roundAddTime'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\Ok
     */
    public function roundAddTime($game_id, $seconds, string $contentType = self::contentTypes['roundAddTime'][0])
    {
        list($response) = $this->roundAddTimeWithHttpInfo($game_id, $seconds, $contentType);
        return $response;
    }

    /**
     * Operation roundAddTimeWithHttpInfo
     *
     * Add time to the opponent clock
     *
     * @param  string $game_id (required)
     * @param  int $seconds How many seconds to give (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['roundAddTime'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\Ok, HTTP status code, HTTP response headers (array of strings)
     */
    public function roundAddTimeWithHttpInfo($game_id, $seconds, string $contentType = self::contentTypes['roundAddTime'][0])
    {
        $request = $this->roundAddTimeRequest($game_id, $seconds, $contentType);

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
     * Operation roundAddTimeAsync
     *
     * Add time to the opponent clock
     *
     * @param  string $game_id (required)
     * @param  int $seconds How many seconds to give (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['roundAddTime'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function roundAddTimeAsync($game_id, $seconds, string $contentType = self::contentTypes['roundAddTime'][0])
    {
        return $this->roundAddTimeAsyncWithHttpInfo($game_id, $seconds, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation roundAddTimeAsyncWithHttpInfo
     *
     * Add time to the opponent clock
     *
     * @param  string $game_id (required)
     * @param  int $seconds How many seconds to give (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['roundAddTime'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function roundAddTimeAsyncWithHttpInfo($game_id, $seconds, string $contentType = self::contentTypes['roundAddTime'][0])
    {
        $returnType = '\Lichess\Model\Ok';
        $request = $this->roundAddTimeRequest($game_id, $seconds, $contentType);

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
     * Create request for operation 'roundAddTime'
     *
     * @param  string $game_id (required)
     * @param  int $seconds How many seconds to give (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['roundAddTime'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function roundAddTimeRequest($game_id, $seconds, string $contentType = self::contentTypes['roundAddTime'][0])
    {

        // verify the required parameter 'game_id' is set
        if ($game_id === null || (is_array($game_id) && count($game_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $game_id when calling roundAddTime'
            );
        }

        // verify the required parameter 'seconds' is set
        if ($seconds === null || (is_array($seconds) && count($seconds) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $seconds when calling roundAddTime'
            );
        }
        if ($seconds > 60) {
            throw new \InvalidArgumentException('invalid value for "$seconds" when calling ChallengesApi.roundAddTime, must be smaller than or equal to 60.');
        }
        if ($seconds < 5) {
            throw new \InvalidArgumentException('invalid value for "$seconds" when calling ChallengesApi.roundAddTime, must be bigger than or equal to 5.');
        }
        

        $resourcePath = '/api/round/{gameId}/add-time/{seconds}';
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
        // path params
        if ($seconds !== null) {
            $resourcePath = str_replace(
                '{' . 'seconds' . '}',
                ObjectSerializer::toPathValue($seconds),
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
