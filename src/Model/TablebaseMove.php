<?php
/**
 * TablebaseMove
 *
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

namespace Lichess\Model;

use \ArrayAccess;
use \Lichess\ObjectSerializer;

/**
 * TablebaseMove Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class TablebaseMove implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'TablebaseMove';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'uci' => 'string',
        'san' => 'string',
        'category' => 'string',
        'dtz' => 'int',
        'precise_dtz' => 'int',
        'dtc' => 'int',
        'dtm' => 'int',
        'dtw' => 'int',
        'zeroing' => 'bool',
        'conversion' => 'bool',
        'checkmate' => 'bool',
        'stalemate' => 'bool',
        'variant_win' => 'bool',
        'variant_loss' => 'bool',
        'insufficient_material' => 'bool'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'uci' => null,
        'san' => null,
        'category' => null,
        'dtz' => null,
        'precise_dtz' => null,
        'dtc' => null,
        'dtm' => null,
        'dtw' => null,
        'zeroing' => null,
        'conversion' => null,
        'checkmate' => null,
        'stalemate' => null,
        'variant_win' => null,
        'variant_loss' => null,
        'insufficient_material' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'uci' => false,
        'san' => false,
        'category' => false,
        'dtz' => true,
        'precise_dtz' => true,
        'dtc' => true,
        'dtm' => true,
        'dtw' => true,
        'zeroing' => false,
        'conversion' => false,
        'checkmate' => false,
        'stalemate' => false,
        'variant_win' => false,
        'variant_loss' => false,
        'insufficient_material' => false
    ];

    /**
      * If a nullable field gets set to null, insert it here
      *
      * @var boolean[]
      */
    protected array $openAPINullablesSetToNull = [];

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPITypes()
    {
        return self::$openAPITypes;
    }

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPIFormats()
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of nullable properties
     *
     * @return array
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return boolean[]
     */
    private function getOpenAPINullablesSetToNull(): array
    {
        return $this->openAPINullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param boolean[] $openAPINullablesSetToNull
     */
    private function setOpenAPINullablesSetToNull(array $openAPINullablesSetToNull): void
    {
        $this->openAPINullablesSetToNull = $openAPINullablesSetToNull;
    }

    /**
     * Checks if a property is nullable
     *
     * @param string $property
     * @return bool
     */
    public static function isNullable(string $property): bool
    {
        return self::openAPINullables()[$property] ?? false;
    }

    /**
     * Checks if a nullable property is set to null.
     *
     * @param string $property
     * @return bool
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getOpenAPINullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var string[]
     */
    protected static $attributeMap = [
        'uci' => 'uci',
        'san' => 'san',
        'category' => 'category',
        'dtz' => 'dtz',
        'precise_dtz' => 'precise_dtz',
        'dtc' => 'dtc',
        'dtm' => 'dtm',
        'dtw' => 'dtw',
        'zeroing' => 'zeroing',
        'conversion' => 'conversion',
        'checkmate' => 'checkmate',
        'stalemate' => 'stalemate',
        'variant_win' => 'variant_win',
        'variant_loss' => 'variant_loss',
        'insufficient_material' => 'insufficient_material'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'uci' => 'setUci',
        'san' => 'setSan',
        'category' => 'setCategory',
        'dtz' => 'setDtz',
        'precise_dtz' => 'setPreciseDtz',
        'dtc' => 'setDtc',
        'dtm' => 'setDtm',
        'dtw' => 'setDtw',
        'zeroing' => 'setZeroing',
        'conversion' => 'setConversion',
        'checkmate' => 'setCheckmate',
        'stalemate' => 'setStalemate',
        'variant_win' => 'setVariantWin',
        'variant_loss' => 'setVariantLoss',
        'insufficient_material' => 'setInsufficientMaterial'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'uci' => 'getUci',
        'san' => 'getSan',
        'category' => 'getCategory',
        'dtz' => 'getDtz',
        'precise_dtz' => 'getPreciseDtz',
        'dtc' => 'getDtc',
        'dtm' => 'getDtm',
        'dtw' => 'getDtw',
        'zeroing' => 'getZeroing',
        'conversion' => 'getConversion',
        'checkmate' => 'getCheckmate',
        'stalemate' => 'getStalemate',
        'variant_win' => 'getVariantWin',
        'variant_loss' => 'getVariantLoss',
        'insufficient_material' => 'getInsufficientMaterial'
    ];

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array
     */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array
     */
    public static function setters()
    {
        return self::$setters;
    }

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array
     */
    public static function getters()
    {
        return self::$getters;
    }

    /**
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName()
    {
        return self::$openAPIModelName;
    }

    public const CATEGORY_LOSS = 'loss';
    public const CATEGORY_UNKNOWN = 'unknown';
    public const CATEGORY_SYZYGY_LOSS = 'syzygy-loss';
    public const CATEGORY_MAYBE_LOSS = 'maybe-loss';
    public const CATEGORY_BLESSED_LOSS = 'blessed-loss';
    public const CATEGORY_DRAW = 'draw';
    public const CATEGORY_CURSED_WIN = 'cursed-win';
    public const CATEGORY_MAYBE_WIN = 'maybe-win';
    public const CATEGORY_SYZYGY_WIN = 'syzygy-win';
    public const CATEGORY_WIN = 'win';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getCategoryAllowableValues()
    {
        return [
            self::CATEGORY_LOSS,
            self::CATEGORY_UNKNOWN,
            self::CATEGORY_SYZYGY_LOSS,
            self::CATEGORY_MAYBE_LOSS,
            self::CATEGORY_BLESSED_LOSS,
            self::CATEGORY_DRAW,
            self::CATEGORY_CURSED_WIN,
            self::CATEGORY_MAYBE_WIN,
            self::CATEGORY_SYZYGY_WIN,
            self::CATEGORY_WIN,
        ];
    }

    /**
     * Associative array for storing property values
     *
     * @var mixed[]
     */
    protected $container = [];

    /**
     * Constructor
     *
     * @param mixed[]|null $data Associated array of property values
     *                      initializing the model
     */
    public function __construct(?array $data = null)
    {
        $this->setIfExists('uci', $data ?? [], null);
        $this->setIfExists('san', $data ?? [], null);
        $this->setIfExists('category', $data ?? [], null);
        $this->setIfExists('dtz', $data ?? [], null);
        $this->setIfExists('precise_dtz', $data ?? [], null);
        $this->setIfExists('dtc', $data ?? [], null);
        $this->setIfExists('dtm', $data ?? [], null);
        $this->setIfExists('dtw', $data ?? [], null);
        $this->setIfExists('zeroing', $data ?? [], null);
        $this->setIfExists('conversion', $data ?? [], null);
        $this->setIfExists('checkmate', $data ?? [], null);
        $this->setIfExists('stalemate', $data ?? [], null);
        $this->setIfExists('variant_win', $data ?? [], null);
        $this->setIfExists('variant_loss', $data ?? [], null);
        $this->setIfExists('insufficient_material', $data ?? [], null);
    }

    /**
    * Sets $this->container[$variableName] to the given data or to the given default Value; if $variableName
    * is nullable and its value is set to null in the $fields array, then mark it as "set to null" in the
    * $this->openAPINullablesSetToNull array
    *
    * @param string $variableName
    * @param array  $fields
    * @param mixed  $defaultValue
    */
    private function setIfExists(string $variableName, array $fields, $defaultValue): void
    {
        if (self::isNullable($variableName) && array_key_exists($variableName, $fields) && is_null($fields[$variableName])) {
            $this->openAPINullablesSetToNull[] = $variableName;
        }

        $this->container[$variableName] = $fields[$variableName] ?? $defaultValue;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        if ($this->container['uci'] === null) {
            $invalidProperties[] = "'uci' can't be null";
        }
        if ($this->container['san'] === null) {
            $invalidProperties[] = "'san' can't be null";
        }
        if ($this->container['category'] === null) {
            $invalidProperties[] = "'category' can't be null";
        }
        $allowedValues = $this->getCategoryAllowableValues();
        if (!is_null($this->container['category']) && !in_array($this->container['category'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'category', must be one of '%s'",
                $this->container['category'],
                implode("', '", $allowedValues)
            );
        }

        return $invalidProperties;
    }

    /**
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }


    /**
     * Gets uci
     *
     * @return string
     */
    public function getUci()
    {
        return $this->container['uci'];
    }

    /**
     * Sets uci
     *
     * @param string $uci uci
     *
     * @return self
     */
    public function setUci($uci)
    {
        if (is_null($uci)) {
            throw new \InvalidArgumentException('non-nullable uci cannot be null');
        }
        $this->container['uci'] = $uci;

        return $this;
    }

    /**
     * Gets san
     *
     * @return string
     */
    public function getSan()
    {
        return $this->container['san'];
    }

    /**
     * Sets san
     *
     * @param string $san san
     *
     * @return self
     */
    public function setSan($san)
    {
        if (is_null($san)) {
            throw new \InvalidArgumentException('non-nullable san cannot be null');
        }
        $this->container['san'] = $san;

        return $this;
    }

    /**
     * Gets category
     *
     * @return string
     */
    public function getCategory()
    {
        return $this->container['category'];
    }

    /**
     * Sets category
     *
     * @param string $category category
     *
     * @return self
     */
    public function setCategory($category)
    {
        if (is_null($category)) {
            throw new \InvalidArgumentException('non-nullable category cannot be null');
        }
        $allowedValues = $this->getCategoryAllowableValues();
        if (!in_array($category, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'category', must be one of '%s'",
                    $category,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['category'] = $category;

        return $this;
    }

    /**
     * Gets dtz
     *
     * @return int|null
     */
    public function getDtz()
    {
        return $this->container['dtz'];
    }

    /**
     * Sets dtz
     *
     * @param int|null $dtz dtz
     *
     * @return self
     */
    public function setDtz($dtz)
    {
        if (is_null($dtz)) {
            array_push($this->openAPINullablesSetToNull, 'dtz');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('dtz', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['dtz'] = $dtz;

        return $this;
    }

    /**
     * Gets precise_dtz
     *
     * @return int|null
     */
    public function getPreciseDtz()
    {
        return $this->container['precise_dtz'];
    }

    /**
     * Sets precise_dtz
     *
     * @param int|null $precise_dtz precise_dtz
     *
     * @return self
     */
    public function setPreciseDtz($precise_dtz)
    {
        if (is_null($precise_dtz)) {
            array_push($this->openAPINullablesSetToNull, 'precise_dtz');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('precise_dtz', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['precise_dtz'] = $precise_dtz;

        return $this;
    }

    /**
     * Gets dtc
     *
     * @return int|null
     */
    public function getDtc()
    {
        return $this->container['dtc'];
    }

    /**
     * Sets dtc
     *
     * @param int|null $dtc dtc
     *
     * @return self
     */
    public function setDtc($dtc)
    {
        if (is_null($dtc)) {
            array_push($this->openAPINullablesSetToNull, 'dtc');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('dtc', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['dtc'] = $dtc;

        return $this;
    }

    /**
     * Gets dtm
     *
     * @return int|null
     */
    public function getDtm()
    {
        return $this->container['dtm'];
    }

    /**
     * Sets dtm
     *
     * @param int|null $dtm dtm
     *
     * @return self
     */
    public function setDtm($dtm)
    {
        if (is_null($dtm)) {
            array_push($this->openAPINullablesSetToNull, 'dtm');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('dtm', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['dtm'] = $dtm;

        return $this;
    }

    /**
     * Gets dtw
     *
     * @return int|null
     */
    public function getDtw()
    {
        return $this->container['dtw'];
    }

    /**
     * Sets dtw
     *
     * @param int|null $dtw dtw
     *
     * @return self
     */
    public function setDtw($dtw)
    {
        if (is_null($dtw)) {
            array_push($this->openAPINullablesSetToNull, 'dtw');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('dtw', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['dtw'] = $dtw;

        return $this;
    }

    /**
     * Gets zeroing
     *
     * @return bool|null
     */
    public function getZeroing()
    {
        return $this->container['zeroing'];
    }

    /**
     * Sets zeroing
     *
     * @param bool|null $zeroing zeroing
     *
     * @return self
     */
    public function setZeroing($zeroing)
    {
        if (is_null($zeroing)) {
            throw new \InvalidArgumentException('non-nullable zeroing cannot be null');
        }
        $this->container['zeroing'] = $zeroing;

        return $this;
    }

    /**
     * Gets conversion
     *
     * @return bool|null
     */
    public function getConversion()
    {
        return $this->container['conversion'];
    }

    /**
     * Sets conversion
     *
     * @param bool|null $conversion conversion
     *
     * @return self
     */
    public function setConversion($conversion)
    {
        if (is_null($conversion)) {
            throw new \InvalidArgumentException('non-nullable conversion cannot be null');
        }
        $this->container['conversion'] = $conversion;

        return $this;
    }

    /**
     * Gets checkmate
     *
     * @return bool|null
     */
    public function getCheckmate()
    {
        return $this->container['checkmate'];
    }

    /**
     * Sets checkmate
     *
     * @param bool|null $checkmate checkmate
     *
     * @return self
     */
    public function setCheckmate($checkmate)
    {
        if (is_null($checkmate)) {
            throw new \InvalidArgumentException('non-nullable checkmate cannot be null');
        }
        $this->container['checkmate'] = $checkmate;

        return $this;
    }

    /**
     * Gets stalemate
     *
     * @return bool|null
     */
    public function getStalemate()
    {
        return $this->container['stalemate'];
    }

    /**
     * Sets stalemate
     *
     * @param bool|null $stalemate stalemate
     *
     * @return self
     */
    public function setStalemate($stalemate)
    {
        if (is_null($stalemate)) {
            throw new \InvalidArgumentException('non-nullable stalemate cannot be null');
        }
        $this->container['stalemate'] = $stalemate;

        return $this;
    }

    /**
     * Gets variant_win
     *
     * @return bool|null
     */
    public function getVariantWin()
    {
        return $this->container['variant_win'];
    }

    /**
     * Sets variant_win
     *
     * @param bool|null $variant_win variant_win
     *
     * @return self
     */
    public function setVariantWin($variant_win)
    {
        if (is_null($variant_win)) {
            throw new \InvalidArgumentException('non-nullable variant_win cannot be null');
        }
        $this->container['variant_win'] = $variant_win;

        return $this;
    }

    /**
     * Gets variant_loss
     *
     * @return bool|null
     */
    public function getVariantLoss()
    {
        return $this->container['variant_loss'];
    }

    /**
     * Sets variant_loss
     *
     * @param bool|null $variant_loss variant_loss
     *
     * @return self
     */
    public function setVariantLoss($variant_loss)
    {
        if (is_null($variant_loss)) {
            throw new \InvalidArgumentException('non-nullable variant_loss cannot be null');
        }
        $this->container['variant_loss'] = $variant_loss;

        return $this;
    }

    /**
     * Gets insufficient_material
     *
     * @return bool|null
     */
    public function getInsufficientMaterial()
    {
        return $this->container['insufficient_material'];
    }

    /**
     * Sets insufficient_material
     *
     * @param bool|null $insufficient_material insufficient_material
     *
     * @return self
     */
    public function setInsufficientMaterial($insufficient_material)
    {
        if (is_null($insufficient_material)) {
            throw new \InvalidArgumentException('non-nullable insufficient_material cannot be null');
        }
        $this->container['insufficient_material'] = $insufficient_material;

        return $this;
    }
    /**
     * Returns true if offset exists. False otherwise.
     *
     * @param integer|string $offset Offset
     *
     * @return boolean
     */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->container[$offset]);
    }

    /**
     * Gets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return mixed|null
     */
    #[\ReturnTypeWillChange]
    public function offsetGet(mixed $offset)
    {
        return $this->container[$offset] ?? null;
    }

    /**
     * Sets value based on offset.
     *
     * @param int|null $offset Offset
     * @param mixed    $value  Value to be set
     *
     * @return void
     */
    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /**
     * Unsets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return void
     */
    public function offsetUnset(mixed $offset): void
    {
        unset($this->container[$offset]);
    }

    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
       return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString()
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }

    /**
     * Gets a header-safe presentation of the object
     *
     * @return string
     */
    public function toHeaderValue()
    {
        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}


