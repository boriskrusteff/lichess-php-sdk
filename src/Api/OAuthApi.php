<?php
/**
 * OAuthApi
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
 * OAuthApi Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class OAuthApi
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
        'apiToken' => [
            'application/x-www-form-urlencoded',
        ],
        'apiTokenDelete' => [
            'application/json',
        ],
        'oauth' => [
            'application/json',
        ],
        'tokenTest' => [
            'text/plain',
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
     * Operation apiToken
     *
     * Obtain access token
     *
     * @param  string|null $grant_type grant_type (optional)
     * @param  string|null $code The authorization code that was sent in the &#x60;code&#x60; parameter to your &#x60;redirect_uri&#x60;. (optional)
     * @param  string|null $code_verifier A &#x60;code_challenge&#x60; was used to request the authorization code. This must be the &#x60;code_verifier&#x60; it was derived from. (optional)
     * @param  string|null $redirect_uri Must match the &#x60;redirect_uri&#x60; used to request the authorization code. (optional)
     * @param  string|null $client_id Must match the &#x60;client_id&#x60; used to request the authorization code. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiToken'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\ApiToken200Response|\Lichess\Model\OAuthError
     */
    public function apiToken($grant_type = null, $code = null, $code_verifier = null, $redirect_uri = null, $client_id = null, string $contentType = self::contentTypes['apiToken'][0])
    {
        list($response) = $this->apiTokenWithHttpInfo($grant_type, $code, $code_verifier, $redirect_uri, $client_id, $contentType);
        return $response;
    }

    /**
     * Operation apiTokenWithHttpInfo
     *
     * Obtain access token
     *
     * @param  string|null $grant_type (optional)
     * @param  string|null $code The authorization code that was sent in the &#x60;code&#x60; parameter to your &#x60;redirect_uri&#x60;. (optional)
     * @param  string|null $code_verifier A &#x60;code_challenge&#x60; was used to request the authorization code. This must be the &#x60;code_verifier&#x60; it was derived from. (optional)
     * @param  string|null $redirect_uri Must match the &#x60;redirect_uri&#x60; used to request the authorization code. (optional)
     * @param  string|null $client_id Must match the &#x60;client_id&#x60; used to request the authorization code. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiToken'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\ApiToken200Response|\Lichess\Model\OAuthError, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiTokenWithHttpInfo($grant_type = null, $code = null, $code_verifier = null, $redirect_uri = null, $client_id = null, string $contentType = self::contentTypes['apiToken'][0])
    {
        $request = $this->apiTokenRequest($grant_type, $code, $code_verifier, $redirect_uri, $client_id, $contentType);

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
                        '\Lichess\Model\ApiToken200Response',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        '\Lichess\Model\OAuthError',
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
                '\Lichess\Model\ApiToken200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\ApiToken200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\OAuthError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiTokenAsync
     *
     * Obtain access token
     *
     * @param  string|null $grant_type (optional)
     * @param  string|null $code The authorization code that was sent in the &#x60;code&#x60; parameter to your &#x60;redirect_uri&#x60;. (optional)
     * @param  string|null $code_verifier A &#x60;code_challenge&#x60; was used to request the authorization code. This must be the &#x60;code_verifier&#x60; it was derived from. (optional)
     * @param  string|null $redirect_uri Must match the &#x60;redirect_uri&#x60; used to request the authorization code. (optional)
     * @param  string|null $client_id Must match the &#x60;client_id&#x60; used to request the authorization code. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiToken'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTokenAsync($grant_type = null, $code = null, $code_verifier = null, $redirect_uri = null, $client_id = null, string $contentType = self::contentTypes['apiToken'][0])
    {
        return $this->apiTokenAsyncWithHttpInfo($grant_type, $code, $code_verifier, $redirect_uri, $client_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiTokenAsyncWithHttpInfo
     *
     * Obtain access token
     *
     * @param  string|null $grant_type (optional)
     * @param  string|null $code The authorization code that was sent in the &#x60;code&#x60; parameter to your &#x60;redirect_uri&#x60;. (optional)
     * @param  string|null $code_verifier A &#x60;code_challenge&#x60; was used to request the authorization code. This must be the &#x60;code_verifier&#x60; it was derived from. (optional)
     * @param  string|null $redirect_uri Must match the &#x60;redirect_uri&#x60; used to request the authorization code. (optional)
     * @param  string|null $client_id Must match the &#x60;client_id&#x60; used to request the authorization code. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiToken'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTokenAsyncWithHttpInfo($grant_type = null, $code = null, $code_verifier = null, $redirect_uri = null, $client_id = null, string $contentType = self::contentTypes['apiToken'][0])
    {
        $returnType = '\Lichess\Model\ApiToken200Response';
        $request = $this->apiTokenRequest($grant_type, $code, $code_verifier, $redirect_uri, $client_id, $contentType);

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
     * Create request for operation 'apiToken'
     *
     * @param  string|null $grant_type (optional)
     * @param  string|null $code The authorization code that was sent in the &#x60;code&#x60; parameter to your &#x60;redirect_uri&#x60;. (optional)
     * @param  string|null $code_verifier A &#x60;code_challenge&#x60; was used to request the authorization code. This must be the &#x60;code_verifier&#x60; it was derived from. (optional)
     * @param  string|null $redirect_uri Must match the &#x60;redirect_uri&#x60; used to request the authorization code. (optional)
     * @param  string|null $client_id Must match the &#x60;client_id&#x60; used to request the authorization code. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiToken'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiTokenRequest($grant_type = null, $code = null, $code_verifier = null, $redirect_uri = null, $client_id = null, string $contentType = self::contentTypes['apiToken'][0])
    {







        $resourcePath = '/api/token';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'grant_type' => $grant_type,
            'code' => $code,
            'code_verifier' => $code_verifier,
            'redirect_uri' => $redirect_uri,
            'client_id' => $client_id,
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
     * Operation apiTokenDelete
     *
     * Revoke access token
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTokenDelete'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return void
     */
    public function apiTokenDelete(string $contentType = self::contentTypes['apiTokenDelete'][0])
    {
        $this->apiTokenDeleteWithHttpInfo($contentType);
    }

    /**
     * Operation apiTokenDeleteWithHttpInfo
     *
     * Revoke access token
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTokenDelete'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of null, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiTokenDeleteWithHttpInfo(string $contentType = self::contentTypes['apiTokenDelete'][0])
    {
        $request = $this->apiTokenDeleteRequest($contentType);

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
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiTokenDeleteAsync
     *
     * Revoke access token
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTokenDelete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTokenDeleteAsync(string $contentType = self::contentTypes['apiTokenDelete'][0])
    {
        return $this->apiTokenDeleteAsyncWithHttpInfo($contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiTokenDeleteAsyncWithHttpInfo
     *
     * Revoke access token
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTokenDelete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiTokenDeleteAsyncWithHttpInfo(string $contentType = self::contentTypes['apiTokenDelete'][0])
    {
        $returnType = '';
        $request = $this->apiTokenDeleteRequest($contentType);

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
     * Create request for operation 'apiTokenDelete'
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiTokenDelete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiTokenDeleteRequest(string $contentType = self::contentTypes['apiTokenDelete'][0])
    {


        $resourcePath = '/api/token';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;





        $headers = $this->headerSelector->selectHeaders(
            [],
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
            'DELETE',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation oauth
     *
     * Request authorization code
     *
     * @param  string $response_type Must be &#x60;code&#x60;. (required)
     * @param  string $client_id Arbitrary identifier that uniquely identifies your application. (required)
     * @param  string $redirect_uri The absolute URL that the user should be redirected to with the authorization result. (required)
     * @param  string $code_challenge_method Must be &#x60;S256&#x60;. (required)
     * @param  string $code_challenge Compute &#x60;BASE64URL(SHA256(code_verifier))&#x60;. (required)
     * @param  string|null $scope Space separated list of requested OAuth scopes, if any. (optional)
     * @param  string|null $username Hint that you want the user to log in with a specific Lichess username. (optional)
     * @param  string|null $state Arbitrary state that will be returned verbatim with the authorization result. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['oauth'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return void
     */
    public function oauth($response_type, $client_id, $redirect_uri, $code_challenge_method, $code_challenge, $scope = null, $username = null, $state = null, string $contentType = self::contentTypes['oauth'][0])
    {
        $this->oauthWithHttpInfo($response_type, $client_id, $redirect_uri, $code_challenge_method, $code_challenge, $scope, $username, $state, $contentType);
    }

    /**
     * Operation oauthWithHttpInfo
     *
     * Request authorization code
     *
     * @param  string $response_type Must be &#x60;code&#x60;. (required)
     * @param  string $client_id Arbitrary identifier that uniquely identifies your application. (required)
     * @param  string $redirect_uri The absolute URL that the user should be redirected to with the authorization result. (required)
     * @param  string $code_challenge_method Must be &#x60;S256&#x60;. (required)
     * @param  string $code_challenge Compute &#x60;BASE64URL(SHA256(code_verifier))&#x60;. (required)
     * @param  string|null $scope Space separated list of requested OAuth scopes, if any. (optional)
     * @param  string|null $username Hint that you want the user to log in with a specific Lichess username. (optional)
     * @param  string|null $state Arbitrary state that will be returned verbatim with the authorization result. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['oauth'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of null, HTTP status code, HTTP response headers (array of strings)
     */
    public function oauthWithHttpInfo($response_type, $client_id, $redirect_uri, $code_challenge_method, $code_challenge, $scope = null, $username = null, $state = null, string $contentType = self::contentTypes['oauth'][0])
    {
        $request = $this->oauthRequest($response_type, $client_id, $redirect_uri, $code_challenge_method, $code_challenge, $scope, $username, $state, $contentType);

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
            }
        

            throw $e;
        }
    }

    /**
     * Operation oauthAsync
     *
     * Request authorization code
     *
     * @param  string $response_type Must be &#x60;code&#x60;. (required)
     * @param  string $client_id Arbitrary identifier that uniquely identifies your application. (required)
     * @param  string $redirect_uri The absolute URL that the user should be redirected to with the authorization result. (required)
     * @param  string $code_challenge_method Must be &#x60;S256&#x60;. (required)
     * @param  string $code_challenge Compute &#x60;BASE64URL(SHA256(code_verifier))&#x60;. (required)
     * @param  string|null $scope Space separated list of requested OAuth scopes, if any. (optional)
     * @param  string|null $username Hint that you want the user to log in with a specific Lichess username. (optional)
     * @param  string|null $state Arbitrary state that will be returned verbatim with the authorization result. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['oauth'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function oauthAsync($response_type, $client_id, $redirect_uri, $code_challenge_method, $code_challenge, $scope = null, $username = null, $state = null, string $contentType = self::contentTypes['oauth'][0])
    {
        return $this->oauthAsyncWithHttpInfo($response_type, $client_id, $redirect_uri, $code_challenge_method, $code_challenge, $scope, $username, $state, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation oauthAsyncWithHttpInfo
     *
     * Request authorization code
     *
     * @param  string $response_type Must be &#x60;code&#x60;. (required)
     * @param  string $client_id Arbitrary identifier that uniquely identifies your application. (required)
     * @param  string $redirect_uri The absolute URL that the user should be redirected to with the authorization result. (required)
     * @param  string $code_challenge_method Must be &#x60;S256&#x60;. (required)
     * @param  string $code_challenge Compute &#x60;BASE64URL(SHA256(code_verifier))&#x60;. (required)
     * @param  string|null $scope Space separated list of requested OAuth scopes, if any. (optional)
     * @param  string|null $username Hint that you want the user to log in with a specific Lichess username. (optional)
     * @param  string|null $state Arbitrary state that will be returned verbatim with the authorization result. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['oauth'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function oauthAsyncWithHttpInfo($response_type, $client_id, $redirect_uri, $code_challenge_method, $code_challenge, $scope = null, $username = null, $state = null, string $contentType = self::contentTypes['oauth'][0])
    {
        $returnType = '';
        $request = $this->oauthRequest($response_type, $client_id, $redirect_uri, $code_challenge_method, $code_challenge, $scope, $username, $state, $contentType);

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
     * Create request for operation 'oauth'
     *
     * @param  string $response_type Must be &#x60;code&#x60;. (required)
     * @param  string $client_id Arbitrary identifier that uniquely identifies your application. (required)
     * @param  string $redirect_uri The absolute URL that the user should be redirected to with the authorization result. (required)
     * @param  string $code_challenge_method Must be &#x60;S256&#x60;. (required)
     * @param  string $code_challenge Compute &#x60;BASE64URL(SHA256(code_verifier))&#x60;. (required)
     * @param  string|null $scope Space separated list of requested OAuth scopes, if any. (optional)
     * @param  string|null $username Hint that you want the user to log in with a specific Lichess username. (optional)
     * @param  string|null $state Arbitrary state that will be returned verbatim with the authorization result. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['oauth'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function oauthRequest($response_type, $client_id, $redirect_uri, $code_challenge_method, $code_challenge, $scope = null, $username = null, $state = null, string $contentType = self::contentTypes['oauth'][0])
    {

        // verify the required parameter 'response_type' is set
        if ($response_type === null || (is_array($response_type) && count($response_type) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $response_type when calling oauth'
            );
        }

        // verify the required parameter 'client_id' is set
        if ($client_id === null || (is_array($client_id) && count($client_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $client_id when calling oauth'
            );
        }

        // verify the required parameter 'redirect_uri' is set
        if ($redirect_uri === null || (is_array($redirect_uri) && count($redirect_uri) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $redirect_uri when calling oauth'
            );
        }

        // verify the required parameter 'code_challenge_method' is set
        if ($code_challenge_method === null || (is_array($code_challenge_method) && count($code_challenge_method) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $code_challenge_method when calling oauth'
            );
        }

        // verify the required parameter 'code_challenge' is set
        if ($code_challenge === null || (is_array($code_challenge) && count($code_challenge) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $code_challenge when calling oauth'
            );
        }





        $resourcePath = '/oauth';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $response_type,
            'response_type', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            true // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $client_id,
            'client_id', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            true // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $redirect_uri,
            'redirect_uri', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            true // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $code_challenge_method,
            'code_challenge_method', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            true // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $code_challenge,
            'code_challenge', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            true // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $scope,
            'scope', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $username,
            'username', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $state,
            'state', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);




        $headers = $this->headerSelector->selectHeaders(
            [],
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
     * Operation tokenTest
     *
     * Test multiple OAuth tokens
     *
     * @param  string $body OAuth tokens separated by commas. Up to 1000. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['tokenTest'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array<string,\Lichess\Model\TokenTest200ResponseValue>
     */
    public function tokenTest($body, string $contentType = self::contentTypes['tokenTest'][0])
    {
        list($response) = $this->tokenTestWithHttpInfo($body, $contentType);
        return $response;
    }

    /**
     * Operation tokenTestWithHttpInfo
     *
     * Test multiple OAuth tokens
     *
     * @param  string $body OAuth tokens separated by commas. Up to 1000. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['tokenTest'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of array<string,\Lichess\Model\TokenTest200ResponseValue>, HTTP status code, HTTP response headers (array of strings)
     */
    public function tokenTestWithHttpInfo($body, string $contentType = self::contentTypes['tokenTest'][0])
    {
        $request = $this->tokenTestRequest($body, $contentType);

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
                        'array<string,\Lichess\Model\TokenTest200ResponseValue>',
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
                'array<string,\Lichess\Model\TokenTest200ResponseValue>',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'array<string,\Lichess\Model\TokenTest200ResponseValue>',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation tokenTestAsync
     *
     * Test multiple OAuth tokens
     *
     * @param  string $body OAuth tokens separated by commas. Up to 1000. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['tokenTest'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function tokenTestAsync($body, string $contentType = self::contentTypes['tokenTest'][0])
    {
        return $this->tokenTestAsyncWithHttpInfo($body, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation tokenTestAsyncWithHttpInfo
     *
     * Test multiple OAuth tokens
     *
     * @param  string $body OAuth tokens separated by commas. Up to 1000. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['tokenTest'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function tokenTestAsyncWithHttpInfo($body, string $contentType = self::contentTypes['tokenTest'][0])
    {
        $returnType = 'array<string,\Lichess\Model\TokenTest200ResponseValue>';
        $request = $this->tokenTestRequest($body, $contentType);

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
     * Create request for operation 'tokenTest'
     *
     * @param  string $body OAuth tokens separated by commas. Up to 1000. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['tokenTest'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function tokenTestRequest($body, string $contentType = self::contentTypes['tokenTest'][0])
    {

        // verify the required parameter 'body' is set
        if ($body === null || (is_array($body) && count($body) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $body when calling tokenTest'
            );
        }


        $resourcePath = '/api/token/test';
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
