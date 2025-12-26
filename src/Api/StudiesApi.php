<?php
/**
 * StudiesApi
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
 * StudiesApi Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class StudiesApi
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
        'apiStudyChapterTags' => [
            'application/x-www-form-urlencoded',
        ],
        'apiStudyImportPGN' => [
            'application/x-www-form-urlencoded',
        ],
        'apiStudyStudyIdChapterIdDelete' => [
            'application/json',
        ],
        'studyAllChaptersHead' => [
            'application/json',
        ],
        'studyAllChaptersPgn' => [
            'application/json',
        ],
        'studyChapterPgn' => [
            'application/json',
        ],
        'studyExportAllPgn' => [
            'application/json',
        ],
        'studyListMetadata' => [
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
     * Operation apiStudyChapterTags
     *
     * Update PGN tags of a study chapter
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  string $pgn PGN text containing the tags. Only the tags are used. Moves are just ignored. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyChapterTags'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return void
     */
    public function apiStudyChapterTags($study_id, $chapter_id, $pgn, string $contentType = self::contentTypes['apiStudyChapterTags'][0])
    {
        $this->apiStudyChapterTagsWithHttpInfo($study_id, $chapter_id, $pgn, $contentType);
    }

    /**
     * Operation apiStudyChapterTagsWithHttpInfo
     *
     * Update PGN tags of a study chapter
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  string $pgn PGN text containing the tags. Only the tags are used. Moves are just ignored. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyChapterTags'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of null, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiStudyChapterTagsWithHttpInfo($study_id, $chapter_id, $pgn, string $contentType = self::contentTypes['apiStudyChapterTags'][0])
    {
        $request = $this->apiStudyChapterTagsRequest($study_id, $chapter_id, $pgn, $contentType);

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
            }
        

            throw $e;
        }
    }

    /**
     * Operation apiStudyChapterTagsAsync
     *
     * Update PGN tags of a study chapter
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  string $pgn PGN text containing the tags. Only the tags are used. Moves are just ignored. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyChapterTags'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiStudyChapterTagsAsync($study_id, $chapter_id, $pgn, string $contentType = self::contentTypes['apiStudyChapterTags'][0])
    {
        return $this->apiStudyChapterTagsAsyncWithHttpInfo($study_id, $chapter_id, $pgn, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiStudyChapterTagsAsyncWithHttpInfo
     *
     * Update PGN tags of a study chapter
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  string $pgn PGN text containing the tags. Only the tags are used. Moves are just ignored. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyChapterTags'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiStudyChapterTagsAsyncWithHttpInfo($study_id, $chapter_id, $pgn, string $contentType = self::contentTypes['apiStudyChapterTags'][0])
    {
        $returnType = '';
        $request = $this->apiStudyChapterTagsRequest($study_id, $chapter_id, $pgn, $contentType);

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
     * Create request for operation 'apiStudyChapterTags'
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  string $pgn PGN text containing the tags. Only the tags are used. Moves are just ignored. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyChapterTags'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiStudyChapterTagsRequest($study_id, $chapter_id, $pgn, string $contentType = self::contentTypes['apiStudyChapterTags'][0])
    {

        // verify the required parameter 'study_id' is set
        if ($study_id === null || (is_array($study_id) && count($study_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $study_id when calling apiStudyChapterTags'
            );
        }
        if (strlen($study_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$study_id" when calling StudiesApi.apiStudyChapterTags, must be smaller than or equal to 8.');
        }
        if (strlen($study_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$study_id" when calling StudiesApi.apiStudyChapterTags, must be bigger than or equal to 8.');
        }
        
        // verify the required parameter 'chapter_id' is set
        if ($chapter_id === null || (is_array($chapter_id) && count($chapter_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $chapter_id when calling apiStudyChapterTags'
            );
        }
        if (strlen($chapter_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$chapter_id" when calling StudiesApi.apiStudyChapterTags, must be smaller than or equal to 8.');
        }
        if (strlen($chapter_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$chapter_id" when calling StudiesApi.apiStudyChapterTags, must be bigger than or equal to 8.');
        }
        
        // verify the required parameter 'pgn' is set
        if ($pgn === null || (is_array($pgn) && count($pgn) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $pgn when calling apiStudyChapterTags'
            );
        }


        $resourcePath = '/api/study/{studyId}/{chapterId}/tags';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($study_id !== null) {
            $resourcePath = str_replace(
                '{' . 'studyId' . '}',
                ObjectSerializer::toPathValue($study_id),
                $resourcePath
            );
        }
        // path params
        if ($chapter_id !== null) {
            $resourcePath = str_replace(
                '{' . 'chapterId' . '}',
                ObjectSerializer::toPathValue($chapter_id),
                $resourcePath
            );
        }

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
     * Operation apiStudyImportPGN
     *
     * Import PGN into a study
     *
     * @param  string $study_id ID of the study (required)
     * @param  string $pgn PGN to import. Can contain multiple games separated by 2 or more newlines. (required)
     * @param  string|null $name Name of the new chapter. If not specified, or if multiple chapters are created, the names will be inferred from the PGN tags. (optional)
     * @param  string|null $orientation Default board orientation. (optional, default to 'white')
     * @param  \Lichess\Model\VariantKey|null $variant variant (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyImportPGN'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\StudyImportPgnChapters|\Lichess\Model\Error
     */
    public function apiStudyImportPGN($study_id, $pgn, $name = null, $orientation = 'white', $variant = null, string $contentType = self::contentTypes['apiStudyImportPGN'][0])
    {
        list($response) = $this->apiStudyImportPGNWithHttpInfo($study_id, $pgn, $name, $orientation, $variant, $contentType);
        return $response;
    }

    /**
     * Operation apiStudyImportPGNWithHttpInfo
     *
     * Import PGN into a study
     *
     * @param  string $study_id ID of the study (required)
     * @param  string $pgn PGN to import. Can contain multiple games separated by 2 or more newlines. (required)
     * @param  string|null $name Name of the new chapter. If not specified, or if multiple chapters are created, the names will be inferred from the PGN tags. (optional)
     * @param  string|null $orientation Default board orientation. (optional, default to 'white')
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyImportPGN'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\StudyImportPgnChapters|\Lichess\Model\Error, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiStudyImportPGNWithHttpInfo($study_id, $pgn, $name = null, $orientation = 'white', $variant = null, string $contentType = self::contentTypes['apiStudyImportPGN'][0])
    {
        $request = $this->apiStudyImportPGNRequest($study_id, $pgn, $name, $orientation, $variant, $contentType);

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
                        '\Lichess\Model\StudyImportPgnChapters',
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
                '\Lichess\Model\StudyImportPgnChapters',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\StudyImportPgnChapters',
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
     * Operation apiStudyImportPGNAsync
     *
     * Import PGN into a study
     *
     * @param  string $study_id ID of the study (required)
     * @param  string $pgn PGN to import. Can contain multiple games separated by 2 or more newlines. (required)
     * @param  string|null $name Name of the new chapter. If not specified, or if multiple chapters are created, the names will be inferred from the PGN tags. (optional)
     * @param  string|null $orientation Default board orientation. (optional, default to 'white')
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyImportPGN'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiStudyImportPGNAsync($study_id, $pgn, $name = null, $orientation = 'white', $variant = null, string $contentType = self::contentTypes['apiStudyImportPGN'][0])
    {
        return $this->apiStudyImportPGNAsyncWithHttpInfo($study_id, $pgn, $name, $orientation, $variant, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiStudyImportPGNAsyncWithHttpInfo
     *
     * Import PGN into a study
     *
     * @param  string $study_id ID of the study (required)
     * @param  string $pgn PGN to import. Can contain multiple games separated by 2 or more newlines. (required)
     * @param  string|null $name Name of the new chapter. If not specified, or if multiple chapters are created, the names will be inferred from the PGN tags. (optional)
     * @param  string|null $orientation Default board orientation. (optional, default to 'white')
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyImportPGN'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiStudyImportPGNAsyncWithHttpInfo($study_id, $pgn, $name = null, $orientation = 'white', $variant = null, string $contentType = self::contentTypes['apiStudyImportPGN'][0])
    {
        $returnType = '\Lichess\Model\StudyImportPgnChapters';
        $request = $this->apiStudyImportPGNRequest($study_id, $pgn, $name, $orientation, $variant, $contentType);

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
     * Create request for operation 'apiStudyImportPGN'
     *
     * @param  string $study_id ID of the study (required)
     * @param  string $pgn PGN to import. Can contain multiple games separated by 2 or more newlines. (required)
     * @param  string|null $name Name of the new chapter. If not specified, or if multiple chapters are created, the names will be inferred from the PGN tags. (optional)
     * @param  string|null $orientation Default board orientation. (optional, default to 'white')
     * @param  \Lichess\Model\VariantKey|null $variant (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyImportPGN'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiStudyImportPGNRequest($study_id, $pgn, $name = null, $orientation = 'white', $variant = null, string $contentType = self::contentTypes['apiStudyImportPGN'][0])
    {

        // verify the required parameter 'study_id' is set
        if ($study_id === null || (is_array($study_id) && count($study_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $study_id when calling apiStudyImportPGN'
            );
        }

        // verify the required parameter 'pgn' is set
        if ($pgn === null || (is_array($pgn) && count($pgn) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $pgn when calling apiStudyImportPGN'
            );
        }

        if ($name !== null && strlen($name) > 100) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling StudiesApi.apiStudyImportPGN, must be smaller than or equal to 100.');
        }
        if ($name !== null && strlen($name) < 1) {
            throw new \InvalidArgumentException('invalid length for "$name" when calling StudiesApi.apiStudyImportPGN, must be bigger than or equal to 1.');
        }
        



        $resourcePath = '/api/study/{studyId}/import-pgn';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($study_id !== null) {
            $resourcePath = str_replace(
                '{' . 'studyId' . '}',
                ObjectSerializer::toPathValue($study_id),
                $resourcePath
            );
        }

        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'pgn' => $pgn,
            'name' => $name,
            'orientation' => $orientation,
            'variant' => $variant,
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
     * Operation apiStudyStudyIdChapterIdDelete
     *
     * Delete a study chapter
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyStudyIdChapterIdDelete'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return void
     */
    public function apiStudyStudyIdChapterIdDelete($study_id, $chapter_id, string $contentType = self::contentTypes['apiStudyStudyIdChapterIdDelete'][0])
    {
        $this->apiStudyStudyIdChapterIdDeleteWithHttpInfo($study_id, $chapter_id, $contentType);
    }

    /**
     * Operation apiStudyStudyIdChapterIdDeleteWithHttpInfo
     *
     * Delete a study chapter
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyStudyIdChapterIdDelete'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of null, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiStudyStudyIdChapterIdDeleteWithHttpInfo($study_id, $chapter_id, string $contentType = self::contentTypes['apiStudyStudyIdChapterIdDelete'][0])
    {
        $request = $this->apiStudyStudyIdChapterIdDeleteRequest($study_id, $chapter_id, $contentType);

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
     * Operation apiStudyStudyIdChapterIdDeleteAsync
     *
     * Delete a study chapter
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyStudyIdChapterIdDelete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiStudyStudyIdChapterIdDeleteAsync($study_id, $chapter_id, string $contentType = self::contentTypes['apiStudyStudyIdChapterIdDelete'][0])
    {
        return $this->apiStudyStudyIdChapterIdDeleteAsyncWithHttpInfo($study_id, $chapter_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiStudyStudyIdChapterIdDeleteAsyncWithHttpInfo
     *
     * Delete a study chapter
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyStudyIdChapterIdDelete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiStudyStudyIdChapterIdDeleteAsyncWithHttpInfo($study_id, $chapter_id, string $contentType = self::contentTypes['apiStudyStudyIdChapterIdDelete'][0])
    {
        $returnType = '';
        $request = $this->apiStudyStudyIdChapterIdDeleteRequest($study_id, $chapter_id, $contentType);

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
     * Create request for operation 'apiStudyStudyIdChapterIdDelete'
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiStudyStudyIdChapterIdDelete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiStudyStudyIdChapterIdDeleteRequest($study_id, $chapter_id, string $contentType = self::contentTypes['apiStudyStudyIdChapterIdDelete'][0])
    {

        // verify the required parameter 'study_id' is set
        if ($study_id === null || (is_array($study_id) && count($study_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $study_id when calling apiStudyStudyIdChapterIdDelete'
            );
        }
        if (strlen($study_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$study_id" when calling StudiesApi.apiStudyStudyIdChapterIdDelete, must be smaller than or equal to 8.');
        }
        if (strlen($study_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$study_id" when calling StudiesApi.apiStudyStudyIdChapterIdDelete, must be bigger than or equal to 8.');
        }
        
        // verify the required parameter 'chapter_id' is set
        if ($chapter_id === null || (is_array($chapter_id) && count($chapter_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $chapter_id when calling apiStudyStudyIdChapterIdDelete'
            );
        }
        if (strlen($chapter_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$chapter_id" when calling StudiesApi.apiStudyStudyIdChapterIdDelete, must be smaller than or equal to 8.');
        }
        if (strlen($chapter_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$chapter_id" when calling StudiesApi.apiStudyStudyIdChapterIdDelete, must be bigger than or equal to 8.');
        }
        

        $resourcePath = '/api/study/{studyId}/{chapterId}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($study_id !== null) {
            $resourcePath = str_replace(
                '{' . 'studyId' . '}',
                ObjectSerializer::toPathValue($study_id),
                $resourcePath
            );
        }
        // path params
        if ($chapter_id !== null) {
            $resourcePath = str_replace(
                '{' . 'chapterId' . '}',
                ObjectSerializer::toPathValue($chapter_id),
                $resourcePath
            );
        }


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
     * Operation studyAllChaptersHead
     *
     * Study metadata
     *
     * @param  string $study_id The study ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyAllChaptersHead'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return void
     */
    public function studyAllChaptersHead($study_id, string $contentType = self::contentTypes['studyAllChaptersHead'][0])
    {
        $this->studyAllChaptersHeadWithHttpInfo($study_id, $contentType);
    }

    /**
     * Operation studyAllChaptersHeadWithHttpInfo
     *
     * Study metadata
     *
     * @param  string $study_id The study ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyAllChaptersHead'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of null, HTTP status code, HTTP response headers (array of strings)
     */
    public function studyAllChaptersHeadWithHttpInfo($study_id, string $contentType = self::contentTypes['studyAllChaptersHead'][0])
    {
        $request = $this->studyAllChaptersHeadRequest($study_id, $contentType);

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
     * Operation studyAllChaptersHeadAsync
     *
     * Study metadata
     *
     * @param  string $study_id The study ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyAllChaptersHead'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function studyAllChaptersHeadAsync($study_id, string $contentType = self::contentTypes['studyAllChaptersHead'][0])
    {
        return $this->studyAllChaptersHeadAsyncWithHttpInfo($study_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation studyAllChaptersHeadAsyncWithHttpInfo
     *
     * Study metadata
     *
     * @param  string $study_id The study ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyAllChaptersHead'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function studyAllChaptersHeadAsyncWithHttpInfo($study_id, string $contentType = self::contentTypes['studyAllChaptersHead'][0])
    {
        $returnType = '';
        $request = $this->studyAllChaptersHeadRequest($study_id, $contentType);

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
     * Create request for operation 'studyAllChaptersHead'
     *
     * @param  string $study_id The study ID (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyAllChaptersHead'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function studyAllChaptersHeadRequest($study_id, string $contentType = self::contentTypes['studyAllChaptersHead'][0])
    {

        // verify the required parameter 'study_id' is set
        if ($study_id === null || (is_array($study_id) && count($study_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $study_id when calling studyAllChaptersHead'
            );
        }
        if (strlen($study_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$study_id" when calling StudiesApi.studyAllChaptersHead, must be smaller than or equal to 8.');
        }
        if (strlen($study_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$study_id" when calling StudiesApi.studyAllChaptersHead, must be bigger than or equal to 8.');
        }
        

        $resourcePath = '/api/study/{studyId}.pgn';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($study_id !== null) {
            $resourcePath = str_replace(
                '{' . 'studyId' . '}',
                ObjectSerializer::toPathValue($study_id),
                $resourcePath
            );
        }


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
            'HEAD',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation studyAllChaptersPgn
     *
     * Export all chapters
     *
     * @param  string $study_id The study ID (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyAllChaptersPgn'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function studyAllChaptersPgn($study_id, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyAllChaptersPgn'][0])
    {
        list($response) = $this->studyAllChaptersPgnWithHttpInfo($study_id, $clocks, $comments, $variations, $orientation, $contentType);
        return $response;
    }

    /**
     * Operation studyAllChaptersPgnWithHttpInfo
     *
     * Export all chapters
     *
     * @param  string $study_id The study ID (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyAllChaptersPgn'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function studyAllChaptersPgnWithHttpInfo($study_id, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyAllChaptersPgn'][0])
    {
        $request = $this->studyAllChaptersPgnRequest($study_id, $clocks, $comments, $variations, $orientation, $contentType);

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
     * Operation studyAllChaptersPgnAsync
     *
     * Export all chapters
     *
     * @param  string $study_id The study ID (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyAllChaptersPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function studyAllChaptersPgnAsync($study_id, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyAllChaptersPgn'][0])
    {
        return $this->studyAllChaptersPgnAsyncWithHttpInfo($study_id, $clocks, $comments, $variations, $orientation, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation studyAllChaptersPgnAsyncWithHttpInfo
     *
     * Export all chapters
     *
     * @param  string $study_id The study ID (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyAllChaptersPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function studyAllChaptersPgnAsyncWithHttpInfo($study_id, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyAllChaptersPgn'][0])
    {
        $returnType = 'string';
        $request = $this->studyAllChaptersPgnRequest($study_id, $clocks, $comments, $variations, $orientation, $contentType);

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
     * Create request for operation 'studyAllChaptersPgn'
     *
     * @param  string $study_id The study ID (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyAllChaptersPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function studyAllChaptersPgnRequest($study_id, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyAllChaptersPgn'][0])
    {

        // verify the required parameter 'study_id' is set
        if ($study_id === null || (is_array($study_id) && count($study_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $study_id when calling studyAllChaptersPgn'
            );
        }
        if (strlen($study_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$study_id" when calling StudiesApi.studyAllChaptersPgn, must be smaller than or equal to 8.');
        }
        if (strlen($study_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$study_id" when calling StudiesApi.studyAllChaptersPgn, must be bigger than or equal to 8.');
        }
        





        $resourcePath = '/api/study/{studyId}.pgn';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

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
            $comments,
            'comments', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $variations,
            'variations', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $orientation,
            'orientation', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);


        // path params
        if ($study_id !== null) {
            $resourcePath = str_replace(
                '{' . 'studyId' . '}',
                ObjectSerializer::toPathValue($study_id),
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
     * Operation studyChapterPgn
     *
     * Export one study chapter
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyChapterPgn'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function studyChapterPgn($study_id, $chapter_id, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyChapterPgn'][0])
    {
        list($response) = $this->studyChapterPgnWithHttpInfo($study_id, $chapter_id, $clocks, $comments, $variations, $orientation, $contentType);
        return $response;
    }

    /**
     * Operation studyChapterPgnWithHttpInfo
     *
     * Export one study chapter
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyChapterPgn'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function studyChapterPgnWithHttpInfo($study_id, $chapter_id, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyChapterPgn'][0])
    {
        $request = $this->studyChapterPgnRequest($study_id, $chapter_id, $clocks, $comments, $variations, $orientation, $contentType);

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
     * Operation studyChapterPgnAsync
     *
     * Export one study chapter
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyChapterPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function studyChapterPgnAsync($study_id, $chapter_id, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyChapterPgn'][0])
    {
        return $this->studyChapterPgnAsyncWithHttpInfo($study_id, $chapter_id, $clocks, $comments, $variations, $orientation, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation studyChapterPgnAsyncWithHttpInfo
     *
     * Export one study chapter
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyChapterPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function studyChapterPgnAsyncWithHttpInfo($study_id, $chapter_id, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyChapterPgn'][0])
    {
        $returnType = 'string';
        $request = $this->studyChapterPgnRequest($study_id, $chapter_id, $clocks, $comments, $variations, $orientation, $contentType);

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
     * Create request for operation 'studyChapterPgn'
     *
     * @param  string $study_id The study ID (required)
     * @param  string $chapter_id The chapter ID (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyChapterPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function studyChapterPgnRequest($study_id, $chapter_id, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyChapterPgn'][0])
    {

        // verify the required parameter 'study_id' is set
        if ($study_id === null || (is_array($study_id) && count($study_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $study_id when calling studyChapterPgn'
            );
        }
        if (strlen($study_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$study_id" when calling StudiesApi.studyChapterPgn, must be smaller than or equal to 8.');
        }
        if (strlen($study_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$study_id" when calling StudiesApi.studyChapterPgn, must be bigger than or equal to 8.');
        }
        
        // verify the required parameter 'chapter_id' is set
        if ($chapter_id === null || (is_array($chapter_id) && count($chapter_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $chapter_id when calling studyChapterPgn'
            );
        }
        if (strlen($chapter_id) > 8) {
            throw new \InvalidArgumentException('invalid length for "$chapter_id" when calling StudiesApi.studyChapterPgn, must be smaller than or equal to 8.');
        }
        if (strlen($chapter_id) < 8) {
            throw new \InvalidArgumentException('invalid length for "$chapter_id" when calling StudiesApi.studyChapterPgn, must be bigger than or equal to 8.');
        }
        





        $resourcePath = '/api/study/{studyId}/{chapterId}.pgn';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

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
            $comments,
            'comments', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $variations,
            'variations', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $orientation,
            'orientation', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);


        // path params
        if ($study_id !== null) {
            $resourcePath = str_replace(
                '{' . 'studyId' . '}',
                ObjectSerializer::toPathValue($study_id),
                $resourcePath
            );
        }
        // path params
        if ($chapter_id !== null) {
            $resourcePath = str_replace(
                '{' . 'chapterId' . '}',
                ObjectSerializer::toPathValue($chapter_id),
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
     * Operation studyExportAllPgn
     *
     * Export all studies of a user
     *
     * @param  string $username The user whose studies we export (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyExportAllPgn'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return string
     */
    public function studyExportAllPgn($username, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyExportAllPgn'][0])
    {
        list($response) = $this->studyExportAllPgnWithHttpInfo($username, $clocks, $comments, $variations, $orientation, $contentType);
        return $response;
    }

    /**
     * Operation studyExportAllPgnWithHttpInfo
     *
     * Export all studies of a user
     *
     * @param  string $username The user whose studies we export (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyExportAllPgn'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of string, HTTP status code, HTTP response headers (array of strings)
     */
    public function studyExportAllPgnWithHttpInfo($username, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyExportAllPgn'][0])
    {
        $request = $this->studyExportAllPgnRequest($username, $clocks, $comments, $variations, $orientation, $contentType);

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
     * Operation studyExportAllPgnAsync
     *
     * Export all studies of a user
     *
     * @param  string $username The user whose studies we export (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyExportAllPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function studyExportAllPgnAsync($username, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyExportAllPgn'][0])
    {
        return $this->studyExportAllPgnAsyncWithHttpInfo($username, $clocks, $comments, $variations, $orientation, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation studyExportAllPgnAsyncWithHttpInfo
     *
     * Export all studies of a user
     *
     * @param  string $username The user whose studies we export (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyExportAllPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function studyExportAllPgnAsyncWithHttpInfo($username, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyExportAllPgn'][0])
    {
        $returnType = 'string';
        $request = $this->studyExportAllPgnRequest($username, $clocks, $comments, $variations, $orientation, $contentType);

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
     * Create request for operation 'studyExportAllPgn'
     *
     * @param  string $username The user whose studies we export (required)
     * @param  bool|null $clocks Include clock comments in the PGN moves, when available. Example: &#x60;2. exd5 { [%clk 1:01:27] } e5 { [%clk 1:01:28] }&#x60; (optional, default to true)
     * @param  bool|null $comments Include analysis and annotator comments in the PGN moves, when available. Example: &#x60;12. Bxf6 { [%eval 0.23] } a3 { White is in a pickle. }&#x60; (optional, default to true)
     * @param  bool|null $variations Include non-mainline moves, when available. Example: &#x60;4. d4 Bb4+ (4... Nc6 5. Nf3 Bb4+ 6. Bd2 (6. Nbd2 O-O 7. O-O) 6... Bd6) 5. Nd2&#x60; (optional, default to true)
     * @param  bool|null $orientation Add a &#x60;Orientation&#x60; PGN tag with the chapter predefined orientation. Example: &#x60;[Orientation \&quot;white\&quot;]&#x60; (optional, default to false)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyExportAllPgn'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function studyExportAllPgnRequest($username, $clocks = true, $comments = true, $variations = true, $orientation = false, string $contentType = self::contentTypes['studyExportAllPgn'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling studyExportAllPgn'
            );
        }






        $resourcePath = '/study/by/{username}/export.pgn';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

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
            $comments,
            'comments', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $variations,
            'variations', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $orientation,
            'orientation', // param base name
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
     * Operation studyListMetadata
     *
     * List studies of a user
     *
     * @param  string $username The user whose studies we list (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyListMetadata'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Lichess\Model\StudyMetadata
     */
    public function studyListMetadata($username, string $contentType = self::contentTypes['studyListMetadata'][0])
    {
        list($response) = $this->studyListMetadataWithHttpInfo($username, $contentType);
        return $response;
    }

    /**
     * Operation studyListMetadataWithHttpInfo
     *
     * List studies of a user
     *
     * @param  string $username The user whose studies we list (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyListMetadata'] to see the possible values for this operation
     *
     * @throws \Lichess\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Lichess\Model\StudyMetadata, HTTP status code, HTTP response headers (array of strings)
     */
    public function studyListMetadataWithHttpInfo($username, string $contentType = self::contentTypes['studyListMetadata'][0])
    {
        $request = $this->studyListMetadataRequest($username, $contentType);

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
                        '\Lichess\Model\StudyMetadata',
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
                '\Lichess\Model\StudyMetadata',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Lichess\Model\StudyMetadata',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation studyListMetadataAsync
     *
     * List studies of a user
     *
     * @param  string $username The user whose studies we list (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyListMetadata'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function studyListMetadataAsync($username, string $contentType = self::contentTypes['studyListMetadata'][0])
    {
        return $this->studyListMetadataAsyncWithHttpInfo($username, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation studyListMetadataAsyncWithHttpInfo
     *
     * List studies of a user
     *
     * @param  string $username The user whose studies we list (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyListMetadata'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function studyListMetadataAsyncWithHttpInfo($username, string $contentType = self::contentTypes['studyListMetadata'][0])
    {
        $returnType = '\Lichess\Model\StudyMetadata';
        $request = $this->studyListMetadataRequest($username, $contentType);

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
     * Create request for operation 'studyListMetadata'
     *
     * @param  string $username The user whose studies we list (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['studyListMetadata'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function studyListMetadataRequest($username, string $contentType = self::contentTypes['studyListMetadata'][0])
    {

        // verify the required parameter 'username' is set
        if ($username === null || (is_array($username) && count($username) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $username when calling studyListMetadata'
            );
        }


        $resourcePath = '/api/study/by/{username}';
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
